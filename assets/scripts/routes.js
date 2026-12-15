// 1. Pages come from the shared registry in pages.js
import { routeConfig, firstPagePath } from "./pages.js";
// The library's own documentation text styles, injected into each documentation page's shadow root
import pgDocCss from "../styles/pg-doc.css?raw";

// Linked only on pages that show live EIA examples (.pg-specimen)
const EIA_STYLESHEET = "https://www.eia.gov/global/styles/global.min.css";

// Page scripts: a pattern page's own <script> never runs (it's injected as HTML into a
// shadow root). A page that needs JavaScript adds data-page-script="NAME" to an element;
// the module below is loaded and called with the page's shadow root.
const pageScripts = {
	"icons-gallery": () => import("./page-scripts/icons-gallery.js"),
	"layouts-demo": () => import("./page-scripts/layouts-demo.js"),
	"color-palette": () => import("./page-scripts/color-palette.js"),
	"pattern-examples": () => import("./page-scripts/pattern-examples.js"),
	"nested-flat-tabs--demo": () => import("./page-scripts/nested-flat-tabs--demo.js"),
};

function runPageScripts(shadow) {
	shadow.querySelectorAll("[data-page-script]").forEach((el) => {
		const load = pageScripts[el.dataset.pageScript];
		if (!load) {
			console.warn("No page script named", el.dataset.pageScript);
			return;
		}
		load()
			.then((module) => module.default(shadow))
			.catch((error) => console.error("Page script failed:", el.dataset.pageScript, error));
	});
}

// 2. Build the Navigation Sidebar automatically: one collapsible group per topic folder.
// Behavior (open/close, filter, remembering open groups) lives in navigation.js.
const CHEVRON =
	'<svg class="nav-group__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>';

function escapeHtml(text) {
	return String(text).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]);
}

function generateSidebar() {
	const sidebar = document.getElementById("sidebar-nav");
	if (!sidebar) return;

	// Group paths by their topic
	const topics = {};
	for (const [path, info] of Object.entries(routeConfig)) {
		(topics[info.topic] ||= []).push({ path, title: info.title });
	}

	sidebar.innerHTML = Object.entries(topics)
		.map(([topic, pages]) => {
			const id = `nav-${topic}`;
			const links = pages
				.map(
					(page) =>
						`<li><a href="#${page.path}" class="nav-link" data-path="${page.path}">${escapeHtml(page.title)}</a></li>`,
				)
				.join("");
			return `<section class="nav-group" data-topic="${topic}">
				<h2 class="nav-group__heading">
					<button type="button" class="nav-group__toggle" aria-expanded="false" aria-controls="${id}">
						<span class="nav-group__label">${escapeHtml(topic)}</span>
						<span class="nav-group__count">${pages.length}</span>
						${CHEVRON}
					</button>
				</h2>
				<div class="nav-group__panel" id="${id}" inert>
					<ul class="nav-group__list">${links}</ul>
				</div>
			</section>`;
		})
		.join("");

	document.dispatchEvent(new CustomEvent("pg:sidebar-ready"));
}

// Highlight the page being viewed, open its group, and update the header breadcrumb
function updateActiveLink(currentPath) {
	let activeLink = null;
	document.querySelectorAll("#sidebar-nav .nav-link").forEach((link) => {
		const isActive = link.getAttribute("data-path") === currentPath;
		link.classList.toggle("active", isActive);
		if (isActive) {
			link.setAttribute("aria-current", "page");
			activeLink = link;
		} else {
			link.removeAttribute("aria-current");
		}
	});

	const info = routeConfig[currentPath];
	const breadcrumb = document.getElementById("breadcrumb");
	if (breadcrumb) {
		breadcrumb.innerHTML = info
			? `<span class="breadcrumb__topic">${escapeHtml(info.topic)}</span><span class="breadcrumb__sep" aria-hidden="true">/</span><span class="breadcrumb__page">${escapeHtml(info.title)}</span>`
			: "";
	}

	if (activeLink) {
		document.dispatchEvent(new CustomEvent("pg:active-link", { detail: { link: activeLink } }));
	}
}

// 3. Asynchronous Render Engine
async function renderPage(path) {
	const pageInfo = routeConfig[path];
	const sandbox = document.getElementById("preview-sandbox");
	const titleEl = document.getElementById("page-title");
	const codeEl = document.getElementById("code-output");

	// Highlight the current link in the sidebar
	updateActiveLink(path);

	if (!pageInfo) {
		titleEl.textContent = "404";
		codeEl.textContent = "";
		if (sandbox.shadowRoot)
			sandbox.shadowRoot.innerHTML = "<p>Page Not Found</p>";
		return;
	}

	try {
		const loaded = await pageInfo.load();
		const raw = loaded.default ?? loaded;
		const page =
			typeof raw === "string"
				? { title: pageInfo.title, html: raw, css: "" }
				: raw;

		titleEl.textContent = page.title || pageInfo.title;
		document.title = `${page.title || pageInfo.title} | EIA Pattern Library`;
		codeEl.textContent = page.html.trim();

		// Interactive pages (data-page-script) have their own Copy HTML buttons, so no code box
		const codeSection = document.getElementById("code-section");
		if (codeSection) codeSection.hidden = /\bdata-page-script=/.test(page.html);

		let shadow = sandbox.shadowRoot;
		if (!shadow) {
			shadow = sandbox.attachShadow({ mode: "open" });
		}

		// Documentation pages get the library's own text styles (.pg-doc). Interactive pages
		// (data-page-script) bring their own chrome, so they're left as they are.
		const isInteractive = /\bdata-page-script=/.test(page.html);
		const hasSpecimens = /\bpg-specimen\b/.test(page.html);
		shadow.innerHTML = `
      ${hasSpecimens ? `<link rel="stylesheet" href="${EIA_STYLESHEET}">` : ""}
      ${isInteractive ? "" : `<style>${pgDocCss}</style>`}
      <style>${page.css}</style>
      <div${isInteractive ? "" : ' class="pg-doc"'}>${page.html}</div>
    `;
		runPageScripts(shadow);
	} catch (error) {
		console.error("Failed to load pattern page:", error);
		titleEl.textContent = "Error Loading Page";
	}
}

// 4. Update the Startup Listener to build the sidebar first
document.addEventListener("DOMContentLoaded", () => {
	generateSidebar(); // <-- Generates the HTML menus automatically

	renderCurrent();
});

// Pattern addresses live in the hash (template.html#/base/typography), so the sidebar links are
// plain anchors and the back/forward buttons work without any server rewrites.
function renderCurrent() {
	const path = decodeURIComponent(window.location.hash.slice(1));
	if (!routeConfig[path] && firstPagePath) {
		// Not a pattern address: show the first pattern instead
		window.location.replace(`#${firstPagePath}`);
		return;
	}
	renderPage(path);
}

window.addEventListener("hashchange", renderCurrent);
