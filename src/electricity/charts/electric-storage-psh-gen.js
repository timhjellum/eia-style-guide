const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'electric-storage-psh-gen';
    var units = '';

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
                csvURL: appPath + '/electricity/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
				switchRowsAndColumns: true,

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
			legend: {
				reversed: true
			},
            xAxis: {
                labels: {
                    format: "{value}",
                    type: 'datetime',
                }
            },
            yAxis: {
                labels: {
                    format: "{value:,.0f}"
                },
				reversedStacks: false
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
                    var html = '';
                    this.points.filter(function (value) {
                        const yValue = value.y.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); // format with comma separator for thousands place
                        html += '<span style="color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + yValue + ' ' + units + '<br/>';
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
                        xAxis: {
                            startOnTick: false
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
