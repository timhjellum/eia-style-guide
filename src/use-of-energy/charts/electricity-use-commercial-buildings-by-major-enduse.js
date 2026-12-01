const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'electricity-use-commercial-buildings-by-major-enduse';
    var units;

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                },
                type: 'column',
                spacingBottom: 25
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
                startRow: 5,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    units = parsedCSV[1][0];
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br/>' + parsedCSV[3][0] });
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow, Highcharts.eiaColors.red, Highcharts.eiaColors.darkBrown, Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.grey, Highcharts.eiaColors.extraLightBlue, Highcharts.eiaColors.extraLightGreen],
            xAxis: {
                labels: {
                    enabled: true,
                    x:-15
                }
            },
            yAxis: [{
                tickInterval: 50,
                labels: {
                    format: '{value:,.0f}'
                }
            }],
            tooltip: {
                formatter: function () {
                    var unitsSplit = units.split(' ');
                    unitsSplit.splice(0, 3);
                    return '<b>' + this.key + '</b>: ' + this.y + ' ' + unitsSplit.join(' ');
                }
            },
            legend: {
                enabled: false
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        crop: false,
                        overflow: 'allow',
                        formatter: function () {
                            var sum = 0;
                            for (var i = 0; i < this.series.processedYData.length; i++) {
                                if (this.series.processedYData[i]) {
                                    sum += parseInt(this.series.processedYData[i]);
                                }
                            }
                            return ((this.y * 100) / sum).toFixed(0) + '%';
                        },
						style: {
							color: Highcharts.eiaColors.darkGrey
						}
                    },
					colorByPoint: true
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
                        xAxis: {
                            labels: {
                                x: 0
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
