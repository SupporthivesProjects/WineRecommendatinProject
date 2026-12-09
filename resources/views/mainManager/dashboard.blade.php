@extends('layouts.bootdashboard')
@section('admindashboardcontent')
<!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Start::page-header -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <div>
                    <h2 class="main-content-title fs-24 mb-1">
                        Welcome To Dashboard
                    </h2>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0)">Home</a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Dashboard
                        </li>
                    </ol>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="bg-light border rounded px-3 py-2 text-end">
                        <small class="text-muted d-block">
                            Last Login
                        </small>
                        <span class="fw-semibold text-dark">
                            <i class="fe fe-clock text-primary me-1"></i>
                            {{ auth()->user()->previous_login_at 
                            ? auth()->user()->previous_login_at->format('d M Y, h:i A')
                            : 'First Login' }}
                           
                        </span>
                    </div>

                    <div class="justify-content-center">
                        <form method="GET" action="{{ route('main-manager.dashboard') }}" class="d-flex align-items-center">
                            <label for="store_id" class="me-2 fw-semibold">
                                Select Store:
                            </label>
                            <select name="store_id" id="store_id" class="form-select form-select-sm w-auto text-dark bg-white border" onchange="this.form.submit()">
                                <option value="">All Stores</option>
                                @foreach($managerStores as $store)
                                    <option value="{{ $store->id }}" {{ $selectedStoreId == $store->id ? 'selected' : '' }}>
                                        {{ trim($store->store_name) ?: 'Unnamed Store' }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                </div>

            </div>

            <!-- End::page-header -->

            <!-- Start::row -->
            <div class="row row-sm">
                <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                    <div class="card custom-card">
                        <div class="card-body">
                            <div class="card-item">
                                <div class="card-item-icon card-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24"
                                        viewBox="0 0 24 24" width="24">
                                        <path d="M0 0h24v24H0V0z" fill="none" />
                                        <path
                                            d="M12 4c-4.41 0-8 3.59-8 8 0 1.82.62 3.49 1.64 4.83 1.43-1.74 4.9-2.33 6.36-2.33s4.93.59 6.36 2.33C19.38 15.49 20 13.82 20 12c0-4.41-3.59-8-8-8zm0 9c-1.94 0-3.5-1.56-3.5-3.5S10.06 6 12 6s3.5 1.56 3.5 3.5S13.94 13 12 13z"
                                            opacity=".3" />
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zM7.07 18.28c.43-.9 3.05-1.78 4.93-1.78s4.51.88 4.93 1.78C15.57 19.36 13.86 20 12 20s-3.57-.64-4.93-1.72zm11.29-1.45c-1.43-1.74-4.9-2.33-6.36-2.33s-4.93.59-6.36 2.33C4.62 15.49 4 13.82 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8c0 1.82-.62 3.49-1.64 4.83zM12 6c-1.94 0-3.5 1.56-3.5 3.5S10.06 13 12 13s3.5-1.56 3.5-3.5S13.94 6 12 6zm0 5c-.83 0-1.5-.67-1.5-1.5S11.17 8 12 8s1.5.67 1.5 1.5S12.83 11 12 11z" />
                                    </svg>
                                </div>
                                <div class="card-item-title mb-2">
                                    <label class="main-content-label fs-13 fw-bold mb-1">Total
                                        Stores</label>
                                    <span class="d-block fs-12 mb-0 text-muted">Stores registered</span>
                                </div>
                                <div class="card-item-body">
                                    <div class="card-item-stat">
                                        <h4 class="fw-bold">{{ $storeCount }}</h4>
                                        <!-- <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary mt-2">View
                                            <svg xmlns="http://www.w3.org/2000/svg" class="arrow-icon" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 1 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"></path>
                                            </svg>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                    <div class="card custom-card">
                        <div class="card-body">
                            <div class="card-item">
                                <div class="card-item-icon card-icon">
                                    <svg class="text-primary" xmlns="http://www.w3.org/2000/svg"
                                        height="24" viewBox="0 0 24 24" width="24">
                                        <path d="M0 0h24v24H0V0z" fill="none" />
                                        <path
                                            d="M12 4c-4.41 0-8 3.59-8 8s3.59 8 8 8 8-3.59 8-8-3.59-8-8-8zm1.23 13.33V19H10.9v-1.69c-1.5-.31-2.77-1.28-2.86-2.97h1.71c.09.92.72 1.64 2.32 1.64 1.71 0 2.1-.86 2.1-1.39 0-.73-.39-1.41-2.34-1.87-2.17-.53-3.66-1.42-3.66-3.21 0-1.51 1.22-2.48 2.72-2.81V5h2.34v1.71c1.63.39 2.44 1.63 2.49 2.97h-1.71c-.04-.97-.56-1.64-1.94-1.64-1.31 0-2.1.59-2.1 1.43 0 .73.57 1.22 2.34 1.67 1.77.46 3.66 1.22 3.66 3.42-.01 1.6-1.21 2.48-2.74 2.77z"
                                            opacity=".3" />
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z" />
                                    </svg>
                                </div>
                                <div class="card-item-title mb-2">
                                    <label class="main-content-label fs-13 fw-bold mb-1">
                                        Featured Products
                                    </label>
                                    <span class="d-block fs-12 mb-0 text-muted">Total Featured Products</span>
                                </div>
                                <div class="card-item-body">
                                    <div class="card-item-stat">
                                        <h4 class="fw-bold">{{ $featuredProductCount }}</h4>
                                        <!-- <a href="{{ route('admin.isFeatured.index') }}" class="btn btn-sm btn-outline-primary mt-2">View
                                            <svg xmlns="http://www.w3.org/2000/svg" class="arrow-icon" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 1 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"></path>
                                            </svg>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                    <div class="card custom-card">
                        <div class="card-body">
                            <div class="card-item">
                                <div class="card-item-icon card-icon">
                                <svg class="text-primary" xmlns="http://www.w3.org/2000/svg"
                                        enable-background="new 0 0 24 24" height="24"
                                        viewBox="0 0 24 24" width="24">
                                        <g>
                                            <rect height="14" opacity=".3" width="14" x="5" y="5" />
                                            <g>
                                                <rect fill="none" height="24" width="24" />
                                                <g>
                                                    <path
                                                        d="M19,3H5C3.9,3,3,3.9,3,5v14c0,1.1,0.9,2,2,2h14c1.1,0,2-0.9,2-2V5C21,3.9,20.1,3,19,3z M19,19H5V5h14V19z" />
                                                    <rect height="5" width="2" x="7" y="12" />
                                                    <rect height="10" width="2" x="15" y="7" />
                                                    <rect height="3" width="2" x="11" y="14" />
                                                    <rect height="2" width="2" x="11" y="10" />
                                                </g>
                                            </g>
                                        </g>
                                    </svg>
                                   
                                </div>
                                <div class="card-item-title mb-2">
                                    <label class="main-content-label fs-13 fw-bold mb-1">
                                        Total Products
                                    </label>
                                    <span class="d-block fs-12 mb-0 text-muted">Total Products</span>
                                </div>
                                <div class="card-item-body">
                                    <div class="card-item-stat">
                                        <h4 class="fw-bold">{{ $allProductCount }}</h4>
                                        <!-- <a href="{{ route('admin.stores.index') }}" class="btn btn-sm btn-outline-primary mt-2">View
                                            <svg xmlns="http://www.w3.org/2000/svg" class="arrow-icon" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 1 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"></path>
                                            </svg>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-3">
                    <div class="card custom-card">
                        <div class="card-body">
                            <div class="card-item">
                                <div class="card-item-icon card-icon">
                                    <svg class="text-primary" xmlns="http://www.w3.org/2000/svg"
                                        height="24" viewBox="0 0 24 24" width="24">
                                        <path d="M0 0h24v24H0V0z" fill="none" />
                                        <path
                                            d="M12 4c-4.41 0-8 3.59-8 8s3.59 8 8 8 8-3.59 8-8-3.59-8-8-8zm1.23 13.33V19H10.9v-1.69c-1.5-.31-2.77-1.28-2.86-2.97h1.71c.09.92.72 1.64 2.32 1.64 1.71 0 2.1-.86 2.1-1.39 0-.73-.39-1.41-2.34-1.87-2.17-.53-3.66-1.42-3.66-3.21 0-1.51 1.22-2.48 2.72-2.81V5h2.34v1.71c1.63.39 2.44 1.63 2.49 2.97h-1.71c-.04-.97-.56-1.64-1.94-1.64-1.31 0-2.1.59-2.1 1.43 0 .73.57 1.22 2.34 1.67 1.77.46 3.66 1.22 3.66 3.42-.01 1.6-1.21 2.48-2.74 2.77z"
                                            opacity=".3" />
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z" />
                                    </svg>
                                </div>
                                <div class="card-item-title  mb-2">
                                    <label class="main-content-label fs-13 fw-bold mb-1">Total
                                        Sales</label>
                                    <span class="d-block fs-12 mb-0 text-muted">Bottles Sold</span>
                                </div>
                                <div class="card-item-body">
                                    <div class="card-item-stat">
                                        <h4 class="fw-bold">{{ $totalQuantitySold }}</h4>
                                        <!-- <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary mt-2">View
                                            <svg xmlns="http://www.w3.org/2000/svg" class="arrow-icon" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 1 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"></path>
                                            </svg>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End::row -->    

            <!-- Start::row-1 -->
            <div class="row row-sm">
                <div class="col-sm-12 col-lg-12 col-xl-12">
                    <!-- Start::First Row Cards -->
                    <div class="row row-sm">
                        <!-- Wine type pie chart starts -->
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Wine Types</div>
                                </div>
                                <div class="card-body">
                                    <canvas id="mainManagerWineTypes" class="chartjs-chart"></canvas>
                                </div>
                            </div>
                        </div>
                        <!-- wine type pie chart ends -->
                        <!-- country wise donought chart starts -->
                        <div class="col-xl-8">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Country Wise Wines</div>
                                </div>
                                <div class="card-body">
                                    <canvas id="MainManagerchartjs-bar" class="chartjs-chart"></canvas>
                                </div>
                            </div>
                        </div>
                        <!-- country wise donought chart ends -->
                    </div>
                    <!-- End::row -->
                    
                    <!-- Start::row -->
                    <div class="row">
                        <div class="col-sm-12 col-lg-12 col-xl-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header border-bottom-0 d-flex justify-content-between align-items-start">
                                    <div>
                                        <label class="card-title mb-1">Quantity Sold</label>
                                        <span class="d-block fs-12 mb-0 text-muted">Number of times the Questionnaire was used in last 7 days</span>
                                    </div>
                                    
                                    <!-- Compact Date Filter for Quantity Chart -->
                                    <div class="compact-date-filter">
                                        <form method="GET" action="{{ route('main-manager.dashboard') }}" class="d-flex align-items-center gap-1">
                                            @if(request('store_id'))
                                                <input type="hidden" name="store_id" value="{{ request('store_id') }}">
                                            @endif
                                            <div class="d-flex align-items-center">
                                                <label class="filter-label me-1">From:</label>
                                                <input type="date" class="form-control form-control-xs" name="start_date" 
                                                       value="{{ request('start_date', $defaultStartDate ?? '') }}">
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <label class="filter-label me-1 ms-2">To:</label>
                                                <input type="date" class="form-control form-control-xs" name="end_date" 
                                                       value="{{ request('end_date', $defaultEndDate ?? '') }}">
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-xs ms-2" title="Apply Filter">
                                                <i class="fe fe-filter" style="font-size: 10px;"></i>
                                            </button>
                                            <a href="{{ route('main-manager.dashboard') }}{{ request('store_id') ? '?store_id=' . request('store_id') : '' }}" class="btn btn-secondary btn-xs ms-1" title="Reset">
                                                <i class="fe fe-refresh-cw" style="font-size: 10px;"></i>
                                            </a>
                                        </form>
                                    </div>
                            
                                </div>
                                <div class="card-body">
                                    <!-- Date range display -->
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            Showing data from {{ $displayStartDate ?? 'N/A' }} to {{ $displayEndDate ?? 'N/A' }}
                                        </small>
                                    </div>
                                    <div id="project">
                                       
                                    </div>
                                </div>
                            </div>
                        </div><!-- col end -->

                        <!-- Questionnaire usage: all stores, or the selected store -->
                        <div class="col-sm-12 col-lg-12 col-xl-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header border-bottom-0 d-flex justify-content-between">
                                    <div>
                                        <label class="card-title">Questionnaire</label>
                                        <span class="d-block fs-12 mb-0 text-muted">
                                            Number of times the Questionnaire was used in last 7 days
                                            ({{ $selectedStoreId ? (trim(optional($managerStores->firstWhere('id', (int) $selectedStoreId))->store_name) ?: 'Unnamed Store') : 'All Stores' }})
                                        </span>
                                    </div>

                                    <div>
                                        <a href="{{ route('main-manager.questionnaire.responses', $selectedStoreId ? ['store_id' => $selectedStoreId] : []) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            View all responses
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="questionnaireUsageChart"></div>
                                </div>
                            </div>
                        </div><!-- col end -->

                        <div class="col-sm-12 col-lg-12 col-xl-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header border-bottom-0 d-flex justify-content-between align-items-start">
                                    <div>
                                        <label class="card-title mb-1">Total Sales</label>
                                        <span class="d-block fs-12 mb-0 text-muted">Revenue in last 7 days</span>
                                    </div>
                                    
                                    <!-- View all responses button and compact filter -->
                                    <div class="d-flex align-items-center gap-2">
                                        <!-- <a href="{{ route('admin.questionnaire.responses') }}" class="btn btn-sm btn-outline-primary btn-outline">View all responses</a> -->
                                        <div class="compact-date-filter">
                                            <form method="GET" action="{{ route('main-manager.dashboard') }}" class="d-flex align-items-center gap-1">
                                                @if(request('store_id'))
                                                    <input type="hidden" name="store_id" value="{{ request('store_id') }}">
                                                @endif
                                                <div class="d-flex align-items-center">
                                                    <label class="filter-label me-1">From:</label>
                                                    <input type="date" class="form-control form-control-xs" name="start_date" 
                                                           value="{{ request('start_date', $defaultStartDate ?? '') }}">
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <label class="filter-label me-1 ms-2">To:</label>
                                                    <input type="date" class="form-control form-control-xs" name="end_date" 
                                                           value="{{ request('end_date', $defaultEndDate ?? '') }}">
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-xs ms-2" title="Apply Filter">
                                                    <i class="fe fe-filter" style="font-size: 10px;"></i>
                                                </button>
                                                <a href="{{ route('main-manager.dashboard') }}{{ request('store_id') ? '?store_id=' . request('store_id') : '' }}" class="btn btn-secondary btn-xs ms-1" title="Reset">
                                                    <i class="fe fe-refresh-cw" style="font-size: 10px;"></i>
                                                </a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Date range display -->
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            Showing revenue from {{ $displayStartDate ?? 'N/A' }} to {{ $displayEndDate ?? 'N/A' }}
                                        </small>
                                    </div>
                                    <div id="project">
                                    <canvas id="sales-amount-7-days"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div><!-- col end -->
                        
                        <div class="row">
                            <div class="col-xl-12">
                                
                            </div>
                         </div><!-- col end -->
                    </div>
                    <!-- End::row -->

                </div><!-- col end -->
            </div>
            <!-- End::row-1 -->
        </div>
    </div> 
<!-- End::app-content -->

@endsection
@push('scripts')




    <!-- Pie chart for wine types -->
    <!-- Pie chart for wine types -->
    <script>
        const productTypeLabels = @json($productTypeLabels); 
        const productTypeData = @json($productTypeData); 
        const winetype = {
            labels: productTypeLabels,
            datasets: [{
                label: 'Wine Type Distribution',
                data: productTypeData,
                backgroundColor: [
                    'rgb(98, 89, 202)', // Color for Red Wine
                    'rgb(241, 56, 139)', // Color for White Wine
                    'rgb(0, 204, 204)', // Color for Rosé
                    'rgb(255, 159, 64)', // Color for Sparkling
                    // You can add more colors if needed based on data
                ],
                hoverOffset: 4
            }]
        };

        const winetypeconfig = {
            type: 'pie',
            data: winetype,
        };

        // Make sure the canvas element with id 'chartjs-pie' exists in your HTML
        const mywineChart = new Chart(
            document.getElementById('mainManagerWineTypes'),
            winetypeconfig
        );
    </script>

    <!-- Bar chart for country wise   -->
    <script>
        /* Bar Chart */
        const countryCount = @json(count($countryLabels));  

        // Predefined color palette (same as your original template)
        const colorPaletteBackground = [
            'rgba(98, 89, 202, 0.2)', 'rgba(1, 184, 255, 0.2)', 'rgba(255, 155, 33, 0.2)',
            'rgba(0, 204, 204, 0.2)', 'rgba(253, 96, 116, 0.2)', 'rgba(25, 177, 89, 0.2)',
            'rgba(35, 35, 35, 0.2)'
        ];

        const colorPaletteBorder = [
            'rgb(98, 89, 202)', 'rgb(1, 184, 255)', 'rgb(255, 155, 33)',
            'rgb(0, 204, 204)', 'rgb(253, 96, 116)', 'rgb(25, 177, 89)',
            'rgb(35, 35, 35)'
        ];

        // Function to generate unique colors for each segment based on the template color palette
        function getColorForCountry(index) {
            return {
                backgroundColor: colorPaletteBackground[index % colorPaletteBackground.length],
                borderColor: colorPaletteBorder[index % colorPaletteBorder.length]
            };
        }

        const data33 = {
            labels: @json($countryLabels),  // Dynamically pass the country labels
            datasets: [{
                label: 'Wine Distribution by Country',
                data: @json($countryData),  // Dynamically pass the country counts
                backgroundColor: Array.from({ length: countryCount }, (v, i) => getColorForCountry(i).backgroundColor),
                borderColor: Array.from({ length: countryCount }, (v, i) => getColorForCountry(i).borderColor),
                borderWidth: 1,
                hoverOffset: 4
            }]
        };

        const config44 = {
            type: 'bar',
            data: data33,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            },
        };

        const mycountryChart = new Chart(
            document.getElementById('MainManagerchartjs-bar'),
            config44
        );
    </script>
   

    <!-- Total Sales DAta  - Bar Chart: Quantity Sold in Last 7 Days -->
    <script>
        const salesLabels = @json($salesLabels);
        const salesData = @json($salesData);

        const salesChartConfig = {
            type: 'bar',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Quantity Sold (Last 7 Days)',
                    data: salesData,
                    backgroundColor: 'rgba(98, 89, 202, 0.6)',
                    borderColor: 'rgb(98, 89, 202)',
                    borderWidth: 1,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        };

        new Chart(
            document.getElementById('sales-last-7-days'),
            salesChartConfig
        );
    </script>

    <!-- Questionnaire usage (same chart as the store manager dashboard) -->
    <script>
        (function () {
            var usageDates = @json($questionnaireDates);
            var seriesData = @json($questionnaireGraphData);

            var maxValue = Math.max(0, ...seriesData.flatMap(series => series.data));
            var roundedMax = Math.max(5, Math.ceil(maxValue / 5) * 5);

            var options = {
                series: seriesData,
                chart: {
                    height: 320,
                    type: 'line',
                    zoom: { enabled: false },
                    toolbar: { show: false },
                    dropShadow: { enabled: true, top: 5, left: 0, blur: 3, color: '#000', opacity: 0.1 }
                },
                dataLabels: { enabled: false },
                legend: { position: 'top', horizontalAlign: 'center', offsetX: -15, fontWeight: 'bold' },
                stroke: { curve: 'smooth', width: 3, dashArray: [0] },
                grid: { borderColor: '#f2f6f7' },
                colors: ['#E53935', '#1565C0', '#000000', '#2E7D32', '#8E24AA', '#00838F', '#6D4C41', '#D81B60'],
                yaxis: {
                    min: 0,
                    max: roundedMax,
                    tickAmount: roundedMax / 5,
                    labels: { formatter: function (value) { return Math.round(value); } }
                },
                xaxis: {
                    type: 'category',
                    categories: usageDates,
                    axisBorder: { show: false },
                    axisTicks: { show: true, borderType: 'solid', width: 6 },
                    labels: { rotate: -45 }
                }
            };

            new ApexCharts(document.querySelector('#questionnaireUsageChart'), options).render();
        })();
    </script>

   <!-- Total Sales Chart Bar Chart: Total Sales Amount in Last 7 Days -->
    <script>
        const amountLabels = @json($amountLabels);
        const amountData = @json($amountData);

        const amountChartConfig = {
            type: 'bar',
            data: {
                labels: amountLabels,
                datasets: [{
                    label: 'Total Sales Amount (Last 7 Days)',
                    data: amountData,
                    backgroundColor: 'rgba(241, 56, 139, 0.6)',
                    borderColor: 'rgb(241, 56, 139)',
                    borderWidth: 1,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            callback: function(value) {
                                return '$' + value.toFixed(2);
                            }
                        }
                    }
                }
            }
        };

        new Chart(
            document.getElementById('sales-amount-7-days'),
            amountChartConfig
        );
    </script>



    
@endpush
@push('styles')
<style>
    /* Compact Date Filter Styles */
    .compact-date-filter {
        background: #f8f9fa;
        border-radius: 4px;
        padding: 6px 8px;
        border: 1px solid #dee2e6;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    .compact-date-filter .filter-label {
        font-size: 11px;
        font-weight: 500;
        color: #6c757d;
        margin-bottom: 0;
        white-space: nowrap;
    }
    
    .compact-date-filter .form-control-xs {
        font-size: 11px;
        padding: 2px 6px;
        height: 26px;
        width: 110px;
        border: 1px solid #ced4da;
        border-radius: 3px;
    }
    
    .compact-date-filter .form-control-xs:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
    }
    
    .compact-date-filter .btn-xs {
        padding: 3px 6px;
        font-size: 10px;
        line-height: 1.2;
        border-radius: 3px;
        height: 26px;
        width: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .compact-date-filter .btn-xs:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .compact-date-filter {
            flex-direction: column;
            gap: 4px;
        }
        
        .compact-date-filter .form-control-xs {
            width: 100px;
        }
    }
</style>
@endpush
