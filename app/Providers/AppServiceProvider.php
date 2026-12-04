<?php

namespace App\Providers;

use App\Services\ProductImageService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\PopupEnquiry;
use App\Models\Store;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind ProductImageService to the service container
        $this->app->bind(ProductImageService::class, function ($app) {
            return new ProductImageService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // View composer for header notifications. Only the header uses these values,
        // so it is not attached to '*' (which re-ran the queries for every partial).
        View::composer('partials.header', function ($view) {

            $pendingRequests = 0;
            $hasPendingEnquiries = false;
            $hasInProgressEnquiries = false;
            $hasPendingSupportTickets = false;

            if (Auth::check() && Auth::user()->role !== 'user') {

                // Existing contact request notification
                $managerId = Auth::id();

                if (Auth::user()->role === 'main_manager') {
                    $pendingRequests = Store::forParent($managerId)
                        ->where('contact_status', 'pending')
                        ->whereNotNull('new_contact_number')
                        ->count();
                }

                // Popup enquiry notification - ADMIN ONLY
                if (Auth::user()->role === 'admin') {

                    $hasPendingEnquiries = PopupEnquiry::where('status', 'pending')
                        ->exists();

                    $hasInProgressEnquiries = PopupEnquiry::where('status', 'in_progress')
                        ->exists();

                    // Support ticket notification - ADMIN ONLY
                    $hasPendingSupportTickets = \App\Models\StoreSupportRequest::where(
                        'status',
                        'submitted'
                    )->exists();
                }
            }

            $view->with([
                'pendingRequests' => $pendingRequests,
                'hasPendingEnquiries' => $hasPendingEnquiries,
                'hasInProgressEnquiries' => $hasInProgressEnquiries,
                'hasPendingSupportTickets'=>$hasPendingSupportTickets,

            ]);
        });
    }
}
