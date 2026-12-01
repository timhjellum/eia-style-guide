const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'monthly-shale-production';
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'area',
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
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
                    if (options.series.length > 0) {
                        options.series[11].color = Highcharts.eiaColors.lightGrey;
                        options.series[10].color = Highcharts.eiaColors.red;
                        options.series[9].color = Highcharts.eiaColors.lightBrown;
                        options.series[8].color = Highcharts.eiaColors.lightGreen;
                        options.series[7].color = Highcharts.eiaColors.lightYellow;
                        options.series[6].color = Highcharts.eiaColors.lightRed;
                        options.series[5].color = Highcharts.eiaColors.brown;
                        options.series[4].color = Highcharts.eiaColors.blue;
                        options.series[3].color = Highcharts.eiaColors.darkBlue;
                        options.series[2].color = Highcharts.eiaColors.orange;
                        options.series[1].color = Highcharts.eiaColors.yellow;
                        options.series[0].color = Highcharts.eiaColors.green;
                    }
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
                }
            },
            xAxis: {
                type: 'datetime',
                labels: {
                    enabled: true,
                    useHTML: true,
                    step: 2,
                    formatter: function () {
                        const date = new Date(this.value);
                        return date.getUTCFullYear();
                    }
                },
                // using simply startOnTick + min/maxPadding to get chart to start at 0 did not work, even in conjunction with tickInterval,
                // so I'm using tickPositioner to place the labels properly
                tickPositioner: function () {
                    const dateMin = this.dataMin;
                    const dateMax = this.dataMax;
                    const positions = [];
                    for (let position = dateMin; position <= dateMax; position += 1000 * 60 * 60 * 24 * 365 * 1.01) {  // increment in 1 year periods
                        // slightly >1 to get the intervals perfect (365.25 days in year on avg)
                        positions.push(position);
                    }
                    return positions;
                },
                // startOnTick: true,
                minPadding: 0,
                maxPadding: 0
            },
            yAxis: {
                tickInterval: 5,
                maxPadding: 0,
                labels: {
                    format: "{value}"
                }
            },
            plotOptions: {
                area: {
                    stacking: 'normal',
                }
            },
            tooltip: {
                useHTML: true,
                shared: true,
                formatter: function () {
                    const date = new Date(this.x);
                    var html = '<b>' + monthNames[date.getUTCMonth()] + '-' + date.getUTCFullYear() + '</b><br/>';
                    this.points.filter(function (value) {
                        html += '<span style="font-size: 16px;color:' + value.series.color + '">' + '\u25CF\u2009\u2009' + '</span><b>' + value.series.name + ':</b> ' + Highcharts.numberFormat(value.y, 2) + ' ' + units + '<br/>';
                    });
                    return html;
                }
            },
            legend: {
                reversed: true
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
						chart: {
							height: 550
						},
                        yAxis: {
                            tickInterval: 10
                        }
                    }
                },{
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
