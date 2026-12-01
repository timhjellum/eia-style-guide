const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');



module.exports = function (Highcharts, map, appPath) {
    const elementId = 'top-nat-gas-producing-states';
    let note = '';


    let mapData = Highcharts.geojson(map, 'map');

    // Our own options definition as two different series, will populate the data in the complete callback
    var seriesOptions = [
        {
            id: "rank1",
            mapData : mapData,
            type: "map",
            allAreas: false,
            keys: ["postal-code"],
            joinBy: ['hc-a2', 'code'],
            data: [],
            borderWidth: 0.5,
            borderColor: '#ffffff',
            states: {
                hover: {
                    brightness: 0,
                    borderWidth: 1,
                    borderColor: Highcharts.eiaColors.blue
                }
            },
            dataLabels: {
                enabled: true,
                useHTML: false,
                formatter: function () {
                    var labelData;
                    if (this.point.properties) {
                        var regionLabel = this.point.properties['hc-a2'];

                        if (this.point.properties['hc-a2'] === 'GOA') {
                            regionLabel = 'Gulf of America<br/>Federal Offshore';

                        } else if (this.point.properties['hc-a2'] === 'PAC') {
                            regionLabel = 'Pacific<br/>Federal<br/>Offshore';
                        }

                        labelData = '<span>' + regionLabel + '</span>'
                    }
                    return labelData;
                },
				style: {
                    fontSize: '10px'
                }
            }
        },
        {
            type: 'mapline',
            mapData: Highcharts.geojson(map, 'mapline'),
            colorAxis : false,
            lineWidth : 1,
            color: 'silver',
            nullColor : 'silver',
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
        let options = {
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
                    if (this.point.value === 0) {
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
                startRow: 5,
				firstRowAsNames: false,
                complete: function (options) {
                    var point;
                    var i;

                    for (i = 0; i < options.series[0].data.length; i++) {
                        point = options.series[0].data[i];

                        seriesOptions[0].data.push({
                            code: point.name,
                            value: point.value
                        });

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
            colorAxis: [{
                dataClasses: [{
                    color: Highcharts.eiaColors.extraLightGrey,
                    to: 0
                }, {
                    color: '#e6f5fb',
                    from: 0.0001,
                    to: 100
                }, {
                    color: '#bfe5f5',
                    from: 100.01,
                    to: 1000
                }, {
                    color: '#73c5e9',
                    from: 1000.01,
                    to: 2000
                }, {
                    color: '#0096d7',
                    from: 2000.01,
                    to: 3000
                }, {
                    color: '#006997',
                    from: 3000.01,
                    to: 5000
                }, {
                    color: '#00354b',
                    from: 5000.01,
                    to: 10000
                }]
            }],
            legend: {
                align: 'center',
                backgroundColor: 'white',
                borderColor: 'white',
                layout: 'horizontal',
                itemDistance: 20,
                symbolPadding: 4,
                symbolRadius: 0,
                valueDecimals: 0,
                labelFormatter: function () {

                    if (this.from === undefined) {
                        return '= ' + this.to;
                    }
                    /*else if (this.to === 100) {
                        return '< ' + this.to;
                    }
                    else if (this.to === undefined) {
                        return '> ' + this.from.toFixed(0);
                    }*/
                    else {
                        return this.from.toFixed(0) + ' - ' + this.to;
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
                            height: 350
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
                            height: 380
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
                                        fontSize: '9px',
                                        lineHeight: 9
                                    }
                                }
                            }
                        }
                    }
                }]
            }
        };
        Highcharts.mapChart(elementId, options);
    }
};
