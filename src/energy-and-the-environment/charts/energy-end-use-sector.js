const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'energy-end-use-sector';
    let units = '';
    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'column',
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
                csvURL: appPath + '/energy-and-the-environment/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });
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
            colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.yellow],
            xAxis: {
                labels: {
                    format: "{value}",
                },
                tickMarkPlacement: "between",
                tickWidth: 1
            },
            yAxis: {
                maxPadding: 0,
                tickInterval: 5,
                labels: {
                    format: "{value}"
                },
				reversedStacks: false
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: true,
                        format: "{point.y:.1f}",
                        style: {
                            color: Highcharts.eiaColors.darkGrey,
                            "textOutline": "none",
                            "fontWeight": 800
                        },
                        y: -3
                    }
                }
            },
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var html = '<b>' + this.points[0].key + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span font-size: 16px; style="color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + value.y.toFixed(0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' ' + units + '<br/>';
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
                            height: 550
                        },
                        plotOptions: {
                            column: {
                                dataLabels: {
                                    style: {
                                        "fontWeight": 800,
                                        "fontSize": "9px"
                                    },
                                    y: -6,
                                    crop: false,
                                    overflow: "allow"
                                }
                            }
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
