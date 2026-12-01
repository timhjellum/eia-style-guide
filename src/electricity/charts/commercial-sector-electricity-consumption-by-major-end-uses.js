const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'commercial-sector-electricity-consumption-by-major-end-uses';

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
                csvURL: appPath + '/electricity/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: false,
                
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] + '<br>' + parsedCSV[2][0] });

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
			colors: [Highcharts.eiaColors.yellow, Highcharts.eiaColors.darkBrown, Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.red, Highcharts.eiaColors.brown, Highcharts.eiaColors.lightGreen, Highcharts.eiaColors.blue],
            series: [
                {}
            ],
            subtitle: {
                text: '',
                useHTML: true,
            },
            plotOptions: {
                pie: {
                    startAngle: 0,
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br/> {point.percentage:.1f}%",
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
                    return "<span><b>" + this.key + "</b><br/>" + this.percentage.toFixed(1) + " %</span>";
                }
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},
					
					chartOptions: {
						chart: {
							height: 508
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
