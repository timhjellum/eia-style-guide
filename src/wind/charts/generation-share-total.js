const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'generation-share-total';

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
                csvURL: appPath + '/wind/charts/' + elementId + '.csv',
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
					distance: 10
                },
                showLastLabel: true,
                startOnTick: true,
                tickPositioner: function () {
                    const dateMin = this.dataMin;
                    const dateMax = this.dataMax;
                    const positions = [];
                    for (let position = dateMin; position <= dateMax; position += 4) { // increment in 10 year periods
                        positions.push(position);
                    }
                    return positions;
                }
            },
            yAxis: [
                {
                    labels: {
                        format: "{value}",
						style: { "color": Highcharts.eiaColors.blue }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.blue }
					},
					/*maxPadding: 0,*/
					tickInterval: 50,
					alignTicks: false
                },
                {
                    opposite: true,
                    labels: {
                        format: "{value:.0f}%",
						style: { "color": Highcharts.eiaColors.brown }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.brown }
					},
					tickInterval: 0.5,
					/*maxPadding: 0,*/
					alignTicks: false,
                    gridLineColor: 'none'
                }
            ],
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var html = '<b>' + this.x + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + value.y
                        if (value.series.name === "generation") {
                            html += ' ' + value.series.yAxis.axisTitle.textStr + '<br/>';
                        } else {
                            html += '%<br/>';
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
							height: 400
						},
						yAxis: [
							{
								tickInterval: 50
							},
							{
								tickInterval: 1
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
								tickInterval: 50
							},
							{
								tickInterval: 0.5
							}
						]
					}
				}]
            }
        });
    }
};
