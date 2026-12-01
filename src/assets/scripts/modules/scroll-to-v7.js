import $ from "jquery"

class ScrollTo {
	constructor() {
		// url hash detection
		if (window.location.hash) {
			const target = window.location.hash.split('#')[1];
			runScrollTo(target);
		} else {
			console.log('no hash found in the url.');
		}

		// link handler
		const anchors = document.querySelectorAll("[href*='#']");
		anchors.forEach((anchor) => {
			anchor.addEventListener('click', (event) => {
				event.preventDefault();
				const href = event.target.getAttribute('href');
				const target = href.substring(1);
				runScrollTo(target);
			});
		});

		function runScrollTo(target) {
			console.log('Hash exists: ' + target);
			const scrollToNestedName = document.querySelector(`.accordion-content [name='${target}']`);
			const scrollToNestedId = document.querySelector(`.accordion-content [id='${target}']`);
			const scrollToName = document.querySelector(`[name='${target}']`);
			const scrollToId = document.querySelector(`[id='${target}']`);
			if (scrollToNestedName) {
				closeAccordion();
				let nestedTarget = `[name=${target}]`
				openAccordion(nestedTarget);
			} else if (scrollToNestedId) {
				closeAccordion();
				let nestedTarget = `[id=${target}]`;
				openAccordion(nestedTarget);
			} else if (scrollToName) {
				console.log(`scroll to target [name=${target}] and close the accordions if applicable`)
				closeAccordion();
				scrollToName.scrollIntoView({ behavior: "smooth", block: "start" });
				scrollToName.classList.add('flash')
				const parentOfName = scrollToName.parentElement.closest("h3");
				if (parentOfName) {
					console.log(`the target [name=${target}] has a parent of h3 so open the accordion panel`);
					scrollToName.parentElement.closest("h3").classList.add('flash')
					scrollToName.parentElement.closest("h3").classList.remove("ui-corner-all");
					scrollToName.parentElement.closest("h3").classList.add(
						"ui-accordion-header-active",
						"ui-state-active",
						"ui-corner-top"
					);
					scrollToName.parentElement.closest("h3").setAttribute("aria-selected", "true");
					scrollToName.parentElement.closest("h3").setAttribute("tabindex", 0);
					scrollToName.parentElement.closest("h3").nextElementSibling.classList.add(
						"ui-accordion-content-active"
					);
					scrollToName.parentElement.closest("h3").nextElementSibling.setAttribute("aria-expanded", "true");
					scrollToName.parentElement.closest("h3").nextElementSibling.setAttribute("aria-hidden", "false");
					scrollToName.parentElement.closest("h3").nextElementSibling.style.display = "block";

				} else {
					console.log(`the target [id=${target}] doesn't have a parent h3`);
				}
			} else if (scrollToId) {
				console.log(`scroll to target [id=${target}] and close the accordions if applicable`)
				closeAccordion();
				scrollToId.scrollIntoView({ behavior: "smooth", block: "start" });
				scrollToId.classList.add('flash')
				const h3s = document.querySelectorAll("h3");
				for (const h3 of h3s) {
					if (h3.matches(`#${target}`)) {
						console.log(`The [id=${target}] is an h3 so open the accordion panel`);
						scrollToId.classList.remove("ui-corner-all");
						scrollToId.classList.add(
							"ui-accordion-header-active",
							"ui-state-active",
							"ui-corner-top"
						);
						scrollToId.setAttribute("aria-selected", "true");
						scrollToId.setAttribute("tabindex", 0);
						scrollToId.nextElementSibling.classList.add(
							"ui-accordion-content-active"
						);
						scrollToId.nextElementSibling.setAttribute("aria-expanded", "true");
						scrollToId.nextElementSibling.setAttribute("aria-hidden", "false");
						scrollToId.nextElementSibling.style.display = "block";

					} else {
						console.log(`The [id=${target}] is not an h3`);
					}
				}
			} else {
				console.log('none found');
			}
		}

		function openAccordion(nestedTarget) {
			console.log(`scroll to nested target ${nestedTarget}`)
			function sleep(ms) {
				return new Promise(resolve => setTimeout(resolve, ms));
			}
			sleep(500).then(() => {
				document.querySelector(nestedTarget).closest('.accordion-content').previousElementSibling.classList.remove('ui-corner-all');
				document.querySelector(nestedTarget).closest('.accordion-content').previousElementSibling.classList.add('ui-accordion-header-active', 'ui-state-active', 'ui-corner-top');
				document.querySelector(nestedTarget).closest('.accordion-content').previousElementSibling.setAttribute('aria-selected', 'true');
				document.querySelector(nestedTarget).closest('.accordion-content').previousElementSibling.setAttribute('tabindex', 0);
				document.querySelector(nestedTarget).closest('.accordion-content').classList.add('ui-accordion-content-active');
				document.querySelector(nestedTarget).closest('.accordion-content').setAttribute('aria-expanded', 'true');
				document.querySelector(nestedTarget).closest('.accordion-content').setAttribute('aria-hidden', 'false');
				document.querySelector(nestedTarget).closest('.accordion-content').style.display = 'block';
				document.querySelector(nestedTarget).scrollIntoView({ behavior: 'smooth', block: 'start' })
				document.querySelector(nestedTarget).classList.add('flash')
			});
		}

		function closeAccordion() {
			const accordionHeader = document.querySelectorAll('.ui-accordion-header');
			const accordionContent = document.querySelectorAll('.ui-accordion-content');
			accordionHeader.forEach((accordion) => {
				accordion.classList.add("ui-corner-all");
				accordion.classList.remove(
					"ui-accordion-header-active",
					"ui-state-active",
					"ui-corner-top"
				);
				accordion.setAttribute("aria-selected", "false");
				accordion.setAttribute("tabindex", -1);
			});
			accordionContent.forEach((content) => {
				content.classList.remove("ui-accordion-content-active");
				content.setAttribute("aria-expanded", "false");
				content.setAttribute("aria-hidden", "true");
				content.style.display = "none";
			});
		}
	}
}
export default ScrollTo
