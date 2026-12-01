const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'dry-natgas-production-by-source-refcase';
    var units = '';
    var projectionLine;

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'area',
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
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 6,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    units = parsedCSV[1][0];
                    projectionLine = parsedCSV[4][1];
					this.chart.xAxis[0].update(
						{ 
							plotLines: [
								{
									id: 'Divider',
									color: Highcharts.eiaColors.lightGrey,
									value: projectionLine,
									width: 1,
									label: {
										text: projectionLine,
										rotation: 360,
										x: -15,
										y: -5,
										style: {
											color: Highcharts.eiaColors.darkGrey
										}
									},
									zIndex: 8
								}
							],
							plotBands: [
								{
									id: 'History',
									from: parsedCSV[4][0],
									to: projectionLine,
									color: '#ffffff',
									label: {
										text: 'history',
										align: 'center',
										y: -5,
										style: {
											color: Highcharts.eiaColors.darkGrey
										}
									}
								},
								{
									id: 'Projections',
									from: projectionLine,
									to: parsedCSV[4][2],
									color: '#ffffff',
									label: {
										text: 'projections',
										align: 'center',
										y: -5,
										style: {
											color: Highcharts.eiaColors.darkGrey
										}
									}
								}
							]
						}
					);
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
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
			colors: [Highcharts.eiaColors.green, Highcharts.eiaColors.brown, Highcharts.eiaColors.red, Highcharts.eiaColors.blue, Highcharts.eiaColors.darkBrown, Highcharts.eiaColors.yellow],
            xAxis: {
                labels: {
                    format: "{value}",
                    type: 'datetime'
                },
                tickInterval: 5,
                startOnTick: true,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: {
                tickInterval: 10,
                labels: {
                    format: "{value:,.0f}"
                },
				title: {
					reserveSpace: false,
					align: 'high',
					rotation: 0,
					textAlign: 'left',
					offset: 0,
					y: -20
				}
            },
            plotOptions: {
                area: {
                    stacking: 'normal',
                }
            },
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var html = '<b>' + this.x + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + Highcharts.numberFormat(value.y, 2) + ' ' + units + '<br/>';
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
                                rotate: -45
                            }
                        }
                    }
                },{
                    condition: {
                        minWidth: 451
                    },
                    chartOptions: {
						chart: {
							height: '65%'
						},
                        xAxis: {
                            labels: {
                                rotate: 0
                            }
                        }
                    }
                }]
            }
        });
    }
};
