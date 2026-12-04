    <script>

            const priceBandLabels =
            @json(
                $priceBandAnalytics
                    ->pluck('band')
            );

            const priceBandValues =
            @json(
                $priceBandAnalytics
                    ->pluck('qty'));

            new Chart(
                document.getElementById(
                    'priceBandChart'
                ),
                {
                    type: 'bar',
                    data: {
                        labels: priceBandLabels,
                        datasets: [{
                            label:
                                'Bottles Sold',
                            data:
                                priceBandValues,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                }
            );
    </script>
    <script>
        const domesticLabels =
        @json(
            $domesticImportedSplit->pluck('label')
        );

        const domesticValues =
        @json(
            $domesticImportedSplit->pluck('qty')
        );

        new Chart(
            document.getElementById(
                'domesticImportedChart'
            ),
            {

                type: 'doughnut',

                data: {

                    labels: domesticLabels,

                    datasets: [{

                        data: domesticValues

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            position: 'bottom'

                        }

                    }

                }

            }
        );



        const avgBottleLabels =
        @json(
            $averageBottleValueTrend
                ->pluck('sale_date')
        );

        const avgBottleValues =
        @json(
            $averageBottleValueTrend
                ->pluck('avg_price')
        );

        new Chart(
            document.getElementById(
                'avgBottleValueChart'
            ),
            {

                type: 'line',

                data: {

                    labels: avgBottleLabels,

                    datasets: [{

                        label: 'Average Bottle Value',

                        data: avgBottleValues,

                        tension: 0.3,

                        fill: false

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

            }
        );

    </script>
