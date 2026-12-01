const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'available-generating-capacity-annual-basis';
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

        var chart = Highcharts.chart(elementId, {
            chart: {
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
                text: ''
            },
            data: {
                csvURL: appPath + '/nuclear/charts/' + elementId + '.csv',
                startRow: 7,
                firstRowAsNames: false,
                complete: function (options) {
                    options.series[0].data = firstSeries;
                    var newSeries = JSON.stringify(options.series[0]);
                    newSeries = JSON.parse(newSeries);
                    newSeries.data = secondSeries;
                    options.series.push(newSeries);
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.credits.update({ text: parsedCSV[1][0] + '<br>' + parsedCSV[2][0] });

                    this.chart.series[0].update(
                        {
                            name: '<b>' + parsedCSV[4][0] + '</b><br/>' + parsedCSV[5][0]
                        }
                    );

                    this.chart.series[1].update(
                        {
                            name: '<b>' + parsedCSV[14][0] + '</b><br/>' + parsedCSV[15][0]
                        }
                    );

                    var i = 0;
                    for (i = 7; i < parsedCSV.length - 1; i++) {
                        if (parsedCSV[i][0] === '') {
                            break;
                        }
                        firstSeries.push([parsedCSV[i][0], parseFloat(parsedCSV[i][1])]);
                    }
                    for (i = 17; i < parsedCSV.length - 1; i++) {
                        if (parsedCSV[i][0] === '') {
                            break;
                        }
                        secondSeries.push([parsedCSV[i][0], parseFloat(parsedCSV[i][1])]);
                    }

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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.red, Highcharts.eiaColors.yellow],
            subtitle: {
                text: '',
                useHTML: true,
            },
            series: [
                {
                    data: [],
                    type: 'pie',
                    name: '',
                    id: 'pie1',
                    size: '40%',
                    center: ['25%', '50%'],
                    startAngle: 15,
                    title: {
                        align: 'left',
                        format: '<b>{name}</b>',
                        verticalAlign: 'top',
                        x:0,
                        y: -60,
                        style: {
							color: Highcharts.eiaColors.darkGrey
                        }
                    }
                },
                {
                    data: [],
                    type: 'pie',
                    name: '',
                    id: 'pie2',
                    size: '40%',
                    center: ['77%', '50%'],
                    title: {
                        align: 'right',
                        format: '<b>{name}</b>',
                        verticalAlign: 'top',
                        x:0,
                        y: -60,
                        style: {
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
                                for (var i = 0; i < chart.series.length; i++) {
                                    if (chart.series[i].points[this.index].visible == true) {
                                        chart.series[i].points[this.index].setVisible(false, false);
                                    } else {
                                        chart.series[i].points[this.index].setVisible(true, false);
                                    }
                                }
                                chart.redraw();
                                return false; //needed to stop the normal click from interferring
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
            },
            responsive: {
                rules: [
                    {
                        condition: {
                            maxWidth: 450
                        },
                        chartOptions: {
                            chart:{
                                height:600,
                            },
                            series:[
                                {
                                    dataLabels:{
                                        enabled:false
                                    },
                                    showInLegend:true,
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                            wordwrap: 'break-word',
                                            width: "200px"
                                        },
                                        y: -37,
                                        x: -46
                                    },
                                    center: ['50%', '18%']
                                },
                                {
                                    dataLabels:{
                                        enabled:false
                                    },
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                            wordwrap: 'break-word',
                                            width: "200px"
                                        },
                                        y: -37,
                                        x: 20
                                    },
                                    center: ['50%', '83%']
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
                                height: 375
                            },
							title:{
								margin: 0,
								spacingBottom: 0
							},
                            series:[
                                {
                                    dataLabels:{
                                        enabled:true,
										distance: 20
                                    },
                                    showInLegend: false,
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                        },
                                        x: -20,
										y: -70
                                    },
                                    center: ['21%', '60%'],
									size: '50%'
                                },
                                {
                                    dataLabels:{
                                        enabled:true
                                    },
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                        },
                                        x: 20,
										y: -70
                                    },
                                    center: ['76%', '60%'],
									size: '50%'
                                }
                            ]
                        }
                    },
                    {
                        condition: {
                            minWidth: 668
                        },
                        chartOptions: {
                            chart:{
                                height:'55%',
                            },
                            series:[
                                {
                                    dataLabels:{
                                        enabled:true,
										distance: 20
                                    },
                                    showInLegend: false,
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                        },
                                        x: -20,
										y: -70
                                    },
                                    center: ['22%', '50%'],
									size: '65%'
                                },
                                {
                                    dataLabels:{
                                        enabled:true
                                    },
                                    title: {
                                        style: {
                                            "fontSize": "12px",
                                        },
                                        x: -20,
										y: -70
                                    },
                                    center: ['76%', '50%'],
									size: '65%'
                                }
                            ]
                        }
                    }
                ]
            }
        });
    }
};
