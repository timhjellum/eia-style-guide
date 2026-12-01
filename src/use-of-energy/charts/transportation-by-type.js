const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'transportation-by-type';
    var categories = [];

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'bar',
                spacingBottom: 40,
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
				margin: 15
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] + '<br>' + parsedCSV[2][0]});
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[3][0],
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
			colors: [Highcharts.eiaColors.darkPurple, Highcharts.eiaColors.lightBlue, Highcharts.eiaColors.lightGreen, Highcharts.eiaColors.darkBrown, Highcharts.eiaColors.lightPurple, Highcharts.eiaColors.blue, Highcharts.eiaColors.darkGreen, Highcharts.eiaColors.brown, Highcharts.eiaColors.lightBrown],
            xAxis: {
                categories: categories,
                labels: {
                    enabled: false
                }
            },
            yAxis: {
                tickWidth: 0,
                labels: {
                    enabled: false
                },
                title: {
                    enabled: false
                },
                gridLineColor: "none" // no vertical gridlines
            },
            plotOptions: {
                bar: {
                    grouping: false,
					pointPadding: 0,
					groupPadding: 0,
                    colorByPoint: true,
                    dataLabels: {
                        enabled: true,
                        inside: true,
                        align: "left",
                        verticalAlign: "top",
                        style: {
                            "textOutline": "none",
                            "fontWeight": "bold"
                        },
                        crop: false,
                        overflow: "allow",
                        formatter: function () {
                            // converts to a percentage of the whole
                            return this.y >= 1 ? '<span style="color: ' + this.point.color + '">' + this.point.name + ' ' + Highcharts.numberFormat(this.point.y, 0) + '%</span>' :'<span style="color: ' + this.point.color + '">' + this.point.name + ' &lt;1%</span>' ;
                        }
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return this.y >= 1 ? '<b>' + this.key + '</b><br/>' + Highcharts.numberFormat(this.y, 0) + '%' : '<b>' + this.key + '</b><br/>&lt;1%';
                }
            },
            legend: {
                enabled: false
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},

					chartOptions: {
						chart: {
							height: 540
						},
						plotOptions: {
                            bar: {
                                dataLabels: {
                                    y: -21,
                                    style: {
                                        "fontSize": "14px"
                                    }
                                }
                            },
                            series: {
                                pointWidth: 18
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
                            height: '70%'
                        },
                        plotOptions: {
                            bar: {
                                dataLabels: {
                                    y: -21,
                                    style: {
                                        "fontSize": "14px"
                                    }
                                }
                            },
                            series: {
                                pointWidth: 18
                            }
                        }
                    }
				}]
            }
        });
    }
};
