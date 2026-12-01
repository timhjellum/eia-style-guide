const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'annual-prices-delivered-end-use-sectors';
    var min, max;
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'line',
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
                csvURL: appPath + '/coal/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    units = parsedCSV[1][0];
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
                },
                parsed: function () {
                    if (this.columns.length > 0) {
                        if (this.columns.length > 0) {
                            min = Math.min.apply(null, this.columns[0]);
                            max = Math.max.apply(null, this.columns[0]);
                        }
                    }
                }
            },
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow],
            xAxis: {
                labels: {
                    format: "{value}",
                },
                min: min,
                max: max,
                tickInterval: 1,
            },
            yAxis: {
                tickInterval: 20,
				maxPadding: 0.01,
                labels: {
                    format: "${value:.2f}"
                }
            },
            tooltip: {
                shared: true,
                useHTML: true,
                formatter: function () {
                    var html = '<b>' + this.x + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ':</b> $' + value.y.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' ' + units + '<br/>';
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
							height: 400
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
