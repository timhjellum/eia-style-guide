const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'average-monthly-prices';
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
                csvURL: appPath + '/gasoline/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    units = parsedCSV[1][0];
                    this.chart.yAxis[0].update({ title: { text: units } });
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
                type: 'category',
                startOnTick: true,
                endOnTick: false,
                tickInterval: 12,
                tickWidth: 1,
                labels: {
                    rotation: -45
                }
            },
            yAxis: {
                allowDecimals: true,
                min: 0,
				maxPadding: 0.01,
                tickInterval: 0.25,
                labels: {
                    format: "${value:.2f}"
                }
            },
            tooltip: {
                shared: true,
                formatter: function () {
                    var toolTip = '<b>'+this.points[0].key+'</b><br/>';
                    toolTip += '<span style="font-size: 16px; color:' + this.points[0].series.color + '">' + '\u25AC\u2009\u2009' + '</span>';
                    toolTip += '<b>'+this.points[0].series.name+':</b> $'+this.points[0].y.toFixed(2)+' '+units+'<br/>';
                    toolTip += '<span style="font-size: 16px; color:' + this.points[1].series.color + '">' + '\u25AC\u2009\u2009' + '</span>';
                    toolTip += '<b>'+this.points[1].series.name+':</b> $'+this.points[1].y.toFixed(2)+' '+units+'<br/>';
                    return toolTip;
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
