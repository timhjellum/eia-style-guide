const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'end-use-consumption-by-housing-type';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'bar',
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
				margin: 15
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br/>' + parsedCSV[3][0] });
                    this.chart.yAxis[0].update({ title: { text: '' } });
                    units = parsedCSV[1][0];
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
			colors: [Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.lightBlue, Highcharts.eiaColors.red, Highcharts.eiaColors.lightRed, Highcharts.eiaColors.extraLightRed, Highcharts.eiaColors.brown],
            plotOptions: {
                series: {
                    stacking: 'normal',
					dataLabels: {
						enabled: true,
						format: '{point.y:.0f}%'
					}
                }
            },
            xAxis: {
                labels: {
                    format: '{value}'
                }
            },
            yAxis: {
                labels: {
                    format: '{value}%'
                },
                max: 100,
                min: 0,
                tickInterval: 20,
				reversedStacks: false
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return '<b>' + this.key + '</b><br/>' + this.series.name + '<br/>' + Highcharts.numberFormat(this.y, 0) + '% ' + units;
                }
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},
					
					chartOptions: {
						chart: {
							height: 550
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
