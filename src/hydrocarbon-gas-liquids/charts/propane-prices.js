const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'propane-prices';
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    var tickPositions = [];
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
                csvURL: appPath + '/hydrocarbon-gas-liquids/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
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
                },
                parseDate: function (date) {
                    const dateArray = date.split('-');
                    const year = parseInt('20' + (dateArray[0].length === 1 ? '0' + dateArray[0] : dateArray[0]));
                    const month = monthNames.indexOf(dateArray[1]);
                    return Date.UTC(year, month, 1, 0, 0, 0);
                },
                parsed: function () {
                    for (var i = 1; i < this.columns[0].length; i++) {
                        const year = new Date(this.columns[0][i]).getUTCFullYear();
                        const month = new Date(this.columns[0][i]).getUTCMonth();
                        if (month === 3 || month === 9)
                            tickPositions.push(Date.UTC(year, month, 1, 0, 0, 0));
                    }
                }
            },
            xAxis: {
                tickPositions: tickPositions,
                tickInterval: 24 * 3600 * 1000 * 180,
                type: 'datetime',
                labels: {
                    enabled: true,
                    useHTML: true,
                    rotation: -45,
                    formatter: function () {
                        const date = new Date(this.value);
                        const month = monthNames[date.getUTCMonth()];
                        const year = date.getUTCFullYear();
                        return month + "-" + year;
                    }
                }
            },
            yAxis: {
                tickInterval: .5,
                labels: {
                    format: "${value:.2f}"
                }
            },
            plotOptions: {
                line: {
                }
            },
            tooltip: {
                shared: true,
                useHTML: true,
                formatter: function () {
                    const m = monthNames[new Date(this.points[0].x).getUTCMonth()];
                    const y = new Date(this.points[0].x).getUTCFullYear();
                    var html = "<b>" + m + "-" + y + "</b><br/>";
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ': </b><span>$' + value.y.toFixed(2) + ' ' + units + '</span><br/>';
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
