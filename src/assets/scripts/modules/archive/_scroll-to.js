class ScrollTo {
	constructor() {
		var apPage = document.querySelectorAll('.l-body-wrapper.ap').length
		var glossaryPage = document.querySelectorAll('.l-body-wrapper.glossary').length

		//console.log('AP: ' + apPage + ', glossary: ' + glossaryPage)

		if (apPage < 1 && glossaryPage < 1) {
			/*
			var pageAnchors = document.querySelectorAll("a[href*='#']:not([href='#']):not([href='#0']):not(.tabs a)")
			// add click events on the anchors that qualify
			pageAnchors.forEach((pageAnchor) => {
				pageAnchor.addEventListener("click", function (event) {
					event.preventDefault()
					// get the id or name value and remove the #ash
					let target = this.getAttribute("href").substring(1)
					// test if the target is an id
					function pageAnchorId(target) {
						return document.getElementById(target) !== null;
					}
					// test if the target is an name
					function pageAnchorName(target) {
						return document.querySelector(`[name=${target}]`) !== null;
					}

					const pageAnchorIdExists = pageAnchorId(target)
					console.log("page anchor id exists:", pageAnchorIdExists)

					const pageAnchorNameExists = pageAnchorName(target)
					console.log("page anchor name exists:", pageAnchorNameExists)

					if (pageAnchorIdExists == true) {
						// start
						document.getElementById(target).scrollIntoView({ behavior: "smooth" })
						doAccordionStuff(target)
						document.getElementById(target).classList.add("active")
						let nextElement = document.getElementById(target).nextElementSibling;
						nextElement.classList.add("expand")
						// end
					} else if (pageAnchorNameExists == true) {
						document.querySelector(`[name=${target}]`).scrollIntoView({ behavior: "smooth" })
						doAccordionStuff(target)
						document.querySelector(`[name=${target}]`).classList.add("active")
						let nextElement = document.querySelector(`[name=${target}]`)
							.nextElementSibling;
						nextElement.classList.add("expand")
					} else {
						console.log(target + " no matches")
					}
					function doAccordionStuff(target) {
						console.log(target)

						let activeElements = document.querySelectorAll(".active")
						activeElements.forEach((activeElement) => {
							console.log("activeElement found")
							activeElement.classList.remove("active")
						})
						let expandedElements = document.querySelectorAll(".expand")
						expandedElements.forEach((expandedElement) => {
							console.log("expandedElement found")
							expandedElement.classList.remove("expand")
						})
					}
				})
			})
			/*
			$target.focus()
			if ($target.is(":focus")) {
				return false
			} else {
				$target.attr("tabindex", "-1") // Adding tabindex for elements not focusable
				$target.focus() // Set focus again
			}
			*/

			var windowHash = decodeURI(window.location.hash)
			if (windowHash) {
				var target = window.location.hash.substring(1)

				//target = target.length ? target : document.getElementsByName(windowHash.substring(1))
				//onsole.log(target = target.length)
				//condition ? trueExpression : falseExpression

				if (document.querySelector(`[name=${target}]`)) {
					pageAnchorName(target)

				} else if (document.getElementById(target)) {
					pageAnchorId(target)
					//console.log("page anchor id exists: " + target)
				} else {
					console.log("not found")
				}



				//function pageAnchorName(target) {
				//	return document.querySelector(`[name=${target}]`) !== null;
				//}



			}

			function pageAnchorId(target) {
				document.getElementById(target).scrollIntoView({ behavior: "smooth" })
				document.getElementById(target).classList.add("active")
				let nextElement = document.getElementById(target).nextElementSibling;
				nextElement.classList.add("expand")
			}
			function pageAnchorName(target) {
				var targetName = document.querySelector(`[name=${target}]`)
				targetName.scrollIntoView({ behavior: "smooth" })

				console.log("page anchor name exists: " + targetName)
				//document.querySelector(`[name=${target}]`).scrollIntoView({ behavior: "smooth" })

				//var targetClick = document.querySelector(`[name=${target}]`).parentElement

				//triggerEvent(targetClick, 'click');

				//function triggerEvent(targetClick, event) {
				//	var clickEvent = new Event(event); // Create the event.
				//	console.log('click ' + targetClick + ', ' + event)
				//	targetClick.dispatchEvent(clickEvent);    // Dispatch the event.
				//	doAccordionStuff(target)
				//}
				//}
				//function doAccordionStuff(target) {

				/*
				var accordionContents = document.querySelectorAll('.accordion-content')
				accordionContents.forEach((accordionContent) => {
					if (accordionContent.style.display === 'block') {
						accordionContent.classList.remove('ui-accordion-content-active')
						accordionContent.setAttribute('aria-hidden', 'true')
						accordionContent.style.display = 'none'
						console.log('collapse all open')
					}
				})
				var accordionHeaders = document.querySelectorAll('.ui-accordion-header')
				accordionHeaders.forEach((accordionHeader) => {
					if (accordionHeader.contains('ui-accordion-content-active')) {
						accordionHeader.classList.remove('ui-accordion-content-active')
						accordionHeader.classList.remove('ui-state-active')
						accordionHeader.setAttribute('aria-selected', 'false')
						accordionHeader.setAttribute('aria-expanded', 'false')
						accordionHeader.setAttribute('tabindex', '-1')
						console.log('remove active from header')
					}
				})
*/
				var accordionHeaderActive = targetName.parentElement
				accordionHeaderActive.classList.add('ui-accordion-content-active')
				accordionHeaderActive.classList.add('ui-state-active')
				accordionHeaderActive.setAttribute('aria-selected', 'true')
				accordionHeaderActive.setAttribute('aria-expanded', 'true')
				accordionHeaderActive.setAttribute('tabindex', '0')
				var accordionContentExpanded = accordionHeaderActive.nextElementSibling
				accordionContentExpanded.classList.add('ui-accordion-content-active')
				accordionContentExpanded.setAttribute('aria-hidden', 'false')
				accordionContentExpanded.style.display = 'block'
				console.log('set ' + target + ' active and expand accordion')

			}
		}
	}
}
//}
//}
export default ScrollTo


// expanded

//.accordion-content
//.ui-accordion-content-active
//aria-hidden="false"
//style="display: block;"

//.accordion-content
//aria-hidden="true
//style = "display: none;"

//aria-selected="true" aria-expanded="true" tabindex="0"
//span class="ui-accordion-header-icon ui-icon ico collapse

//ui-accordion-header ui-accordion-header-collapsed  
//aria-selected="false
//aria-expanded="false
//tabindex= "-1"

//pan class="ui-accordion-header-icon ui-icon ico expand

