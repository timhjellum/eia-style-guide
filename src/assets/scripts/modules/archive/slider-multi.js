import { Carousel } from "@fancyapps/ui";
import getWindowWidth from './get-window-width'

class SliderMulti {
	constructor() {
		//console.log(getWindowWidth())
		var sliderMultiSettings = {
			infinite: true, // Default: true
			preload: 0, // Number of slides to preload before/after visible slides. Default: 0
			dragFree: false, // Should Carousel settle at any position after a swipe. Default: false
			initialPage: 0, // Number Index of initial page. Default: 0
			friction: 0.92, // Panzoom friction while changing page. Default: 0.92
		};

		//var carouselNavigation = document.querySelector(".carousel__nav");
		var carousel = document.querySelector(".carousel.multi");

		function runCarousel() {

			// tablet Landscape
			// tablet Landscape

			if (getWindowWidth() >= 801 && getWindowWidth() <= 1000) {
				sliderMultiSettings.slidesPerPage = 4;
				sliderMultiSettings.Dots = false;
				sliderMultiSettings.Navigation = false;
				//document.querySelectorAll(".carousel__slide").style.width = "25%";
				carousel.style.width = getWindowWidth() + "px";
				console.log("tablet-landscape: " + getWindowWidth() + "px");
				// tablet
				// tablet
			} else if (getWindowWidth() >= 600 && getWindowWidth() <= 800) {
				sliderMultiSettings.slidesPerPage = 3;
				sliderMultiSettings.Dots = false;
				sliderMultiSettings.Navigation = false;
				carousel.style.width = getWindowWidth() + "px";
				console.log("tablet: " + getWindowWidth() + "px");
				// mobile Landscape
				// mobile Landscape
			} else if (getWindowWidth() >= 450 && getWindowWidth() <= 599) {
				sliderMultiSettings.slidesPerPage = 2;
				sliderMultiSettings.Dots = false;
				sliderMultiSettings.Navigation = false;
				carousel.style.width = getWindowWidth() + "px";
				console.log("mobile-landscape: " + getWindowWidth() + "px");
				// mobile
				// mobile
			} else if (getWindowWidth() >= 320 && getWindowWidth() <= 449) {
				sliderMultiSettings.slidesPerPage = 1;
				sliderMultiSettings.Dots = false;
				sliderMultiSettings.center = true;
				sliderMultiSettings.Navigation = false;
				console.log("mobile: " + getWindowWidth() + "px");
				/*
			} else if (getWindowWidth() >= 0 && getWindowWidth() <= 319) {
					//myCarousel.destroy();
					//alert("destroy");
					console.log(
						"mobile: 0px, carousel slide width: 0px, carousel style width: 0px"
					);
					// laptop
					// laptop
					*/
			} else {
				sliderMultiSettings.slidesPerPage = 5;
				sliderMultiSettings.Dots = false;
				sliderMultiSettings.center = true;
				//sliderMultiSettings.Navigation = true;
				sliderMultiSettings.Navigation = {
					prevTpl: "‹",
					nextTpl: "›"
				}
				carousel.style.width = 912 + "px";
				console.log("laptop: 912px");

			}
			const myCarousel = new Carousel(
				document.querySelector(".multi"),
				sliderMultiSettings
			);
		}
		window.addEventListener("resize", runCarousel)

		/*
		function outputsize() {
		  runCarousel();
		}
		outputsize();
		new ResizeObserver(outputsize).observe(getWrapper);
		*/

		window.addEventListener("load", runCarousel)
		/*
	    
		function mobile() {
		  ;
		  console.log(getWindowWidth());
		}
		function mobileLandscape() {
	    
		  console.log(getWindowWidth());
		}
		function tablet() {
	    
		 
		}
		function tabletLandscape() {
	    
		}
		function laptop() {
	    
		}
		*/

	}
}
export default SliderMulti
