const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'major-energy-sources-used-in-commercial-buildings';
    var categories = [];

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'bar',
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
			title: {
				margin: 5
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 3,
                firstRowAsNames: false,
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] });
                    for (var i = 3; i < parsedCSV.length - 1; i++) {
                        categories.push(parsedCSV[i][0] + " (" + parsedCSV[i][1] * 100 + "%)");
                    }
                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[2][0],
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
			colors: [Highcharts.eiaColors.yellow, Highcharts.eiaColors.blue, Highcharts.eiaColors.green, Highcharts.eiaColors.grey],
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
                gridLineWidth: 0 // no vertical gridlines
            },
            plotOptions: {
                bar: {
                    grouping: false,
                    colorByPoint: true,
                    dataLabels: {
                        enabled: true,
                        inside: true,
                        align: "left",
                        verticalAlign: "top",
                        y: -20,
                        style: {
                            "textOutline": "none",
                            "fontWeight": "bold"
                        },
                        crop: false,
                        overflow: "allow",
                        formatter: function () {
                            // converts to a percentage of the whole
                            return '<span style="color: ' + this.point.color + '">' + this.point.category + '</span>';
                        }
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return this.x;
                }
            },
            legend: {
                enabled: false
            },
			responsive: {
                rules: [{
                    condition: {
                        maxWidth: 400
                    },
                    chartOptions: {
						chart: {
							height: 350
						}
                    }
                },
				{
					condition: {
						minWidth: 451
					},
					
					chartOptions: {
						chart: {
							height: '50%'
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
