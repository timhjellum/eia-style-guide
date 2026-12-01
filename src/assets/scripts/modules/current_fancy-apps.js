import { Carousel } from '@fancyapps/ui'
import { Fancybox } from '@fancyapps/ui'
import { Autoplay } from '@fancyapps/ui/dist/carousel.autoplay.esm.js'
import getWindowWidth from './get-window-width'
import getDebounce from './get-debounce'

window.Fancybox = Fancybox

class FancyApps {
	constructor() {

		Carousel.Plugins.Autoplay = Autoplay;
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$                     Debounce                    $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ 

		function debounce(func, time) {
			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
				//console.log('resize')
			}
		}
*/
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v4 Multi Carousel           $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		const multiCarousel = document.querySelector('.carousel.multi');
		const homeCarousel = document.querySelector('.carousel.home');
		const energyOutlooksCarousel = document.querySelector('.carousel.energy-outlook')
		function runCarousel() {
			//if (multiCarousel) {
			if (typeof multiCarousel != 'undefined' && multiCarousel != null) {
				var sliderMultiSettings = {
					infinite: true,
					preload: 0,
					dragFree: false,
					initialPage: 0, // Number Index of initial page. Default: 0
					friction: 0.92,
					Autoplay: false
				};
				// tablet Landscape
				// tablet Landscape
				if (getWindowWidth() >= 801 && getWindowWidth() <= 1000) {
					sliderMultiSettings.slidesPerPage = 4;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
					// tablet
					// tablet
				} else if (getWindowWidth() >= 600 && getWindowWidth() <= 800) {
					sliderMultiSettings.slidesPerPage = 3;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
					// mobile Landscape
					// mobile Landscape
				} else if (getWindowWidth() >= 450 && getWindowWidth() <= 599) {
					sliderMultiSettings.slidesPerPage = 2;
					sliderMultiSettings.Dots = false;
					sliderMultiSettings.Navigation = false;
					// mobile
					// mobile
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

			/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
			/* $$$$$           FancyApps v4 Home Carousel            $$$$$ */
			/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

			if (typeof homeCarousel != 'undefined' && homeCarousel != null) {
				const homeCarousel = new Carousel(
					document.querySelector('.home'), {
				}, homeSettings,
					setTimeout(function () {
						document.querySelector('.carousel.home').classList.add('visible');
					}, 500))
				var homeSettings = {
					Autoplay: {
						timeout: 5000,
						hoverPause: true
					},
					slidesPerPage: 1,
					Dots: true,
					Navigation: false,
					infinite: true,
					preload: 0,
					dragFree: false,
					initialPage: 0, // Number Index of initial page. Default: 0
					friction: 0.92,
					center: true,
				}

				//myCarousel.plugins.Autoplay.start()

			}

			/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
			/* $$$$$      FancyApps v4 Energy Outlook Carousel       $$$$$ */
			/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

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
						//document.querySelector(fancybox.items[0].src).style.padding = '15px';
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
				/*
				done: (fancybox, slide, event) => {
					let closeButton = document.createElement('span')
					closeButton.classList.add('close')
					let modalWindow = document.querySelector('.fancybox__content')
					modalWindow.appendChild(closeButton)
					modalWindow.style.overflow = 'visible'
				}
				*/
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

		/*
		Fancybox.bind('open_customize', {
			type: 'inline',
			Autoplay: false,

		})
*/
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
			//if (hasLightbox[i].hasAttribute('data-fancybox-type', 'iframe')) {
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
		/* $$$$$      FancyApps v4 Primary Navigation / Menu     $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		if (document.querySelector('.nav-primary-item-link')) {
			var selectedNavItem = ''
			const mainCarousel = new Carousel(document.querySelector('#mainCarousel'), {
				Dots: false,
				friction: 0,
				Autoplay: false,
				type: 'inline',
				touch: false,
				on: {
					change: (carousel, to) => {

						// Clear active elements
						document.querySelectorAll('#thumbCarousel .primary-nav-active').forEach((el) => {
							el.classList.remove('primary-nav-active')
						})

						// Mark current elements as active
						document.querySelectorAll(`#thumbCarousel li[data-target]`).item(to).classList.add('primary-nav-active')
					},
				},
			});

			// Make links clickable
			document.getElementById('thumbCarousel').addEventListener('click', (event) => {
				selectedNavItem = event.target.dataset.target || ''

				if (selectedNavItem != '') {
					event.preventDefault()
					var currentTarget

					switch (selectedNavItem) {
						case 'nav-sources':
							currentTarget = 0
							break;
						case 'nav-topics':
							currentTarget = 1
							break;
						case 'nav-geography':
							currentTarget = 2
							break;
						case 'nav-tools':
							currentTarget = 3
							break;
						case 'nav-learn':
							currentTarget = 4
							break;
						case 'nav-news':
							currentTarget = 5
							break;
						case 'nav-default':
							currentTarget = 0
					}
					mainCarousel.slideTo(currentTarget)
				}
			})

			// Make links clickable
			const primaryNav = document.querySelectorAll('.nav-primary-item-link')

			primaryNav.forEach(navLink => {
				navLink.addEventListener('click', (event) => {
					selectedNavItem = event.target.dataset.target || '';

					if (selectedNavItem != '') {
						Fancybox.show([{
							src: '#menu',
							type: 'inline',
							touch: false,
							Autoplay: {
								timeout: 20000,
								autoStart: false,
								pauseOnHover: true
							}
						}], {

							on: {
								done: () => {
									document.querySelectorAll(`#thumbCarousel a[data-target="${selectedNavItem}"]`).item(0).click();
								},
								/*
								ready: () => {
									console.log(`Fancybox eventName: ready`);
									document.body.style.position = 'fixed';
									document.body.style.top = `-${window.scrollY}px`;
								},
								destroy: () => {
									console.log(`Fancybox eventName: destroy`);
									document.body.style.position = '';
									document.body.style.top = '';
								},
								*/
							}
						});
					}
				});
			});
			document.querySelectorAll('.nav-primary-item-link.menu-toggle').forEach(function (navLink) {
				navLink.addEventListener('click', function (event) {
					Fancybox.show([{
						type: 'inline',
						touch: false,
						Autoplay: {
							autoStart: false
						},

					}]);
				});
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