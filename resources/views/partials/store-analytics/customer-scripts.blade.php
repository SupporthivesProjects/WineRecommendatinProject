    <script>

    new Chart(
        document.getElementById('questionnaireUsageChart'),
        {
            type: 'bar',

            data: {

                labels:
                @json(
                    $questionnaireUsage->pluck('name')
                ),

                datasets: [{

                    label: 'Completions',

                    data:
                    @json(
                        $questionnaireUsage->pluck('total')
                    ),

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
    <script>
    new Chart(
        document.getElementById('wineTypePreferencesChart'),
        {
            type: 'doughnut',
            data: {
                labels:
                @json(
                    $wineTypePreferences->pluck('answer')
                ),
                datasets: [{
                    data:
                    @json(
                        $wineTypePreferences->pluck('total')
                    )

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false

            }

        }
    );

    </script>
    <script>

        new Chart(
            document.getElementById('countryChartCustomer'),
            {
                type: 'bar',

                data: {

                    labels:
                    @json(
                        $countryPreferences->pluck('answer')
                    ),

                    datasets: [{

                        label: 'Requests',

                        data:
                        @json(
                            $countryPreferences->pluck('total')
                        )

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
    <script>

        new Chart(
            document.getElementById('budgetChart'),
            {
                type: 'bar',

                data: {

                    labels:
                    @json(
                        $budgetDistribution->pluck('answer')
                    ),

                    datasets: [{

                        label: 'Customers',

                        data:
                        @json(
                            $budgetDistribution->pluck('total')
                        )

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
    <script>

        new Chart(
            document.getElementById('occasionChart'),
            {
                type: 'bar',

                data: {

                    labels:
                    @json(
                        $occasionPreferences->pluck('answer')
                    ),

                    datasets: [{

                        label: 'Selections',

                        data:
                        @json(
                            $occasionPreferences->pluck('total')
                        )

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
    <script>

        new Chart(
            document.getElementById('tasteChart'),
            {
                type: 'bar',

                data: {

                    labels:
                    @json(
                        $tastePreferences->pluck('answer')
                    ),

                    datasets: [{

                        label: 'Selections',

                        data:
                        @json(
                            $tastePreferences->pluck('total')
                        )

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
