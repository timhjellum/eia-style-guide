import { Carousel } from './vendor/star/carousel/carousel.esm.js'
import { Fancybox } from './vendor/star/fancybox/fancybox.esm.js'
import { Autoplay } from './vendor/star/carousel/carousel.autoplay.esm.js'
import getWindowWidth from './get-window-width'
import getDebounce from './get-debounce'

window.Fancybox = Fancybox

class FancyApps {
	constructor() {
		console.log('fancyapps v5');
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
				
			}
		}
*/
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v5 Multi Carousel           $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		const multiCarousel = document.querySelector('.carousel.multi');

		const energyOutlooksCarousel = document.querySelector('.carousel.energy-outlook')
		function runCarousel() {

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

				} else {
					sliderMultiSettings.slidesPerPage = 5;
					sliderMultiSettings.Dots = true;
					sliderMultiSettings.center = true;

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
			/* $$$$$      FancyApps v5 Energy Outlook Carousel       $$$$$ */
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
		/* $$$$$           FancyApps v5 enlarge image            $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		document.addEventListener("readystatechange", (event) => {
			Fancybox.bind('.enlarge-image', {
				type: 'image',
				Thumbs: false,
				Toolbar: false,
				Autoplay: false,
				Images: {
					zoom: false,
					click: false,
					wheel: 'slide'
				}
			});

			Fancybox.bind('[data-fancybox="gallery"]', {
				Thumbs: false,
				Toolbar: false,
				Autoplay: false,
				Images: {
					zoom: false,
					click: false,
					wheel: 'slide'
				}
			});
		});
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v5 enlarge chart            $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		var hasCharts, pageCharts, pageChartsIds;
		document.addEventListener("readystatechange", (event) => {
			hasCharts = document.querySelector('.enlarge-chart');
			if (typeof hasCharts != 'undefined' && hasCharts != null) {
				pageCharts = Highcharts.charts;
				pageChartsIds = new Array(pageCharts.length);
				pageCharts.forEach(function (chart, index) {
					pageChartsIds[index] = '#' + chart.renderTo.id;
				});
			}
		});

		Fancybox.bind('.enlarge-chart', {
			type: 'inline',
			Autoplay: false,
			on: {
				"Carousel.beforeInitSlide": (fancybox, carousel, slide) => {
					document.querySelector(slide.src).classList.add('fancybox__chart');
					document.querySelector(slide.src).style.overflow = 'visible';
				},
				destroy: (fancybox) => {
					const slide = fancybox.getSlide();

					var charts, chosenChart, fbSlideId;
					//charts = pageCharts;

					pageChartsIds.forEach(function (id, index) {
						if (id === slide.src) {
							//console.log("inside if, reflow");
							chosenChart = pageCharts[index];
							document.querySelector(id).style.setProperty('display', 'block');
							chosenChart.reflow();
						}
					});
				}
			}
		})

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v5 enlarge content          $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.bind('.enlarge-content', {
			type: 'inline',
			Autoplay: false,
			infinite: false
		})

		/*
		Fancybox.bind('open_customize', {
			type: 'inline',
			Autoplay: false,

		})
*/
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$          bind lightbox to FancyApps v5          $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		document.addEventListener("readystatechange", (event) => {
		
			if (event.target.readyState === "complete") {
				
			  var hasLightboxClass = document.getElementsByClassName('lightbox');

			  for (var i = 0; i <= hasLightboxClass.length; i++) {
				if(hasLightboxClass[i] !== undefined) {
					var href = hasLightboxClass[i].getAttribute('href');

					if (href != undefined && href != null) {
						if(hasLightboxClass[i].hasChildNodes()){

							if(hasLightboxClass[i].childNodes[0].nodeName === '#text'){
								hasLightboxClass[i].setAttribute('data-src', href);
								hasLightboxClass[i].setAttribute('data-type', 'iframe');
								hasLightboxClass[i].setAttribute('data-width', '940');
								hasLightboxClass[i].classList.add('iframe');
							}
							else if (hasLightboxClass[i].childNodes[0].nodeName === 'IMG') {
								hasLightboxClass[i].classList.add('enlarge-image');
							}
						}
					}
					
				}
			  }
				
			}
		});
		
		Fancybox.bind("a.lightbox", {
			
		});	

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
		/* $$$$$      FancyApps v5 Primary Navigation / Menu     $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		if (document.querySelector('.nav-primary-item-link')) {
			var selectedNavItem = ''
			const mainCarousel = new Carousel(document.querySelector('#mainCarousel'), {
				Dots: false,
				friction: 0,
				Autoplay: false,
				type: 'inline',
				touch: false,
				Navigation: false,
				on: {
					change: (carousel, to) => {


						document.querySelectorAll('#thumbCarousel .primary-nav-active').forEach((el) => {
							el.classList.remove('primary-nav-active')
						})


						document.querySelectorAll(`#thumbCarousel li[data-target]`).item(to).classList.add('primary-nav-active')
					},
				},
			});


			document.getElementById('thumbCarousel').addEventListener('click', (event) => {
				selectedNavItem = event.target.dataset.target || ''
				console.log("selected nav item: " + selectedNavItem)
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
			const MobilePrimaryNav = document.querySelectorAll('.nav-primary-item-link.menu-toggle')

			MobilePrimaryNav.forEach(navLink => {
				navLink.addEventListener('click', (event) => {

					selectedNavItem = 'nav-sources';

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
									document.querySelectorAll('#thumbCarousel a[data-target="nav-sources"]').item(0).click();
								},
							}

						});
					}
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