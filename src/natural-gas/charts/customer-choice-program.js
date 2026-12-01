const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'customer-choice-program';
    var percentage = [], values = [];
    var units1 = '', units2 = '';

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
			title: {
				margin: 25
			},
            data: {
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
                    if (options.series.length > 0) {
                        options.series[0].type = "column";
                        options.series[0].yAxis = 0;
                        options.series[1].type = "line";
                        options.series[1].yAxis = 1;
                        for (var i = 0; i < options.series.length; i++) {
                            if (options.series[i].data[0][1] === null) {
                                options.series[i].showInLegend = false;
                            }
                        }
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
					units1 = parsedCSV[1][1];
					units2 = parsedCSV[1][2];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units1 } });
                    this.chart.yAxis[1].update({ title: { text: units2 } });
                    this.chart.caption.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
                    for (var i = 6; i < parsedCSV.length - 1; i++) {
                        values.push(Number(parsedCSV[i][1]));
                        percentage.push(parsedCSV[i][2]);
                    }
                    
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[4][0],
							},
                            exporting: {
								allowHTML: true,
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
                    format: "{value}",
					autoRotation: [0, -45]
                },
                tickInterval: 1,
                type: 'dateTime',
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: [{
                maxPadding: 0,
				alignTicks: false,
				tickInterval: 0.5,
                labels: {
                    format: "{value:.1f}"
                }
            }, {
                gridLineColor: 'none',
				opposite: true,
				maxPadding: 0,
				alignTicks: false,
				tickInterval: 5,
                labels: {
                    format: "{value}%"
                }
            }],
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var html = '<b>' + this.x + '</b><br/>';
                    this.points.filter(function (value) {
                        const legendItem = value.colorIndex === 1 ? '\u25AC\u2009\u2009' : ' \u25CF\u2004\u2009';
                        const sum = value.colorIndex === 1 ? Highcharts.numberFormat(value.y, 0) + '%' : Highcharts.numberFormat(value.y, 2);
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + legendItem + '</span><b>' + value.series.name + ':</b> ' + sum + ' ' + units1 + '<br/>';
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
						},
						title: {
							margin: 35
						}
                    }
                },
				{
					condition: {
						minWidth: 451,
						maxWidth: 666
					},
					
					chartOptions: {
						chart: {
							height: '65%'
						},
						title: {
							margin: 30
						}
					}
				},
				{
					condition: {
						minWidth: 667,
						maxWidth: 667
					},
					
					chartOptions: {
						chart: {
							height: '65%'
						},
						title: {
							margin: 30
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
						},
						title: {
							margin: 35
						}
					}
				}]
            }
        });
    }
};
