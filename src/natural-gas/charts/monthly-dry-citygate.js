const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'monthly-dry-citygate';
    let units = '';
    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'line',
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
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 6,
                firstRowAsNames: true,
                complete: function (options) {
                    if (options.series.length > 0) {
                        options.series[0].yAxis = 0;
                        options.series[1].yAxis = 1;
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0] + ',' + parsedCSV[2][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: units.split(',')[0] } });
                    this.chart.yAxis[1].update({ title: { text: units.split(',')[1] + ',' + units.split(',')[2] } });
                    this.chart.credits.update({ text: parsedCSV[3][0] + '<br>' + parsedCSV[4][0] });
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[5][0],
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown],
            xAxis: {
                type: 'category',
                startOnTick: true,
                endOnTick: false,
                tickInterval: 24,
				tickWidth: 1,
				labels: {
					formatter: function() {
						return this.value.substring(4);
					}
				}
            },
            yAxis: [
                {
					maxPadding: 0,
					alignTicks: false,
					tickInterval: 0.5,
                    labels: {
                        format: "{value:.3f}",
						style: { "color": Highcharts.eiaColors.blue }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.blue }
					}
                },
                {

                    gridLineColor: 'none',
                    opposite: true,
					maxPadding: 0,
					alignTicks: false,
					tickInterval: 1.0,
                    labels: {
                        format: "${value:.2f}",
						style: { "color": Highcharts.eiaColors.brown }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.brown }
					}
                }
            ],
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var html = '<b>' + this.points[0].point.name + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ';
                        if (value.series.name.charAt(0) === 'd') { // starts with d for 'dry production', the first series
                            // extracts units from y[0] title
                            html += Highcharts.numberFormat(value.y, 3) + ' ' + units.split(',')[0].substring(13) + '<br/>';
                        } else {
                            // extracts units from y[0] title
                            html += "$" + Highcharts.numberFormat(value.y, 2) + ' ' + (units.split(',')[1] + ',' + units.split(',')[2]).substring(16) + '<br/>';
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
						},
						xAxis: {
							labels: {
								autoRotation: [-45],
								rotation: -45
							}
						},
                        yAxis: [
                            {
                                title: {
                                    style: {
										'fontSize': '11px'
									},
									align: 'middle',
									margin: 8
                                }
                            },
                            {
                                title: {
                                    style: {
										'fontSize': '11px'
									},
									align: 'middle',
									margin: 12,
									rotation: 270
                                }
                            }
                        ]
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
