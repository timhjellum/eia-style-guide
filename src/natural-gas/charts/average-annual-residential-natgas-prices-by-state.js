const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {

    const elementId = 'average-annual-residential-natgas-prices-by-state';
    //let mapData = Highcharts.geojson(map);

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "rank1",
            type: "map",
            mapData : Highcharts.geojson(map, 'map'),
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
			borderWidth: 0.5,
            states: {
                hover: {
                    brightness: 0,
					borderWidth: 1,
					borderColor: Highcharts.eiaColors.darkGrey
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function () {
                    if (this.point.properties) {
                        return this.point.properties['hc-a2'];
                    }
                    return this.point.options.ucName;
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
            mapData : Highcharts.geojson(map, 'mapline'),
            colorAxis : false,
            color: 'silver',
            nullColor : 'silver',
			lineWidth: 1,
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
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 5,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;
                    var i;

                    for (i = 0; i < options.series[0].data.length; i++) {

                        point = options.series[0].data[i];
                        var pointValueString = '$' + Highcharts.numberFormat(point.value, 2);

                        if (pointValueString) {
                            seriesOptions[0].data.push({
								code: point.name,
								nameCode: "<span>" + pointValueString + "</span>",
								value: Highcharts.numberFormat(point.value, 2)
							});
                        }

                    }

                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;

                },
                beforeParse: function (csv) {

                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.subtitle.update({ text: '<span style="color:#888;font-weight:bold;font-size:12px;fill:#888;">' + parsedCSV[1][0] + '</span><br/>' });
                    this.chart.caption.update({ text: parsedCSV[2][0] + '<br/>' + parsedCSV[3][0] });


                    this.chart.update(
                        {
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
                    color: Highcharts.eiaColors.blue,
					from: 7.00,
                    to: 8.99
                }, {
                    color: '#66C0E7',
					from: 9.00,
                    to: 10.99
                }, {
					color: '#CCEAF7',
                    from: 11.00,
                    to: 12.99
                }, {
					color: '#FFF4CC',
                    from: 13.00,
                    to: 14.99
                }, {
					color: '#FFDD67',
                    from: 15.00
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

                    if (this.to === undefined) {

						return '> $' + Highcharts.numberFormat(this.from, 2);
                    }
					else {
						return '$' + Highcharts.numberFormat(this.from, 2) + ' - $' + Highcharts.numberFormat(this.to, 2);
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
