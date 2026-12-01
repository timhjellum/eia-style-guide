const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'carbon-dioxide-emissions-by-major-fuel-type';
    var firstSeries = [];
    var secondSeries = [];

    (function (Highcharts) {
        Highcharts.seriesTypes.pie.prototype.setTitle = function (titleOption) {
            var chart = this.chart,
                center = this.center || (this.yAxis && this.yAxis.center),
                labelBox,
                box,
                format;

            if (center && titleOption) {
                box = {
                    x: chart.plotLeft + center[0] - 0.5 * center[2],
                    y: chart.plotTop + center[1] - 0.5 * center[2],
                    width: center[2],
                    height: center[2]
                };

                format = titleOption.text || titleOption.format;
                format = Highcharts.format(format, this);

                if (this.title) {
                    this.title.attr({
                        text: format
                    });

                } else {
                    this.title = this.chart.renderer.label(format)
                        .css(titleOption.style)
                        .add()
                }
                labelBox = this.title.getBBox();
                titleOption.width = labelBox.width;
                titleOption.height = labelBox.height;
                this.title.align(titleOption, null, box);
            }
        };

        Highcharts.wrap(Highcharts.seriesTypes.pie.prototype, 'render', function (proceed) {
            proceed.call(this);
            this.setTitle(this.options.title);
        });

    }(Highcharts));

    if ($('#' + elementId).length > 0) {

        Highcharts.chart(elementId, {
            chart: {
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                },
                spacingBottom: 20
            },
            title: {
                text: ''
            },
			credits: {
                enabled: true,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
            data: {
                csvURL: appPath + '/energy-and-the-environment/charts/' + elementId + '.csv',
                startRow: 5,
                firstRowAsNames: true,
                complete: function (options) {
                    options.series[0].data = firstSeries;
                    var newSeries = JSON.stringify(options.series[0]);
                    newSeries = JSON.parse(newSeries);
                    newSeries.data = secondSeries;
                    options.series.push(newSeries);
                    var point = '';
                    var i;

                    for (i = 0; i < options.series[0].data.length; i++) {
                        point = { name: options.series[0].data[i][0], y: options.series[0].data[i][1] }
                        options.series[0].data[i] = point;
                        switch (i) {
                            case 0:
                                point.color = Highcharts.eiaColors.green;
                                break;
                            case 1:
                                point.color = Highcharts.eiaColors.yellow;
                                break;
                            case 2:
                                point.color = Highcharts.eiaColors.blue;
                                break;
                            case 3:
                                point.color = Highcharts.eiaColors.brown;
                                break;
                        }
                    }

                    for (i = 0; i < options.series[1].data.length; i++) {
                        point = { name: options.series[1].data[i][0], y: options.series[1].data[i][1] }
                        options.series[1].data[i] = point;
                        switch (i) {
                            case 0:
                                point.color = Highcharts.eiaColors.brown;
                                break;
                            case 1:
                                point.color = Highcharts.eiaColors.green;
                                break;
                            case 2:
                                point.color = Highcharts.eiaColors.blue;
                                break;
                        }
                    }

                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    //this.chart.title.update({ text : parsedCSV[0][0]+';'+parsedCSV[1][0] });
                    this.chart.credits.update({ text: parsedCSV[4][0] + '<br>' + parsedCSV[5][0] + '<br>' + parsedCSV[6][0] });

                    this.chart.series[0].update(
                        {
                            name: parsedCSV[0][0],
							custom: parsedCSV[2][0]
                        }
                    );
                    this.chart.series[1].update(
                        {
                            name: parsedCSV[1][0],
							custom: parsedCSV[3][0]
                        }
                    );

                    var i = 0;
                    for (i = 8; i < parsedCSV.length; i++) {
                        if (parsedCSV[i][0] === '') {
                            break;
                        }
                        firstSeries.push([parsedCSV[i][0], parseFloat(parsedCSV[i][1])]);
                    }
                    for (i = 13; i < parsedCSV.length; i++) {
                        if (parsedCSV[i][0] === '') {
                            break;
                        }
                        secondSeries.push([parsedCSV[i][0], parseFloat(parsedCSV[i][1])]);
                    }

                    this.chart.update(
                        {
							accessibility: {
								description: parsedCSV[7][0],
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
            subtitle: {
                text: '',
                useHTML: true,
            },
            responsive: {
                rules: [
                    {
                        condition: {
                            maxWidth: 450
                        },
                        chartOptions: {
                            chart:{
                                height:575
                            },
                            series:[
                                {
									size: '40%',
                                    dataLabels:{
                                        enabled:false
                                    },
                                    showInLegend:true,
                                    title: {
										align: 'left',
                                        style: {
                                            width: "240px"
                                        },
                                        y: -70,
                                        x: -70
                                    },
                                    center: ['50%', '29%']
                                },
                                {
									size: '40%',
                                    dataLabels:{
                                        enabled:false
                                    },
                                    title: {
										align: 'left',
                                        style: {
                                            width: "270px"
                                        },
                                        y: -70,
                                        x: -70
                                    },
                                    center: ['50%', '87%']
                                }
                            ]
                        }
                    },
                    {
                        condition: {
                            minWidth: 451,
							maxWidth: 667
                        },
                        chartOptions: {
                            chart:{
                                height:330
                            },
                            series:[
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    showInLegend: false,
                                    title: {
                                        style: {
											width: "275px"
                                        },
                                        y: -100,
                                        x: 40
                                    },
                                    center: ['22%', '60%']
                                },
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    title: {
                                        style: {
											width: "275px"
                                        },
                                        x: 0,
                                        y: -100
                                    },
                                    center: ['75%', '60%']
                                }
                            ]
                        }
                    },
					{
                        condition: {
                            minWidth: 668,
							maxWidth: 690
                        },
                        chartOptions: {
                            chart:{
                                height: 315
                            },
                            series:[
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    showInLegend: false,
                                    title: {
                                        style: {
                                            width: "315px"
                                        },
                                        y: -100,
                                        x: 40
                                    },
                                    center: ['25%', '65%']
                                },
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    title: {
                                        style: {
                                            width: "315px"
                                        },
                                        x: 0,
                                        y: -100
                                    },
                                    center: ['75%', '65%']
                                }
                            ]
                        }
                    },
                    {
                        condition: {
                            minWidth: 691
                        },
                        chartOptions: {
                            chart:{
                                height: '60%'
                            },
                            series:[
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    showInLegend: false,
                                    title: {
                                        style: {
                                            width: "325px"
                                        },
                                        y: -100,
                                        x: 0
                                    },
                                    center: ['25%', '50%']
                                },
                                {
									size: '50%',
                                    dataLabels:{
                                        enabled:true
                                    },
                                    title: {
                                        style: {
                                            width: "325px"
                                        },
                                        x: 0,
                                        y: -100
                                    },
                                    center: ['75%', '50%']
                                }
                            ]
                        }
                    }
                ]
            },
			series: [
                {
                    data: [],
                    type: 'pie',
                    name: '',
					custom: '',
                    id: 'pie1',
                    softThreshold: false,
                    title: {
                        align: 'right',
                        format: '<b>{name}</b><br><span style="font-size: 1px;">\xA0</span><br><span style="font-size: 12px; font-weight: bold; color: #888;">{options.custom}</span>',
                        verticalAlign: 'top',
                        style: {
                            wordwrap: 'break-word',
							"fontSize": "16px",
							color: Highcharts.eiaColors.darkGrey
                        }
                    },
					subtitle: {
						format: 'test',
					}
                },
                {
                    data: [],
                    type: 'pie',
                    name: '',
					custom: '',
                    id: 'pie2',
                    title: {
                        align: 'center',
                        format: '<b>{name}</b><br><span style="font-size: 1px;">\xA0</span><br><span style="font-size: 12px; font-weight: bold; color: #888;">{options.custom}</span>',
                        verticalAlign: 'top',
                        style: {
                            wordwrap: 'break-word',
							"fontSize": "16px",
							color: Highcharts.eiaColors.darkGrey
                        }
                    }
                }
            ],
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        format: "<strong>{point.name}</strong><br> {point.percentage:.0f}%",
                        distance: 10,
                        color: Highcharts.eiaColors.darkGrey,
                        style: {
                            "fontSize": "12px"
                        }
                    },
                    point: {
                        events: {
                            legendItemClick: function () {
                                return false;
                            }
                        }
                    }
                }
            },
            tooltip: {
                useHTML: true,
                formatter: function () {
                    return "<span><b>" + this.key + "</b><br/>" + Math.round(this.percentage) + " %</span>";
                }
            }
        });
    }
};
