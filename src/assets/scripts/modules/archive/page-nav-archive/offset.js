import getWindowWidth from '../get-window-width'
import getHeaderHeight from '../get-header-height'
import getDebounce from '../get-debounce'

class PageNavOffset {
	constructor() {
		window.addEventListener('scroll', runPageNavigation)
		window.addEventListener('resize', getDebounce(runPageNavigation, 300))
		window.addEventListener('load', runPageNavigation)
		/* create modal background */
		const offcanvasOverlay = document.createElement('div')
		offcanvasOverlay.setAttribute('class', 'fancybox__container is-animated offcanvas')
		offcanvasOverlay.setAttribute('role', 'dialog')
		offcanvasOverlay.setAttribute('tabindex', '-1')
		offcanvasOverlay.setAttribute('aria-modal', 'true')
		offcanvasOverlay.setAttribute('aria-hidden', 'false')
		offcanvasOverlay.setAttribute('aria-label', 'You can close this modal content with the ESC key')
		const offcanvasOverlayInner = document.createElement('div')
		offcanvasOverlayInner.setAttribute('class', 'fancybox__backdrop')
		offcanvasOverlay.appendChild(offcanvasOverlayInner)
		/* create menu open button */
		const offCanvasButton = document.createElement('button')
		offCanvasButton.setAttribute('class', 'menu-open')
		offCanvasButton.setAttribute('aria-label', 'Open Page Navigation')
		offCanvasButton.style.display = 'none'
		/* create hamburger menu */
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
		/* create label */
		var offCanvasMenuLabel = document.createElement('div')
		offCanvasMenuLabel.setAttribute('class', 'menu-label')
		offCanvasMenuLabel.innerHTML = 'In this issue'
		/* append hamburger menu and label */
		offCanvasButton.appendChild(offCanvasMenuIconWrapper)
		offCanvasButton.appendChild(offCanvasMenuLabel)
		/* append button to page */
		const pageContent = document.getElementById('page-content')
		pageContent.appendChild(offCanvasButton)
		pageContent.appendChild(offcanvasOverlay)
		/* query button for page navigation functions */
		const menuOpen = document.querySelector('.menu-open')
		const menuClose = document.querySelector('.menu-close')


		const scrollSpy = document.getElementById('scrollSpy')
		const offCanvas = document.getElementById('offCanvas')
		const pageNav = document.getElementsByClassName('page-nav') // both scrollSpy and offCanvas

		const menuWrapper = document.querySelector('#offCanvas .menu-wrapper')
		/* click methods page navigation functions */
		if (menuOpen) {
			menuOpen.addEventListener('click', () => {
				offCanvas.classList.add('is-opened')
				offcanvasOverlay.classList.add('is-visible')
			})
		}
		if (menuClose) {
			menuClose.addEventListener('click', () => {
				offCanvas.classList.remove('is-opened')
				offcanvasOverlay.classList.remove('is-visible')
			})
		}
		if (offcanvasOverlay) {
			offcanvasOverlay.addEventListener('click', () => {
				offCanvas.classList.remove('is-opened')
				offcanvasOverlay.classList.remove('is-visible')
			})
		}
		/* initiate page navigation gracefully */
		setTimeout(function () {
			offCanvas.classList.add('is-visible')
			offCanvas.style.display = ''
			scrollSpy.classList.add('is-visible')
			scrollSpy.style.display = ''
			//pageNav.classList.add('is-visible')
			//pageNav.style.display = ''
		}, 2000)
		/* active states of page navigation */
		const firstSection = document.getElementsByTagName('section')[0]
		const firstSectionBoundingBox = firstSection.getBoundingClientRect()
		const firstSectionDistanceToTop = firstSectionBoundingBox.top
		const innerWrapper = document.getElementsByClassName('l-inner-wrapper')[0]
		const pageNavListItem = document.querySelectorAll('.page-nav li')
		const sections = document.querySelectorAll('section')
		const header = document.getElementsByTagName('header')[0]
		function runPageNavigation() {
			const topDistance = window.scrollY
			var rectTop = firstSection.getBoundingClientRect().top
			// set top off-canvas open button sticky positioning
			const pageContentDistanceToTop = pageContent.getBoundingClientRect().top
			if (pageContentDistanceToTop <= 40) {
				pageContent.classList.add('sticky')
			}

			if (getWindowWidth() < 1450) { // if window too small, hide
				//pageNav.style.left = ''
				//pageNav.style.top = ''
				offCanvasButton.style.display = 'block'
				if (header.classList.contains('shrink') && pageContent.classList.contains('sticky')) {
					// user entered page on laptop and then reduces size (rare exception) of screen (went to mobile view)
					menuOpen.style.position = 'fixed'
					pageContent.style.margin = '0'
					//document.body.style.scrollPaddingTop = '150px'
					/*
					} else if (header.classList.contains('shrink') && !pageContent.classList.contains('sticky')) {
					console.log('shrink and null')
					menuOpen.style.position = 'static'
					*/
				} else if (!header.classList.contains('shrink') && pageContent.classList.contains('sticky')) {
					// user entered page on mobile
					menuOpen.style.position = 'sticky'
					pageContent.style.margin = '4px 0 -14px'
					//document.body.style.scrollPaddingTop = '140px'

				} else if (!header.classList.contains('shrink') && !pageContent.classList.contains('sticky')) {
					// user has not scrolled yet - mobile or laptio
					menuOpen.style.position = 'sticky'
					pageContent.style.margin = '4px 0 -14px'
				}
				/*
				if (pageNav.classList.contains('scroll-spy')) {
					pageNav.classList.remove('scroll-spy')
				}
				if (menuOpen.classList.contains('scroll-spy')) {
					menuOpen.classList.remove('scroll-spy')
				}
				menuOpen.classList.add('off-canvas')
				pageNav.classList.add('off-canvas')
				*/
			} else {
				var innerWrapperWidth = innerWrapper.offsetWidth
				var outsideWrapperWidthLeft = (getWindowWidth() - innerWrapperWidth) / 2
				var elemOffset = outsideWrapperWidthLeft + innerWrapperWidth
				offCanvas.style.marginTop = ''
				offCanvas.style.left = elemOffset + 'px'

				if (topDistance > 96) {
					offCanvas.style.top = topDistance + 140 + 'px'
				} else if (topDistance < 97) {
					offCanvas.style.top = 300 + 'px'
				}
				/*
				if (pageNav.classList.contains('off-canvas')) {
					pageNav.classList.remove('off-canvas')
				}
				if (menuOpen.classList.contains('off-canvas')) {
					menuOpen.classList.remove('off-canvas')
				}
				
				menuOpen.classList.add('scroll-spy')
				pageNav.classList.add('scroll-spy')
				*/
			}
			// start not sure if needed			if (window.scrollY >= firstSectionDistanceToTop) {
			// start v2
			let current = '';
			sections.forEach(section => {
				var sectionTop = section.offsetTop;

				if (Math.round(window.scrollY) >= sectionTop - 65) { // if yes
					current = section.getAttribute('id')
					//console.log(Math.round(window.scrollY) + ' is greater than ' + (sectionTop - 65) + ' current: ' + current)
				}
			})
			// end v2
			/* start v1
			let current = '';
			sections.forEach(section => {
			var sectionTop = section.offsetTop;
			if (window.scrollY >= sectionTop - 65) { // if yes
			current = section.getAttribute('id')
			}
			})
			end v1*/
			// start v2
			if (rectTop > (getHeaderHeight() + 60)) { // this state is scroll to top of page
				pageNavListItem.forEach(li => {
					li.classList.remove('active')
				})
			} else if (rectTop < (getHeaderHeight() + 60)) { // this state is scrolling and first section is active
				pageNavListItem.forEach(li => {
					li.classList.remove('active')
					if (current) {
						document.querySelector(`.page-nav li[data-id='${current}']`).classList.add('active')
					} else { // fallback if/when scroll to top or user clicks Top
						document.querySelector('.page-nav li[data-id]:nth-child(1)').classList.add('active')
					}
				})
			}
			// end v2
			/* start v1
			pageNavListItem.forEach(li => {
			li.classList.remove('active')
			if (current) {
			document.querySelector(`#pageNav li[data-id='${current}']`).classList.add('active')
			} else { // fallback if/when scroll to top or user clicks Top
			document.querySelector('#pageNav li:nth-child(2)').classList.add('active')
			}
			})
			end v1 */
			// end not sure if needed }


			//const header = document.getElementsByTagName('header')[0]
			//const sections = document.querySelectorAll('section')
			//const pageNavListItem = document.querySelectorAll('#pageNav li')
			//const scrollTopID = document.querySelector("#scrollTopID")
			//const headerHeightID = document.querySelector("#headerHeightID")
			//const firstSection = document.getElementsByTagName('section')[0]
			//const statusDIV = document.querySelector('.status')
			//let scroll = window.scrollY;
			//const firstSectionBoundingBox = firstSection.getBoundingClientRect()
			//const firstSectionDistanceToTop = firstSectionBoundingBox.top
			//const headerHeight = header.offsetHeight

			/* demo only
			const windowHeight = window.innerHeight
			const windowScrollPositionTop = window.scrollY | document.body.scrollTop
			const windowScrollPositionBottom = windowScrollPositionTop + windowHeight
			//statusDIV.innerHTML = (windowScrollPositionTop + 'px + ' + windowHeight + 'px = ' + windowScrollPositionBottom + 'px')
			*/

			//var offSetTop = firstSection.offsetTop
			//var scrollTop = firstSection.scrollTop

			//var rectBottom = firstSection.getBoundingClientRect().bottom

			//var clientTop = firstSection.clientTop

			//console.log('offSetTop: ' + offSetTop + ', scrollTop: ' + scrollTop + ', rectTop: ' + rectTop + ', pageOffsetTop: ' + pageOffsetTop + ', clientTop: ' + clientTop + '.')



			/* demo
			var pageOffsetTop = window.scrollY
			if (pageOffsetTop > 0) {
				header.classList.add('shrink')
			} else if (pageOffsetTop == 0) {
				header.classList.remove('shrink')
			}
			*/








			// end v2

		}
	}
}
export default PageNavOffset
