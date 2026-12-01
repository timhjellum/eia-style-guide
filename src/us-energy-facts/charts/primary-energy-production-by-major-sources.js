const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'primary-energy-production-by-major-sources';
    let units = '';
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
                csvURL: appPath + '/us-energy-facts/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: false,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units } });
                    /*this.chart.xAxis[0].update({ categories: parsedCSV[5] });*/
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.red, Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.brown, Highcharts.eiaColors.lightOrange, Highcharts.eiaColors.green, Highcharts.eiaColors.purple, Highcharts.eiaColors.lightBlue, Highcharts.eiaColors.yellow],
            xAxis: {
                labels: {
                    enabled: true
                }
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        format: '{point.y:.1f}',
                    },
                    grouping: false,
					colorByPoint: true
                }
            },
            yAxis: {
                tickInterval: 5,
                labels: {
                    format: '{value}'
                }
            },
            tooltip: {
                formatter: function () {
                    return '<b>' + this.key + '</b><br/>' + this.y.toFixed(1) + ' ' + units;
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
							height: 450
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
