const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'nat-gas-consumption-by-sector';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'pie',
                spacingBottom: 30,
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                },
                renderTo: {
                    id: elementId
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
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
                    units = ' ' + parsedCSV[1][0].split(' ')[3] + ' ' + parsedCSV[1][0].split(' ')[4] + ' ' + parsedCSV[1][0].split(' ')[5];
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
            colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow, Highcharts.eiaColors.red],
            subtitle: {
                text: '',
                useHTML: true,
            },
            plotOptions: {
                pie: {
                    startAngle: 0,
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br>{point.percentage:.0f}%",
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
                    return "<span><b>" + this.key + "</b><br/>" + Highcharts.numberFormat(this.percentage, 0) + "%</span><br/>" + Highcharts.numberFormat(this.y, 2) + units;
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
								size: '90%',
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
