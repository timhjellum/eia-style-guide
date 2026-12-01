const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'residential-propane-consumption-by-census-region';
    var units = '';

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
				margin: 5
            },
			credits: {
                enabled: true,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
            data: {
                csvURL: appPath + '/hydrocarbon-gas-liquids/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: false,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
                    units = ' ' + parsedCSV[1][0].split(' ')[3] + ' ' + parsedCSV[1][0].split(' ')[4];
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow],
            plotOptions: {
                pie: {
                    startAngle: 70,
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br/>{point.percentage:.0f}%",
                        distance: 30,
                        color: Highcharts.eiaColors.darkGrey,
                        style: {
                            "fontSize": "12px"
                        }
                    },
                    label: {
                        onArea: true
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    const calculation = (parseFloat(this.y) / 1000).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    return "<span><b>" + this.key + "</b><br/>" + Math.round(this.percentage) + "%<br/>" + parseFloat(calculation).toFixed(2) + units + "</span>";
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
