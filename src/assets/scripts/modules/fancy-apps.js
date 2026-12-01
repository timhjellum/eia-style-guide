import { Carousel } from '@fancyapps/ui'
import { Fancybox } from '@fancyapps/ui'
import { Autoplay } from '@fancyapps/ui/dist/carousel.autoplay.esm.js'
import getWindowWidth from './get-window-width'
import getDebounce from './get-debounce'

window.Fancybox = Fancybox

class FancyApps {
	constructor() {

		const multiCarousel = document.querySelector('.carousel.multi');
		//const homeCarousel = document.querySelector('.carousel.home');
		const energyOutlooksCarousel = document.querySelector('.carousel.energy-outlook')

		function runCarousel() {
			//  if multiCarousel
			if (typeof multiCarousel != 'undefined' && multiCarousel != null) {
				var sliderMultiSettings = {
					infinite: true,
					preload: 0,
					dragFree: false,
					initialPage: 0, // Number Index of initial page. Default: 0
					friction: 0.92,
					Autoplay: false
				};
				if (getWindowWidth() >= 801 && getWindowWidth() <= 1000) {
					sliderMultiSettings.slidesPerPage = 4;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
				} else if (getWindowWidth() >= 600 && getWindowWidth() <= 800) {
					sliderMultiSettings.slidesPerPage = 3;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
				} else if (getWindowWidth() >= 450 && getWindowWidth() <= 599) {
					sliderMultiSettings.slidesPerPage = 2;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
				} else if (getWindowWidth() >= 320 && getWindowWidth() <= 449) {
					sliderMultiSettings.slidesPerPage = 1;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.center = true;
					sliderMultiSettings.Navigation = false;
					//console.log('mobile: ' + getWindowWidth() + 'px');
				} else {
					sliderMultiSettings.slidesPerPage = 5;
					sliderMultiSettings.Dots = true;
					sliderMultiSettings.center = true;
					//sliderMultiSettings.Navigation = true;
					sliderMultiSettings.Navigation = {
						prevTpl: '‹',
						nextTpl: '›'
					}
				}
				const multiSlideCarousel = new Carousel(
					document.querySelector('.multi'),
					sliderMultiSettings,
					setTimeout(function () {
						document.querySelector('.carousel.multi').classList.add('visible');
					}, 500)
				);
			}
			if (typeof energyOutlooksCarousel != 'undefined' && energyOutlooksCarousel != null) {
				var energyOutlooksSettings = {
					slidesPerPage: 1,
					infinite: true,
					preload: 0,
					dragFree: false,
					friction: 0.92,
					Autoplay: false
				}
				// tablet Landscape
				// tablet Landscape
				if (getWindowWidth() >= 450 && getWindowWidth() <= 1000) {
					energyOutlooksSettings.Dots = false;
					energyOutlooksSettings.Navigation = false;

				} else if (getWindowWidth() >= 0 && getWindowWidth() <= 449) {
					energyOutlooksSettings.Dots = false;
					energyOutlooksSettings.center = true;
					energyOutlooksSettings.Navigation = false;
				} else {

					energyOutlooksSettings.Dots = false;
					energyOutlooksSettings.center = true;
					energyOutlooksSettings.Navigation = {
						prevTpl: '‹',
						nextTpl: '›'
					}
				}

				const energyOutlooksCarousel = new Carousel(
					document.querySelector('.energy-outlook'),
					energyOutlooksSettings,
					setTimeout(function () {
						document.querySelector('.carousel.energy-outlook').classList.add('visible');
					}, 500)
				)
			}
		}
		window.addEventListener('resize', getDebounce(runCarousel, 300))
		window.addEventListener('load', runCarousel)

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v4 enlarge image            $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.bind('.enlarge-image', {
			type: 'image',
			Thumbs: false,
			Toolbar: false,
			Autoplay: false,
			Image: {
				zoom: false,
				click: false,
				wheel: 'slide'
			},

			on: {

				ready: () => {

					document.body.style.position = 'fixed';
					document.body.style.top = `-${window.scrollY}px`;
				},
				destroy: () => {

					document.body.style.position = '';
					document.body.style.top = '';
				},
			}


		})

		Fancybox.bind('[data-fancybox="gallery"]', {
			Thumbs: false,
			Toolbar: false,
			Autoplay: false,
			Image: {
				zoom: false,
				click: false,
				wheel: 'slide'
			}
		});

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v4 enlarge chart            $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.bind('.enlarge-chart', {
			type: 'inline',
			Autoplay: false,
			on: {
				'*': function _(event, fancybox, slide) {
					if (event == 'Carousel.init') {
						document.querySelector(fancybox.items[0].src).classList.add('fancybox__chart');
						document.querySelector(fancybox.items[0].src).style.overflow = 'visible';
					}
					if (event == 'reveal' || 'Carousel.removeSlide') {
						var charts, chosenChart, fbSlideId;
						charts = Highcharts.charts;
						charts.forEach(function (chart, index) {
							fbSlideId = '#' + charts[index].renderTo.id;

							if (fbSlideId === fancybox.items[0].src) {
								chosenChart = chart;

								if (event == 'reveal') {
									chosenChart.reflow();
								} else if (event == 'Carousel.removeSlide') {
									document.querySelector(fbSlideId).style.setProperty('display', 'block');
									chosenChart.reflow();
								}

							}
						});
					}
				},
			}
		})

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v4 enlarge content          $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.bind('.enlarge-content', {
			type: 'inline',
			Autoplay: false,
			infinite: false,

			on: {
				ready: () => {
					document.body.style.position = 'fixed';
					document.body.style.top = `-${window.scrollY}px`;
				},

				destroy: () => {
					document.body.style.position = '';
					document.body.style.top = '';
				},
			}


		})

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$          bind lightbox to FancyApps v4          $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		var hasLightbox = document.getElementsByClassName('lightbox')
		for (var i = 0; i < hasLightbox.length; i++) {
			const href = hasLightbox[i].getAttribute('href');
			if (hasLightbox[i].hasAttribute('data-fancybox-type', 'iframe')) {
				hasLightbox[i].setAttribute('class', 'iframe')

			} else if (!hasLightbox[i].hasAttribute('data-fancybox-type', 'iframe')) {
				hasLightbox[i].setAttribute('class', 'enlarge-image')
			}
		}

		function closeModal() {
			Fancybox.close();
		}


		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ iframe $$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		var hasiFrame = document.getElementsByClassName('iframe');
		for (var i = 0; i < hasiFrame.length; i++) {
			const href = hasiFrame[i].getAttribute('href');
			hasiFrame[i].addEventListener('click', (event) => {
				event.preventDefault();
				//console.log('iframe src: ' + href);
				Fancybox.show(
					[
						{
							src: href,
							type: 'iframe',
							Autoplay: false,
							infinite: false
						},
					],
				);
			});
		}


		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$                FancyApps Defaults               $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.defaults.hideScrollbar = true
		Fancybox.defaults.ScrollLock = false

	}
}
export default FancyApps;