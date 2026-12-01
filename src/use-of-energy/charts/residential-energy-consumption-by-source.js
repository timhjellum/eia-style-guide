const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'residential-energy-consumption-by-source';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'area',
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
                        options.series[4].color = Highcharts.eiaColors.yellow;
                        options.series[3].color = Highcharts.eiaColors.green;
                        options.series[2].color = Highcharts.eiaColors.red;
                        options.series[1].color = Highcharts.eiaColors.blue;
                        options.series[0].color = Highcharts.eiaColors.darkBlue;
                        options.series.reverse();
                    }
                },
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
                }
            },
            xAxis: {
                labels: {
                    format: "{value}",
                    type: 'category',
                },
                tickInterval: 5,
                startOnTick: true,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: {
                tickInterval: 2,
                max: 12,
                labels: {
                    format: "{value:,.0f}"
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
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + value.y.toFixed(2) + ' ' + units + '<br/>';
                    });
                    return html;
                }
            },
            legend: {
                reversed: true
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
