const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {

    const elementId = 'geothermal-electricity-generation';
    let mapData = Highcharts.geojson(map);

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "rank1",
            type: "map",
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            mapData: mapData,
			borderWidth: 0.5,
            borderColor : "#cccccc",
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
                    if (this.point.nameCode) {
                        if (this.point.code === "VT" || this.point.code === "NH" || this.point.code === "MA" || this.point.code === "RI" || this.point.code === "CT" || this.point.code === "NJ" || this.point.code === "DE" || this.point.code === "MD" || this.point.code === "DC") {
                            return this.point.code + " " + this.point.nameCode;
                        }
                        else {
                            return this.point.code + "<br/>" + this.point.nameCode;
                        }
					}
					else {
						return this.point.properties['hc-a2'];
					}
                }
            },
            tooltip: {
                valueSuffix: ''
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
                csvURL: appPath + '/geothermal/charts/' + elementId + '.csv',
                startRow: 4,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;
                    var i;

                    for (i = 0; i < options.series[0].data.length; i++) {

                        point = options.series[0].data[i];
                        var pointValueString = Highcharts.numberFormat(point.value, 0);

                        if (pointValueString) {
                            seriesOptions[0].data.push({
								code: point.name,
								nameCode: "<span>#" + pointValueString + "</span>",
								value: point.value
							});
                        }
						else {
							seriesOptions[0].data.push({
								code: point.name,
								value: null
							});
						}

                    }

                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;

                },
                beforeParse: function (csv) {

                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });


                    this.chart.update(
                        {
							caption: {
								text: parsedCSV[1][0] + '<br/>' + parsedCSV[2][0]
							},
							accessibility: {
								description: parsedCSV[3][0]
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
					to: 0
                },{
                    color: Highcharts.eiaColors.blue,
					from: 0,
					to: 1.0
                }, {
                    color: Highcharts.eiaColors.brown,
					from: 1.001,
					to: 2.0
                }, {
					color: Highcharts.eiaColors.red,
                    from: 2.001,
					to: 3.0
                }, {
					color: Highcharts.eiaColors.yellow,
                    from: 3.001,
					to: 4.0
                }, {
					color: Highcharts.eiaColors.yellow,
                    from: 4.001,
					to: 5.0
                }, {
					color: Highcharts.eiaColors.lightGreen,
                    from: 5.001,
					to: 6.0
                }, {
					color: Highcharts.eiaColors.darkGreen,
                    from: 6.001,
					to: 7.0
                }]
            },
            legend: {
                enabled: false
            },
			plotOptions: {
				map: {
					dataLabels: {
						style: {
							fontSize: '6.8px'
						}
					},
					nullColor: '#FFFFFF'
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
						minWidth: 451,
						maxWidth: 667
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
                                        fontSize: '10px',
                                        lineHeight: 10
                                    }
                                }
                            }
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
