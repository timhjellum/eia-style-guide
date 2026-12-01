class Carousel {
	constructor() {
		this.slider = document.querySelector("[data-carousel]");
		this.buttons = document.querySelectorAll("[data-carousel-button]");


		//this.buttonElements()
		//}
		//  buttonElements()
		this.buttons.forEach((button) => {
			button.addEventListener("click", () => {
				const offset = button.dataset.carouselButton === "next" ? 1 : -1;
				const slides = button
					.closest("[data-carousel]")
					.querySelector("[data-slides]");
				const activeSlide = slides.querySelector("[data-active]");
				let newIndex = [...slides.children].indexOf(activeSlide) + offset;
				//console.log('new index: ' + newIndex)
				if (newIndex < 0) newIndex = slides.children.length - 1;
				console.log(slides.children.length);
				if (newIndex >= slides.children.length) newIndex = 0;
				slides.children[newIndex].dataset.active = true;
				delete activeSlide.dataset.active;
				//startInterval()
			});
		});

		const nextSlide = () => {
			const slides = this.slider.querySelector("[data-slides]");
			const activeSlide = slides.querySelector("[data-active]");
			let nextIndex = [...slides.children].indexOf(activeSlide) + 1;
			//console.log('next index: ' + nextIndex)
			if (nextIndex < 0) nextIndex = slides.children.length - 1;
			if (nextIndex >= slides.children.length) nextIndex = 0;
			slides.children[nextIndex].dataset.active = true;
			delete activeSlide.dataset.active;
			// dots
			const dots = this.slider.querySelector("[data-dots]");
			const activeDot = dots.querySelector("[data-active]");
			dots.children[nextIndex].dataset.active = true;
			delete activeDot.dataset.active;
			setTimeout(() => {
				console.log("exit");
			}, 12000);
		};

		const exitSlide = () => {
			setTimeout(() => {
				nextSlide();
				const element = document.querySelector(".slide.exit");
				//element.classList.toggle("exit", false);
			}, 1000);
		};

		class CarouselInterval {
			constructor(callback, interval) {
				this.callback = callback;
				this.interval = interval;
				this.intervalId = null;
				this.paused = false;
			}
			start() {
				if (!this.intervalId) {
					this.intervalId = setInterval(() => {
						if (!this.paused) {
							this.callback();
						}
					}, this.interval);
				}
			}
			pause() {
				this.paused = true;
			}
			resume() {
				this.paused = false;
			}
			stop() {
				clearInterval(this.intervalId);
				this.intervalId = null;
				this.paused = false;
			}
		}

		const carouselInterval = new CarouselInterval(() => {
			console.log("Interval executed");
			const activeSlide = document.querySelector("[data-active]");
			activeSlide.classList.add("exit");
			exitSlide();
		}, 5000);

		carouselInterval.start(); // Start the interval
		// Pause on hover
		this.slider.addEventListener("mouseover", function () {
			carouselInterval.pause();
			console.log("Interval paused");
		});
		this.slider.addEventListener("mouseout", function () {
			carouselInterval.resume();
			console.log("Interval resumed");
		});


		setTimeout(() => {
			carouselInterval.pause(); // Pause after 3 seconds
			console.log("Interval paused");
		}, 3000);

		setTimeout(() => {
			carouselInterval.resume(); // Resume after 6 seconds
			console.log("Interval resumed");
		}, 6000);

		setTimeout(() => {
			carouselInterval.stop(); // Stop after 90 seconds
			console.log("Interval stopped");
		}, 90000);

	}

}
export default Carousel;