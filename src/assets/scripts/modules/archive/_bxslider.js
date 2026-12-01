// import bxslider from "../../../../node_modules/bxslider/dist/jquery.bxslider.min.js";
// the bxslider is no longer maintained and there is a bug that throws an error when users use the touchscreen.
// The error shows up in the console only and there's no known issues with the slider.
// A copy of the bxslider.js with the 'fix' and the file now resides on the global/scripts/bxslider file
// import $ from "jquery";
import bxSlider from "./vendor/bxslider/bxslider.js";

class BxSlider {
	constructor() {
		// run on initial page load
		this.bxSliderHome();
		// run on window resize
		$(window).resize(this.bxSliderHome);
		/*
		if (navigator.userAgent.search("Firefox") >= 0) {
			var ff_version = navigator.userAgent.match(
				/Firefox\/([\d]+\.[\d])+/
			);
			ff_version = parseFloat(ff_version[1]);
			if (ff_version == 0 || ff_version >= 59) {
				$("body").on("mousedown", ".bx-viewport a", function() {
					var ff_link = $(this);
					var ff_href = ff_link.attr("href");
					if (ff_href) {
						location.href = ff_href;
						return false;
					}
				});
			}
		}
*/
		const sliderExists = document.querySelector(".slider-multi");
		const clientWidth = window.innerWidth && document.documentElement.clientWidth ?
			Math.min(window.innerWidth, document.documentElement.clientWidth) :
			window.innerWidth ||
			document.documentElement.clientWidth ||
			document.getElementsByTagName('body')[0].clientWidth

		if (sliderExists !== null) {
			var mySettings = {
				auto: false,
				wrapperClass: "slider-multi-wrapper",
				infiniteLoop: true,
				pagerSelector: ".slider-multi-pager",
				onSliderLoad: MultiSliderLoaded()
			};


			var slider = $(".slider-multi ul").bxSlider(mySettings);
			$(window)
				.on("orientationchange resize", function () {
					const mobileSlideWidth = parseInt(clientWidth - 40); // for left/right peeking
					const mobileLandscapeSlideWidth = parseInt((clientWidth - 40) / 2);
					const tabletSlideWidth = parseInt((clientWidth - 40) / 3);
					const tabletLandscapeSlideWidth = parseInt((clientWidth - 40) / 3);
					const bxSliderMulti = document.querySelector('.slider-multi')
					const bxSliderMultiWrapper = document.querySelector('.slider-multi-wrapper')
					/*
					if (clientWidth > 989) {
						setTimeout(function () {
							$(".bx-controls")
								.addClass("show")
								.removeClass("hide");
							//console.log('footer : ' + clientWidth);
						}, 1000);
					} else if (clientWidth <= 989) {
						setTimeout(function () {
							$(".bx-controls")
								.removeClass("show")
								.addClass("hide");
							//console.log('footer : ' + clientWidth);
						}, 1000);
					}
					*/
					if (clientWidth >= 801 && clientWidth <= 987) {
						mySettings.touchEnabled = true;
						mySettings.minSlides = 4;
						mySettings.maxSlides = 4;
						mySettings.moveSlides = 4;
						mySettings.nextText = "&#8250;";
						mySettings.prevText = "&#8249;";
						mySettings.pager = true;
						//mySettings.pagerSelector = ".slider-multi-pager";
						mySettings.slideWidth = tabletLandscapeSlideWidth;
						mySettings.slideMargin = 0; // was 10
						mySettings.onSliderLoad = MultiSliderLoaded();
						setTimeout(function () {
							slider.destroySlider();
							slider.reloadSlider(mySettings);
						}, 100);
						bxSliderMulti.style.width = clientWidth + 'px'
						bxSliderMultiWrapper.style.width = clientWidth + 'px'
						//console.log('Tablet & Landscape - window width: ' + clientWidth + ', ' + '.slider-multi width: ' + clientWidth + ', ' + '.slider-multi-wrapper width: ' + tabletLandscapeSlideWidth);

					} else if (clientWidth >= 600 && clientWidth <= 800) {
						mySettings.touchEnabled = true;
						mySettings.minSlides = 3;
						mySettings.maxSlides = 3;
						mySettings.moveSlides = 3;
						mySettings.pager = false;
						mySettings.controls = false;
						mySettings.slideWidth = tabletSlideWidth;
						mySettings.slideMargin = 0; // was 10
						mySettings.onSliderLoad = MultiSliderLoaded();
						setTimeout(function () {
							slider.destroySlider();
							slider.reloadSlider(mySettings);
						}, 100);
						bxSliderMulti.style.width = clientWidth + 'px'
						bxSliderMultiWrapper.style.width = clientWidth + 'px'
						//console.log('tablet - window width: ' + clientWidth + ', ' + '.slider-multi width: ' + clientWidth + ', ' + '.slider-multi-wrapper width: ' + tabletSlideWidth);
					} else if (clientWidth >= 450 && clientWidth <= 599) {
						mySettings.touchEnabled = true;
						mySettings.minSlides = 2;
						mySettings.maxSlides = 2;
						mySettings.moveSlides = 2;
						mySettings.pager = false;
						mySettings.controls = false;
						mySettings.slideWidth = mobileLandscapeSlideWidth;
						mySettings.slideMargin = 0; // was 10
						mySettings.onSliderLoad = MultiSliderLoaded();
						setTimeout(function () {
							slider.destroySlider();
							slider.reloadSlider(mySettings);
						}, 100);
						bxSliderMulti.style.width = clientWidth + 'px'
						bxSliderMultiWrapper.style.width = clientWidth + 'px'
						//console.log('mobileLandscape - window width: ' + clientWidth + ', ' + '.slider-multi width: ' + clientWidth + ', ' + '.slider-multi-wrapper width: ' + mobileLandscapeSlideWidth);

					} else if (clientWidth >= 320 && clientWidth <= 449) {
						mySettings.touchEnabled = true;
						mySettings.minSlides = 1;
						mySettings.maxSlides = 1;
						mySettings.moveSlides = 1;
						mySettings.pager = false;
						mySettings.controls = false;
						mySettings.slideWidth = mobileSlideWidth;
						mySettings.slideMargin = 0; // was 10
						mySettings.onSliderLoad = MultiSliderLoaded();
						setTimeout(function () {
							slider.destroySlider();
							slider.reloadSlider(mySettings);
						}, 100);
						bxSliderMulti.style.width = clientWidth + 'px'
						bxSliderMultiWrapper.style.width = clientWidth + 'px'
						//console.log('mobile - window width: ' + clientWidth + ', ' + '.slider-multi width: ' + clientWidth + ', ' + '.slider-multi-wrapper width: ' + mobileSlideWidth);
					} else {
						mySettings.touchEnabled = false;
						mySettings.minSlides = 5;
						mySettings.maxSlides = 5;
						mySettings.moveSlides = 5;
						mySettings.controls = true;
						mySettings.nextText = '&#8250';
						mySettings.prevText = '&#8249';
						mySettings.pager = true;
						mySettings.slideWidth = 154;
						mySettings.slideMargin = 14;
						mySettings.onSliderLoad = MultiSliderLoaded();
						setTimeout(function () {
							slider.destroySlider();
							slider.reloadSlider(mySettings);
						}, 100);
						bxSliderMulti.style.width = '912px'
						bxSliderMultiWrapper.style.width = '912px'
						let clientWidth = window.clientWidth
						if (clientWidth < 989) {
							let bxControls = document.querySelector('.bx-controls')
							bxControls.style.display = 'none'
						} else if (clientWidth > 990) {
							let bxControls = document.querySelector('.bx-controls')
							bxControls.style.display = 'block'
						}
						//console.log('laptop - window width: ' + clientWidth + ', ' + '.slider-multi width: 912px, ' + '.slider-multi-wrapper width: 912px')
					}
				})
				.trigger("resize"); // on load, trigger the resize event
			// load the slider when it's ready
			function MultiSliderLoaded() {
				let bxSliderMulti = document.querySelector('.slider-multi')
				let bxSliderMultiPager = document.querySelector('.slider-multi-pager')
				bxSliderMulti.classList.add('bxslider-visible');
				setTimeout(function () {
					//$(".slider-multi-pager").addClass("bxslider-visible");
					bxSliderMultiPager.classList.add('bxslider-visible');
				}, 1000);
			}
		}
	}
	bxSliderHome() {
		this.bxSliderHomeExists = document.querySelector('.slider-home')
		if (typeof this.bxSliderHomeExists != 'undefined' && this.bxSliderHomeExists != null) {
			//console.log("home slider found")
			let bxSliderHome = document.querySelector('.slider-home')
			$(".slider-home ul").bxSlider({
				auto: true,
				//preventDefaultSwipeX: false,
				//preventDefaultSwipeY: true,
				touchEnabled: true,
				minSlides: 1,
				maxSlides: 1,
				slideMargin: 0, //integer
				wrapperClass: "slider-home-wrapper",
				autoHover: true,
				controls: false,
				pager: true,
				pagerSelector: ".slider-home-pager",
				slideWidth: 960,
				pause: 10000,
				touchEnabled: false,
				// onLoad
				onSliderLoad: HomeSliderLoaded()
			});
			function HomeSliderLoaded() {
				//$(".slider-home").addClass("bxslider-visible");
				bxSliderHome.classList.add('bxslider-visible');
			}
		}
	}
}
export default BxSlider;
