const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'biofuels-trade-by-type';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'column',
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
                csvURL: appPath + '/biofuels/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
				parsed: function (columns) {
					for (let i = 0; i < columns.length; i++) {

						if(columns[i][0] === 'ethanol exports' || columns[i][0] === 'biodiesel exports'){
							for (let j = 1; j < columns[i].length; j++) {
								if(columns[i][j]){
									columns[i][j] *= -1;
								}
							}
						}
					};
				},
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);

                    units = parsedCSV[1][0];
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
                }
            },
			colors: [Highcharts.eiaColors.yellow, Highcharts.eiaColors.darkYellow, Highcharts.eiaColors.lightBlue, Highcharts.eiaColors.blue, Highcharts.eiaColors.green, Highcharts.eiaColors.darkGrey],
            xAxis: {
                labels: {
                    format: "{value}"
                },
                tickInterval: 1,
                type: 'dateTime',
            },
            yAxis: {
				reversedStacks:false,
				maxPadding: 0.01,
                labels: {
                    format: "{value:.0f}"
                },
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: false
                    }
                }
            },
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    let html = "<b>" + this.points[0].key + "</b><br/>";
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ': </b><span>' + value.y.toFixed(2) + ' ' + units + '</span><br/>';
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
						legend: {
							itemStyle: {
								textOverflow: 'none',
								whiteSpace: 'break-word',
							},
							itemWidth: 125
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
