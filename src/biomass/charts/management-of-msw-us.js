const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'management-of-msw-us';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'pie',
                spacingBottom: 30,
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
                csvURL: appPath + '/biomass/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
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
            colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow, Highcharts.eiaColors.darkGreen],
            subtitle: {
                text: '',
                useHTML: true,
            },
            plotOptions: {
                pie: {
                    startAngle: -190,
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br/>{point.percentage:.1f}%",
                        distance: 10,
                        color: Highcharts.eiaColors.darkGrey
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/>" + Math.round(this.percentage * 100) / 100 + "%</span>";
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },

                    chartOptions: {
                        chart: {
                            height: 425
                        },
                        plotOptions: {
                            pie: {
                                size: '80%',
                                dataLabels: {
                                    enabled: false
                                },
                                showInLegend: true
                            }
                        },
                        legend: {
                            enabled: true,
                            itemStyle: {
                                lineHeight: 13
                            }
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
                                size: '65%',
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
