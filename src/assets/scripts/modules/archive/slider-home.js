import { Carousel } from "@fancyapps/ui"
import getWindowWidth from './get-window-width'

class SliderHome {
	constructor() {
		console.log(getWindowWidth())
		var sliderHomeSettings = {
			slidesPerPage: 1,
			Dots: true,
			Navigation: false,
			infinite: true, // Default: true
			preload: 0, // Number of slides to preload before/after visible slides. Default: 0
			dragFree: false, // Should Carousel settle at any position after a swipe. Default: false
			initialPage: 0, // Number Index of initial page. Default: 0
			friction: 0.92, // Panzoom friction while changing page. Default: 0.92
			center: true,
		}
		const sliderHomeCarousel = new Carousel(
			document.querySelector(".carousel.home"),
			sliderHomeSettings
		)
	}
}
export default SliderHome
