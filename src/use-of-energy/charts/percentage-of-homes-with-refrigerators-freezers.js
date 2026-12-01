const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'percentage-of-homes-with-refrigerators-freezers';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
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
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 3,
                firstRowAsNames: true,
                complete: function (options) {
                    var point = {};
                    if (options.series.length > 0) {
                        for (var i = 0; i < options.series[0].data.length; i++) {
                            point = { name: options.series[0].data[i][0], y: options.series[0].data[i][1] };
                            options.series[0].data[i] = point;
                            switch (i) {
                                case 0:
                                    options.series[0].data[i] = {};
                                    break;
                                case 1:
                                    point.color = Highcharts.eiaColors.green;
                                    break;
                                case 2:
                                    point.color = Highcharts.eiaColors.green;
                                    break;
                                case 3:
                                    point.color = Highcharts.eiaColors.green;
                                    break;
                                case 4:
                                    options.series[0].data[i] = {};
                                    break;
                                case 6:
                                    point.color = Highcharts.eiaColors.blue;
                                    break;
                                case 7:
                                    point.color = Highcharts.eiaColors.blue;
                                    break;
                                case 8:
                                    point.color = Highcharts.eiaColors.blue;
                                    break;
                            }
                        }
                    }
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[2][0], style: { color: Highcharts.eiaColors.green } } });
                    this.chart.yAxis[1].update({ title: { text: parsedCSV[2][1], style: { color: Highcharts.eiaColors.blue } } });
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
            xAxis: {
                labels: {
                    enabled: true
                }
            },
            yAxis: [{
                tickInterval: 10,
                min: 0,
                max: 100,
                color: Highcharts.eiaColors.blue,
                labels: {
                    format: '{value}%',
                    style:
                    {
                        color: Highcharts.eiaColors.green
                    }
                }
            },
            {
                tickInterval: 10,
                min: 0,
                max: 100,
                opposite: true,
                labels: {
                    format: '${value}',
                    style:
                    {
                        color: Highcharts.eiaColors.blue
                    }
                }
            }],
            tooltip: {
                formatter: function () {
                    var format = '<b>' + this.key + '</b>:';
                    this.color === Highcharts.eiaColors.blue ? format += '$' + this.y.toFixed(0) : format += this.y.toFixed(0) + '%';
                    return format;
                }
            },
            series: [
                {
                    type: 'column',
                    name: 'chart1',
                    id: 'chart1',
                    data: []
                },
                {
                    type: 'column',
                    name: 'chart2',
                    id: 'chart2',
                    data: []
                }
            ],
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
