                    <!-- Inventory Intelligence -->
                    <div class="mb-3">

                        <button
                            class="btn btn-light border w-100 d-flex justify-content-between align-items-center text-start py-3 px-4"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#inventoryIntelligenceSection"
                            aria-expanded="false"
                            aria-controls="inventoryIntelligenceSection">

                            <span class="fw-bold fs-5">
                                Inventory Intelligence
                            </span>

                            <span class="fs-4">+</span>

                        </button>

                        <div class="collapse" id="inventoryIntelligenceSection">

                            <!-- Slow Moving Wines + Low Stock Alert -->
                            <div class="row mt-3">

                                {{-- Slow Moving Wines --}}
                                <div class="col-md-6">

                                    <div class="analytics-card p-4">

                                        <h4 class="mb-4 fw-bold text-primary">
                                            🍷 Slow Moving Wines
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows wines with the lowest number of bottles sold during the selected period.">
                                            </i>
                                        </h4>

                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Wine</th>
                                                        <th class="text-end">Sold</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($slowMovingWines as $wine)
                                                        <tr>
                                                            <td>
                                                                {{ $wine->product_name }}
                                                            </td>

                                                            <td class="text-end">
                                                                {{ $wine->total_sold }}
                                                            </td>
                                                        </tr>

                                                    @empty

                                                        <tr>
                                                            <td colspan="2" class="text-center text-muted">
                                                                No data found
                                                            </td>
                                                        </tr>

                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                {{-- Low Stock Alert --}}
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-danger">
                                            ⚠️ Low Stock Alert
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows wines with current stock between 1 and 5 bottles. Stock is based on the latest inventory upload and is not affected by the selected date range.">
                                            </i>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Wine</th>
                                                        <th class="text-end">Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($lowStockWines as $wine)
                                                        <tr>
                                                            <td>
                                                                {{ $wine->product_name }}
                                                            </td>
                                                            <td class="text-end fw-bold text-danger">
                                                                {{ $wine->stock }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2" class="text-center text-muted">
                                                                No low stock wines
                                                            </td>
                                                        </tr>

                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- High Stock + Low Movement -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-warning">
                                            📦 High Stock + Low Movement
                                            <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Shows wines with at least 20 bottles currently in stock and 5 or fewer bottles sold during the selected period.">
                                            </i>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Wine</th>
                                                        <th class="text-end">Stock</th>
                                                        <th class="text-end">Sold</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @forelse($highStockLowMovement as $wine)
                                                        <tr>
                                                            <td>
                                                                {{ $wine->product_name }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $wine->stock }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $wine->sold }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted">
                                                                No overstocked wines found
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Price Band Performance -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-success">
                                            💰 Price Band Performance
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows bottles sold across different price bands during the selected period: ₹0–5,000, ₹5,001–25,000, ₹25,001–50,000, ₹50,001–1,00,000 and ₹1,00,000+.">
                                            </i>
                                        </h4>

                                        <div style="height:500px; position:relative;">
                                            <canvas id="priceBandChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Domestic and Imported -->
                            <div class="row mt-4">
                                {{-- Domestic vs Imported --}}
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-info">
                                            🌍 Domestic vs Imported
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Compares bottles sold from India (Domestic) with bottles sold from all other countries (Imported) during the selected period.">
                                            </i>
                                        </h4>
                                        <div style="height:350px; position:relative;">
                                            <canvas id="domesticImportedChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                {{-- Average Bottle Value Trend --}}
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-success">
                                            📈 Average Bottle Value Trend
                                            <i class="bi bi-info-circle ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Shows the average bottle price for each sale date during the selected period.">
                                                </i>
                                        </h4>
                                        <div style="height:350px; position:relative;">
                                            <canvas id="avgBottleValueChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Reorder Attention + Promotion -->
                            <div class="row mt-3">
                                {{-- Reorder Attention --}}
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-danger">
                                            🚨 Suggested Reorder Attention
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows wines with 5 or fewer bottles currently in stock and at least 10 bottles sold during the selected period, indicating a need for possible reordering.">
                                            </i>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Wine</th>
                                                        <th class="text-end">
                                                            Stock
                                                        </th>
                                                        <th class="text-end">
                                                            Sold
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($reorderAttentionList as $wine)
                                                        <tr>
                                                            <td>
                                                                {{ $wine->product_name }}
                                                            </td>
                                                            <td class="text-end text-danger fw-bold">
                                                                {{ $wine->stock }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $wine->sold }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td
                                                                colspan="3"
                                                                class="text-center text-muted">

                                                                No wines require reordering

                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                {{-- Promotion List --}}
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="mb-4 fw-bold text-warning">
                                            🎯 Suggested Display / Promotion
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows wines with high current stock (20 or more bottles) and low movement (5 or fewer bottles sold during the selected period), which may benefit from additional display or promotion.">
                                            </i>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>
                                                            Wine
                                                        </th>
                                                        <th class="text-end">
                                                            Stock
                                                        </th>
                                                        <th class="text-end">
                                                            Sold
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($promotionList as $wine)
                                                        <tr>
                                                            <td>
                                                                {{ $wine->product_name }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $wine->stock }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $wine->sold }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td
                                                                colspan="3"
                                                                class="text-center text-muted">

                                                                No promotion opportunities found
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Inventory Intelligence collapse -->
                    </div>
                    <!-- End Inventory Intelligence -->
