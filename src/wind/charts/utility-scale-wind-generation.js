const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {

    const elementId = 'utility-scale-wind-generation';
    let units = '';
    let mapData = Highcharts.geojson(map, 'map');

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "rank1",
            type: "map",
            mapData : mapData,
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            mapData: mapData,
			borderWidth: 0.5,
            states: {
                hover: {
                    brightness: 0,
					borderWidth: 1,
					borderColor: Highcharts.eiaColors.darkGrey
                }
            },
			color: '#ffffff',
            dataLabels: {
                enabled: true,
                formatter: function () {
                    if (this.point.properties) {
                        return this.point.properties['hc-a2'];
                    }
                    return this.point.options.ucName;
                }
            },
            tooltip: {
                valueSuffix: ''
            }
        },
        {
            type: 'mapline',
            data: Highcharts.geojson(map, 'mapline'),
            color: 'silver',
            nullColor : 'silver',
            lineWidth : 1,
            showInLegend: false,
			enableMouseTracking: false,
            states : {
                inactive : {
                    enabled : false
                }
            }
        }
    ];

    if ($('#' + elementId).length > 0) {
        Highcharts.mapChart(elementId, {
            chart: {
                map: map,
                spacingBottom: 25,
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                }
            },
            mapView : {
                insetOptions : {
                    borderWidth : 1,
                    borderColor : 'silver'
                }
            },
			credits: {
                enabled: false,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
			caption: {
				verticalAlign: 'bottom',
				useHTML: true,
				margin: 0,
				style: {
					color: '#888',
					fontSize: '11px'
				},
				x: 32,
				y: 33
			},
            tooltip: {
                enabled: true,
                useHTML: true,
                formatter: function () {
                    var html = (this.point.name && this.point.nameCode) ? '<b>' + this.point.name + '</b><br/>' + this.point.nameCode : '';
                    if (html !== '')
                        return html
                }
            },
            data: {
                csvURL: appPath + '/wind/charts/' + elementId + '.csv',
                startRow: 5,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;
                    var i;

                    for (i = 0; i < options.series[0].data.length; i++) {

                        point = options.series[0].data[i];
                        var pointValueString = Highcharts.numberFormat(point.value, 3) + ' ' + units;

                        if (pointValueString) {
                            seriesOptions[0].data.push({
								code: point.name,
								nameCode: "<span>" + pointValueString + "</span>",
								value: point.value
							});
                        }

                    }

                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;

                },
                beforeParse: function (csv) {

                    var parsedCSV = csvParser(csv);
                    units = parsedCSV[1][0];
                    this.chart.title.update({ text: parsedCSV[0][0] });


                    this.chart.update(
                        {
							caption: {
								text: parsedCSV[2][0] + '<br/>' + parsedCSV[3][0]
							},
							legend: {
								title: {
									text: parsedCSV[1][0]
								}
							},
							accessibility: {
								description: parsedCSV[4][0]
							},
                            exporting: {
								allowHTML: true,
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
			colorAxis: {
                dataClasses: [{
                    color: '#FFFFFF',
					from: 0,
					to: 0
                },{
                    color: '#EFF5EB',
					from: 0.001,
					to: 1.0
                }, {
                    color: Highcharts.eiaColors.extraLightGreen,
					from: 1.001,
					to: 5.0
                }, {
					color: Highcharts.eiaColors.lightGreen,
                    from: 5.001,
					to: 10.0
                }, {
					color: Highcharts.eiaColors.green,
                    from: 10.001,
					to: 20.0
                }, {
					color: Highcharts.eiaColors.darkGreen,
                    from: 20.001,
					to: 30.0
                }, {
					color: '#213512',
                    from: 30.001
                }]
            },
            legend: {
                align: 'center',
                backgroundColor: 'white',
                borderColor: 'white',
                layout: 'horizontal',
                symbolPadding: 10,
				symbolRadius: 0,
				valueDecimals: 2,
				labelFormatter: function () {
                    if (this.from === 0) {
						$(this.legendItem.symbol.element).attr({
							strokeWidth: 1,
							stroke: '#e7e7e7',
							width: 11.5,
							height: 11.5,
							x: 2.5
						});
						return '= 0';
                    }
					else if (this.from === 30.001) {
						return ' > ' + Highcharts.numberFormat((this.from - 0.001), 2);
					}
					else {
						return Highcharts.numberFormat(this.from, 2) + ' - ' + Highcharts.numberFormat(this.to, 2);
					}
                }
            },
			plotOptions: {
				map: {
					dataLabels: {
						style: {
							fontSize: '6.8px'
						}
					}
				}
			},
			responsive: {
				rules: [{
					condition: {
						maxWidth: 321
					},
					
					chartOptions: {
						chart: {
							height: 380
						},
						title: {
							margin: 20
						},
                        plotOptions: {
                            map: {
                                dataLabels: {
                                    style: {
                                        fontSize: '7px',
                                        lineHeight: 7
                                    }
                                }
                            }
                        }
					}
				},
				{
					condition: {
						minWidth: 322,
						maxWidth: 400
					},
					
					chartOptions: {
						chart: {
							height: 370
						},
						title: {
							margin: 5
						},
                        plotOptions: {
                            map: {
                                dataLabels: {
                                    style: {
                                        fontSize: '8px',
                                        lineHeight: 8
                                    }
                                }
                            }
                        }
					}
				},
				{
					condition: {
						minWidth: 401,
						maxWidth: 450
					},
					
					chartOptions: {
						chart: {
							height: 400
						},
						title: {
							margin: 5
						},
                        plotOptions: {
                            map: {
                                dataLabels: {
                                    style: {
                                        fontSize: '8px',
                                        lineHeight: 8
                                    }
                                }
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
						},
						title: {
							margin: 15
						},
						plotOptions: {
							map: {
								dataLabels: {
									style: {
                                        fontSize: '16px'
                                    }
								}
							}
						}
					}
				}]
			}
        });
    }
};
