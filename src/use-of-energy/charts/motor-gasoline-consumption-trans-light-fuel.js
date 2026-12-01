const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'motor-gasoline-consumption-trans-light-fuel';
    var units = '';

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
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
                    if (options.series.length > 0) {
                        options.series[0].yAxis = 0;
                        options.series[1].yAxis = 1;
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0] + "," + parsedCSV[1][1];
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    this.chart.yAxis[1].update({ title: { text: parsedCSV[1][1] } });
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown],
            xAxis: {
                labels: {
                    format: "{value}",
                },
                tickInterval: 5,
                startOnTick: true,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: [
                {
                    min: 0,
                    tickInterval: 50,
                    labels: {
                        format: "{value}",
						style: { "color": Highcharts.eiaColors.blue }
                    }, 
					title: {
						style: { "color": Highcharts.eiaColors.blue }
					}
                },
                {
                    min: 0,
                    tickInterval: 5,
                    opposite: true,
                    labels: {
                        format: "{value}",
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
                    var index = 0;
                    if (this.points[0].series.name === "light-duty vehicle fuel economy") {
                        index = 1;
                    }
                    const yItem = this.y.toFixed(2) + " " + units.split(',')[index];
                    return '<span>' + this.x + '<br/><span style="font-size: 16px;color:' + this.points[0].color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + this.points[0].series.name + '</b><br/>' + yItem + '</span><br/><span style="font-size: 16px;color:' + this.points[1].color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + this.points[1].series.name + '</b><br/>' + yItem + '</span>';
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
