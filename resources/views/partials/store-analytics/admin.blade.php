                    <!-- Admin tab starts -->
                    <!-- Admin -->
                    <div class="mb-3" >
                        <button
                            class="btn btn-light border w-100 d-flex justify-content-between align-items-center text-start py-3 px-4"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#adminAnalyticsSection"
                            aria-expanded="false"
                            aria-controls="adminAnalyticsSection">

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div >
                                        <h4 class="mb-0">
                                            Admin
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <span class="fs-4">+</span>

                        </button>

                        <div class="collapse" id="adminAnalyticsSection">
                            <div class="row">
                                <!-- Total Revenue -->
                                <div class="col-md-3">
                                    <div class="analytics-card revenue-card">
                                        <div class="analytics-icon">
                                            <i class="bi bi-currency-rupee"></i>
                                        </div>

                                        <div class="analytics-content">
                                            <span class="analytics-label">
                                                Total Revenue
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Total sales value calculated as the sum of price × quantity for all items sold.">
                                                </i>
                                            </span>

                                            <h2 class="analytics-value">
                                                ₹{{ number_format($analyticsSummary['total_revenue'] ?? 0, 2) }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Orders -->
                                <div class="col-md-3">
                                    <div class="analytics-card orders-card">
                                        <div class="analytics-icon">
                                            <i class="bi bi-cart-check"></i>
                                        </div>

                                        <div class="analytics-content">
                                            <span class="analytics-label">
                                                Total Orders
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Total number of unique orders. Multiple items in the same checkout are counted as one order.">
                                                </i>
                                            </span>

                                            <h2 class="analytics-value">
                                                {{ $analyticsSummary['total_orders'] ?? 0 }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Bottles -->
                                <div class="col-md-3">
                                    <div class="analytics-card bottles-card">
                                        <div class="analytics-icon">
                                            <i class="bi bi-cup-straw"></i>
                                        </div>

                                        <div class="analytics-content">
                                            <span class="analytics-label">
                                                Total Bottles
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Total number of bottles sold , calculated by adding the quantity of all sold items.">
                                                </i>
                                            </span>

                                            <h2 class="analytics-value">
                                                {{ $analyticsSummary['total_bottles'] ?? 0 }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Avg Order Value -->
                                <div class="col-md-3">
                                    <div class="analytics-card avg-card">
                                        <div class="analytics-icon">
                                            <i class="bi bi-receipt"></i>
                                        </div>

                                        <div class="analytics-content">
                                            <span class="analytics-label">
                                                Avg Order Value
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Average value of a kiosk order. Uploaded sales are not part of an order, so they are not included.">
                                                </i>
                                            </span>

                                            <h2 class="analytics-value">
                                                ₹{{ number_format($analyticsSummary['avg_order_value'] ?? 0, 2) }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>


                                <!-- Top Selling Wines -->
                                <div class="card mt-4">
                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <h4 class="mb-0">
                                                🍷 Top Selling Wines
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Shows the top 5 wines by bottles sold during the selected period. The progress bar compares each wine's sales with the highest-selling wine.">
                                                </i>
                                            </h4>

                                            <span class="badge bg-primary">
                                                {{ $topSellingWines->count() }} Wines
                                            </span>
                                        </div>

                                        @foreach($topSellingWines as $index => $wine)

                                            <div class="mb-4">

                                                <div class="d-flex justify-content-between mb-1">

                                                    <div>

                                                        @php
                                                            $badge = match($index) {
                                                                0 => '🥇',
                                                                1 => '🥈',
                                                                2 => '🥉',
                                                                default => '#'.($index + 1)
                                                            };
                                                        @endphp

                                                        <span class="wine-rank">
                                                            {{ $badge }}
                                                        </span>

                                                        {{ $wine->product_name }}

                                                    </div>

                                                    <div>
                                                        {{ $wine->total_sold }} bottles
                                                    </div>

                                                </div>

                                                @php
                                                    $barColor = match($index) {
                                                        0 => '#f59e0b',
                                                        1 => '#9ca3af',
                                                        2 => '#b45309',
                                                        default => '#6366f1'
                                                    };
                                                @endphp

                                                <div class="progress" style="height:10px;">

                                                    <div
                                                        class="progress-bar"
                                                        style="
                                                            background: {{ $barColor }};
                                                            width: {{ ($wine->total_sold / $topSellingWines->max('total_sold')) * 100 }}%;
                                                        ">
                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>
                                </div>


                                <!-- Revenue Chart -->
                                <div class="card mt-4">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-4">

                                            <h4 class="mb-0">
                                                📈 Revenue Trend
                                                <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Shows daily revenue during the selected period. Revenue is calculated as price × quantity for each sale and grouped by sale date.">
                                                </i>
                                            </h4>

                                        </div>

                                        <div style="height:350px;">
                                            <canvas id="revenueTrendChart"></canvas>
                                        </div>

                                    </div>

                                </div>


                                <!-- Wine and Country Distribution -->

                                <div class="row mt-4">

                                    <!-- Wine Type -->
                                    <div class="col-md-6">

                                        <div class="card shadow-sm border-0">

                                            <div class="card-header bg-white">

                                                <h5 class="mb-0">
                                                    🍷 Wine Type Distribution
                                                    <i class="bi bi-info-circle ms-1"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        title="Shows the number of bottles sold for each wine type during the selected period.">
                                                    </i>
                                                </h5>

                                            </div>

                                            <div class="card-body">

                                                <canvas
                                                    id="wineTypeChart"
                                                    height="250">
                                                </canvas>

                                            </div>

                                        </div>

                                    </div>


                                    <!-- Country -->
                                    <div class="col-md-6">

                                        <div class="card shadow-sm border-0">

                                            <div class="card-header bg-white">

                                                <h5 class="mb-0">
                                                    🌍 Country Distribution
                                                    <i class="bi bi-info-circle ms-1"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Shows the number of bottles sold by country during the selected period. The chart displays the top 8 countries by bottles sold.">
                                                    </i>
                                                </h5>

                                            </div>

                                            <div class="card-body">

                                                <canvas
                                                    id="countryChart"
                                                    height="250">
                                                </canvas>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            <!-- End Admin .row -->

                        </div>
                        <!-- End Admin collapse -->

                    </div>
                    <!-- End Admin -->
