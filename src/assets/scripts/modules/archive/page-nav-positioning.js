
import getWindowWidth from '../get-window-width.js'

class PageNavPositioning {
	constructor() {

		//this.pageNav = document.getElementById('pageNavScrollSpy')
		this.headerExists = document.querySelector('header')
		if (this.headerExists) {

			// Debounce
			function debounce(func, time) {
				var time = time || 100 // 100 by default if no param
				var timer
				return function (event) {
					if (timer) clearTimeout(timer)
					timer = setTimeout(func, time, event)
				};
			}

			//const outerWrapper = document.getElementsByClassName('l-outer-wrapper')[0]
			const innerWrapper = document.getElementsByClassName('l-inner-wrapper')[0]
			const pageNavScrollSpy = document.getElementById('pageNavScrollSpy')

			function runHeaderFunctions() {



				setTimeout(function () {
					pageNavScrollSpy.classList.add("visible");
				}, 750)





				var topDistance = this.scrollY,
					header = document.getElementsByTagName('header')[0]

				if (topDistance > 96) {
					//header.classList.add('shrink')
					if (pageNavScrollSpy) {
						pageNavScrollSpy.style.top = topDistance + 140 + 'px'
						//pageNavScrollSpy.classList.add('header-collapsed')
					}
				} else if (topDistance < 97) {
					//header.classList.remove('shrink')
					if (pageNavScrollSpy) {
						//pageNavScrollSpy.classList.remove('header-collapsed')
						pageNavScrollSpy.style.top = 300 + 'px'
					}
				}



				if (pageNavScrollSpy) {
					if (getWindowWidth() < 1100) { // if window too small, hide
						pageNavScrollSpy.style.marginTop = '-260px'
						pageNavScrollSpy.style.left = getWindowWidth()
					} else if (getWindowWidth() > 1100) {
						var innerWrapperWidth = innerWrapper.offsetWidth
						//console.log("the width of the l-inner-wrapper: " + innerWrapper.offsetWidth)
						var outsideWrapperWidthLeft = (getWindowWidth() - innerWrapperWidth) / 2
						//console.log("the width of the left area: " + getWindowWidth() + " - " + innerWrapperWidth + " / 2 = " + (getWindowWidth() - innerWrapperWidth) / 2)
						var elemOffset = outsideWrapperWidthLeft + innerWrapperWidth
						//console.log("inner wrapper plus left area: " + innerWrapperWidth + " + " + outsideWrapperWidthLeft + " = " + elemOffset)
						pageNavScrollSpy.style.marginTop = ''
						pageNavScrollSpy.style.left = elemOffset + 'px'

					}
				}


			}
			window.addEventListener("resize", debounce(runHeaderFunctions, 300))
			window.addEventListener("scroll", runHeaderFunctions)
			window.addEventListener("load", runHeaderFunctions)
		}
	}
}
export default PageNavPositioning
