import getWindowWidth from '../get-window-width'
//import getHeaderHeight from '../get-header-height'
import getDebounce from '../get-debounce'

class AEOPageNav {
	constructor() {
		window.addEventListener('scroll', getDebounce(runPageNavigation, 300))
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
		const scrollSpyOffSet = document.querySelector('#scrollSpy.offset')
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
			//offCanvas.style.display = ''
			scrollSpy.classList.add('is-visible')
			//scrollSpy.style.display = ''
			//pageNav.classList.add('is-visible')
			//pageNav.style.display = ''
		}, 2000)
		/* active states of page navigation */
		const firstSection = document.getElementsByTagName('section')[0]
		//const firstSectionBoundingBox = firstSection.getBoundingClientRect()
		//const firstSectionDistanceToTop = firstSectionBoundingBox.top
		const innerWrapper = document.getElementsByClassName('l-inner-wrapper')[0] // offset position
		const pageNavListItem = document.querySelectorAll('.page-nav li')
		const sections = document.querySelectorAll('section')
		const header = document.getElementsByTagName('header')[0]
		function runPageNavigation() {

			const topDistance = window.scrollY // offset position

			// set top off-canvas open button sticky positioning
			/*
			const pageContentDistanceToTop = pageContent.getBoundingClientRect().top
			if (pageContentDistanceToTop <= 40) {
				pageContent.classList.add('sticky')
			}
			*/
			// if offset min-width becomes 1450, otherwise (if nested and sticky) 900
			var width = (scrollSpyOffSet) ? 1450 : 1025 // 900

			if (getWindowWidth() < width) { // if window too small, hide
				menuOpen.style.display = 'block'
				scrollSpy.style.display = 'none'
				offCanvas.style.display = 'block'
				//console.log(getWindowWidth() + " less than width")
				if (header.classList.contains('shrink') && (getWindowWidth() < 1025)) {
					// user entered page on laptop and then reduces size (rare exception) of screen (went to mobile view)
					menuOpen.style.position = 'fixed'
					pageContent.style.margin = ''
					menuOpen.style.top = '40px'
					//console.log(getWindowWidth() + " less than width")
				} else if (header.classList.contains('shrink') && (getWindowWidth() > 1025)) {
					menuOpen.style.position = 'fixed'
					pageContent.style.margin = ''
					menuOpen.style.top = '50px'
					//console.log(getWindowWidth() + " less than width")
				} else if (!header.classList.contains('shrink')) {
					// user entered page on mobile or Top button
					menuOpen.style.position = ''
					pageContent.style.margin = '4px 0 -14px'
					menuOpen.style.display = "inline-block"
					//console.log(getWindowWidth() + " less than width")
				}
			} else {
				var innerWrapperWidth = innerWrapper.offsetWidth // width of content area
				var outsideWrapperWidthLeft = (getWindowWidth() - innerWrapperWidth) / 2 // window width - width of content area = width of left and right sides
				var elemOffset = outsideWrapperWidthLeft + innerWrapperWidth // width of content area + width of left side only
				scrollSpy.style.display = 'block'
				menuOpen.style.top = ''
				menuOpen.style.display = 'none'
				//console.log(getWindowWidth() + " more than width")
				if (scrollSpyOffSet) {
					scrollSpyOffSet.style.marginTop = ''
					scrollSpyOffSet.style.left = elemOffset + 'px'
					//console.log("1450 or more")
					menuOpen.style.display = 'none'
					if (topDistance > 96) {
						scrollSpyOffSet.style.top = topDistance + 140 + 'px'
					} else if (topDistance < 97) {
						scrollSpyOffSet.style.top = 300 + 'px'
					}
				}

			}

			let current = '';
			sections.forEach(section => {
				var sectionTop = section.offsetTop;

				if (Math.round(window.scrollY) >= sectionTop - 65) { // if yes
					current = section.getAttribute('id')
					//console.log(Math.round(window.scrollY) + ' is greater than ' + (sectionTop - 65) + ' current: ' + current)
					//console.log('In range so getting current: ' + current)
				}
			})
			// scroll-spy
			/*
			var rectTop = firstSection.getBoundingClientRect().top
			if (rectTop > (getHeaderHeight() + 60)) { // this state is scroll to top of page
			pageNavListItem.forEach(li => {
			li.classList.remove('active')
			})
			} else if (rectTop < (getHeaderHeight() + 60)) { // this state is scrolling and first section is active
			*/
			pageNavListItem.forEach(li => {
				// if there is a current identified, remove all the other class=active and only add the active class to the current
				//li.classList.remove('active')
				//li(data - id='active').classList.add('active')
				/*
				if (li.classList == 'active') {
				//console.log("found actives and removing")
					li.classList.remove('active')
				}
				*/
				if (li.dataset.id == `${current}`) {
					//console.log("found current match")
					li.classList.add('active')
				} else {
					li.classList.remove('active')
				}
				/*
				if (current) {
					document.querySelector(`#scrollSpy li[data-id='${current}']`).classList.add('active')
				}
				*/
				//if ((!current) && (document.querySelector('#scrollSpy li').className == 'active')) {
				//	document.querySelector('#scrollSpy li').classList.remove('active');
				//}

				/*
				{ // fallback if/when scroll to top or user clicks Top
				li.classList.remove('active')
				//document.querySelector('.page-nav li[data-id]:nth-child(1)').classList.add('active')
				//document.querySelector(`#scrollSpy li[data-id]:nth-child(1)`).classList.add('active')
				//document.querySelector(`#offCanvas li[data-id]:nth-child(1)`).classList.add('active')
				}
				*/
			})
			//}
		}
	}
}
export default AEOPageNav