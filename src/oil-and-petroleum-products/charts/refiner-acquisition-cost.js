const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'refiner-acquisition-cost';
    let units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'line',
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
                csvURL: appPath + '/oil-and-petroleum-products/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units } });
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
			colors: [Highcharts.eiaColors.blue],
            xAxis: {
                type: 'category',
                startOnTick: true,
                endOnTick: false,
                tickInterval: 60,
				tickWidth: 1,
				labels: {
					formatter: function() {
						return this.value.substring(4);
					}
				}
            },
            yAxis: {
                labels: {
                    format: "{value}"
                },
                tickInterval: 10,
				maxPadding:0
            },
            tooltip: {
                formatter:function () {
                    var pointValue;
					pointValue = this.y.toFixed(2);
					
					return '<b>' + this.point.name + '</b>' + '<br/>' +
						pointValue + ' ' + units.substring(12);
				}
            },
            legend: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
                        chart: {
                            height: 400
                        },
                        xAxis: {
                            labels: {
                                rotation: -45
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
                        }
                    }
                }]
            }
        });
    }
};
