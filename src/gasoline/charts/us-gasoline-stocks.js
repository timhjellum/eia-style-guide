const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'us-gasoline-stocks';
    var units = '';

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                type: 'arearange',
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
                csvURL: appPath + '/gasoline/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                parsed : function(columns) {
                    console.log(columns);
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    units = parsedCSV[1][0];
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    this.chart.credits.update({ text: parsedCSV[2][0] + '<br>' + parsedCSV[3][0] });
                    this.chart.yAxis[0].update({ softMin: 170 });
                    
                    var headerRow = parsedCSV[this.chart.data.options.startRow];
                    var nameSplit = headerRow[2].split(' ');
                    this.chart.series[1].update({name : nameSplit[0] + ' ' + nameSplit[1]});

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
                dateTimeLabelFormats: {
                    month: '%b-%Y'
                },
                startOnTick: true,
                endOnTick: false,
                tickPositioner: function () {
                    var ticks = [],
                        minDate,
                        maxDate,
                        tickDate;

                    ticks.info = this.tickPositions.info;

                    if (this.dataMin !== null && this.dataMax !== null) {
                        minDate = new Date(this.dataMin);
                        maxDate = new Date(this.dataMax);

                        for (
                            tickDate = new Date(Date.UTC(minDate.getUTCFullYear(), minDate.getUTCMonth()));
                            tickDate < maxDate;
                            tickDate = new Date(Date.UTC(tickDate.getUTCFullYear(), tickDate.getUTCMonth() + 3))) {
                            ticks.push(tickDate.valueOf());
                        }
                    }

                    return ticks;
                }
            },
            series: [
                {
                    type: 'line',
                    name: '',
                    data: [],
                    color: Highcharts.eiaColors.blue,
                    zIndex: 1
                },
                {
                    data: [],
                    name: '',
                    lineWidth: 0,
                    color: Highcharts.eiaColors.lightGrey,
                    zIndex: 0
                }
            ],
            yAxis: {
                tickInterval: 30,
                labels: {
                    format: "{value}"
                }
            },
            tooltip: {
                shared: true,
                formatter: function () {
                    return this.points.reduce(function (s, point) {
                        var pointValue, pointChar;
                        if (point.point.low) {
                            pointValue = point.point.low.toFixed(2) + ' - ' + point.point.high.toFixed(2);
                            pointChar = ' \u25CF\u2004\u2009';
                        }
                        else {
                            pointValue = point.y.toFixed(2);
                            pointChar = '\u25AC\u2009\u2009';
                        }
                        return s + '<br/><span style="font-size: 16px; color:' + point.series.color + '">' + pointChar + '</span><b>' + point.series.name + ':</b> ' +
                            pointValue + ' ' + units;
                    }, '<b>' + Highcharts.dateFormat('%b-%d-%Y', this.x) + '</b>');
                }
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 450
                    },
                    chartOptions: {
						chart: {
							height: 500
                        },
                        xAxis: {
                            labels: {
                                rotation: -45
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
							height: '65%'
						}
					}
				}]
            }
        });
    }
};
