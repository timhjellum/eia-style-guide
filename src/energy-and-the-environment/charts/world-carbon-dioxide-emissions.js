const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'world-carbon-dioxide-emissions';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'scatter',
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
                csvURL: appPath + '/energy-and-the-environment/charts/' + elementId + '.csv',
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
                tickInterval: 50,
                startOnTick: true,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: [
                {
                    labels: {
                        format: "{value}",
						style: { "color": Highcharts.eiaColors.blue }
                    },
					title: {
						style: { "color": Highcharts.eiaColors.blue }
					}
                },
                {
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
                    const name = this.series.name;
                    const units = name.split(' ')[1] === 'emissions' ? 'billion metric tons' : 'parts per million';
                    const yValue = name.split(' ')[1] === 'emissions' ? this.y : this.y.toFixed(2);
                    return '<span><b>' + this.x + '</b><br/><span style="font-size: 18px;color:' + this.color + '">' + '\u2022' + '</span><b> ' + this.series.name.split(' ')[0] + '</b><br/>' + yValue + ' ' + units + '</span>';
                }
            },
			responsive: {
                rules: [{
                    condition: {
                        maxWidth: 400
                    },
                    chartOptions: {
                        chart: {
                            height: 400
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
