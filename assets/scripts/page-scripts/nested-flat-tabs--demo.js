/* Nested flat tabs demo (modules/tabs.html)
   A pattern page's own <script> never runs, and document.querySelectorAll can't see into the
   page's shadow root. modules/tabs.html asks for this module with data-page-script, and the
   library calls it with the page's shadow root. Each .reserves wrapper is its own
   view/measure pair: changing the view resets the measure group to its first button. */
export default function mountNestedFlatTabsDemo(root) {
	const setActive = (group, btn) => {
		group.querySelectorAll("button").forEach((b) => {
			const on = b === btn;
			b.classList.toggle("is-active", on);
			b.setAttribute("aria-pressed", String(on));
		});
	};

	const bind = (group, onChange) => {
		group.addEventListener("click", (e) => {
			const btn = e.target.closest("button");
			if (!btn || !group.contains(btn) || btn.classList.contains("is-active")) return;
			setActive(group, btn);
			if (onChange) onChange(btn);
		});
	};

	root.querySelectorAll(".reserves").forEach((reserves) => {
		const view = reserves.querySelector('[id="view-toggle"]');
		const measure = reserves.querySelector('[id="measure-toggle"]');
		if (!view || !measure) return;
		bind(view, () => setActive(measure, measure.querySelector("button")));
		bind(measure);
	});
}
