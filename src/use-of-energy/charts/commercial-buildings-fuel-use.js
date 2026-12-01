const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'commercial-buildings-fuel-use';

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
                text: ''
            },
			subtitle: {
				useHTML: true,
				floating: true,
				align: "center",
				verticalAlign: 'middle',
				y: 40
			},
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 7,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
					var middleLabel = '<span style="font-weight: bold; font-size: 18px">' + parsedCSV[1][0] + '</span><br><span style="font-weight:bold">' + parsedCSV[1][1] + '</span><br><span style="">' + parsedCSV[2][0] + '</span>';
                    this.chart.title.update({ useHTML: true, text: '<span>' + parsedCSV[0][0] + '</span><br><span style="color:#888;font-weight:bold;font-size:12px;">' + parsedCSV[0][1] + '</span>'});
                    this.chart.subtitle.update({ text: middleLabel });
                    this.chart.credits.update({ text: parsedCSV[3][0] + '<br>' + parsedCSV[4][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[5][0],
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
                    dataLabels: {
                        useHTML: true,
                        enabled: true,
                        format: "<strong>{point.name}</strong><br/>{point.percentage:.0f}%",
                        //distance: 10,
						y: -8,
                        color: Highcharts.eiaColors.darkGrey,
                        style: {
                            "fontSize": "12px"
                        }
                    },
					innerSize: '70%'
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/> " + Math.round(this.percentage) + " %</span>";
                }
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},
					
					chartOptions: {
						chart: {
							height: 510
						},
						title: {
							margin: 10
						},
						subtitle: {
							y: 0
						},
						plotOptions: {
							pie: {
								size: '100%',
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
							height: '75%'
						},
						title: {
							margin: 5
						},
						subtitle: {
							y: 40
						},
						plotOptions: {
							pie: {
								size: '70%',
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
