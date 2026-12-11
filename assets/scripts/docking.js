// Show / hide the sidebar.
// - Wide screens: the sidebar sits beside the content; the choice is remembered between visits.
// - Narrow screens (900px and less): it slides over the content with a backdrop, starts closed,
//   and closes on Escape, a click on the backdrop, or after picking a page.
// - The toggle button and the "[" key both switch it.
const STORE_KEY = "pg-sidebar";
const narrow = window.matchMedia("(max-width: 900px)");

class Docking {
	constructor() {
		this.body = document.body;
		this.button = document.getElementById("dock-toggle");
		this.sidebar = document.getElementById("sidebar");
		this.backdrop = document.getElementById("sidebar-backdrop");
		if (!this.button || !this.sidebar) return;

		// No slide animation for the first paint
		document.documentElement.classList.add("no-motion");
		this.apply(this.initialState());
		requestAnimationFrame(() =>
			requestAnimationFrame(() => document.documentElement.classList.remove("no-motion")),
		);

		this.button.addEventListener("click", () => this.toggle());
		if (this.backdrop) this.backdrop.addEventListener("click", () => this.apply(false));

		document.addEventListener("keydown", (e) => {
			if (e.key === "Escape" && narrow.matches && this.isOpen()) {
				this.apply(false);
				this.button.focus();
			}
			if (e.key === "[" && !e.ctrlKey && !e.metaKey && !e.altKey && !this.isTyping(e.target)) {
				e.preventDefault();
				this.toggle();
			}
		});

		// On narrow screens, picking a page closes the sidebar
		window.addEventListener("hashchange", () => {
			if (narrow.matches && this.isOpen()) this.apply(false);
		});

		narrow.addEventListener("change", () => this.apply(this.initialState()));
	}

	initialState() {
		if (narrow.matches) return false;
		try {
			return localStorage.getItem(STORE_KEY) !== "closed";
		} catch {
			return true;
		}
	}

	isOpen() {
		return this.body.classList.contains("docked");
	}

	isTyping(el) {
		return el && (el.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName));
	}

	toggle() {
		const open = !this.isOpen();
		this.apply(open);
		if (!narrow.matches) {
			try {
				localStorage.setItem(STORE_KEY, open ? "open" : "closed");
			} catch {
				/* storage off */
			}
		}
		// On narrow screens, move focus into the sidebar when it opens
		if (open && narrow.matches) {
			const target = this.sidebar.querySelector(".nav-link.active") || document.getElementById("sidebar-filter");
			if (target) setTimeout(() => target.focus({ preventScroll: true }), 50);
		}
	}

	apply(open) {
		this.body.classList.toggle("docked", open);
		this.body.classList.toggle("sidebar-overlay-open", open && narrow.matches);
		this.sidebar.inert = !open; // a hidden sidebar can't be tabbed into
		const label = open ? "Hide navigation" : "Show navigation";
		this.button.setAttribute("aria-expanded", String(open));
		this.button.setAttribute("aria-label", label);
		this.button.title = `${label} ([)`;
		if (this.backdrop) this.backdrop.hidden = !(open && narrow.matches);
	}
}

document.addEventListener("DOMContentLoaded", () => {
	new Docking();
});
