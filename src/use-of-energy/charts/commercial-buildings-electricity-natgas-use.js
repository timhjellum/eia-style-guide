const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'commercial-buildings-electricity-natgas-use';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'bar',
                spacingBottom: 35,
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
            title: {
                text: '',
				margin: 15
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,

                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ useHTML: true, text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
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
			colors: [Highcharts.eiaColors.brown, Highcharts.eiaColors.blue],
			yAxis: {
				title: {
					enabled: false
				},
				labels: {
					format: '{value:,.0f}',
					align: 'right',
				}
			},
			xAxis: {
				reversed: false,
				labels: {
					style: {
						textOverflow: 'none',
						lineHeight: '12px'
					}
				}
			},
			series: [{
				dataSorting: {
					enabled: false,
					matchByName: true,
					sortKey: 'this.points[i].total'
				}
			}],
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/> " + Highcharts.numberFormat(this.y, 0) + "</span> " + units;
                }
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},

					chartOptions: {
						chart: {
							height: 700
						}
					}
				},
				{
					condition: {
						minWidth: 451,
						maxWidth: 667
					},

					chartOptions: {
						chart: {
							height: '80%'
						}
					}
				},
				{
					condition: {
						minWidth: 668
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
