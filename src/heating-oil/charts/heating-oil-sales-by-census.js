const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'heating-oil-sales-by-census';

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
            title: {
                text: '',
                margin: 15
            },
            credits: {
                enabled: true,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
            data: {
                csvURL: appPath + '/heating-oil/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: false,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0]});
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
            colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow],
            subtitle: {
                text: '',
                useHTML: true,
            },
            plotOptions: {
                pie: {
                    startAngle: 140,
                    dataLabels: {
                        enabled: true,
						formatter: function () {
							return '<strong>' + this.key + ' ' + Highcharts.numberFormat((this.y*100), 0) + '%</strong>';
						},
                        distance: 10,
                        color: Highcharts.eiaColors.darkGrey,
                        style: {
                            "fontSize": "12px"
                        }
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/>" + Highcharts.numberFormat((this.y*100), 0) + " %</span>";
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },

                    chartOptions: {
                        chart: {
                            height: 525
                        },
                        title: {
                            margin: 5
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
                            enabled: true,
                            itemStyle: {
                                textOverflow: 'none',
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
