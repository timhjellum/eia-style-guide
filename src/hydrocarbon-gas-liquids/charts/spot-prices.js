const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'spot-prices';
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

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

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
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
                    const dateArray = date.split('-'),
                        year = parseInt('20' + dateArray[1]),
                        month = monthNames.indexOf(dateArray[0]);
                    return Date.UTC(year, month, 1, 0, 0, 0);
                }
            },
			colors: [Highcharts.eiaColors.darkGrey, Highcharts.eiaColors.red, Highcharts.eiaColors.yellow, Highcharts.eiaColors.green, Highcharts.eiaColors.blue, Highcharts.eiaColors.grey, Highcharts.eiaColors.brown],
            xAxis: {
                type: 'datetime',
                tickInterval: 1000 * 60 * 60 * 24 * 365,
                dateTimeLabelFormats: {
                    year: '%b-%y'
                },
                labels: {
                    enabled: true,
                    rotation: -45
                }
            },
            yAxis: {
                labels: {
                    format: "${value}"
                },
				title: {
					style: {
						width: '300px'
					}
				},
                tickInterval: 5
            },
            tooltip: {
                shared: true,
                useHTML: true,
                formatter: function () {
                    const m = monthNames[new Date(this.points[0].x).getUTCMonth()];
                    const y = new Date(this.points[0].x).getUTCFullYear();
                    var html = "<b>" + m + "-" + y + "</b><br/>";
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25AC\u2009\u2009' + '</span><b>' + value.series.name + ': </b><span>$' + value.y.toFixed(2) + '</span><br/>';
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
							height: 550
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
