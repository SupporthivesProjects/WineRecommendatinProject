<?php

namespace App\Http\Controllers\StoreManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Store;
use App\Models\QuestionnaireTemplate;
use App\Models\QuestionnaireLog;
use App\Models\StoreManagerUpload;
use App\Models\CheckoutItem;

use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CartCheckout;



class StoreDashboardController extends Controller
{
    public function index()
    {


        // Step 1: Get current user and their store ID
        $user = auth()->user(); // Assuming Auth is set up
        $storeId = $user->store_id;

        // Step 2: Get product IDs for this store from store_products
        $storeProductIds = DB::table('store_products')
            ->where('store_id', $storeId)
            ->where('status', 'active')
            ->pluck('product_id')
            ->toArray();

        
        // Featured wine products for this store
        $featuredProducts = Product::join(
            'store_products',
            'products.id',
            '=',
            'store_products.product_id'
        )
        ->where('store_products.store_id', $storeId)
        ->where('store_products.is_featured', 1)
        ->select('products.*')
        ->get();

        $featuredCount = $featuredProducts->count();

        // Available cheese inventory records for this store
        $cheeseProducts = DB::table('store_inventory')
        ->join(
            'cheese_products',
            'store_inventory.cheese_product_id',
            '=',
            'cheese_products.id'
        )
        ->where('store_inventory.store_id', $storeId)
        ->where('store_inventory.is_available', 1)
        ->select(
            'store_inventory.id as inventory_id',
            'store_inventory.quantity',
            'store_inventory.is_available',
            'cheese_products.id as cheese_product_id',
            'cheese_products.name',
            'cheese_products.type',
            'cheese_products.price'
        )
        ->get();

    $cheeseProductsCount = $cheeseProducts->count(); 
        

        // Step 3: Get all product details for this store
        $products = Product::whereIn('id', $storeProductIds)->get();

        // Step 4: Wine type pie chart
        $productTypes = Product::whereIn('id', $storeProductIds)
            ->select('type')
            ->selectRaw('count(*) as count')
            ->groupBy('type')
            ->get()
            ->pluck('count', 'type')
            ->toArray();

        $productTypeLabels = array_keys($productTypes);
        $productTypeData = array_values($productTypes);

        if (empty($productTypeLabels)) {
            $productTypeLabels = ['Red Wine', 'White Wine', 'Rosé', 'Sparkling'];
            $productTypeData = [0, 0, 0, 0];
        }

        // Step 5: Grape variety pie chart
        $productsByGrape = Product::whereIn('id', $storeProductIds)
            ->select('grape_variety')
            ->selectRaw('count(*) as count')
            ->whereNotNull('grape_variety')
            ->groupBy('grape_variety')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $grapeLabels = [];
        $grapeData = [];

        if ($productsByGrape->count() > 0) {
            foreach ($productsByGrape as $grape) {
                $grapeLabels[] = ucfirst($grape->grape_variety ?: 'Unspecified');
                $grapeData[] = $grape->count;
            }
        } else {
            $grapeLabels = ['Cabernet Sauvignon', 'Chardonnay', 'Merlot', 'Pinot Noir', 'Sauvignon Blanc'];
            $grapeData = [0, 0, 0, 0, 0];
        }

        // Step 6: Country pie chart
        $productsByCountry = Product::whereIn('id', $storeProductIds)
            ->select('country')
            ->selectRaw('count(*) as count')
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $countryLabels = [];
        $countryData = [];

        if ($productsByCountry->count() > 0) {
            foreach ($productsByCountry as $country) {
                $countryLabels[] = $country->country ?: 'Unspecified';
                $countryData[] = $country->count;
            }
        } else {
            $countryLabels = ['France', 'Italy', 'Spain', 'USA', 'Australia'];
            $countryData = [0, 0, 0, 0, 0];
        }

        // Step 7: Price range pie chart
        $priceRanges = [
            'Under $20' => [0, 20],
            '$20-$50' => [20, 50],
            '$50-$100' => [50, 100],
            '$100-$200' => [100, 200],
            'Over $200' => [200, 999999]
        ];

        $priceLabels = array_keys($priceRanges);
        $priceData = [];

        // Counted on the store's own prices (its state's price, e.g. Kolkata)
        $priceSql = Product::priceSqlForStore($user->store);

        foreach ($priceRanges as $range => $limits) {
            $count = Product::whereIn('id', $storeProductIds)
                ->whereRaw("{$priceSql} >= ?", [$limits[0]])
                ->whereRaw("{$priceSql} < ?", [$limits[1]])
                ->count();
            $priceData[] = $count;
        }


        // QUESTIONNAIRE CHART DATA (filtered by users of current store)
        // QUESTIONNAIRE CHART DATA (4 lines)
        $dates = [];
        $dateRange = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $dates[] = $date->format('d M');

            $dateRange[] = $date->format('Y-m-d');
        }

        $templates = QuestionnaireTemplate::orderBy('level')->get();

        $rawData = DB::table('question_responses')
            ->join('users', 'question_responses.user_id', '=', 'users.id')
            ->select(
                DB::raw('DATE(question_responses.created_at) as date'),
                'question_responses.template_id',
                DB::raw('COUNT(DISTINCT question_responses.submission_id) as count')
            )
            ->where('question_responses.created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->where('users.store_id', $storeId)
            ->groupBy(
                'question_responses.template_id',
                DB::raw('DATE(question_responses.created_at)')
            )
            ->get();

        $graphData = [];

        foreach ($templates as $template) {

            $series = [];

            foreach ($dateRange as $date) {

                $match = $rawData->first(function ($item) use ($template, $date) {

                    return $item->template_id == $template->id
                        && $item->date == $date;

                });

                $series[] = $match ? $match->count : 0;
            }

            $graphData[] = [
                'name' => $template->name,
                'data' => $series
            ];
        }


        return view('store-manager.storedashboard', compact(
            'productTypeLabels', 'productTypeData',
            'grapeLabels', 'grapeData',
            'countryLabels', 'countryData',
            'priceLabels', 'priceData',
            'products',
            'featuredCount',
            'featuredProducts',
            'graphData',
            'dates',
            'cheeseProductsCount',
            'cheeseProducts'
        ));
    }

    public function test()
    {
        return view('test.dashboard');
    }


    public function checkouts()
    {
        $storeId = Auth::user()->store_id;

        $orders = CartCheckout::where('store_id', $storeId)
            ->latest()
            ->get();

        // Load every product referenced by these orders in one query
        $productIds = $orders->flatMap(fn ($order) => array_column(json_decode($order->products, true) ?? [], 'id'))
            ->filter()
            ->unique();
        $productsById = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');

        $orders = $orders
            ->map(function ($order) use ($productsById) {

                $products = json_decode($order->products, true) ?? [];

                foreach ($products as &$p) {
                    // Fetch product from the preloaded set
                    $product = $productsById->get($p['id'] ?? null);

                    // Attach image
                    $p['image'] = $product && $product->image1
                        ? asset('storage/' . $product->image1)
                        : asset('images/default.jpg');

                    // Attach country
                    $p['country'] = $product->country ?? null;
                }

                unset($p);

                $order->products = $products;

                return $order;
            });

        return view('store-manager.checkouts', compact('orders'));
    }

    public function uploads()
    {
        $user = Auth::user(); // logged-in user
        // return view('store-manager.uploads', compact('user'));
        
        $canBulkUpload = $this->canUploadSales($user);

        $records = StoreManagerUpload::where('store_manager_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

        return view('store-manager.uploads', compact('user', 'records', 'canBulkUpload'));

    }
    
    //downloadSample
    public function StoreManagerdownloadSample()
    {
        $filename = "store_manager_sample.csv";

        $headers = [
            "invoice_no",
            "customer_name",
            "customer_mobile",

            "product_name",
            "product_id",

            "product_category",
            "product_sub_category",

            "product_price",

            "size",
            "packsize",

            "qty",
            "stock",

            "location",

            "product_created_time",
            "product_modified_time",

            "date"
        ];

        $sampleData = [
            "SampleInvoice",
            "John Doe",
            "9900000000",

            "Red Label",
            "PRD001",

            "Wine",
            "Red Wine",

            "50.00",

            "500",
            "Bottle",

            "5",
            "100",

            "Sample Store",

            "15/06/2026, 04:27 PM",
            "15/06/2026, 04:27 PM",

            "2026-07-11"
        ];

        $callback = function () use ($headers, $sampleData) {

            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, $headers);

            // Sample row
            fputcsv($file, $sampleData);

            fclose($file);
        };

        return response()->streamDownload($callback, $filename);
    }
    
    // Uploads and manual entries follow the store's "Bulk upload" switch
    private function canUploadSales(User $user): bool
    {
        return (bool) $user->store
            ?->features()
            ->where('key', 'bulk_upload_invoices')
            ->wherePivot('enabled', 1)
            ->exists();
    }

    private function uploadsDisabled()
    {
        return redirect()->route('store-manager.uploads')
            ->with('error', 'Uploads are switched off for this store.');
    }

    // Upload CSV: every row is checked first, then all rows are saved or none
    public function StoreManageruploadCSV(Request $request)
    {
        $user = Auth::user();

        if (!$this->canUploadSales($user)) {
            return $this->uploadsDisabled();
        }

        $request->validate(['csv_file' => 'required|file|mimes:csv,txt']);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        fgetcsv($handle); // Header row

        $uploads = [];
        $errors = [];
        $line = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;

            if (empty($row[3])) {
                continue;
            }

            $row = array_map(fn ($value) => trim((string) $value), $row) + array_fill(0, 16, '');
            $price = str_replace(',', '', $row[7]);
            $date = $row[15] === '' ? Carbon::today()->format('Y-m-d') : StoreManagerUpload::parseSaleDate($row[15]);
            $times = [];

            if ($price !== '' && !is_numeric($price)) {
                $errors[] = "Row {$line}: the price \"{$row[7]}\" is not a number.";
            }

            foreach ([10 => 'qty', 11 => 'stock'] as $column => $label) {
                if ($row[$column] !== '' && !is_numeric($row[$column])) {
                    $errors[] = "Row {$line}: the {$label} \"{$row[$column]}\" is not a number.";
                }
            }

            if (!$date) {
                $errors[] = "Row {$line}: the date \"{$row[15]}\" is not valid. Use 2026-07-11 or 11/07/2026.";
            }

            // Format: 15/06/2026, 04:27 PM
            foreach ([13, 14] as $column) {
                try {
                    $times[$column] = $row[$column] === '' ? null : Carbon::createFromFormat('d/m/Y, h:i A', $row[$column]);
                } catch (\Exception $e) {
                    $errors[] = "Row {$line}: \"{$row[$column]}\" is not valid. Use 15/06/2026, 04:27 PM.";
                }
            }

            if ($errors) {
                continue;
            }

            $uploads[] = [

                'store_manager_name' => $user->first_name . ' ' . $user->last_name,
                'store_manager_id'   => $user->id,

                'invoice_no'         => $row[0],
                'customer_name'      => $row[1],
                'customer_mobile'    => $row[2],

                'product_name'       => $row[3],
                'product_id'         => $row[4],

                'product_category'   => $row[5],
                'product_sub_category' => $row[6],

                'product_price'      => $price === '' ? 0 : $price,

                'size'               => $row[8],
                'packsize'           => $row[9],

                'qty'                => $row[10] ?: null,
                'stock'              => $row[11] ?: null,

                'location'           => $row[12],

                'product_created_time'  => $times[13],
                'product_modified_time' => $times[14],

                'date' => $date,

                'type' => 'CSV',
            ];
        }

        fclose($handle);

        if ($errors) {
            return redirect()->route('store-manager.uploads')
                ->with('error', 'Nothing was uploaded. ' . implode(' ', array_slice($errors, 0, 5)));
        }

        DB::transaction(function () use ($uploads) {
            foreach ($uploads as $upload) {
                StoreManagerUpload::create($upload)->syncToCheckoutItem();
            }
        });

        return redirect()
            ->route('store-manager.uploads')
            ->with('success', 'CSV Uploaded Successfully');
    }



    // Manual Entry
    public function StoreManagerManualEntry(Request $request)
    {


        $user = Auth::user();

        if (!$this->canUploadSales($user)) {
            return $this->uploadsDisabled();
        }

        $request->validate([
            'invoice_no' => ['required', 'string', 'max:255'],
            'product_name' => ['required', 'string', 'max:255'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'qty' => ['nullable', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'date' => ['nullable', 'date'],
        ]);

        $upload = StoreManagerUpload::create([

            'store_manager_name' => $user->first_name . ' ' . $user->last_name,
            'store_manager_id'   => $user->id,
        
            'invoice_no'         => $request->invoice_no,
            'customer_name'      => $request->customer_name ?? '',
            'customer_mobile'    => $request->customer_mobile ?? '',
        
            'product_name'       => $request->product_name,
            'product_id'         => $request->product_id,
        
            'product_category'   => $request->product_category,
            'product_sub_category' => $request->product_sub_category,
        
            'product_price'      => $request->product_price,
        
            'size'               => $request->size,
            'packsize'           => $request->packsize,
        
            'qty'       => $request->qty,
            'stock'              => $request->stock,
        
            'location'           => $request->location,
        
            'product_created_time' => $request->product_created_time,
            'product_modified_time' => $request->product_modified_time,
        
            'type' => 'manual',
        
            'date' => $request->date ? Carbon::parse($request->date) : Carbon::today()
        ]);

        $upload->syncToCheckoutItem();
    
        // return back()->with('success','Record Added Successfully');
        return redirect()->route('store-manager.uploads')
        ->with('success','Record Added Successfully');

    }
    public function update(Request $request, $id)
    {
        // A store manager may only edit their own uploads
        $record = StoreManagerUpload::where('store_manager_id', Auth::id())->findOrFail($id);

        // Types match the edit form; every field stays optional as before
        $request->validate([
            'invoice_no' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_mobile' => ['nullable', 'string', 'max:20'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'product_id' => ['nullable', 'string', 'max:255'],
            'product_category' => ['nullable', 'string', 'max:255'],
            'product_sub_category' => ['nullable', 'string', 'max:255'],
            'product_price' => ['nullable', 'numeric', 'min:0'],
            'size' => ['nullable', 'string', 'max:255'],
            'packsize' => ['nullable', 'string', 'max:255'],
            'qty' => ['nullable', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'product_created_time' => ['nullable', 'date'],
            'product_modified_time' => ['nullable', 'date'],
            'date' => ['nullable', 'date'],
        ]);

        // 48 hour restriction (IMPORTANT - backend safety)
        if ($record->created_at < now()->subHours(48)) {
            return response()->json([
                'success' => false,
                'message' => 'Edit window expired'
            ], 403);
        }

        $record->update([

            'invoice_no' => $request->invoice_no ?? '',
        
            'customer_name' => $request->customer_name ?? '',
            'customer_mobile' => $request->customer_mobile ?? '',
        
            'product_name' => $request->product_name ?? $record->product_name,
            'product_id' => $request->product_id,
        
            'product_category' => $request->product_category,
            'product_sub_category' => $request->product_sub_category,
        
            'product_price' => $request->product_price ?? $record->product_price,
        
            'size' => $request->size,
            'packsize' => $request->packsize,
        
            'qty' => $request->qty,
            'stock' => $request->stock,
        
            'location' => $request->location,
        
            'product_created_time' => $request->product_created_time,
            'product_modified_time' => $request->product_modified_time,
        ]);

        if ($request->date) {
            $record->update(['date' => Carbon::parse($request->date)]);
        }

        // The sale keeps its date unless a new one was chosen
        CheckoutItem::where('store_manager_upload_id', $record->id)->update([
            'product_name' => $record->product_name,
            'price' => $record->product_price,
            'quantity' => $record->qty ?: 1,
        ] + ($request->date ? ['created_at' => Carbon::parse($request->date)] : []));

        return response()->json(['success' => true]);
    }


    public function showRespnses()
    {

        $storeId = auth()->user()->store_id;

        $submissions = DB::table('question_responses')
            ->join('questionnaire_usage', 'question_responses.customerID', '=', 'questionnaire_usage.id')
            ->join('users', 'question_responses.user_id', '=', 'users.id')
            ->join('stores', 'users.store_id', '=', 'stores.id')
        
            ->where('users.store_id', $storeId)
        
            ->select(
                'question_responses.submission_id',
                'question_responses.customerID',
                DB::raw('MIN(question_responses.created_at) as created_at'),
        
                'questionnaire_usage.cust_name',
                'questionnaire_usage.cust_email',
                'questionnaire_usage.cust_phone',
        
                'stores.store_name',
                'stores.contact_number',
                'stores.address1'
            )
        
            ->groupBy(
                'question_responses.submission_id',
                'question_responses.customerID',
        
                'questionnaire_usage.cust_name',
                'questionnaire_usage.cust_email',
                'questionnaire_usage.cust_phone',
        
                'stores.store_name',
                'stores.contact_number',
                'stores.address1'
            )
        
            ->orderByDesc('created_at')
            ->get();

        return view('store-manager.showResponsestable', compact('submissions'));
    }
   
    //show individual responses
    public function showIndividualResponses($submission_id)
    {
        // Fetch customer info from `questionnaire_usage`
        $customer = DB::table('questionnaire_usage')
            ->where('submission_id', $submission_id)
            ->first();

        abort_if(! $customer, 404);

        // Fetch all responses for this submission
        $responses = DB::table('question_responses')
            ->where('submission_id', $submission_id)
            ->get();

        // Get template ID from one of the responses
        $templateId = optional($responses->first())->template_id;

        // Get all questions for that template
        $questions = DB::table('questions')
            ->where('template_id', $templateId)
            ->orderBy('question_order')
            ->pluck('question');  

        // Get template name (assuming you have a `templates` table)
        $templateName = DB::table('questionnaire_templates')
            ->where('id', $templateId)
            ->value('name');

        // Get user_id from one of the responses
        $userId = optional($responses->first())->user_id;

        // Fetch store_id from users table
        $storeId = DB::table('users')
            ->where('id', $userId)
            ->value('store_id');

        // Store managers may only view responses from their own store
        abort_unless($storeId && (int) $storeId === (int) auth()->user()->store_id, 404);

        // Fetch store details
        $store = DB::table('stores')
            ->where('id', $storeId)
            ->first();

        return view('store-manager.showIndividualResponses', compact(
            'customer',
            'responses',
            'questions',
            'templateName',
            'store'
        ));
    }

}
