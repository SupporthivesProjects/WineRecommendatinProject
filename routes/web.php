<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\IsFeaturedController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\QuestionnaireController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController as UserDashboardController;
use App\Http\Controllers\StoreManager\StoreDashboardController;
use App\Http\Controllers\StoreManager\StoreManagerCheeseProductController;
use App\Http\Controllers\StoreManager\ProductController as StoreManagerProductController;
use App\Http\Controllers\StoreManager\FeaturedProductController;
use App\Http\Controllers\MainManagerController;
use App\Http\Controllers\StoreAssignmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\Admin\TemplateController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\StoreProfileController;
use App\Http\Controllers\Api\UploadApiController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\StoreAnalyticsController;
use App\Http\Controllers\Admin\QuestionnaireDebuggerController;
use App\Http\Controllers\PopupEnquiryController;
use App\Models\StoreSupportRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\KioskMonitoringController;
use App\Http\Controllers\KioskRemoteLoginController;
use App\Http\Controllers\SiteAnalyticsController;
use App\Http\Controllers\Admin\WebsiteHealthController;


use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', function () {
    // Get 5 random featured products
    $featuredProducts = Product::where('admin_featured_product', true)
        ->inRandomOrder()
        ->take(5)
        ->get();

    return view('layouts.boothome', compact('featuredProducts'));
})->name('home');

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/about', function () {return view('about');})->name('about');
Route::get('/kiosk', function () {return view('kioskdetails');})->name('kiosk');

Route::get('/browse', [ProductController::class, 'browse'])->name('homeBrowseWines');
Route::get('/allcheese', [ProductController::class, 'allcheese'])->name('allcheese');


Route::get('/careers', function () {
    return view('careers');
})->name('careers');

Route::get('/services', function () {
    return view('services');
})->name('services');

//open qr code route- open for all no login required
Route::get('/products/{id}', [UserDashboardController::class, 'productDetails'])->name('user.productdetails');
Route::get('/qr-product-modal/{id}', [UserDashboardController::class, 'qrProductModal'])->name('qr.product.modal');

//keep session live
Route::get('/session-keepalive', function () {
    return response()->json(['status' => 'active']);
})->name('session.keepalive');



Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');

Route::get('/dashboard', function () {
    // Add success message in the session
    if (auth()->user()->role === 'admin' || auth()->user()->role === 'sub_admin') {
        return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
    } elseif (auth()->user()->role === 'store_manager') {
        return redirect()->route('store-manager.dashboard')->with('success', 'Login successful!');
    } elseif (auth()->user()->role === 'main_manager') {
        return redirect()->route('main-manager.dashboard')->with('success', 'Login successful!');
    }
    return redirect()->route('user.dashboard')->with('success', 'Login successful!');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public routes
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
// Homepage product pop-up "Enquire" form: open to guests (limited to 10 per minute per visitor)
Route::post('/popup-enquiry', [PopupEnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('popup.enquiry.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'dashboard'])->name('user.dashboard');

    Route::get('/user/products', [UserDashboardController::class, 'products'])->name('user.products');

    // Cheese Products Routes
    Route::get('/user/cheeses', [\App\Http\Controllers\User\CheeseProductController::class, 'index'])->name('user.cheeses');
    Route::get('/user/cheeses/{id}', [\App\Http\Controllers\User\CheeseProductController::class, 'show'])->name('user.cheese.show');
    Route::get('user/matched-products/{submissionId}', [UserDashboardController::class, 'matchedproducts'])->name('user.matchedproducts');

    Route::post('/user/cart/add', [UserDashboardController::class, 'addToCart'])->name('user.cart.add');
    Route::post('/user/cart/remove', [UserDashboardController::class, 'removeFromCart'])->name('user.cart.remove');
    Route::get('/user/cart', [UserDashboardController::class, 'getCart'])->name('user.cart.get');
    Route::post('/user/checkout', [UserDashboardController::class, 'checkout'])->name('user.checkout');

    
    Route::get('/product-modal/{id}',[UserDashboardController::class, 'productModal'])->name('user.product.modal');
    Route::get('/user/featuredproducts', [UserDashboardController::class, 'featuredproducts'])->name('user.featuredproducts');
    Route::get('/user/showQuestionnaire', [UserDashboardController::class, 'userquestionnaire'])->name('user.showQuestionnaire');
    Route::post('/submit-response', [UserDashboardController::class, 'storeResponse']);

    // GET /user/profile and GET /profile are defined further down (user.userprofile.show, user.storeprofile.show).
    Route::put('/user/profile', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth'])
        ->name('dashboard');

    // Stores management
    Route::resource('stores', StoreController::class);

    //Create SubAdmin
    Route::post('users/create-adming', [UserController::class, 'AdminCreate'])->name('users.admincreate');

    //SubAdmin Routes
    Route::get('/admin/subadmin', [SubAdminController::class, 'index'])->name('subadmin.home');
    Route::get('/admin/subadmin/{id}/features',[SubAdminController::class, 'edit'])->name('subadmin.features.edit');
    Route::post('/admin/subadmin/{id}/features',[SubAdminController::class, 'update'])->name('subadmin.features.update');



    Route::get('/users/loginhistory', [UserController::class, 'loginhistory'])->name('users.loginhistory');

    // Users management
    // The admin.users.create view does not exist, so the create page is not routed
    Route::resource('users', UserController::class)->except(['create']);
    Route::put('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    

    //API routes
    Route::get('/api-master-data', [UploadApiController::class, 'productMaster'])
    ->name('api.master.data');

    Route::get('/api-stock-data', [UploadApiController::class, 'productStock'])
        ->name('api.stock.data');
    
    Route::post('/api-master-data/pull', [UploadApiController::class, 'pullProductMaster'])
        ->name('api.master.pull');
    
    Route::post('/api-stock-data/pull', [UploadApiController::class, 'pullProductStock'])
        ->name('api.stock.pull');


    //bulk upload

    Route::get('products/bulk-upload', [AdminProductController::class, 'bulkUploadForm'])
    ->name('products.bulk-upload');

    Route::post('products/bulk-upload', [AdminProductController::class, 'bulkUploadStore'])
        ->name('products.bulk-upload.store');

    Route::get('/products/download', [AdminProductController::class, 'downloadCSV'])->name('products.download');

    Route::post('/products/upload', [AdminProductController::class, 'uploadCSV'])->name('products.upload');

    Route::get('/invoice-uploads', [AdminProductController::class, 'invoiceUploads'])->name('invoice.uploads');
    Route::get(
        '/invoice-details/{store_id}/{date}', [AdminProductController::class,'invoiceBundleDetails']);
    
    Route::post('/update-invoice-product', [AdminProductController::class,'updateInvoiceProduct']);


    //cheese bulk upload
    Route::get('products/cheese-bulk-upload', [AdminProductController::class, 'CheesebulkUploadForm'])
    ->name('products.cheese-bulk-upload');
    Route::get('/products/cheesedownload', [AdminProductController::class, 'CheesedownloadCSV'])->name('products.Cheesedownload');
    Route::post('/products/cheesebulkupload', [AdminProductController::class, 'CheeseuploadCSV'])->name('products.cheesebulkupload');

    //products QR code route
    Route::get('/products/{product}/qr', [AdminProductController::class, 'generateQr'])->name('products.qr');

    



    //bulk qr code
    Route::get('/products/bulk-qr', [AdminProductController::class, 'bulkQr'])->name('products.bulk-qr');
    Route::post('/products/bulk-qr/generate', [AdminProductController::class, 'generateBulkQrPdf'])->name('products.bulk-qr.generate');
    
    //print product info
    Route::get('/admin/products/print-info',[AdminProductController::class, 'showPrintInfoFields'])->name('products.print-info');
    Route::post('/admin/products/print-info/generate',[AdminProductController::class, 'generateProductInfoPdf'])->name('products.print-info.generate');
    Route::post('/products/print-info/csv',[AdminProductController::class, 'exportProductInfoCsv'])->name('products.print-info.csv');

    // Products management
    Route::resource('products', AdminProductController::class);

    Route::post('products/toggle-featured/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'toggleFeatured'])
        ->name('products.toggle-featured');

    // Cheese Products management
    Route::resource('cheese-products', \App\Http\Controllers\Admin\CheeseProductController::class)
        ->parameters(['cheese-products' => 'cheese_product']);

    // API route to get cheese product details
    Route::get('api/cheese-products/{id}', [\App\Http\Controllers\Admin\CheeseProductController::class, 'getProductDetails']);

    // Testimonials management
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)
        ->middleware(['auth', 'admin'])
        ->parameters(['testimonials' => 'testimonial']);

    // Admin Review Management
    Route::resource('reviews', \App\Http\Controllers\Admin\ReviewController::class)
        ->middleware(['auth', 'admin'])
        ->parameters(['reviews' => 'review']);

    // Review status update route
    Route::post('reviews/{review}/status/{status}', [\App\Http\Controllers\Admin\ReviewController::class, 'updateStatus'])
        ->middleware(['auth', 'admin'])
        ->name('admin.reviews.status');
    //Settings
    // SettingsController only implements index
    Route::resource('settings', SettingsController::class)->only(['index']);

    // Routes for assigning users to stores
    Route::get('/stores/{store}/available-managers', [StoreController::class, 'getAvailableManagers']);
    Route::post('/stores/{store}/assign-user', [StoreController::class, 'assignUser']);

    //is_featured_products
    Route::get('/is-featured-products', [IsFeaturedController::class, 'index'])->name('isFeatured.index');
    Route::get('/is-featured-products/{store_id}', [IsFeaturedController::class, 'show'])->name('isFeatured.show');

    //Questionnaire-Response page 
    // Page showing all submissions
    Route::get('/questionnaire/responses', [QuestionnaireController::class, 'showRespnses'])->name('questionnaire.responses');

    // View individual submission details
    Route::get('/questionnaire/responses/{submission_id}', [QuestionnaireController::class, 'showIndividualResponses'])->name('questionnaire.responses.show');

    //Main Manager route
    Route::get('/main-manager', [MainManagerController::class, 'index'])->name('main_manager');
    Route::post('/main-manager/create', [MainManagerController::class, 'store'])->name('main_manager.store');

    //assign stores to manager
    Route::get('/assign-stores/{manager}', [StoreAssignmentController::class, 'edit'])->name('assign.stores');
    Route::post('/assign-stores/{manager}', [StoreAssignmentController::class, 'update'])->name('assign.stores.update');

    // Store parents of one store
    Route::post('/stores/{store}/parents', [StoreAssignmentController::class, 'addParent'])->name('stores.parents.add');
    Route::delete('/stores/{store}/parents/{user}', [StoreAssignmentController::class, 'removeParent'])->name('stores.parents.remove');

    // Add cheese 
    Route::post('/stores/{store}/cheese/add',[StoreController::class, 'addCheese'])->name('stores.cheese.add');
    //edit cheese status
    Route::post('/stores/{store}/cheese/{cheese}/toggle',[StoreController::class, 'toggleCheese'])->name('stores.cheese.toggle');    

    // Add store wine
    Route::post('/stores/{store}/product/add',[StoreController::class, 'addProducts'])->name('stores.product.add');
    Route::post('/stores/{store}/product/{product}/toggle',[StoreController::class, 'toggleProduct'])->name('stores.product.toggle');


    //toggle features for a store
    Route::post('/stores/{store}/features/{feature}/toggle',[StoreController::class, 'toggleFeature'])->name('stores.feature.toggle');
    Route::post('/stores/{store}/parent-feature/{feature}/toggle',[StoreController::class, 'toggleParentFeature'])->name('stores.parentFeature.toggle');


    //template route
    Route::resource('templates', TemplateController::class);
    Route::post('/templates/{template}/product/add',[TemplateController::class, 'addProducts'])->name('templates.product.add');
    Route::delete('/templates/{template}/product/{product}',[TemplateController::class, 'removeProduct'])->name('templates.product.remove');
    Route::post('/templates/{template}/cheese/add',[TemplateController::class, 'addCheeseProducts'])->name('templates.cheese.add');
    Route::delete('/templates/{template}/cheese/{cheese}',[TemplateController::class, 'removeCheeseProduct'])->name('templates.cheese.remove');

    //Features
    Route::resource('features', FeatureController::class);

    //Analytics data
    Route::get('/analytics/store/{storeManagerId}/top-wines',[StoreAnalyticsController::class, 'topSellingWines']);

    //dowload analyitcs reports 
    Route::get('/stores/{store}/analytics/export',[StoreController::class, 'exportAnalytics'])->name('stores.analytics.export');


    //API key routes
    Route::post('/admin/stores/{store}/generate-api-key',[StoreController::class, 'generateApiKey'])->name('stores.generateApiKey');
    Route::post('/stores/{store}/generate-sandbox-api-key', [StoreController::class, 'generateSandboxApiKey'])->name('stores.generateSandboxApiKey');
    


    //Donwload documentation route
    Route::get('/admin/api/documentation',[UploadApiController::class, 'downloadApiDocumentation'])->name('api.documentation');


    //Questionnaire Debugging
    Route::get('/questionnaire-debugger',[QuestionnaireDebuggerController::class, 'index'])->name('questionnaire.debugger');
    Route::post('/admin/questionnaire/execute-query',[QuestionnaireDebuggerController::class,'executeQuery'])->name('questionnaire.executeQuery');
    Route::post('/admin/questionnaire/clear-log',[QuestionnaireDebuggerController::class, 'clearLog'])->name('questionnaire.clearLog');

    //popup enquiry
    Route::get('/popup/enquiry', [AdminProductController::class, 'popupEnquiry'])->name('popup.enquiry');
    Route::patch('popup-enquiries/{enquiry}/status',[PopupEnquiryController::class, 'updateStatus'])->name('popup-enquiries.update-status');
    Route::post('/popup-enquiry',[PopupEnquiryController::class, 'store'])->name('popup-enquiry.store');

    // Support Tickets - Admin Listing
    Route::get('/support-tickets', function () {
        $tickets = StoreSupportRequest::latest()->get();

        return view('admin.support-tickets', compact('tickets'));
    })->name('support-tickets.index');

    // Update Support Ticket Status
    Route::patch('/support-tickets/{id}/status', function (Request $request, $id) {
        $request->validate([
            'status' => [
                'required',
                Rule::in(['submitted', 'inprogress', 'closed']),
            ],
        ]);

        $ticket = StoreSupportRequest::findOrFail($id);
        $ticket->status = $request->status;
        $ticket->save();

        return response()->json([
            'success' => true,
            'status' => $ticket->status,
        ]);
    })->name('support-tickets.status');

    Route::get('/admin-kiosks', [KioskMonitoringController::class, 'admindashboarddetails'])->name('kiosks-details');
    Route::patch('/admin-kiosks/{kiosk}/label', [KioskMonitoringController::class, 'updateLabel'])->name('kiosks.label');
    Route::delete('/admin-kiosks/{kiosk}', [KioskMonitoringController::class, 'destroy'])->name('kiosks.destroy');
    // Remote login: the controller also requires the main administrator (role "admin")
    Route::get('/admin-kiosks/{kiosk}/remote-login', [KioskRemoteLoginController::class, 'show'])->name('kiosks.remote-login.show');
    Route::post('/admin-kiosks/{kiosk}/remote-login', [KioskRemoteLoginController::class, 'store'])->name('kiosks.remote-login.store');
    Route::get('/admin-kiosk-remote-logins/{remoteLogin}', [KioskRemoteLoginController::class, 'status'])->name('kiosks.remote-login.status');
    // Website Health analytics (the controller also requires the main administrator)
    Route::get('/website-health', [WebsiteHealthController::class, 'index'])->name('website-health');

});

// Admin Questionnaire Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('questionnaires', [App\Http\Controllers\Admin\QuestionnaireController::class, 'index'])->name('questionnaires.index');
    Route::get('questionnaires/create', [App\Http\Controllers\Admin\QuestionnaireController::class, 'create'])->name('questionnaires.create');
    Route::post('questionnaires', [App\Http\Controllers\Admin\QuestionnaireController::class, 'store'])->name('questionnaires.store');
    Route::get('questionnaires/{questionnaire}', [App\Http\Controllers\Admin\QuestionnaireController::class, 'show'])->name('questionnaires.show');
    Route::get('questionnaires/{questionnaire}/edit', [App\Http\Controllers\Admin\QuestionnaireController::class, 'edit'])->name('questionnaires.edit');
    Route::put('questionnaires/{questionnaire}', [App\Http\Controllers\Admin\QuestionnaireController::class, 'update'])->name('questionnaires.update');
    Route::delete('questionnaires/{questionnaire}', [App\Http\Controllers\Admin\QuestionnaireController::class, 'destroy'])->name('questionnaires.destroy');
    Route::put('questionnaires/{questionnaire}/toggle-status', [App\Http\Controllers\Admin\QuestionnaireController::class, 'toggleStatus'])->name('questionnaires.toggle-status');
    Route::get('questionnaire-Images', [App\Http\Controllers\Admin\DashboardController::class, 'questionnaireimages'])->name('questionnaires.images');
    Route::post('questionnaire-StoreImages', [App\Http\Controllers\Admin\DashboardController::class, 'storeImages'])->name('questionnaires.storeImages');
    Route::delete('questionnaire-DeleteImage/{id}', [App\Http\Controllers\Admin\DashboardController::class, 'deleteImage'])->name('questionnaires.deleteImage');
    Route::post('questionnaire-ToggleImage/{id}', [App\Http\Controllers\Admin\DashboardController::class, 'toggleImage'])->name('questionnaires.toggleImage');
    

});

// User Questionnaire Routes
Route::middleware(['auth'])->group(function () {
    Route::get('questionnaires/{questionnaire}', [App\Http\Controllers\QuestionnaireController::class, 'show'])->name('questionnaires.show');
    Route::post('questionnaires/{questionnaire}/submit', [App\Http\Controllers\QuestionnaireController::class, 'submit'])->name('questionnaires.submit');
    Route::get('questionnaires/expertise', [App\Http\Controllers\QuestionnaireController::class, 'expertise'])->name('questionnaires.expertise');
    Route::post('questionnaires/expertise', [App\Http\Controllers\QuestionnaireController::class, 'submitExpertise'])->name('questionnaires.submit-expertise');
    Route::get('/get-questions/{id}', [App\Http\Controllers\QuestionnaireController::class, 'getQuestions']);


});

    // Kiosk Monitoring Route
    Route::post('/kiosk/heartbeat', [
        KioskMonitoringController::class,
        'heartbeat',
    ])->middleware('throttle:kiosk-heartbeat')->name('kiosk.heartbeat');

    // Fresh CSRF token for the heartbeat after a session expired (e.g. a kiosk woke from sleep)
    Route::get('/kiosk/token', [
        KioskMonitoringController::class,
        'token',
    ])->middleware('throttle:kiosk-heartbeat')->name('kiosk.token');

    // A logged-out kiosk exchanges a one-time remote-login token (from its heartbeat) for a login
    Route::post('/kiosk/remote-login', [
        KioskRemoteLoginController::class,
        'complete',
    ])->middleware('throttle:kiosk-heartbeat')->name('kiosk.remote-login');

    // Link / button clicks on logged-in kiosk pages, for the admin Website Health page
    Route::post('/analytics/click', [SiteAnalyticsController::class, 'click'])
        ->middleware(['auth', 'throttle:120,1'])
        ->name('analytics.click');


// Store Manager routes
Route::prefix('store-manager')->name('store-manager.')->middleware(['auth', 'store.manager'])->group(function () {
    Route::get('/dashboard', [StoreDashboardController::class, 'index'])->name('dashboard');
    Route::get('/checkouts', [StoreDashboardController::class, 'checkouts'])->name('checkouts');
    Route::get('/uploads', [StoreDashboardController::class, 'uploads'])->name('uploads');
    Route::get('/download-sample',[StoreDashboardController::class,'StoreManagerdownloadSample'])->name('uploads.download');
    Route::post('/upload-csv',[StoreDashboardController::class,'StoreManageruploadCSV'])->name('uploads.upload');
    Route::post('/manual-entry',[StoreDashboardController::class,'StoreManagerManualEntry'])->name('uploads.store');
    Route::post('/uploads/update/{id}', [StoreDashboardController::class, 'update']);



    Route::get('/products', [StoreManagerProductController::class, 'index'])->name('products');
    Route::get('/products/{id}', [StoreManagerProductController::class, 'singleproduct'])->name('singleproduct');
    Route::get('/test', [StoreDashboardController::class, 'test'])->name('test');
    Route::post('/products/update-status', [StoreManagerProductController::class, 'updateStatus']);
    Route::post('/products/update-featured', [StoreManagerProductController::class, 'updateFeatured']);

    // Cheese Products Routes
    Route::get('/store-cheese-products', [\App\Http\Controllers\StoreManager\StoreManagerCheeseProductController::class, 'index'])->name('cheese-products.index');
    Route::post('/store-cheese-products/update-status', [\App\Http\Controllers\StoreManager\StoreManagerCheeseProductController::class, 'updateStatus'])->name('cheese-products.update-status');
    Route::post('/store-cheese-products/update-featured', [\App\Http\Controllers\StoreManager\StoreManagerCheeseProductController::class, 'updateFeatured'])->name('cheese-products.update-featured');

    //view all responses
    Route::get('/questionnaire/responses', [StoreDashboardController::class, 'showRespnses'])->name('questionnaire.responses');

    // View individual submission details
    Route::get('/questionnaire/responses/{submission_id}', [StoreDashboardController::class, 'showIndividualResponses'])->name('questionnaire.responses.show');

    // Support form route    
    Route::get('/support', function () {$user = auth()->user();$storeName = $user->store?->store_name;
        return view('store-manager.support', compact('storeName'));
    })->name('support');

    //submit form    
    Route::post('/support', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $user = auth()->user();
        $store = $user->store;

        if (!$store) {
            return back()->with('error', 'Your account is not linked to a store.');
        }

        \App\Models\StoreSupportRequest::create([
            'store_id' => $user->store_id,
            'store_name' => $store->store_name,
            'message' => $request->message,
            'status' => 'submitted',
        ]);

        return redirect()
            ->route('store-manager.tickets.index')
            ->with('success', 'Your support ticket has been submitted successfully.');
    })->name('support.submit');


    //get all tickets
    Route::get('/tickets', function () {
        $user = auth()->user();
    
        $tickets = \App\Models\StoreSupportRequest::where(
            'store_name',
            $user->store?->store_name
        )->latest()->get();
    
        return view('store-manager.tickets', compact('tickets'));
    })->name('tickets.index');

    //show individual ticket
    Route::get('/tickets/{id}', function ($id) {
        $ticket = \App\Models\StoreSupportRequest::findOrFail($id);
    
        return view('store-manager.ticket-details', compact('ticket'));
    })->name('tickets.show');


});

// Add these routes for user product viewing
Route::middleware(['auth'])->group(function () {
    // Product routes for regular users
    Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

    // Store routes for regular users
    Route::get('/stores', [App\Http\Controllers\StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/{store}', [App\Http\Controllers\StoreController::class, 'show'])->name('stores.show');
});

//main manager routes
Route::middleware(['auth', 'main.manager'])->group(function () {
    Route::get('/main-manager/dashboard', [MainManagerController::class, 'dashboard'])->name('main-manager.dashboard');
    Route::get('/main-manager/stores', [MainManagerController::class, 'MainManagerAllStores'])->name('main-manager.allStores');
    Route::get('/main-manager/analytics', [MainManagerController::class, 'MainManagerAnalytics'])->name('main-manager.analytics');
    Route::get('/main-manager/analytics/{storeId}/export', [MainManagerController::class, 'exportAnalytics'])->whereNumber('storeId')->name('main-manager.analytics.export');
    Route::get('/manager/store-details/{storeId}', [MainManagerController::class, 'getStoreDetails'])->name('manager.store.details');
    Route::get('/main-manager/questionnaire/responses', [MainManagerController::class, 'questionnaireResponses'])->name('main-manager.questionnaire.responses');
    Route::get('/main-manager/questionnaire/responses/{submission_id}', [MainManagerController::class, 'questionnaireResponse'])->name('main-manager.questionnaire.responses.show');
});

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('user.cart');
Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('user.cart.updateQuantity');

// User Review Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/reviews', [\App\Http\Controllers\User\ReviewController::class, 'store'])->name('user.reviews.store');
    Route::delete('/reviews/{review}', [\App\Http\Controllers\User\ReviewController::class, 'destroy'])->name('user.reviews.destroy');
});

Route::middleware('auth')->group(function () {
    // Show user profile
    Route::get('/user/profile', [UserProfileController::class, 'show'])->name('user.userprofile.show');

    // Show Store profile
    Route::get('/profile', [StoreProfileController::class, 'show'])->name('user.storeprofile.show');
});

// Update Contact Number (Form Submission)
Route::post('/store/update-contact', [StoreProfileController::class, 'updateContactNumber'])
    ->name('store.update.contact')
    ->middleware('auth');

// Main Manager - Approve Contact Number
Route::post('/manager/store/approve-contact/{storeId}', [MainManagerController::class, 'approveContactNumber'])
    ->name('manager.approve.contact')
    ->middleware(['auth', 'main.manager']);

//get notification on header
Route::middleware(['auth'])->group(function () {
    Route::get('/manager/all-stores', [MainManagerController::class, 'MainManagerAllStores'])
        ->name('main-manager.all-stores');
});

// Update Password
Route::post('/profile/update-password', [UserProfileController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('profile.update.password');

Route::put('admin/reviews/{review}/update-status', [\App\Http\Controllers\Admin\ReviewController::class, 'updateStatus'])
    ->middleware(['auth', 'admin'])
    ->name('admin.reviews.update-status');

require __DIR__ . '/auth.php';
