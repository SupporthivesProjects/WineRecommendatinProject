                    <!-- Customer Preference Analytics -->
                    <div class="mb-3">
                        <button
                            class="btn btn-light border w-100 d-flex justify-content-between align-items-center text-start py-3 px-4"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#customerPreferenceSection"
                            aria-expanded="false"
                            aria-controls="customerPreferenceSection">

                            <span class="fw-bold fs-5">
                                Customer Preference Analytics
                            </span>

                            <span class="fs-4">+</span>

                        </button>
                        <div class="collapse" id="customerPreferenceSection">
                            <!-- Questionnaire Summary -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="analytics-card p-4 text-center">
                                        <h6 class="text-muted">
                                            Questionnaires Completed
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Number of customer questionnaires completed during the selected period.">
                                            </i>
                                        </h6>
                                        <h2 class="fw-bold text-primary">
                                            {{ number_format(data_get($questionnaireStats, 'completed', 0)) }}
                                        </h2>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="analytics-card p-4 text-center">
                                        <h6 class="text-muted">
                                            Most Popular Template
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the questionnaire template selected by the highest number of customers during the selected period.">
                                            </i>
                                        </h6>
                                        <h2 class="fw-bold text-success">
                                        @if(($questionnaireStats['popular_template'] ?? null) == 1)
                                            🍷 First Sip
                                        @elseif(($questionnaireStats['popular_template'] ?? null) == 2)
                                            🥂 Savy Sipper
                                        @elseif(($questionnaireStats['popular_template'] ?? null) == 3)
                                            🍾 Cork Master
                                        @elseif(($questionnaireStats['popular_template'] ?? null) == 4)
                                            🍷 Quick Pour
                                        @else
                                            None
                                        @endif
                                        </h2>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="analytics-card p-4 text-center">
                                        <h6 class="text-muted">
                                            Average Preferred Budget
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the average wine budget preferred by customers based on their questionnaire responses during the selected period.">
                                            </i>
                                        </h6>

                                        <h2 class="fw-bold text-info">
                                            ₹{{ number_format($budgetStats['average_budget'] ?? 0) }}
                                        </h2>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="analytics-card p-4 text-center">
                                        <h6 class="text-muted">
                                            Premium Customers
                                            <i
                                                class="fas fa-info-circle text-secondary ms-1"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="Customers whose preferred budget is ₹25,000 or higher">
                                            </i>
                                        </h6>
                                        <h2 class="fw-bold text-warning">
                                            {{ $budgetStats['premium_percent'] ?? 0 }}%
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <!-- Questionnaire Usage + Wine Type Preferences -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-primary mb-4">
                                            📋 Questionnaire Usage
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows how frequently each questionnaire template was completed by customers during the selected period.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="questionnaireUsageChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-danger mb-4">
                                            🍷 Wine Type Preferences
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the wine types most preferred by customers based on their questionnaire responses during the selected period.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="wineTypePreferencesChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Country Preferences + Budget Distribution -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-success mb-4">
                                            🌍 Country Preferences
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the wine-producing countries most preferred by customers based on their questionnaire responses during the selected period.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="countryChartCustomer"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-info mb-4">
                                            💰 Budget Distribution
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows how customer preferred budgets are distributed across the available budget ranges during the selected period.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="budgetChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Occasion Preferences + Taste Preferences -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-warning mb-4">
                                            🎉 Occasion Preferences
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the occasions for which customers most commonly seek wine recommendations based on their questionnaire responses.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="occasionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-secondary mb-4">
                                            😋 Taste Preferences
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the taste characteristics most preferred by customers based on their questionnaire responses.">
                                            </i>
                                        </h4>
                                        <div style="height:400px">
                                            <canvas id="tasteChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Top Requested Varieties + Occasion vs Budget -->
                            <div class="row mt-3">
                                <!-- Top Requested Varieties -->
                                <div class="col-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-dark mb-4">
                                            🍇 Top Requested Varieties
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the wine grape varieties most frequently requested by customers based on their questionnaire responses.">
                                            </i>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Variety</th>

                                                        <th class="text-end">Requests</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($topVarieties as $variety)
                                                        <tr>
                                                            <td>
                                                                {{ $variety->answer }}
                                                            </td>
                                                            <td class="text-end">
                                                                {{ $variety->total }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2" class="text-center">
                                                                No data found
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Occasion vs Budget Preferences -->
                                <div class="col-6">
                                    <div class="analytics-card p-4">
                                        <h4 class="fw-bold text-dark mb-4">
                                            🎁 Occasion vs Budget Preferences
                                            <i class="bi bi-info-circle ms-1"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Shows the preferred budget range associated with each customer occasion preference.">
                                            </i>
                                        </h4>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        Occasion
                                                    </th>
                                                    <th>
                                                        Preferred Budget
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($occasionBudgetPreferences as $row)
                                                    <tr>
                                                        <td>
                                                            {{ $row->occasion }}
                                                        </td>
                                                        <td>
                                                            {{ $row->budget_band }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!-- End Customer Preference collapse -->
                    </div>
                    <!-- End Customer Preference Analytics -->
