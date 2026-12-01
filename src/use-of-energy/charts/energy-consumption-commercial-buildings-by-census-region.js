const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'energy-consumption-commercial-buildings-by-census-region';
    var units;

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'bar',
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
			title: {
				margin: 15
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: false,
                complete: function (options) {
                    options.series[0].data.reverse();
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[2][0] });
                    units = parsedCSV[1][0];
                    this.chart.subtitle.update({
                        text: parsedCSV[1][0],
                        style: {
                            color: "#888",
                            fontWeight: "bold",
                            fontSize: "12px"
                        }
                    });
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
            yAxis: {
                tickInterval: 500,
                labels: {
                    format: '{value:,.0f}',
                },
                title: {
                    text: ''
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return '<b>' + this.key + '</b>: ' + Highcharts.numberFormat(this.y) + ' ' + units;
                }
            },
            legend: {
                enabled: false
            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        enabled: true,
                        crop: false,
                        overflow: "allow",
                        formatter: function () {
                            return Highcharts.numberFormat(this.y);
                        },
						style: {
							color: Highcharts.eiaColors.darkGrey
						}
                    }
                }
            },
			responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
						chart: {
							height: 450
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
