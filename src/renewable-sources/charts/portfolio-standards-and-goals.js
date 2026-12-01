const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {
    const elementId = 'portfolio-standards-and-goals';
    const mapData = Highcharts.geojson(map, 'map');

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "standards",
            type: "map",
            color: Highcharts.eiaColors.blue,
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            mapData: mapData,
            borderWidth: 0.5,
            states: {
                hover: {
                    color: Highcharts.eiaColors.green
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function () {
                    if (this.point.properties) {
                        return this.point.properties['hc-a2'];
                    }
                    return this.point.options.code;
                },
                style: {
                    fontSize: '10px'
                }
            },
            tooltip: {
                valueSuffix: ''
            }
        },
        {
            id: "goals",
            type: "map",
            color: Highcharts.eiaColors.yellow,
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            mapData: mapData,
            borderWidth: 0.5,
            states: {
                hover: {
                    color: Highcharts.eiaColors.green
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function () {
                    if (this.point.properties) {
                        return this.point.properties['hc-a2'];
                    }
                    return this.point.options.code;
                },
                style: {
                    fontSize: '10px'
                }
            },
            tooltip: {
                valueSuffix: ''
            }
        },
        {
            id: "neither",
            showInLegend: false,
            type: "map",
            color: "#FFF",
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            mapData: mapData,
            borderWidth: 0.5,
            states: {
                hover: {
                    color: Highcharts.eiaColors.green
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function () {
                    if (this.point.properties) {
                        return this.point.properties['hc-a2'];
                    }
                    return this.point.options.code;
                },
                style: {
                    fontSize: '10px'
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
                spacingBottom: 30,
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
                    if (this.point.series.name.charAt(0) === 'H') { // belongs to either the "Has" ... goals or standards series
                        const symbol = this.point.series.legendItem.symbol.element.outerHTML
                            .replace(/rx="[^"]*"/, '')
                            .replace(/ry="[^"]*"/, '')
                            .replace(/data-z-index="[^"]*"/, '');

                        return "<b>" + this.point.name + "</b></br><svg width=\'20\' height=\'15\'>" + symbol + "</svg>" + this.point.series.name;
                    }
                    else {
                        return '<b>' + this.point.name + '</b></br>Does not have renewable portfolio standandards or goals';
                    }
                },
                style: {
                    textAlign: 'left'
                }
            },
            plotOptions: {
                map: {
                    events: {
                        legendItemClick: function (event) {
                            event.preventDefault();

                            return false;
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        allowOverlap: true,
                        format: '{point.code}',
                        style: {
                            fontSize: '10px'
                        }
                    }
                }
            },
            legend: {
                enabled: true
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 321
					},
					
					chartOptions: {
						chart: {
							height: 330
						},
						title: {
							margin: 10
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
							height: 350
						},
						title: {
							margin: 10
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
							height: 380
						},
						title: {
							margin: 10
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
						}
					}
				}]
			},
            data: {
                csvURL: appPath + '/renewable-sources/charts/' + elementId + '.csv',
                startRow: 4,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;
                    for (var i = 0; i < options.series[0].data.length; i++) {
                        point = options.series[0].data[i];
                        if (point.value === 'standards') {
                            seriesOptions[0].data.push({
                                code: point.name
                            });
                        }
                        else if (point.value === 'goals') {
                            seriesOptions[1].data.push({
                                code: point.name
                            });
                        }
                        else {
                            seriesOptions[2].data.push({
                                code: point.name
                            });
                        }
                    }

                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;

                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.caption.update({ text: parsedCSV[1][0] });
                    seriesOptions[0].name = parsedCSV[2][0];
                    seriesOptions[1].name = parsedCSV[2][1];

                    this.chart.update(
                        {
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
            }
        });
    }
}
