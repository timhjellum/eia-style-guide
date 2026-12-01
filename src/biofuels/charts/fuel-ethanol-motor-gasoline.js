const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'fuel-ethanol-motor-gasoline';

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
                csvURL: appPath + '/biofuels/charts/' + elementId + '.csv',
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
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    this.chart.yAxis[1].update({ title: { text: parsedCSV[2][0] } });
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
            xAxis: {
                labels: {
                    format: "{value}"
                },
                startOnTick: false,
                tickInterval: 5,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: [
                {
                    maxPadding: 0,
					tickInterval: 1,
					alignTicks: false,
                    labels: {
                        format: "{value}",
						style: { "color": Highcharts.eiaColors.blue }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.blue }
					}
                },
                {
                    tickInterval: 2,
					maxPadding: 0,
					alignTicks: false,
                    gridLineColor: 'none',
                    opposite: true,
                    labels: {
                        format: "{value:.0f}%",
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
                    var html = '<b>' + this.x + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>';
                        if (value.series.name.charAt(0) === 'f') { // starts with c for consumption, the first series
                            html += value.series.name + ':</b> ' + value.y.toFixed(2) + ' billion gallons<br/>';
                        } else {
                            html += value.series.name + ":</b> " + value.y.toFixed(1) + ' ' + value.series.name.split(' ')[0] + " <br/>";
                        }
                    });
                    return html;
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 400
                    },
                    chartOptions: {
						chart: {
							height: 450
						},
                        xAxis: [
                            {
                                labels: {
                                    rotation: -45
                                },
                                tickInterval: 10,
                                startOnTick: true,
                            }
                        ],
                        yAxis: [
                            {
                                title: {
                                    align: 'middle',
                                    style:{
                                        fontSize:'10px',
                                        wordwrap: 'break-word',
                                        width:'150px'
                                    },
									rotation: 90
                                }
                            },
                            {
                                title: {
                                    align: 'middle',
                                    style:{
                                        fontSize:'10px',
                                        wordwrap: 'break-word',
                                        width:'150px'
                                    },
                                    rotation: 90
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
						},
						yAxis: [
                            {
                                title: {
                                    style:{
                                        width:'300px'
                                    }
                                }
                            },
                            {
                                title: {
                                    style:{
                                        width:'300px'
                                    }
                                }
                            }
                        ]
					}
				}]
            }
        });
    }
};
