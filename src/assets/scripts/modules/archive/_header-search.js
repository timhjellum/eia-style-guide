class HeaderSearch {
	constructor() {
		this.mobileSearchButton = document.querySelector('.search-menu-toggle')
		this.mobileSearchButton.addEventListener('click', this.toggleMobileSearch)
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */

		// Debounce
		function debounce(func, time) {
			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
			};
		}

		// Function with stuff to execute
		function runAriaHiddenCheck() {
			//let window = document.querySelector('window')
			let windowWidth = window.clientWidth
			let mobileSearchButton = document.querySelector('.search-menu-toggle')
			let mobileMenuButton = document.querySelector('.menu-toggle')
			let primaryNavigation = document.querySelector('.nav-primary')
			let secondaryNavigation = document.querySelector('.nav-secondary')
			if (windowWidth > 989) {
				mobileSearchButton.setAttribute('aria-hidden', 'true')
				mobileMenuButton.setAttribute('aria-hidden', 'true')
				primaryNavigation.setAttribute('aria-hidden', 'false')
				secondaryNavigation.setAttribute('aria-hidden', 'false')
			} else if (windowWidth < 989) {
				mobileSearchButton.setAttribute('aria-hidden', 'false')
				mobileMenuButton.setAttribute('aria-hidden', 'false')
				primaryNavigation.setAttribute('aria-hidden', 'true')
				secondaryNavigation.setAttribute('aria-hidden', 'true')
			}
			//	console.log('Mobile Aria loaded or resized')
		}


		window.addEventListener("resize", debounce(runAriaHiddenCheck, 300))
		window.addEventListener("load", runAriaHiddenCheck)
		/*
		window.addEventListener("load", onLoadFunction);
		if (typeof this.mobileSearchButton != "undefined" && this.mobileSearchButton != null) {
		this.mobileSearchToggleButton()
	//	console.log("toggle button exists - Fire")
		}
		//listen for window resize event
		window.addEventListener('resize', function (event) {
		this.mobileSearchToggleButton()
	//	console.log("Resize")
		});
		*/
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */

	}
	toggleMobileSearch() {
		let mobileSearch = document.querySelector('.search-panel')
		let mobileHeader = document.querySelector('header')
		let mobileLogo = document.querySelector('.logo')

		if (!mobileSearch.classList.contains('show')) {
			mobileSearch.classList.add('show')
			mobileHeader.classList.add('show')
			mobileLogo.classList.add('show')
		} else {
			mobileSearch.classList.remove('show')
			mobileHeader.classList.remove('show')
			mobileLogo.classList.remove('show')
		}
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
		let x = mobileSearch.getAttribute('aria-expanded');
		if (x == 'true') {
			x = 'false'
		} else {
			x = 'true'
		}
		mobileSearch.setAttribute('aria-expanded', x)
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
		/* ***** accessibility ***** */
	}
}
export default HeaderSearch