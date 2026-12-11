// Shared page registry, used by the pattern library (routes.js) and the landing page (home-page.js).
// Each folder is a topic and each .html file in it (an HTML fragment) is a page at
// /<topic>/<file-name>. require.context gives webpack static paths, so it can bundle every page.
export const pageContexts = {
	base: require.context("../../base", false, /\.html$/, "lazy"),
	layouts: require.context("../../layouts", false, /\.html$/, "lazy"),
	modules: require.context("../../modules", false, /\.html$/, "lazy"),
	states: require.context("../../states", false, /\.html$/, "lazy"),
	templates: require.context("../../templates", false, /\.html$/, "lazy"),
	themes: require.context("../../themes", false, /\.html$/, "lazy"),
};

// Words shown in capitals in page titles ("css-only-tabs" -> "CSS Only Tabs")
const ACRONYMS = ["css", "html", "eia", "faq", "faqs", "js"];

export function toTitle(slug) {
	return slug
		.split("-")
		.map((w) => (ACRONYMS.includes(w) ? w.toUpperCase() : w.charAt(0).toUpperCase() + w.slice(1)))
		.join(" ");
}

export const routeConfig = {};
for (const [topic, ctx] of Object.entries(pageContexts)) {
	ctx.keys()
		.filter((key) => key.startsWith("./") && !key.startsWith("./_")) // "_name.html" files are parked, not listed
		.sort()
		.forEach((key) => {
			const slug = key.replace(/^\.\//, "").replace(/\.html$/, "");
			routeConfig[`/${topic}/${slug}`] = {
				title: toTitle(slug),
				topic,
				load: () => ctx(key),
			};
		});
}

// Pages grouped by topic, in folder order: { base: [{ path, title }], ... }
export const topics = {};
for (const [path, info] of Object.entries(routeConfig)) {
	(topics[info.topic] ||= []).push({ path, title: info.title });
}

export const firstPagePath = Object.keys(routeConfig)[0];

// Link to a pattern from any page. Hash addresses (template.html#/base/typography) need no
// server rewrites and work wherever the library is installed, even in a subfolder.
export const PATTERN_PAGE = "template.html";
export const patternHref = (path) => `${PATTERN_PAGE}#${path}`;
