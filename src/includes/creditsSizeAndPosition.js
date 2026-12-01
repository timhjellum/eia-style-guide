module.exports = function setCreditSizeAndPosition() {

	if($('.highcharts-credits', this.container).get(0) !== undefined) {
		
		var creditsElem = $('.highcharts-credits', this.container).get(0);
		var initialCreditsBoxHeight = creditsElem.getBBox().height;
		this.lastCreditsBoxHeight =
			this.lastCreditsBoxHeight === undefined
				? initialCreditsBoxHeight
				: this.lastCreditsBoxHeight;
		var initialBottomSpacing = this.spacing[2];

		// Container width - spacingLeft - spacingRight
		var desiredWidth =
			$(this.container).width() -
			this.spacing[1] -
			this.spacing[3] -
			this.credits.alignOptions.x +
			'px';

		// check to avoid infinite loop and error resulting from exceeding the maximum call stack
		if (desiredWidth !== this.credits.styles.width) {
			this.update({
				credits: {
					style: {
						width: desiredWidth
					}
				}
			});
			// prevent credits cutoff on small screens
			if ($(this.container).width() < 400) {
				this.update({
					credits: {
						style: {
							'font-size': '9.7px'
						}
					}
				});
			}
		}

		// the old element is destroyed and a new element is created by the previous update, get it again		
		creditsElem = $('.highcharts-credits', this.container).get(0);
		
		var heightChange = this.lastCreditsBoxHeight - creditsElem.getBBox().height;
		this.lastCreditsBoxHeight = creditsElem.getBBox().height; 

		// check to avoid infinite loop and error resulting from exceeding the maximum call stack
		if (heightChange) {
			this.update({
				credits: {
					position: {
						y: this.credits.alignOptions.y + heightChange
					}
				},
				chart: {
					spacingBottom: initialBottomSpacing - heightChange
				}
			});
		}
	}
	else if($('.highcharts-caption', this.container).get(0) !== undefined) {
		
		var captionElem = $('.highcharts-caption', this.container).get(0);
		var chartID = $(this.container).get(0).id;

		// Container width - spacingLeft - spacingRight
		var desiredWidth =
			$(this.container).width() -
			this.spacing[1] -
			this.spacing[3] -
			this.caption.alignOptions.x +
			'px';

		
		// check to avoid infinite loop and error resulting from exceeding the maximum call stack
		if (desiredWidth !== $(this.container).width()) {
			$('#' + chartID + ' .highcharts-caption').css('width', desiredWidth);
		}
	}
};