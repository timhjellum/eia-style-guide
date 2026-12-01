
module.exports = function (Highcharts, map) {

    const elementId = 'state-energy-data-system-map';
    let mapData = Highcharts.geojson(map, 'map');

    if ($('#' + elementId).length > 0) {
        Highcharts.mapChart(elementId, {
            chart: {
                map: map,
                spacingBottom: 40
            },
            mapView : {
                insetOptions : {
                    borderWidth : 1,
                    borderColor : 'silver'
                }
            },
			credits: {
                enabled: true,
                href: null,
				text: 'Data source: U.S. Energy Information Administration',
                style: {
                    cursor: 'normal'
                }
            },
            title:{
                text:'Click a state for data from the State Energy Data System',
				margin: 15
            },
			accessibility: {
				description: 'An interactive map providing links to state data from the State Energy Data System',
			},
            tooltip: {
                enabled: true,
                useHTML: true,
                formatter: function () {
                    return '<b/>'+this.point.name + '</b>';
                }
            },
            exporting:{
                enabled: false
            },
            series:[
                {
                    id: "states",
                    type: "map",
                    mapData : mapData,
                    allAreas: false,
                    keys: ["postal-code"],
                    nullColor: Highcharts.eiaColors.blue,
                    color: Highcharts.eiaColors.blue,
                    joinBy: ['hc-a2', 'code'],
                    data: mapData,
                    cursor: 'pointer',
        			borderWidth: 0.5,
                    states: {
                        hover: {
                            brightness: 0,
        					color: Highcharts.eiaColors.green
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
                    events:{
                        click: function(e){
                            var abr = e.point.properties['postal-code'];
                            window.location = "/state/seds/seds-data-complete.php?sid="+abr;
                        }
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
            ],
			legend:{
                enabled:false
            },
			responsive: {
				rules: [{
					condition: {
						maxWidth: 450
					},

					chartOptions: {
						chart: {
							height: 300
						},
						mapNavigation:{
							enabled: false,
							enableTouchZoom: true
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
						mapNavigation:{
							enabled: true
						}
					}
				}]
			}
        });
    }
};
