class Outlooks {
	constructor() {
		const sliderExists = document.querySelector(".slider-single-column");
		const clientWidth = window.innerWidth && document.documentElement.clientWidth ?
			Math.min(window.innerWidth, document.documentElement.clientWidth) :
			window.innerWidth ||
			document.documentElement.clientWidth ||
			document.getElementsByTagName('body')[0].clientWidth






		if (typeof sliderExists != 'undefined' && sliderExists != null) {
			console.log("slider exists")
			console.log('Client width is ' + clientWidth)
			var singleColumnSliderSettings = {
				wrapperClass: 'slider-single-column-wrapper',
				pager: true,
				pagerSelector: '.slider-single-column-pager',
				auto: false,
				minSlides: 1,
				maxSlides: 1,
				moveSlides: 1,
				infiniteLoop: true,
				slideMargin: 0,
				onSliderLoad: singleColumnSliderLoaded()

			}

			var slider = $('.slider-single-column ul').bxSlider(singleColumnSliderSettings);

			$(window).on('orientationchange resize', function () {



				//const MobileLandscapeSlideWidth = clientWidth - 24 + 'px'
				const tabletOrSmallerResolution = clientWidth - 24 + 'px'
				const laptopOrGreaterResolution = '531px'
				const sliderSingleColumn = document.querySelector('.slider-single-column')
				const sliderSingleColumnWrapper = document.querySelector('.slider-single-column-wrapper')
				//const bxViewport = document.querySelector('.bx-viewport')
				const bxControls = document.querySelector('.bx-controls')
				const sliderSingleColumnPager = document.querySelector('.slider-single-column-pager')

				if (clientWidth >= 0 && clientWidth <= 955) {
					singleColumnSliderSettings.touchEnabled = true;
					singleColumnSliderSettings.controls = false;
					singleColumnSliderSettings.slideWidth = tabletOrSmallerResolution;
					setTimeout(function () {
						slider.destroySlider();
						slider.reloadSlider(singleColumnSliderSettings);
					}, 100);
					sliderSingleColumn.style.width = clientWidth - 24 + 'px'
					sliderSingleColumnWrapper.style.width = clientWidth - 24 + 'px'
					sliderSingleColumn.style.width = clientWidth - 24 + 'px'
					console.log('client width is ' + clientWidth + ' and Tablet and smaller width is: ' + tabletOrSmallerResolution)
				} else if (clientWidth >= 956) {
					singleColumnSliderSettings.touchEnabled = false;
					singleColumnSliderSettings.controls = true,
						singleColumnSliderSettings.nextText = '&#8250;';
					singleColumnSliderSettings.prevText = '&#8249;';
					singleColumnSliderSettings.slideWidth = laptopOrGreaterResolution;
					setTimeout(function () {
						slider.destroySlider();
						slider.reloadSlider(singleColumnSliderSettings);

					}, 100);
					setTimeout(function () {
						sliderSingleColumnPager.classList.add('bxslider-visible')
						bxControls.classList.add('bxslider-visible')
					}, 1000);

					sliderSingleColumn.style.width = '591px'
					sliderSingleColumnWrapper.style.width = '591px'
					console.log('Client width is ' + clientWidth + ' and Tablet Landscape and greater width is: ' + laptopOrGreaterResolution)
				}
			}).trigger('resize'); // on load, trigger the resize event
			function singleColumnSliderLoaded() {
				let sliderSingleColumnPager = document.querySelector('.slider-single-column-pager')
				let sliderSingleColumn = document.querySelector('.slider-single-column')
				let bxControls = document.querySelector('.bx-controls')
				sliderSingleColumnPager.classList.add('bxslider-visible')
				sliderSingleColumn.classList.add('bxslider-visible')
				setTimeout(function () {
					sliderSingleColumnPager.classList.add('bxslider-visible')
					//bxControls.classList.add('bxslider-visible')
				}, 1000);
			}
		}
	}
}
export default Outlooks;
