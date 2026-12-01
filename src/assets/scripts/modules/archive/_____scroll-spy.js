import getWindowWidth from '../get-window-width'

class ScrollSpy {
	constructor() {

		/* modal background */
		const offcanvasOverlay = document.createElement('div')
		offcanvasOverlay.setAttribute('class', 'fancybox__container is-animated offcanvas')
		offcanvasOverlay.setAttribute('role', 'dialog')
		offcanvasOverlay.setAttribute('tabindex', '-1')
		offcanvasOverlay.setAttribute('aria-modal', 'true')
		offcanvasOverlay.setAttribute('aria-hidden', 'false')
		offcanvasOverlay.setAttribute('aria-label', 'You can close this modal content with the ESC key')
		offcanvasOverlay.setAttribute('id', 'fancybox-3')
		const offcanvasOverlayInner = document.createElement('div')
		offcanvasOverlayInner.setAttribute('class', 'fancybox__backdrop')
		offcanvasOverlay.appendChild(offcanvasOverlayInner)

		/* menu open button */
		const offCanvasButton = document.createElement('button')
		offCanvasButton.setAttribute('class', 'menu-open')
		offCanvasButton.setAttribute('aria-label', 'Open Page Navigation')

		/* hamburger menu */
		var offCanvasMenuIconOne = document.createElement('div')
		offCanvasMenuIconOne.setAttribute('class', 'toggle-bar one')
		var offCanvasMenuIconTwo = document.createElement('div')
		offCanvasMenuIconTwo.setAttribute('class', 'toggle-bar two')
		var offCanvasMenuIconThr = document.createElement('div')
		offCanvasMenuIconThr.setAttribute('class', 'toggle-bar thr')
		var offCanvasMenuIconWrapper = document.createElement('div')
		offCanvasMenuIconWrapper.setAttribute('class', 'menu-icons')
		offCanvasMenuIconWrapper.appendChild(offCanvasMenuIconOne)
		offCanvasMenuIconWrapper.appendChild(offCanvasMenuIconTwo)
		offCanvasMenuIconWrapper.appendChild(offCanvasMenuIconThr)
		/* label */
		var offCanvasMenuLabel = document.createElement('div')
		offCanvasMenuLabel.setAttribute('class', 'menu-label')
		offCanvasMenuLabel.innerHTML = 'page navigation'
		/* append icons and label */
		offCanvasButton.appendChild(offCanvasMenuIconWrapper)
		offCanvasButton.appendChild(offCanvasMenuLabel)
		/* append button to page */
		var pageContent = document.getElementById('page-content')
		pageContent.appendChild(offCanvasButton)
		pageContent.appendChild(offcanvasOverlay)



		const menuOpen = document.querySelector('.menu-open')
		const menuClose = document.querySelector('.menu-close')
		const menuWrapper = document.querySelector('#pageNavOffCanvas .menu-wrapper')


		function toggleMenu() {
			menuOpen.addEventListener('click', () => {
				menuWrapper.classList.add('is-opened')
				offcanvasOverlay.classList.add('is-visible')
			})

			menuClose.addEventListener('click', () => {
				menuWrapper.classList.remove('is-opened')
				offcanvasOverlay.classList.remove('is-visible')
			})
			offcanvasOverlay.addEventListener('click', () => {
				menuWrapper.classList.remove('is-opened')
				offcanvasOverlay.classList.remove('is-visible')
			})

		}
		toggleMenu()


		// Debounce
		function debounce(func, time) {
			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
			};
		}

		setTimeout(function () {
			pageNavScrollSpy.classList.add('visible');
		}, 750)

		const firstSection = document.getElementsByTagName('section')[0]
		const firstSectionBoundingBox = firstSection.getBoundingClientRect()
		const firstSectionDistanceToTop = firstSectionBoundingBox.top
		const innerWrapper = document.getElementsByClassName('l-inner-wrapper')[0]
		//const switcherDiv = document.getElementById("DivDiv")
		const pageNavScrollSpy = document.getElementById('pageNavScrollSpy')

		const pageNavScrollSpyListItem = document.querySelectorAll('#pageNavScrollSpy li')
		const sections = document.querySelectorAll('section')
		const header = document.getElementsByTagName('header')[0]

		function runPageNavigation() {
			const topDistance = window.scrollY


			// set top off-canvas open button sticky positioning
			const pageContentDistanceToTop = pageContent.getBoundingClientRect().top
			if (pageContentDistanceToTop <= 40) {
				pageContent.classList.add('sticky')
			}

			//console.log(pageContentDistanceToTop + " vs " + topDistance)
			// set top pageNavScrollSpy sticky positioning
			if (topDistance > 96) {
				pageNavScrollSpy.style.top = topDistance + 140 + 'px'
			} else if (topDistance < 97) {
				pageNavScrollSpy.style.top = 300 + 'px'
			}

			// set left / right pageNavScrollSpy sticky positioning




			if (getWindowWidth() < 1100) { // if window too small, hide
				pageNavScrollSpy.style.marginTop = '-260px'
				pageNavScrollSpy.style.left = getWindowWidth()
			} else if (getWindowWidth() > 1100) {
				var innerWrapperWidth = innerWrapper.offsetWidth
				var outsideWrapperWidthLeft = (getWindowWidth() - innerWrapperWidth) / 2
				var elemOffset = outsideWrapperWidthLeft + innerWrapperWidth
				pageNavScrollSpy.style.marginTop = ''
				pageNavScrollSpy.style.left = elemOffset + 'px'

			}

			// start the scroll-spy

			/*
			if (window.scrollY < firstSectionDistanceToTop) {

				//console.log("do nothing")

			}
			else 
			*/
			if (window.scrollY >= firstSectionDistanceToTop) {
				let current = '';
				sections.forEach(section => {
					let sectionTop = section.offsetTop;

					if (window.scrollY >= sectionTop - 65) { // if yes
						current = section.getAttribute('id')
						//console.log("if window.scrollY: " + window.scrollY + "px >= section.offsetTop - 65: " + (sectionTop - 65) + "px then get the current section id: " + current)
					}
				})
				pageNavScrollSpyListItem.forEach(li => {
					li.classList.remove('active')
					document.querySelector(`#pageNavScrollSpy li[data-id='${current}']`).classList.add('active')
				})
			}
		}
		window.addEventListener("scroll", debounce(runPageNavigation, 300))
		window.addEventListener("resize", debounce(runPageNavigation, 300))
		window.addEventListener("load", debounce(runPageNavigation, 900))


	}
}
export default ScrollSpy
