const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'transportation-energy-source-fuels';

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
                enabled: false,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
			caption: {
				verticalAlign: 'bottom',
				useHTML: true,
				style: {
					color: '#888',
					fontSize: '11px'
				},
				x: 32,
				y: 33
			},
            title: {
                text: '',
				margin: 5
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 7,
                firstRowAsNames: false,
                complete: function (options) {
                    var point, i;

                    for (i = 0; i < options.series[0].data.length; i++) {
                        point = { name: options.series[0].data[i][0], y: options.series[0].data[i][1] };
                        options.series[0].data[i] = point;
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ useHTML: true, text: parsedCSV[0][0] });
                    this.chart.caption.update({ text: parsedCSV[1][0] + '<br>' + parsedCSV[2][0] + '<br>' + parsedCSV[3][0] + '<br>' + parsedCSV[4][0] + '<br>' + parsedCSV[5][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[6][0],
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow, Highcharts.eiaColors.red, Highcharts.eiaColors.darkBrown],
            plotOptions: {
                pie: {
					size: '85%',
                    startAngle: 0,
                    dataLabels: {
                        enabled: true,
						useHTML: true,
                        format: "<strong>{point.name}</strong><br/>{point.percentage:.0f}%",
                        distance: 30,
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
                    return "<span><b>" + this.key + "</b><br/> " + Math.round(this.percentage) + "%</span>";
                }
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},

					chartOptions: {
						chart: {
							height: 540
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
							useHTML: true
						}
					}
				},
				{
					condition: {
						minWidth: 451
					},

					chartOptions: {
						chart: {
							height: '75%'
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
