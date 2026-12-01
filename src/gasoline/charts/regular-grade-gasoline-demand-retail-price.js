const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'regular-grade-gasoline-demand-retail-price';
    var units = [];

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                spacingBottom: 30,
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                }
            },
			credits: {
                enabled: false,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
			caption: {
				verticalAlign: 'bottom',
				useHTML: true,
				margin: 0,
				style: {
					color: '#888',
					fontSize: '11px'
				},
				x: 32,
				y: 39
			},
            data: {
                csvURL: appPath + '/gasoline/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
                    if (options.series.length > 0) {
                        options.series[0].type = "column";
                        options.series[0].yAxis = 0;
                        options.series[1].type = "line";
                        options.series[1].yAxis = 1;
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    units.push(parsedCSV[1][0], parsedCSV[1][1]);

                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    this.chart.yAxis[1].update({ title: { text: parsedCSV[1][1] } });
                    this.chart.caption.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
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
                    format: '{value}'
                }
            },
            yAxis: [
                {
                    tickInterval: 25,
					softMax: 450,
					alignTicks: false,
					maxPadding: 0.05,
                    labels: {
                        format: "{value}",
						step: 2
                    }
                },
                {
					tickInterval: .25,
					softMax: 4.50,
					linkTo: 0,
					alignTicks: false,
                    labels: {
                        format: "${value:.2f}",
						step: 2
                    },
                    opposite: true
                }
            ],
            tooltip: {
                shared: true,
                useHTML: true,
                formatter: function () {
                    var html = '<b>' + this.points[0].key + '</b><br/>';
                    this.points.filter(function (value) {
                        var symbol = '';
                        var unit = '';
                        if (value.series.name === 'demand') {
                            symbol = '\u25CF\u2004\u2009';
                            unit = units[0];
                            html += '<span style="font-size: 16px;color:' + value.series.color + '">' + symbol + '</span><b>' + value.series.name + ':</b> ' + value.y.toFixed(2) + ' ' + unit + '<br/>';
                        }
                        else {
                            symbol = '\u25AC\u2009\u2009';
                            unit = units[1];
                            html += '<span style="font-size: 16px;color:' + value.series.color + '">' + symbol + '</span><b>' + value.series.name + ':</b> $' + value.y.toFixed(2) + ' ' + unit + '<br/>';
                        }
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
							height: 500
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
