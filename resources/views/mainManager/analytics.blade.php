@extends('layouts.bootdashboard')

@section('admindashboardcontent')
    @push('styles')
        @include('partials.store-analytics.styles')
    @endpush

    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Start::page-header -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <div>
                    <h2 class="main-content-title fs-24 mb-1">Store Analytics</h2>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('main-manager.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Analytics</li>
                    </ol>
                </div>
                <form method="GET" action="{{ route('main-manager.analytics') }}" class="d-flex align-items-center my-2">
                    <label for="store_id" class="me-2 fw-semibold">Select Store:</label>
                    <select name="store_id" id="store_id" class="form-select form-select-sm w-auto text-dark bg-white border" onchange="this.form.submit()">
                        <option value="">Choose a store</option>
                        @foreach ($managerStores as $managerStore)
                            <option value="{{ $managerStore->id }}" @selected($selectedStore?->id === $managerStore->id)>
                                {{ trim($managerStore->store_name) ?: 'Unnamed Store' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <!-- End::page-header -->

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card custom-card">
                <div class="card-body">
                    @if ($managerStores->isEmpty())
                        <div class="alert alert-warning mb-0">No stores are assigned to you yet.</div>
                    @elseif (!$selectedStore)
                        <div class="alert alert-info mb-0">Please select a store to view its analytics.</div>
                    @elseif (empty($sections))
                        <div class="alert alert-warning mb-0">Analytics is not enabled for this store.</div>
                    @else
                        <div class="row">
                            @include('partials.store-analytics.filters', [
                                'filterParams' => ['store_id' => $selectedStore->id],
                                'exportUrl' => route('main-manager.analytics.export', ['storeId' => $selectedStore->id] + request()->only('range', 'from', 'to')),
                            ])
                            @foreach ($sections as $section)
                                @include('partials.store-analytics.' . $section)
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@if (!empty($sections))
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.1"></script>
        @foreach ($sections as $section)
            @include('partials.store-analytics.' . $section . '-scripts')
        @endforeach
        @include('partials.store-analytics.toggle-script')
    @endpush
@endif
