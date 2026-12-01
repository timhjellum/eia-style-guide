class modalInit {
	constructor() {
		this.openModalButton = document.querySelector("button[data-open-modal]");
		this.closeModalButton = document.querySelector("button[data-close-modal]");
		this.modal = document.querySelector(".modal");
		this.body = document.body;
		this.rootElement = document.documentElement;
		this.modalOverlayContainer = document.querySelector(
			"[data-overlay-container]"
		);
		this.modalOverlay = document.querySelector("[data-overlay]");
		this.eventListeners();
	}
	eventListeners() {
		this.openModalButton.addEventListener("click", (event) => {
			this.openModal();
		});
		this.closeModalButton.addEventListener("click", (event) => {
			this.closeModal();
		});
		window.addEventListener("keydown", (event) => {
			if (event.key === "Escape") {
				this.closeModal();
			}
		});
	}
	openModal(event) {
		this.modalOverlayContainer.setAttribute("class", "is-active");
		this.modalOverlayContainer.setAttribute("role", "dialog");
		this.modalOverlayContainer.setAttribute("tabindex", "-1");
		this.modalOverlayContainer.setAttribute("aria-modal", "true");
		this.modalOverlayContainer.setAttribute("aria-hidden", "false");
		this.modalOverlayContainer.setAttribute(
			"aria-label",
			"You can close this modal content with the ESC key"
		);
		this.modalOverlay.classList.add("is-active");
		this.modal.classList.add("is-active");

		this.body.classList.add("no-scroll");
		const scrollY = this.rootElement.scrollTop;
		console.log(`-${scrollY}`);
		this.body.style.top = `-${scrollY}`;
	}
	closeModal(event) {
		this.modalOverlay.classList.remove("is-active");

		this.modalOverlayContainer.setAttribute("class", "modal--wrapper");
		this.modalOverlayContainer.removeAttribute("role");
		this.modalOverlayContainer.removeAttribute("tabindex");
		this.modalOverlayContainer.removeAttribute("aria-modal");
		this.modalOverlayContainer.removeAttribute("aria-hidden");
		this.modalOverlayContainer.removeAttribute("aria-label");

		this.modal.classList.remove("is-active");
		this.body.classList.remove("no-scroll");
		// When the modal is hidden, we want to remain at the top of the scroll position
		const scrollY = this.body.style.top;
		this.body.style.position = "";
		this.body.style.top = "";
		window.scrollTo(0, parseInt(scrollY || "0") * -1);
	}
}

document.addEventListener("DOMContentLoaded", () => {
	new modalInit();
});
