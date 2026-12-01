const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'commercial-buildings-electricity-end-uses';
    var units;

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                spacingBottom: 25,
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                },
                type: 'bar'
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
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span>' });
                    units = parsedCSV[1][0];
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
			/*colors: [Highcharts.eiaColors.yellow, Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.red],*/
            xAxis: {
                labels: {
                    enabled: true,
                    format: '{value}'
                },
				reversed: true,
                type: 'category'
            },
            yAxis: [{
				title: {
					enabled: false
				},
                labels: {
                    format: '{value:,.0f}'
                }
				
            }],
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    var format = '<b>' + this.points[0].key + '</b><br/>';
                    for (var i = 0; i < this.points.length; i++) {
                        format += '<span style="font-size: 16px;color:' + this.points[i].color + '">\u25CF\u2009\u2009</span><b>' + this.points[i].series.name + ':</b>  <span>' + Highcharts.numberFormat(this.points[i].y) + ' ' + units + ')\</span><br/>';
                    }
                    return format;
                }
            },
            legend: {
                enabled: true,
            },
			series: [{
				dataSorting: {
					enabled: true,
					matchByName: true,
					sortKey: 'this.points[i].total'
				}
			}],
            plotOptions: {
                bar: {
                    stacking: 'normal'
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
                        chart: {
                            height: 600
                        },
                        plotOptions: {
                            column: {
                                dataLabels: {
                                    enabled: false
                                }
                            }
                        }
                    }
                },{
                    condition: {
						minWidth:451,
                        maxWidth: 668
                    },
                    chartOptions: {
                        chart: {
                            height: 550
                        },
                        plotOptions: {
                            column: {
                                dataLabels: {
                                    enabled: false
                                }
                            }
                        }
                    }
                },
                {
                    condition: {
                        minWidth: 669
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
