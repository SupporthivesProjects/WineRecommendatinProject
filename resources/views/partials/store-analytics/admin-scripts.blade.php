        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const revenueLabels = @json(
                    $revenueTrend->pluck('sale_date')->values()
                );

                const revenueValues = @json(
                    $revenueTrend->pluck('revenue')
                        ->map(fn($value) => (float)$value)
                        ->values()
                );

                const ctx = document.getElementById(
                    'revenueTrendChart'
                );

                if (ctx) {

                    new Chart(ctx, {
                        type: 'line',

                        data: {
                            labels: revenueLabels,

                            datasets: [{
                                label: 'Revenue',

                                data: revenueValues,

                                tension: 0.4,

                                fill: true,

                                borderWidth: 3,

                                pointRadius: 5
                            }]
                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: false,

                            plugins: {
                                legend: {
                                    display: false
                                }
                            },

                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }

            });
        </script>
        
        <script>
            const wineTypeCtx =
                document.getElementById(
                    'wineTypeChart'
                );

            new Chart(
                wineTypeCtx,
                {
                    type: 'doughnut',
                    data: {

                        labels:
                            @json($wineTypeDistribution->pluck('type')),

                        datasets: [{
                            data:
                                @json($wineTypeDistribution->pluck('total_sold')),

                            backgroundColor: [
                                '#dc3545',
                                '#ffc107',
                                '#fd7e14'
                            ]
                        }]
                    },

                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                }
            );

        </script>
        <script>
            const countryCtx =
                document.getElementById(
                    'countryChart'
                );

            new Chart(
                countryCtx,
                {
                    type: 'doughnut',

                    data: {

                        labels:
                            @json(
                                $countryDistribution
                                    ->pluck('country')
                            ),

                        datasets: [{

                            data:
                                @json(
                                    $countryDistribution
                                        ->pluck('total_sold')
                                ),

                            backgroundColor: [
                                '#4e73df',
                                '#1cc88a',
                                '#36b9cc',
                                '#f6c23e',
                                '#e74a3b',
                                '#6f42c1',
                                '#fd7e14',
                                '#20c997'
                            ]
                        }]
                    },

                    options: {

                        responsive: true,

                        plugins: {

                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                }
            );

        </script>

