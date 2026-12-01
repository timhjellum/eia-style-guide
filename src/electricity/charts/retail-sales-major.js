const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'retail-sales-major';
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
                csvURL: appPath + '/electricity/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units } });
                    this.chart.xAxis[0].update({ categories: parsedCSV[5] });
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
            xAxis: {
                labels: {
                    enabled: true
                }
            },
            plotOptions: {
                column: {
                    grouping: false
                },
				colorByPoint: true
            },
            yAxis: {
                tickInterval: 300,
                labels: {
                    format: '{value:,.0f}'
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    const value = this.y.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); // format with comma separator for thousands place
                    return '<b>' + this.key + '</b><br/>' + value + ' ' + units;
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
							height: 365
						}
                    }
                },
				{
					condition: {
						maxWidth: 667
					},
					
					chartOptions: {
						chart: {
							height: 325
						}
					}
				},
				{
					condition: {
						minWidth: 668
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
