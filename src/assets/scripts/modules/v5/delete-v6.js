import getWindowWidth from '../get-window-width'
//import getHeaderHeight from './get-header-height'
import getDebounce from '../get-debounce'

class HeaderSearch {
	constructor() {
		let searchPanel = document.querySelector('.search-panel')
		const header = document.getElementsByTagName('header')[0]

		if (header) {
			function runAriaHiddenCheck() {
				let mobileNavigation = document.querySelector('.nav-mobile')
				let primaryNavigation = document.querySelector('.nav-primary')
				if (getWindowWidth() > 989) {
					mobileNavigation.setAttribute('aria-hidden', 'true')
					primaryNavigation.setAttribute('aria-hidden', 'false')
				} else if (getWindowWidth() < 989) {
					mobileNavigation.setAttribute('aria-hidden', 'false')
					primaryNavigation.setAttribute('aria-hidden', 'true')
				}
			}
			console.log('Mobile Aria loaded or resized')
			window.addEventListener('resize', getDebounce(runAriaHiddenCheck, 300))
			window.addEventListener('load', runAriaHiddenCheck)
			function hideSearchPanel() {
				console.log("scroll or resize so hide search panel")
				searchPanel.classList.remove('show-search-panel')
				searchPanel.classList.add('hide-search-panel')
				header.classList.remove('show-search-panel')
				header.classList.add('hide-search-panel')
			}
			window.addEventListener('resize', getDebounce(hideSearchPanel, 300))
			window.addEventListener('scroll', getDebounce(hideSearchPanel, 300))
			const innerWrapper = document.getElementsByClassName('l-inner-wrapper')[0]
			const socialSticker = document.getElementById('sticker')

			function runHeaderFunctions() {
				const footer = document.getElementsByTagName('footer')[0]
				const boundingBox = footer.getBoundingClientRect();
				const footerHeight = boundingBox.height;
				const windowHeight = window.innerHeight;
				const aboveFooterHeight = boundingBox.top - getCssTopAttribute(footer);
				if (aboveFooterHeight + footerHeight <= windowHeight) {
					const newFooterTop = windowHeight - (aboveFooterHeight + footerHeight);
					footer.style.top = newFooterTop + 'px';
				} else if (aboveFooterHeight + footerHeight > windowHeight) {
					footer.style.top = null;
				}
				function getCssTopAttribute(htmlElement) {
					const topString = htmlElement.style.top;
					if (topString === null || topString.length === 0) {
						return 0;
					}
					const extractedTopPixels = topString.substring(0, topString.length - 2);
					return parseFloat(extractedTopPixels);
				}
				var pageOffsetTop = window.scrollY
				if (pageOffsetTop > 0) {

					header.setAttribute('class', 'header shrink hide-search-panel')
					if (socialSticker) {
						socialSticker.style.top = pageOffsetTop + 52 + 'px'
						socialSticker.classList.add('header-collapsed')
					}
				} else if (pageOffsetTop == 0) {
					header.classList.remove('shrink')
					if (socialSticker) {
						socialSticker.classList.remove('header-collapsed')
						socialSticker.style.top = 96 + 'px'
					}
				}
				if (socialSticker) {
					if (getWindowWidth() < 1100) {
						socialSticker.style.top = -220 + 'px'
						socialSticker.style.left = 0 + 'px'
					} else if (getWindowWidth() > 1100) {
						var innerWrapperWidth = innerWrapper.offsetWidth
						var outsideWrapperWidthLeft = (getWindowWidth() - innerWrapperWidth) / 2
						var elemOffset = outsideWrapperWidthLeft + innerWrapperWidth
						socialSticker.style.marginTop = ''
						socialSticker.style.left = elemOffset + 'px'

					}
				}
			}
			window.addEventListener('resize', getDebounce(runHeaderFunctions, 300))
			window.addEventListener('scroll', runHeaderFunctions)
			window.addEventListener('load', runHeaderFunctions)


			var toggleSearchPanelButtons = document.getElementsByClassName('search-menu-toggle')
			const toggleSearchPanelArr = Array.from(toggleSearchPanelButtons);
			console.log(toggleSearchPanelButtons)
			toggleSearchPanelArr.forEach(toggleSearchPanelButton => {
				toggleSearchPanelButton.addEventListener('click', togglesearchPanel)
			})

			function togglesearchPanel() {
				if (searchPanel.classList.contains('hide-search-panel')) {

					searchPanel.classList.remove('hide-search-panel')
					searchPanel.classList.add('show-search-panel')
					header.classList.remove('hide-search-panel')
					header.classList.add('show-search-panel')
				} else {

					searchPanel.classList.remove('show-search-panel')
					searchPanel.classList.add('hide-search-panel')
					header.classList.remove('show-search-panel')
					header.classList.add('hide-search-panel')
				}
			}
		}
	}
}
export default HeaderSearch
