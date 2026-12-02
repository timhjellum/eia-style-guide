import { topics, firstPagePath, patternHref } from "./pages.js";

// One line per topic folder. A folder without an entry here still gets a card.
const topicDescriptions = {
	base: "Element defaults: typography, color, spacing, icons and logos.",
	layouts: "Page structure: full-width pages, rows and nested column grids.",
	modules: "Reusable components: tables, forms, lists, tabs, banners and more.",
	states: "How things change: toggles, sticky headers and generated lists.",
	templates: "Specific to EIA: starter pages preloaded with the styles and scripts you need to get running.",
	themes: "Alternate looks for specific pages, like the homepage.",
};

function renderTopicCards() {
	const grid = document.getElementById("topic-grid");
	if (!grid) return;

	grid.innerHTML = Object.entries(topics)
		.map(([topic, pages]) => {
			const sample = pages
				.slice(0, 4)
				.map((p) => p.title)
				.join(", ");
			const more = pages.length > 4 ? "&hellip;" : "";
			return `
				<a class="topic-card" href="${patternHref(pages[0].path)}">
					<span class="topic-card__count">${pages.length} ${pages.length === 1 ? "page" : "pages"}</span>
					<h3 class="topic-card__title">${topic.charAt(0).toUpperCase() + topic.slice(1)}</h3>
					<p class="topic-card__desc">${topicDescriptions[topic] || ""}</p>
					<p class="topic-card__sample">${sample}${more}</p>
				</a>`;
		})
		.join("");
}

function pointBrowseLinks() {
	if (!firstPagePath) return;
	["browse-link", "footer-browse-link"].forEach((id) => {
		const link = document.getElementById(id);
		if (link) link.href = patternHref(firstPagePath);
	});
}

document.addEventListener("DOMContentLoaded", () => {
	renderTopicCards();
	pointBrowseLinks();
});
