const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'us-energy-used-for-transportation';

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
                startRow: 3,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[2][0],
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
			colors: [Highcharts.eiaColors.brown, Highcharts.eiaColors.blue],
            plotOptions: {
                pie: {
                    startAngle: -100,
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
							height: 410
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
