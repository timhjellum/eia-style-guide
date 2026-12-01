const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'generation-capacity-generation';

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
                csvURL: appPath + '/nuclear/charts/' + elementId + '.csv',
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown],
            xAxis: {
                labels: {
                    format: "{value}",
                },
                showLastLabel: true,
                startOnTick: true,
                tickPositioner: function () {
                    const dateMin = this.dataMin;
                    const dateMax = this.dataMax;
                    const positions = [];
                    for (let position = dateMin; position <= dateMax; position += 10) { // increment in 10 year periods
                        positions.push(position);
                    }
                    return positions;
                }
            },
            yAxis: [
                {
                    maxPadding: 0,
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
                    tickInterval: 100000,
					maxPadding: 0,
					alignTicks: false,
                    gridLineColor: 'none',
                    opposite: true,
                    labels: {
                        format: "{value:,.0f}",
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
                        const units = value.series.yAxis.axisTitle.textStr.substr(value.series.yAxis.axisTitle.textStr.indexOf(" ") + 1); // store units (text after first space)
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + Highcharts.numberFormat(value.y) + ' ' + units + '<br/>';
                    });
                    return html;
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 320
                    },
                    chartOptions: {
                        chart: {
							height: 500
						},
                        yAxis: [
                            {
                                title: {
                                    style: {
										'fontSize': '11px'
									}
                                }
                            },
                            {
                                title: {
                                    style: {
										'fontSize': '11px'
									}
                                }
                            }
                        ]
                    }
                },
				{
                    condition: {
						minWidth: 321,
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
