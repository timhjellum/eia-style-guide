// import bxslider from "../../../../node_modules/bxslider/dist/jquery.bxslider.min.js";
// the bxslider is no longer maintained and there is a bug that throws an error when users use the touchscreen.
// The error shows up in the console only and there's no known issues with the slider.
// A copy of the bxslider.js with the 'fix' and the file now resides on the global/scripts/bxslider file
import $ from "jquery";
import bxSlider from "./vendor/bxslider/bxslider.js";
import getWindowWidth from './get-window-width'

class BxSlider {
	constructor() {
		// run on initial page load
		this.bxSliderHome();
		// run on window resize
		$(window).resize(this.bxSliderHome);

		const sliderExists = document.querySelector(".slider-multi");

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
					const mobileSlideWidth = parseInt(getWindowWidth() - 40); // for left/right peeking
					const mobileLandscapeSlideWidth = parseInt((getWindowWidth() - 40) / 2);
					const tabletSlideWidth = parseInt((getWindowWidth() - 40) / 3);
					const tabletLandscapeSlideWidth = parseInt((getWindowWidth() - 40) / 3);
					const bxSliderMulti = document.querySelector('.slider-multi')
					const bxSliderMultiWrapper = document.querySelector('.slider-multi-wrapper')
					/*
					if (getWindowWidth() > 989) {
						setTimeout(function () {
							$(".bx-controls")
								.addClass("show")
								.removeClass("hide");
							//console.log('footer : ' + getWindowWidth());
						}, 1000);
					} else if (getWindowWidth() <= 989) {
						setTimeout(function () {
							$(".bx-controls")
								.removeClass("show")
								.addClass("hide");
							//console.log('footer : ' + getWindowWidth());
						}, 1000);
					}
					*/
					if (getWindowWidth() >= 801 && getWindowWidth() <= 1000) {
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
						bxSliderMulti.style.width = getWindowWidth() + 'px'
						bxSliderMultiWrapper.style.width = getWindowWidth() + 'px'
						bxSliderMulti.style.height = ''
						//console.log('Tablet & Landscape - window width: ' + getWindowWidth() + ', ' + '.slider-multi width: ' + getWindowWidth() + ', ' + '.slider-multi-wrapper width: ' + tabletLandscapeSlideWidth);

					} else if (getWindowWidth() >= 600 && getWindowWidth() <= 800) {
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
						bxSliderMulti.style.width = getWindowWidth() + 'px'
						bxSliderMultiWrapper.style.width = getWindowWidth() + 'px'
						bxSliderMulti.style.height = ''
						//console.log('tablet - window width: ' + getWindowWidth() + ', ' + '.slider-multi width: ' + getWindowWidth() + ', ' + '.slider-multi-wrapper width: ' + tabletSlideWidth);
					} else if (getWindowWidth() >= 450 && getWindowWidth() <= 599) {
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
						bxSliderMulti.style.width = getWindowWidth() + 'px'
						bxSliderMultiWrapper.style.width = getWindowWidth() + 'px'
						bxSliderMulti.style.height = ''
						//console.log('mobileLandscape - window width: ' + getWindowWidth() + ', ' + '.slider-multi width: ' + getWindowWidth() + ', ' + '.slider-multi-wrapper width: ' + mobileLandscapeSlideWidth);

					} else if (getWindowWidth() >= 320 && getWindowWidth() <= 449) {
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
						bxSliderMulti.style.width = getWindowWidth() + 'px'
						bxSliderMultiWrapper.style.width = getWindowWidth() + 'px'
						bxSliderMulti.style.height = ''
						//console.log('mobile - window width: ' + getWindowWidth() + ', ' + '.slider-multi width: ' + getWindowWidth() + ', ' + '.slider-multi-wrapper width: ' + mobileSlideWidth);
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
						bxSliderMulti.style.height = '231px'
						
						if (getWindowWidth() < 989) {
							let bxControls = document.querySelector('.bx-controls')
							bxControls.style.display = 'none'
						} else if (getWindowWidth() > 990) {
							let bxControls = document.querySelector('.bx-controls')
							bxControls.style.display = 'block'
						}
						//console.log('laptop - window width: ' + getWindowWidth() + ', ' + '.slider-multi width: 912px, ' + '.slider-multi-wrapper width: 912px')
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
