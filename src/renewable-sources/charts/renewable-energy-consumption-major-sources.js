const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'renewable-energy-consumption-major-sources';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'column',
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
            data: {
                csvURL: appPath + '/renewable-sources/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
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
			colors: [Highcharts.eiaColors.purple, Highcharts.eiaColors.lightGrey, Highcharts.eiaColors.red, Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.lightBlue, Highcharts.eiaColors.green],
            xAxis: {
                labels: {
                    format: "{value}",
                },
                type: 'category',
                tickWidth: 0
            },
            yAxis: {
                max: 100,
                tickInterval: 10,
                labels: {
                    format: "{value}%"
                },
				reversedStacks: false
            },
            plotOptions: {
                column: {
                    stacking: 'normal'
                }
            },
            tooltip: {
                formatter: function () {
                    return '<b>' + this.series.name + '</b><br/>' + '<b>year:</b> ' + this.key + '<br/><b>percentage:</b> ' + this.y.toFixed(2) + '%';
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
						chart: {
							height: 450
						},
						title: {
							margin: 15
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
						title: {
							margin: 20
						}
					}
				}]
            }
        });
    }
};
