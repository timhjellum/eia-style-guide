import { Carousel } from '@fancyapps/ui'
import { Fancybox } from '@fancyapps/ui'
import { Autoplay } from '@fancyapps/ui/dist/carousel.autoplay.esm.js'
import getWindowWidth from './get-window-width'
import getDebounce from './get-debounce'

window.Fancybox = Fancybox

class FancyApps {
	constructor() {

		Carousel.Plugins.Autoplay = Autoplay;
		const energyOutlooksCarousel = document.querySelector('.carousel.energy-outlook')
		function runCarousel() {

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
		/* $$$$$                FancyApps Defaults               $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		Fancybox.defaults.hideScrollbar = true
		Fancybox.defaults.ScrollLock = false

	}
}
export default FancyApps;