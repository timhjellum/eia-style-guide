class ShrinkExpand {
	constructor() {
		this.header = document.getElementsByTagName("header");
		this.eventListeners();
	}

	eventListeners() {
		window.addEventListener('scroll', () => {
			if (window.scrollY > 100) {
				this.header[0].classList.add('shrink')
			}

			else {
				this.header[0].classList.remove('shrink')
			}
		});
	}
}
export default ShrinkExpand
