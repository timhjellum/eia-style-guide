<<<<<<< HEAD

class PrimaryNavigation {
	constructor() {
		this.topicLinks = [...document.querySelectorAll("[data-topic]")];
		this.topicPanels = [...document.querySelectorAll(".topic")];

		this.topic1 = document.querySelector(".topic-1");
		this.topic2 = document.querySelector(".topic-2");
		this.topic3 = document.querySelector(".topic-3");
		this.topic4 = document.querySelector(".topic-4");
		this.topic5 = document.querySelector(".topic-5");

		this.topicSelector1 = document.querySelector(".topic-selector-1");
		this.topicSelector2 = document.querySelector(".topic-selector-2");
		this.topicSelector3 = document.querySelector(".topic-selector-3");
		this.topicSelector4 = document.querySelector(".topic-selector-4");
		this.topicSelector5 = document.querySelector(".topic-selector-5");
		this.body = document.body;
		this.rootElement = document.documentElement;
		this.megaMenu = document.querySelector(".mega-menu");
		this.megaMenuOverlay = document.querySelector(".mega-menu-overlay");

		this.closeMegaMenu = document.querySelector(".mega-menu .close");
		this.topicSelectors = [...document.querySelectorAll(".topic-selector")];
		this.eventListeners();
		this.topicPanelsAnimations()
	}

	eventListeners() {
		this.topicLinks.forEach((topicLink) => {
			topicLink.addEventListener("click", (event) => {
				this.selectTopic(event.target.dataset.topic);
				this.megaMenu.classList.add("active");
				this.openMegaMenuOverlay();

			});
		});

		this.topicSelectors.forEach((topicSelector) => {
			topicSelector.addEventListener("click", (event) => {
				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});
				this.selectTopic(event.target.dataset.topic);

			});
		});

		this.closeMegaMenu.addEventListener("click", () => {
			this.closeMegaMenuOverlay();
			this.megaMenu.classList.remove("active");

			this.topicPanels.forEach((topicPanel) => {
				topicPanel.dataset.topicPanel = "inactive";
			});

			this.topicSelectors.forEach((topicSelector) => {
				topicSelector.dataset.topicSelector = "inactive";
			});

		});

		this.megaMenuOverlay.addEventListener("click", (event) => {
			if (event.target === event.currentTarget) {
				this.closeMegaMenuOverlay();
				this.megaMenu.classList.remove("active");

				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});

			}
		});
		window.addEventListener("keydown", (event) => {
			if (event.key === "Escape") {
				this.closeMegaMenuOverlay();
				this.megaMenu.classList.remove("active");

				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});
			}
		});
	}

	openMegaMenuOverlay() {

		this.megaMenuOverlay.setAttribute("role", "dialog");
		this.megaMenuOverlay.setAttribute("tabindex", "-1");
		this.megaMenuOverlay.setAttribute("aria-modal", "true");
		this.megaMenuOverlay.setAttribute("aria-hidden", "false");
		this.megaMenuOverlay.setAttribute("aria-label", "You can close this modal content with the ESC key");
		this.megaMenuOverlay.classList.add("active")
		this.body.classList.add("no-scroll");
		const scrollY = window.scrollY;
		this.body.style.top = `-${scrollY}`;
	}

	closeMegaMenuOverlay() {
		this.megaMenuOverlay.removeAttribute("role");
		this.megaMenuOverlay.removeAttribute("tabindex");
		this.megaMenuOverlay.removeAttribute("aria-modal");
		this.megaMenuOverlay.removeAttribute("aria-hidden");
		this.megaMenuOverlay.removeAttribute("aria-label");
		this.megaMenuOverlay.classList.remove("active")
		this.body.classList.remove("no-scroll");
		const scrollY = this.body.style.top;
		this.body.style.position = "";
		this.body.style.top = "";
		window.scrollTo(0, parseInt(scrollY || "0") * -1);
	}

	selectTopic(topic) {
		switch (topic) {
			case "topic-1":
				this.topic1.dataset.topicPanel = "active";
				this.topicSelector1.dataset.topicSelector = "active";
				break;
			case "topic-2":
				this.topic2.dataset.topicPanel = "active";
				this.topicSelector2.dataset.topicSelector = "active";
				break;
			case "topic-3":
				this.topic3.dataset.topicPanel = "active";
				this.topicSelector3.dataset.topicSelector = "active";
				break;
			case "topic-4":
				this.topic4.dataset.topicPanel = "active";
				this.topicSelector4.dataset.topicSelector = "active";
				break;
			case "topic-5":
				this.topic5.dataset.topicPanel = "active";
				this.topicSelector5.dataset.topicSelector = "active";
				break;
			default:
				this.topic1.dataset.topicPanel = "active";
				this.topicSelector1.dataset.topicSelector = "active";
		}
	}

	checkOverflow() {
		const visibleHeight = this.megaMenu.scrollHeight; // Height of the visible area (includes padding)
		const totalContentHeight = window.innerHeight; // Total height of content (even hidden overflow)


		const isOverflowingV = visibleHeight > totalContentHeight;
		if (isOverflowingV === true) {

			this.megaMenuOverlay.style.height = visibleHeight + "px";
		} else {

			this.megaMenuOverlay.style.height = "";
		}
	}
	topicPanelsAnimations() {
		this.topicPanels.forEach((topicPanel) => {
			const subTopics = topicPanel.querySelectorAll(".column>div");
			subTopics.forEach((subTopic, index) => {
				const delay = index * 40 + "ms";
				subTopic.style.cssText = `--d:${delay}`;
			});
		});
	}
}
=======

class PrimaryNavigation {
	constructor() {
		this.topicLinks = [...document.querySelectorAll("[data-topic]")];
		this.topicPanels = [...document.querySelectorAll(".topic")];

		this.topic1 = document.querySelector(".topic-1");
		this.topic2 = document.querySelector(".topic-2");
		this.topic3 = document.querySelector(".topic-3");
		this.topic4 = document.querySelector(".topic-4");
		this.topic5 = document.querySelector(".topic-5");

		this.topicSelector1 = document.querySelector(".topic-selector-1");
		this.topicSelector2 = document.querySelector(".topic-selector-2");
		this.topicSelector3 = document.querySelector(".topic-selector-3");
		this.topicSelector4 = document.querySelector(".topic-selector-4");
		this.topicSelector5 = document.querySelector(".topic-selector-5");
		this.body = document.body;
		this.rootElement = document.documentElement;
		this.megaMenu = document.querySelector(".mega-menu");
		this.megaMenuOverlay = document.querySelector(".mega-menu-overlay");

		this.closeMegaMenu = document.querySelector(".mega-menu .close");
		this.topicSelectors = [...document.querySelectorAll(".topic-selector")];
		this.eventListeners();
		this.topicPanelsAnimations()
	}

	eventListeners() {
		this.topicLinks.forEach((topicLink) => {
			topicLink.addEventListener("click", (event) => {
				this.selectTopic(event.target.dataset.topic);
				this.megaMenu.classList.add("active");
				this.openMegaMenuOverlay();

			});
		});

		this.topicSelectors.forEach((topicSelector) => {
			topicSelector.addEventListener("click", (event) => {
				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});
				this.selectTopic(event.target.dataset.topic);

			});
		});

		this.closeMegaMenu.addEventListener("click", () => {
			this.closeMegaMenuOverlay();
			this.megaMenu.classList.remove("active");

			this.topicPanels.forEach((topicPanel) => {
				topicPanel.dataset.topicPanel = "inactive";
			});

			this.topicSelectors.forEach((topicSelector) => {
				topicSelector.dataset.topicSelector = "inactive";
			});

		});

		this.megaMenuOverlay.addEventListener("click", (event) => {
			if (event.target === event.currentTarget) {
				this.closeMegaMenuOverlay();
				this.megaMenu.classList.remove("active");

				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});

			}
		});
		window.addEventListener("keydown", (event) => {
			if (event.key === "Escape") {
				this.closeMegaMenuOverlay();
				this.megaMenu.classList.remove("active");

				this.topicPanels.forEach((topicPanel) => {
					topicPanel.dataset.topicPanel = "inactive";
				});

				this.topicSelectors.forEach((topicSelector) => {
					topicSelector.dataset.topicSelector = "inactive";
				});
			}
		});
	}

	openMegaMenuOverlay() {

		this.megaMenuOverlay.setAttribute("role", "dialog");
		this.megaMenuOverlay.setAttribute("tabindex", "-1");
		this.megaMenuOverlay.setAttribute("aria-modal", "true");
		this.megaMenuOverlay.setAttribute("aria-hidden", "false");
		this.megaMenuOverlay.setAttribute("aria-label", "You can close this modal content with the ESC key");
		this.megaMenuOverlay.classList.add("active")
		this.body.classList.add("no-scroll");
		const scrollY = window.scrollY;
		this.body.style.top = `-${scrollY}`;
	}

	closeMegaMenuOverlay() {
		this.megaMenuOverlay.removeAttribute("role");
		this.megaMenuOverlay.removeAttribute("tabindex");
		this.megaMenuOverlay.removeAttribute("aria-modal");
		this.megaMenuOverlay.removeAttribute("aria-hidden");
		this.megaMenuOverlay.removeAttribute("aria-label");
		this.megaMenuOverlay.classList.remove("active")
		this.body.classList.remove("no-scroll");
		const scrollY = this.body.style.top;
		this.body.style.position = "";
		this.body.style.top = "";
		window.scrollTo(0, parseInt(scrollY || "0") * -1);
	}

	selectTopic(topic) {
		switch (topic) {
			case "topic-1":
				this.topic1.dataset.topicPanel = "active";
				this.topicSelector1.dataset.topicSelector = "active";
				break;
			case "topic-2":
				this.topic2.dataset.topicPanel = "active";
				this.topicSelector2.dataset.topicSelector = "active";
				break;
			case "topic-3":
				this.topic3.dataset.topicPanel = "active";
				this.topicSelector3.dataset.topicSelector = "active";
				break;
			case "topic-4":
				this.topic4.dataset.topicPanel = "active";
				this.topicSelector4.dataset.topicSelector = "active";
				break;
			case "topic-5":
				this.topic5.dataset.topicPanel = "active";
				this.topicSelector5.dataset.topicSelector = "active";
				break;
			default:
				this.topic1.dataset.topicPanel = "active";
				this.topicSelector1.dataset.topicSelector = "active";
		}
	}

	checkOverflow() {
		const visibleHeight = this.megaMenu.scrollHeight; // Height of the visible area (includes padding)
		const totalContentHeight = window.innerHeight; // Total height of content (even hidden overflow)


		const isOverflowingV = visibleHeight > totalContentHeight;
		if (isOverflowingV === true) {

			this.megaMenuOverlay.style.height = visibleHeight + "px";
		} else {

			this.megaMenuOverlay.style.height = "";
		}
	}
	topicPanelsAnimations() {
		this.topicPanels.forEach((topicPanel) => {
			const subTopics = topicPanel.querySelectorAll(".column>div");
			subTopics.forEach((subTopic, index) => {
				const delay = index * 40 + "ms";
				subTopic.style.cssText = `--d:${delay}`;
			});
		});
	}
}
>>>>>>> ded9afb40c0e5479dd3a9681cad116aacbed8297
export default PrimaryNavigation;