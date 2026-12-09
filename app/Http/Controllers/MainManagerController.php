<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Exports\AnalyticsExport;
use App\Services\QuestionnaireUsageReport;
use App\Services\StoreAnalytics;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;



class MainManagerController extends Controller
{
    public function index()
    {
        $mainManagers = User::where('role', 'main_manager')->get();
        return view('mainManager.index', compact('mainManagers'));
    }

    public function approveContactNumber($storeId)
    {
        // Only for the manager's own stores
        $store = Store::forParent(Auth::id())->findOrFail($storeId);

        if ($store->new_contact_number && $store->contact_status == 'pending') {
            $store->contact_number = $store->new_contact_number;
            $store->contact_status = 'approved';
            $store->new_contact_number = null;
            $store->save();

            return redirect()->back()->with('success', 'Contact number approved and updated successfully.');
        }

        return redirect()->back()->with('error', 'No new number request found.');
    }



    //store manager 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'mobile' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:store_manager,customer,main_manager'],
            'status' => ['required', 'in:active,inactive'],
            'group_name' => ['required', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Email and mobile are unique in the database, deleted users included
        if (User::withTrashed()->where(fn ($query) => $query->where('email', $request->email)->orWhere('mobile', $request->mobile))->exists()) {
            return redirect()->back()
                ->withErrors(['duplicate' => 'This email or mobile number is already used, possibly by a deleted user.'])
                ->withInput();
        }

        // Create the user
        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile' => $request->mobile,
            'role' => $request->role,
            'status' => $request->status,
            'group_name' => $request->group_name,
        ]);

        return redirect()->route('admin.main_manager')
            ->with('success', 'User created successfully.');
    }


    public function dashboard(Request $request)
    {
        $managerId = Auth::id();

        // 1. All stores under this manager
        $storeIds = Store::forParent($managerId)->pluck('id');

        // 2. Check if a specific store is selected
        $selectedStoreId = $request->input('store_id');
        $filteredStoreIds = $selectedStoreId ? [$selectedStoreId] : $storeIds;

        // Flash messages for store change
        if ($selectedStoreId) {
            if (!$storeIds->contains($selectedStoreId)) {
                return redirect()->route('main-manager.dashboard')->with('error', 'Invalid store selected.');
            } else {
                session()->flash('success', 'Store changed successfully.');
            }
        }

        // Date range for the sales cards and charts: the From/To filter, or the last 7 days.
        // A date that is not a real date is ignored instead of breaking the page.
        $parseDate = function ($value) {
            try {
                return $value ? Carbon::createFromFormat('Y-m-d', $value) : null;
            } catch (\Throwable $e) {
                return null;
            }
        };

        $endDate = ($parseDate($request->input('end_date')) ?? Carbon::now())->endOfDay();
        $startDate = ($parseDate($request->input('start_date')) ?? $endDate->copy()->subDays(6))->startOfDay();

        // Ensure start date is not after end date
        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
        }

        // Keep the daily charts readable: at most one year
        if ($startDate->diffInDays($endDate) > 366) {
            $startDate = $endDate->copy()->subDays(365)->startOfDay();
        }

        // 3. Store users
        $storeUserIds = User::whereIn('store_id', $filteredStoreIds)->pluck('id');

        // 4. Get cart_checkouts within date range
        $cartCheckouts = DB::table('cart_checkouts')
            ->whereIn('store_manager_id', $storeUserIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get(['products', 'created_at']);

        // Quantity Calculation
        $totalQuantity = 0;
        foreach ($cartCheckouts as $checkout) {
            $decodedOnce = json_decode($checkout->products, true);
            $products = is_string($decodedOnce) ? json_decode($decodedOnce, true) : $decodedOnce;
            if (is_array($products)) {
                foreach ($products as $product) {
                    if (isset($product['quantity'])) {
                        $totalQuantity += (int)$product['quantity'];
                    }
                }
            }
        }

        // Featured / All Products Count
        $featuredProductCount = DB::table('store_products')
            ->whereIn('store_id', $filteredStoreIds)
            ->where('is_featured', 1)
            ->count();

        $allProductCount = DB::table('store_products')
            ->whereIn('store_id', $filteredStoreIds)
            ->where('status', 'active')
            ->count();

        $storeCount = count($filteredStoreIds);

        // Wine Type Chart
        $productIds = DB::table('store_products')
            ->whereIn('store_id', $filteredStoreIds)
            ->pluck('product_id');

        $typeCounts = DB::table('products')
            ->whereIn('id', $productIds)
            ->select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $productTypeLabels = array_keys($typeCounts);
        $productTypeData = array_values($typeCounts);

        // Country Chart
        $countryCounts = DB::table('products')
            ->whereIn('id', $productIds)
            ->select('country', DB::raw('count(*) as count'))
            ->groupBy('country')
            ->pluck('count', 'country')
            ->toArray();

        $countryLabels = array_keys($countryCounts);
        $countryData = array_values($countryCounts);

        // Bottles sold and revenue per day, for the selected date range
        $dailyQuantities = [];
        $dailyAmounts = [];

        for ($day = $startDate->copy(); $day->lte($endDate); $day->addDay()) {
            $dailyQuantities[$day->format('Y-m-d')] = 0;
            $dailyAmounts[$day->format('Y-m-d')] = 0;
        }

        foreach ($cartCheckouts as $checkout) {
            $date = Carbon::parse($checkout->created_at)->format('Y-m-d');
            $decodedOnce = json_decode($checkout->products, true);
            $products = is_string($decodedOnce) ? json_decode($decodedOnce, true) : $decodedOnce;

            if (is_array($products) && isset($dailyQuantities[$date])) {
                foreach ($products as $product) {
                    $qty = isset($product['quantity']) ? (int)$product['quantity'] : 0;
                    $price = isset($product['retail_price']) ? (float)$product['retail_price'] : 0;
                    $dailyQuantities[$date] += $qty;
                    $dailyAmounts[$date] += ($qty * $price);
                }
            }
        }

        // Dropdown Options: Store list
        $managerStores = Store::forParent($managerId)->get();

        // Questionnaire usage (last 7 days): all stores, or the selected store
        $questionnaireUsage = QuestionnaireUsageReport::lastSevenDays(
            collect($filteredStoreIds)->map(fn ($id) => (int) $id)->all()
        );

        return view('mainManager.dashboard', [
            'managerId' => $managerId,
            'storeCount' => $storeCount,
            'featuredProductCount' => $featuredProductCount,
            'allProductCount' => $allProductCount,
            'totalQuantitySold' => $totalQuantity,
            'productTypeLabels' => $productTypeLabels,
            'productTypeData' => $productTypeData,
            'countryLabels' => $countryLabels,
            'countryData' => $countryData,
            'salesLabels' => array_keys($dailyQuantities),
            'salesData' => array_values($dailyQuantities),
            'amountLabels' => array_keys($dailyAmounts),
            'amountData' => array_values($dailyAmounts),
            'managerStores' => $managerStores,
            'selectedStoreId' => $selectedStoreId,
            'defaultStartDate' => $startDate->format('Y-m-d'),
            'defaultEndDate' => $endDate->format('Y-m-d'),
            'displayStartDate' => $startDate->format('d M Y'),
            'displayEndDate' => $endDate->format('d M Y'),
            'questionnaireDates' => $questionnaireUsage['dates'],
            'questionnaireGraphData' => $questionnaireUsage['graphData'],
        ]);
    }


    public function MainManagerAllStores()
    {
        $managerId = Auth::id();

        // Fetch stores for this manager with required fields only
        $stores = Store::forParent($managerId)
            ->select('id', 'store_name', 'contact_number', 'email', 'business_type', 'address1', 'address2' , 'new_contact_number', 'contact_status')
            ->get();

        return view('mainManager.allStores', compact('stores'));
    }

    public function getStoreDetails($storeId)
    {
        $managerId = Auth::id();

        $store = Store::where('id', $storeId)
            ->forParent($managerId)
            ->firstOrFail();


        // All products for the store
        $products = DB::table('store_products')
            ->join('products', 'store_products.product_id', '=', 'products.id')
            ->where('store_products.store_id', $storeId)
            ->select('products.*')
            ->get();

        // Featured products
        $featuredProducts = DB::table('store_products')
            ->join('products', 'store_products.product_id', '=', 'products.id')
            ->where('store_products.store_id', $storeId)
            ->where('store_products.is_featured', 1)
            ->select('products.*')
            ->get();

        // The price this store's customers see (its state's price, e.g. Kolkata)
        $withStorePrice = function ($row) use ($store) {
            $row->store_price = (new Product())->forceFill((array) $row)->priceForStore($store);
            return $row;
        };
        $products = $products->map($withStorePrice);
        $featuredProducts = $featuredProducts->map($withStorePrice);


        $sales = DB::table('cart_checkouts')
            ->where('store_id', $storeId)
            ->orderByDesc('created_at')
            ->get(['products', 'created_at']);


        $salesData = [];

        foreach ($sales as $sale) {
            $date = \Carbon\Carbon::parse($sale->created_at)->format('Y-m-d');
            $decodedOnce = json_decode($sale->products, true);
            $productsInSale = is_string($decodedOnce) ? json_decode($decodedOnce, true) : $decodedOnce;

            if (is_array($productsInSale)) {
                foreach ($productsInSale as $product) {
                    $salesData[] = [
                        'date' => $date,
                        'product_name' => $product['name'] ?? 'N/A',
                        'price' => $product['retail_price'] ?? 0,
                    ];
                }
            }
        }

        $storeManagers = User::where('store_id', $storeId)
            ->where('role', 'store_manager')
            ->get(['id', 'first_name', 'email', 'mobile']);




        return view('mainManager.store_details', [
            'store' => $store->load('parents'),
            'products' => $products,
            'featuredProducts' => $featuredProducts,
            'salesData' => $salesData,
            'storeManagers' => $storeManagers,
        ]);
    }

    /**
     * Questionnaire responses of all this main manager's stores, or of one
     * selected store (the same choice as on the dashboard).
     */
    public function questionnaireResponses(Request $request)
    {
        $managerStores = Store::forParent(Auth::id())->orderBy('store_name')->get();
        $selectedStore = null;

        if ($request->filled('store_id')) {
            $selectedStore = $managerStores->firstWhere('id', (int) $request->input('store_id'));

            if (!$selectedStore) {
                return redirect()->route('main-manager.questionnaire.responses')->with('error', 'Invalid store selected.');
            }
        }

        $storeIds = $selectedStore ? [$selectedStore->id] : $managerStores->pluck('id')->all();

        return view('store-manager.showResponsestable', [
            'submissions' => QuestionnaireUsageReport::submissions($storeIds),
            'showRouteName' => 'main-manager.questionnaire.responses.show',
            'backUrl' => route('main-manager.dashboard', $selectedStore ? ['store_id' => $selectedStore->id] : []),
            'scopeLabel' => $selectedStore
                ? (trim($selectedStore->store_name) ?: 'Unnamed Store')
                : 'All Stores',
        ]);
    }

    /** One questionnaire response, only if it belongs to one of this main manager's stores. */
    public function questionnaireResponse($submissionId)
    {
        $submission = QuestionnaireUsageReport::submission(
            $submissionId,
            Store::forParent(Auth::id())->pluck('id')->all()
        );
        abort_if(!$submission, 404);

        return view('store-manager.showIndividualResponses', $submission + [
            'backUrl' => route('main-manager.questionnaire.responses'),
        ]);
    }

    /**
     * Analytics for one selected store of this main manager. Only the sections
     * the admin switched on for that store are loaded and shown.
     */
    public function MainManagerAnalytics(Request $request)
    {
        $this->validateAnalyticsFilters($request);

        $managerStores = Store::forParent(Auth::id())->orderBy('store_name')->get();
        $selectedStore = null;
        $sections = [];
        $analytics = [];

        if ($request->filled('store_id')) {
            $selectedStore = $managerStores->firstWhere('id', (int) $request->input('store_id'));

            if (!$selectedStore) {
                return redirect()->route('main-manager.analytics')->with('error', 'Invalid store selected.');
            }

            $sections = StoreAnalytics::enabledSections($selectedStore);
            $analytics = StoreAnalytics::load($selectedStore, $request->input('range', 'all'), $sections);
        }

        return view('mainManager.analytics', [
            'managerStores' => $managerStores,
            'selectedStore' => $selectedStore,
            'sections' => $sections,
        ] + $analytics);
    }

    public function exportAnalytics(Request $request, $storeId)
    {
        $this->validateAnalyticsFilters($request);

        $store = Store::where('id', $storeId)
            ->forParent(Auth::id())
            ->firstOrFail();

        $sections = StoreAnalytics::enabledSections($store);
        abort_if(empty($sections), 403, 'Analytics is not enabled for this store.');

        return Excel::download(
            AnalyticsExport::fromData(
                StoreAnalytics::loadOrFail($store, $request->input('range', 'all'), $sections)
            ),
            'Store Analytics Report.xlsx'
        );
    }

    private function validateAnalyticsFilters(Request $request): void
    {
        $validator = Validator::make($request->query(), [
            'store_id' => 'nullable|integer',
            'range' => 'nullable|in:all,today,7days,30days,month,year,custom',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d',
        ]);

        abort_if($validator->fails(), 404);
    }
}
