@extends('portal.index')
@section('content')
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
                <h1 class="app-page-title">Tableau de bord</h1>
                <!--//app-card-->

                <div class="row g-4 mb-4">
                    <div class="col-lg-4">
                        <div class="app-card app-card-stat shadow-sm h-100">
                            <div class="app-card-body p-3 p-lg-4">
                                <h4 class="stats-type mb-1">Total messages</h4>
                                <div class="stats-figure">{{ $totalMessage }}</div>
                            </div>
                        </div>
                        <!--//app-card-->
                    </div>
                    <!--//col-->

                    <div class="col-lg-4">
                        <div class="app-card app-card-stat shadow-sm h-100">
                            <div class="app-card-body p-3 p-lg-4">
                                <h4 class="stats-type mb-1">Total newsletter</h4>
                                <div class="stats-figure">{{ $totalNews }}</div>
                            </div>
                        </div>
                        <!--//app-card-->
                    </div>
                    <div class="col-lg-4">
                        <div class="app-card app-card-stat shadow-sm h-100">
                            <div class="app-card-body p-3 p-lg-4">
                                <h4 class="stats-type mb-1">Total Visiteurs</h4>
                                <div class="stats-figure">{{ $totalVisitors }}</div>
                            </div>
                        </div>
                        <!--//app-card-->
                    </div>
                    <!--//col-->
                    <div class="col-lg-4">
                        <div class="app-card app-card-stat shadow-sm h-100">
                            <div class="app-card-body p-3 p-lg-4">
                                <h4 class="stats-type mb-1">Total actualité</h4>
                                <div class="stats-figure">{{ $totalActualite }}</div>
                            </div>
                        </div>
                        <!--//app-card-->
                    </div>

                </div>
                <!--//row-->
                <div class="row g-4 mb-4">
                    <div class="col-12 col-lg-12">
                        <div class="app-card app-card-chart h-100 shadow-sm">
                            <div class="app-card-header p-3">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col-auto">
                                        <h4 class="app-card-title">Statistique sur le nombre de visiteur par mois de l'année
                                            en cours vs l'année précedente</h4>
                                    </div>
                                </div>
                                <!--//row-->
                            </div>
                            <!--//app-card-header-->
                            <div class="app-card-body p-3 p-lg-4">

                                <div class="chart-container">
                                    <canvas id="canvas-linechart"></canvas>
                                </div>
                            </div>
                            <!--//app-card-body-->
                        </div>
                        <!--//app-card-->
                    </div>

                </div>
            </div>
            <!--//container-fluid-->
        </div>
    </div>
    <script>
        "use strict";
        let tabNombreEnreParMoisDeAnneeActuel = @json($monthlyStats);
        let tabNombreEnreParMoisDeAnneePrecedente = @json($monthlyStatsP);
        /* Chart.js docs: https://www.chartjs.org/ */

        window.chartColors = {
            green: "#75c181",
            gray: "#a9b5c9",
            text: "#252930",
            border: "#e7e9ed",
        };

        /* Random number generator for demo purpose */
        var randomDataPoint = function() {
            return Math.round(Math.random() * 10000);
        };

        //Chart.js Line Chart Example

        var lineChartConfig = {
            type: "line",

            data: {
                labels: [
                    "Jan.",
                    "Fev.",
                    "Mar.",
                    "Avr.",
                    "Mai",
                    "Jui.",
                    "Juil.",
                    "Aou.",
                    "Sept.",
                    "Oct.",
                    "Nov.",
                    "Dec.",
                ],

                datasets: [{
                        label: "L'année en cours",
                        fill: false,
                        backgroundColor: window.chartColors.green,
                        borderColor: window.chartColors.green,
                        data: [tabNombreEnreParMoisDeAnneeActuel[0], tabNombreEnreParMoisDeAnneeActuel[1],
                            tabNombreEnreParMoisDeAnneeActuel[2],
                            tabNombreEnreParMoisDeAnneeActuel[3], tabNombreEnreParMoisDeAnneeActuel[4],
                            tabNombreEnreParMoisDeAnneeActuel[5],
                            tabNombreEnreParMoisDeAnneeActuel[6], tabNombreEnreParMoisDeAnneeActuel[7],
                            tabNombreEnreParMoisDeAnneeActuel[8],
                            tabNombreEnreParMoisDeAnneeActuel[9], tabNombreEnreParMoisDeAnneeActuel[10],
                            tabNombreEnreParMoisDeAnneeActuel[11]
                        ],
                    },
                    {
                        label: "L'année précedente",
                        borderDash: [3, 5],
                        backgroundColor: window.chartColors.gray,
                        borderColor: window.chartColors.gray,

                        data: [tabNombreEnreParMoisDeAnneePrecedente[0], tabNombreEnreParMoisDeAnneePrecedente[1],
                            tabNombreEnreParMoisDeAnneePrecedente[2],
                            tabNombreEnreParMoisDeAnneePrecedente[3], tabNombreEnreParMoisDeAnneePrecedente[4],
                            tabNombreEnreParMoisDeAnneePrecedente[5],
                            tabNombreEnreParMoisDeAnneePrecedente[6], tabNombreEnreParMoisDeAnneePrecedente[7],
                            tabNombreEnreParMoisDeAnneePrecedente[8],
                            tabNombreEnreParMoisDeAnneePrecedente[9], tabNombreEnreParMoisDeAnneePrecedente[10],
                            tabNombreEnreParMoisDeAnneePrecedente[11]
                        ],
                        fill: false,
                    },
                ],
            },
            options: {
                responsive: true,
                aspectRatio: 1.5,

                legend: {
                    display: true,
                    position: "bottom",
                    align: "end",
                },

                title: {
                    display: true,
                    text: "Nombre de visiteur par mois",
                },
                tooltips: {
                    mode: "index",
                    intersect: false,
                    titleMarginBottom: 10,
                    bodySpacing: 10,
                    xPadding: 16,
                    yPadding: 16,
                    borderColor: window.chartColors.border,
                    borderWidth: 1,
                    backgroundColor: "#fff",
                    bodyFontColor: window.chartColors.text,
                    titleFontColor: window.chartColors.text,

                    callbacks: {
                        //Ref: https://stackoverflow.com/questions/38800226/chart-js-add-commas-to-tooltip-and-y-axis
                        label: function(tooltipItem, data) {
                            if (parseInt(tooltipItem.value) >= 1000) {
                                return tooltipItem.value
                                    .toString()
                                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            } else {
                                return tooltipItem.value;
                            }
                        },
                    },
                },
                hover: {
                    mode: "nearest",
                    intersect: true,
                },
                scales: {
                    xAxes: [{
                        display: true,
                        gridLines: {
                            drawBorder: false,
                            color: window.chartColors.border,
                        },
                        scaleLabel: {
                            display: false,
                        },
                    }, ],
                    yAxes: [{
                        display: true,
                        gridLines: {
                            drawBorder: false,
                            color: window.chartColors.border,
                        },
                        scaleLabel: {
                            display: false,
                        },
                        ticks: {
                            beginAtZero: true,
                            userCallback: function(value, index, values) {
                                return value
                                    .toLocaleString(); //Ref: https://stackoverflow.com/questions/38800226/chart-js-add-commas-to-tooltip-and-y-axis
                            },
                        },
                    }, ],
                },
            },
        };

        // Chart.js Bar Chart Example

        var barChartConfig = {
            type: "bar",

            data: {
                labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
                datasets: [{
                    label: "Orders",
                    backgroundColor: window.chartColors.green,
                    borderColor: window.chartColors.green,
                    borderWidth: 1,
                    maxBarThickness: 16,

                    data: [23, 45, 76, 75, 62, 37, 83],
                }, ],
            },
            options: {
                responsive: true,
                aspectRatio: 1.5,
                legend: {
                    position: "bottom",
                    align: "end",
                },
                title: {
                    display: true,
                    text: "Chart.js Bar Chart Example",
                },
                tooltips: {
                    mode: "index",
                    intersect: false,
                    titleMarginBottom: 10,
                    bodySpacing: 10,
                    xPadding: 16,
                    yPadding: 16,
                    borderColor: window.chartColors.border,
                    borderWidth: 1,
                    backgroundColor: "#fff",
                    bodyFontColor: window.chartColors.text,
                    titleFontColor: window.chartColors.text,
                },
                scales: {
                    xAxes: [{
                        display: true,
                        gridLines: {
                            drawBorder: false,
                            color: window.chartColors.border,
                        },
                    }, ],
                    yAxes: [{
                        display: true,
                        gridLines: {
                            drawBorder: false,
                            color: window.chartColors.borders,
                        },
                    }, ],
                },
            },
        };

        // Generate charts on load
        window.addEventListener("load", function() {
            var lineChart = document
                .getElementById("canvas-linechart")
                .getContext("2d");
            window.myLine = new Chart(lineChart, lineChartConfig);

            var barChart = document.getElementById("canvas-barchart").getContext("2d");
            window.myBar = new Chart(barChart, barChartConfig);
        });
    </script>
@endsection
