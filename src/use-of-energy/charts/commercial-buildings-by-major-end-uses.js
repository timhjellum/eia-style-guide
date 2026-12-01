const creditsSizeAndPosition = require('../../includes/creditsSizeAndPosition');
const csvParser = require('../../includes/csvParser');

module.exports = function (Highcharts, appPath) {
    const elementId = 'commercial-buildings-by-major-end-uses';
    var units;

    if ($('#' + elementId).length > 0) {
        Highcharts.chart(elementId, {
            chart: {
                events: {
                    load: creditsSizeAndPosition,
                    redraw: creditsSizeAndPosition
                },
                type: 'column',
                spacingBottom: 30
            },
			credits: {
                enabled: true,
                href: null,
                style: {
                    cursor: 'normal'
                }
            },
            data: {
                csvURL: appPath + '/use-of-energy/charts/' + elementId + '.csv',
                startRow: 4,
                firstRowAsNames: false,
                
                beforeParse: function (csv) {
                    var parsedCSV = csvParser(csv);
                    this.chart.title.update({ text: parsedCSV[0][0] });
                    this.chart.yAxis[0].update({ title: { text: parsedCSV[1][0] } });
                    units = parsedCSV[1][0];
                    this.chart.credits.update({ text: parsedCSV[2][0] });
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
			colors: [Highcharts.eiaColors.blue, Highcharts.eiaColors.brown, Highcharts.eiaColors.green, Highcharts.eiaColors.yellow, Highcharts.eiaColors.red, Highcharts.eiaColors.darkBrown, Highcharts.eiaColors.darkBlue, Highcharts.eiaColors.grey, Highcharts.eiaColors.extraLightBlue],
            xAxis: {
                labels: {
                    enabled: true
                }
            },
            yAxis: [{
                tickInterval: 200,
                labels: {
                    format: '{value:,.0f}'
                }
            }],
            tooltip: {
                formatter: function () {
                    var format = '<b>' + this.key + '</b>: ' + Highcharts.numberFormat(this.y) + ' ' + units;
                    return format;
                }
            },
            legend: {
                enabled: false
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        crop: false,
                        overflow: 'allow',
                        formatter: function () {
                            var sum = 0;
                            for (var i = 0; i < this.series.processedYData.length; i++) {
                                if (this.series.processedYData[i]) {
                                    sum += parseInt(this.series.processedYData[i]);
                                }
                            }
                            return ((this.y * 100) / sum).toFixed(0) + '%';
                        },
						style: {
							color: Highcharts.eiaColors.darkGrey
						}
                    }
                }
            }
        });
    }
};
