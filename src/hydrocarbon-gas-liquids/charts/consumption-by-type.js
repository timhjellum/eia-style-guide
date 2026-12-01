const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'consumption-by-type';
    var units = '';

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
                csvURL: appPath + '/hydrocarbon-gas-liquids/charts/consumption-by-type.csv',
                startRow: 5,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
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
			colors: [Highcharts.eiaColors.brown, Highcharts.eiaColors.blue, Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.yellow, Highcharts.eiaColors.green, Highcharts.eiaColors.red],
            xAxis: {
                labels: {
                    format: "{value}"
                }
            },
            yAxis: {
				reversedStacks:false,
                tickInterval: 0.5,
                labels: {
                    format: "{value:.2f}"
                }
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: false
                    }
                }
            },
            tooltip: {
                shared: true,
                useHTML: true,
                formatter: function () {
                    let html = "<b>" + this.points[0].key + "</b><br/>";
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ': </b><span>' + value.y.toFixed(2) + ' ' + units + '</span><br/>';
                    });
                    return html;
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
