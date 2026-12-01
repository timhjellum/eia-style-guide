const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'consumption-of-electricity-has-generally-declined';
    let units = '';
    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'column',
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
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units } });
                    this.chart.credits.update({ text: parsedCSV[2][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[3][0],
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
            xAxis: {
                labels: {
                    enabled: true
                },
                type: 'category',
                startOnTick: true,
                endOnTick: false
            },
            yAxis: {
                tickInterval: 200000,
                labels: {
                    format: '{value:,.0f}'
                }
            },
            tooltip: {
                formatter: function () {
                    return '<b>' + this.key + '</b><br/><b>' + this.series.name + ':</b> ' + Highcharts.numberFormat(this.y) + ' ' + units;
                }
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    dataLabels: {
                        enabled: true,
                        crop: false,
                        overflow: 'none',
                        formatter: function () {
                            return Highcharts.numberFormat(this.y);
                        },
                        style: {
                            color: Highcharts.eiaColors.darkGrey
                        }
                    }
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
                        chart: {
                            height: 410
                        },
                        plotOptions: {
                            column: {
                                dataLabels: {
                                    enabled: false
                                }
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
                            column: {
                                size: '65%',
                                dataLabels: {
                                    enabled: true
                                }
                            }
                        }
                    }
                }]
            }
        });
    }
};
