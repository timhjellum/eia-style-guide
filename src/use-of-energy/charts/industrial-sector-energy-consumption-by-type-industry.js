const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'industrial-sector-energy-consumption-by-type-industry';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'pie',
                spacingBottom: 25,
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                }
            },
            credits: {
                enabled: true,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
            title: {
                text: '',
                margin: 5
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: false,
                complete: function (options) {
                    var point, i;

                    for (i = 0; i < options.series[0].data.length; i++) {
                        point = { name: options.series[0].data[i][0], y: options.series[0].data[i][1] }
                        options.series[0].data[i] = point;
                        if (point.name === "chemicals") {
                            point.color = Highcharts.eiaColors.blue;
                            point.dataLabels = { distance: -30 };
                        }
                        else if (point.name === "petroleum and coal products") {
                            point.color = Highcharts.eiaColors.brown;
                        }
                        else if (point.name === "paper") {
                            point.color = Highcharts.eiaColors.green;
                            point.dataLabels = { distance: -30 };
                        }
                        else if (point.name === "primary metals") {
                            point.color = Highcharts.eiaColors.red;
                        }
                        else if (point.name === "food") {
                            point.color = Highcharts.eiaColors.darkBrown;
                        }
                        else if (point.name === "non-metallic minerals") {
                            point.color = Highcharts.eiaColors.yellow;
                            point.dataLabels = { distance: -30 };
                        }
                        else if (point.name === "all other") {
                            point.color = Highcharts.eiaColors.darkBlue;
                        }
                        else {
                            point.color = Highcharts.eiaColors.darkGreen;
                        }
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: parsedCSV[1][0] })
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br/>' + parsedCSV[3][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[4][0],
							},
                            exporting: {
                                menuItemDefinitions:
                                {
                                    label: {
                                        text: '<a style="text-decoration:none; color: inherit;" href="' + this.chart.liveDataURL + '">Download data</a>'
                                    }
                                },
                                buttons: {
                                    contextButton: {
                                        menuItems: ['printChart', 'separator', 'downloadPNG', 'downloadPDF', 'label']
                                    }
                                }
                            }
                        }
                    );
                    return csv;
                }
            },
            plotOptions: {
                pie: {
                    startAngle: -5,
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br/> {point.percentage:.0f}%",
                        distance: 10,
                        color: "contrast",
                        style: {
                            "fontSize": "12px"
                        }
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/>" + Math.round(this.percentage) + " %</span>";
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },

                    chartOptions: {
                        chart: {
                            height: 520
                        },
                        plotOptions: {
                            pie: {
                                size: null,
                                dataLabels: {
                                    enabled: false
                                },
                                showInLegend: true
                            }
                        },
                        legend: {
                            enabled: true
                        }
                    }
                },
                {
                    condition: {
                        minWidth: 451
                    },

                    chartOptions: {
                        chart: {
                            height: '65%'
                        },
                        plotOptions: {
                            pie: {
                                size: '75%',
                                dataLabels: {
                                    enabled: true
                                },
                                showInLegend: false
                            }
                        },
                        legend: {
                            enabled: false
                        }
                    }
                }]
            }
        });
    }
};
