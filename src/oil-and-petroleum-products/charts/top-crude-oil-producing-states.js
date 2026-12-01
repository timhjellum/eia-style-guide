const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {
    const elementId = 'top-crude-oil-producing-states';
    let mapData = Highcharts.geojson(map, 'map');

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "rank1",
            type: "map",
            mapData : mapData,
            allAreas: true,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            states: {
                hover: {
                    color: '#a4edba'
                }
            },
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
                    return this.point.code
                },
                style: {
                    fontSize: '10px'
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            nullColor : "white",
            showInLegend: false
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
                    if (this.point.nameCode) {
                        return '<b>' + this.point.name + '</b><br/>' + this.point.nameCode;
                    }
                    else {
                        return false;
                    }
                },
                style: {
                    textAlign: 'center'
                }
            },
            legend: {
                enabled: false
            },
            data: {
                csvURL: appPath + '/oil-and-petroleum-products/charts/' + elementId + '.csv',
                startRow: 4,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;

                    for (var i = 0; i < options.series[0].data.length; i++) {
                        point = options.series[0].data[i];

                        if (point.value) {
                            switch (point.value) {
                                case 1:
                                    seriesOptions[0].data.push({
                                        code: point.name,
                                        color: Highcharts.eiaColors.blue,
                                        nameCode: "<span>#" + point.value + "</span>"
                                    });
                                    break;
                                case 2:
                                    seriesOptions[0].data.push({
                                        code: point.name,
                                        color: Highcharts.eiaColors.brown,
                                        nameCode: "<span>#" + point.value + "</span>"
                                    });
                                    break;
                                case 3:
                                    seriesOptions[0].data.push({
                                        code: point.name,
                                        color: Highcharts.eiaColors.green,
                                        nameCode: "<span>#" + point.value + "</span>"
                                    });
                                    break;
                                case 4:
                                    seriesOptions[0].data.push({
                                        code: point.name,
                                        color: Highcharts.eiaColors.yellow,
                                        nameCode: "<span>#" + point.value + "</span>"
                                    });
                                    break;
                                default:
                                    seriesOptions[0].data.push({
                                        code: point.name,
                                        color: Highcharts.eiaColors.red,
                                        nameCode: "<span>#" + point.value + "</span>"
                                    });
                            }
                        }
                    }
                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;
                },
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.caption.update({ text: parsedCSV[1][0] + '<br/>' + parsedCSV[2][0] });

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
							margin: 5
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
							margin: 5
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
							margin: 5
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
			}

        });

    }
};
