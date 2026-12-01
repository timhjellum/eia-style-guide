const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');


module.exports = function (Highcharts, map, appPath) {

    const elementId = 'natgas-proved-reserves-by-statearea';
    let note ='';

    let mapData = Highcharts.geojson(map, 'map');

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
			borderColor: '#ffffff',
            states: {
                hover: {
                    brightness: 0,
					borderWidth: 1,
					borderColor: Highcharts.eiaColors.yellow
                }
            },
            dataLabels: {
                enabled: true,
                useHTML: true,
                allowOverlap : true,
                formatter: function () {
                    var labelData;
                    if (this.point.properties) {
                        var regionLabel = this.point.properties['hc-a2'],
                            value = '';

                        if(this.point.properties['hc-a2'] === 'GOA') {
                            regionLabel = 'Gulf of America<br/>Federal Offshore';

                        } else if(this.point.properties['hc-a2'] === 'PAC') {
                            regionLabel = 'Pacific<br/>Federal<br/>Offshore';
                        }

                        if (this.point.value === 0.01) {
                            regionLabel += '*'
                        }
                        else if(this.point.value !== 0) {
                            value = Highcharts.numberFormat(this.point.value);
                        }

                        labelData = '<span>' + regionLabel + '</span><br/><span>' + value + '</span>'
                    }
                    return labelData;
                },
                style: {
                    fontSize: '9px'
                }
            }
        },
        {
            mapData: Highcharts.geojson(map, 'mapline'),
            type: 'mapline',
			lineWidth: 1,
            color: 'silver',
            nullColor: 'silver',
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
                    var tipTool;
                    if (this.point.value === 0.01) {
                        tipTool = '<b>' + this.key + '</b><br/><span>' + note + '</span>';
                    }
                    else if (this.point.value === 0) {
                        tipTool = '<b>' + this.key + '</b><br/><span></span>';
                    }
                    else {
                        tipTool = '<b>' + this.key + '</b><br/><span>' + Highcharts.numberFormat(this.point.value) + '</span>'
                    }

                    return tipTool
                }
            },
            data: {
                csvURL: appPath + '/natural-gas/charts/' + elementId + '.csv',
                startRow: 10,
                complete: function (options) {
                    var point;
                    var i;
                    var datum;

                    for (i = 0; i < options.series[0].data.length; i++) {
                        datum = options.series[0].data[i];

                        point = {
                            code: datum.name,
                            value:  datum.value
                        };

                        if(datum.name == 'WV'){
                            point.dataLabels = {
                                y : 5,
                                x : -5
                            };
                        }
                        else if(datum.name = 'MS') {
                            point.dataLabels = {
                                y : -3
                            };
                        }

						seriesOptions[0].data.push(point);

                    }
					
                    // replace series options parsed by Highcharts with our own options definition
                    options.series = seriesOptions;

                },
                beforeParse: function (csv) {

                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    note = parsedCSV[2][0];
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
                    color: Highcharts.eiaColors.extraLightGrey,
                    to: 0
                }, {
                    color: Highcharts.eiaColors.extraLightBlue,
					from: 0.01,
                    to: 1000
                }, {
					color: Highcharts.eiaColors.lightBlue,
                    from: 1000.01,
                    to: 5000
                }, {
					color: Highcharts.eiaColors.blue,
                    from: 5000.01,
                    to: 20000
                }, {
					color: Highcharts.eiaColors.darkBlue,
                    from: 20000.01
                }]
            },
            legend: {
                align: 'center',
                backgroundColor: 'white',
                borderColor: 'white',
                layout: 'horizontal',
                symbolPadding: 10,
				symbolRadius: 0,
				valueDecimals: 0,
				labelFormatter: function () {
					
                    if (this.from === undefined) {
                        return this.to;
                    }

                    else if (this.to === undefined) {

                        if (this.chart.colorAxis[0].dataMax !== undefined) {
							return '> ' + this.from.toFixed(0) + ' to ' + this.chart.colorAxis[0].dataMax;
						}
						
						return '> ' + this.from.toFixed(0);
                    }
					else {
						return '> ' + this.from.toFixed(0) + ' to ' + this.to;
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
							margin: 15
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
							margin: 15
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
							margin: 15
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
