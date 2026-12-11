// Sidebar page list (built by routes.js): collapsible topic groups, the page filter,
// and remembering which groups are open between visits.
const STORE_KEY = "pg-nav-open-groups";

function readOpenGroups() {
	try {
		return new Set(JSON.parse(localStorage.getItem(STORE_KEY)) || []);
	} catch {
		return new Set();
	}
}

function saveOpenGroups(groups) {
	try {
		localStorage.setItem(STORE_KEY, JSON.stringify([...groups]));
	} catch {
		/* storage off: nothing to remember */
	}
}

class Navigation {
	constructor(nav) {
		this.nav = nav;
		this.groups = [...nav.querySelectorAll(".nav-group")];
		this.openGroups = readOpenGroups();
		this.filterInput = document.getElementById("sidebar-filter");
		this.emptyNote = document.getElementById("sidebar-empty");

		this.groups.forEach((group) => {
			this.setOpen(group, this.openGroups.has(group.dataset.topic), false);
			group.querySelector(".nav-group__toggle").addEventListener("click", () => {
				this.setOpen(group, !this.isOpen(group));
			});
		});

		// The page being viewed: make sure its group is open and the link is in view
		document.addEventListener("pg:active-link", (e) => this.reveal(e.detail.link));
		const current = nav.querySelector(".nav-link.active");
		if (current) this.reveal(current);

		if (this.filterInput) this.setUpFilter();
	}

	isOpen(group) {
		return group.classList.contains("is-open");
	}

	setOpen(group, open, remember = true) {
		group.classList.toggle("is-open", open);
		group.querySelector(".nav-group__toggle").setAttribute("aria-expanded", String(open));
		// Links in a closed group can't be reached with Tab
		group.querySelector(".nav-group__panel").inert = !open;
		if (!remember) return;
		if (open) this.openGroups.add(group.dataset.topic);
		else this.openGroups.delete(group.dataset.topic);
		saveOpenGroups(this.openGroups);
	}

	reveal(link) {
		const group = link.closest(".nav-group");
		if (group && !this.isOpen(group)) this.setOpen(group, true);
		// Wait for the group to finish opening before scrolling the link into view
		setTimeout(() => link.scrollIntoView({ block: "nearest" }), 250);
	}

	setUpFilter() {
		const input = this.filterInput;
		input.addEventListener("input", () => this.filter(input.value));
		input.addEventListener("keydown", (e) => {
			if (e.key === "Enter") {
				// Enter opens the first page that matches
				const first = this.nav.querySelector(".nav-link:not([hidden])");
				if (first) first.click();
			} else if (e.key === "Escape" && input.value) {
				e.stopPropagation(); // don't also close the sidebar on small screens
				input.value = "";
				this.filter("");
			}
		});
	}

	filter(text) {
		const query = text.trim().toLowerCase();
		const filtering = query.length > 0;
		this.nav.classList.toggle("is-filtering", filtering);
		let total = 0;

		this.groups.forEach((group) => {
			let matches = 0;
			group.querySelectorAll(".nav-link").forEach((link) => {
				const hit = !filtering || link.textContent.toLowerCase().includes(query);
				link.parentElement.hidden = !hit;
				link.hidden = !hit;
				if (hit) matches++;
			});
			group.hidden = filtering && matches === 0;
			const count = group.querySelector(".nav-group__count");
			if (count) count.textContent = filtering ? matches : group.querySelectorAll(".nav-link").length;
			// While filtering, every group with a match is shown open (without changing what's remembered)
			const open = filtering ? matches > 0 : this.openGroups.has(group.dataset.topic) || !!group.querySelector(".nav-link.active");
			group.classList.toggle("is-open", open);
			group.querySelector(".nav-group__toggle").setAttribute("aria-expanded", String(open));
			group.querySelector(".nav-group__panel").inert = !open;
			total += matches;
		});

		if (this.emptyNote) this.emptyNote.hidden = !filtering || total > 0;
	}
}

document.addEventListener("pg:sidebar-ready", () => {
	const nav = document.getElementById("sidebar-nav");
	if (nav) new Navigation(nav);
});
