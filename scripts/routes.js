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

// 2. Build the Navigation Sidebar automatically
function generateSidebar() {
	const sidebar = document.getElementById("sidebar-nav");
	if (!sidebar) return;

	// Group paths by their topic title
	const topics = {};
	for (const [path, info] of Object.entries(routeConfig)) {
		if (!topics[info.topic]) {
			topics[info.topic] = [];
		}
		topics[info.topic].push({ path, title: info.title });
	}

	// Generate HTML blocks for each topic heading and its links
	let sidebarHTML = "";
	for (const [topicName, pages] of Object.entries(topics)) {
		sidebarHTML += `<div><button id="${topicName}"><h3 class="nav-topic-heading">${topicName}</h3>
						<svg class="arrow-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M6.34317 7.75732L4.92896 9.17154L12 16.2426L19.0711 9.17157L17.6569 7.75735L12 13.4142L6.34317 7.75732Z" fill="currentColor"></path>
						</svg>
					</button><ul id="${topicName}-sub-nav" class="sub-nav">`;
		pages.forEach((page) => {
			sidebarHTML += `
        <li><a href="#${page.path}" class="nav-link" data-path="${page.path}">
          ${page.title}
        </a></li>
      `;
		});
		sidebarHTML += `</ul></div>`;
	}

	sidebar.innerHTML = sidebarHTML;
}

// 3. Highlight the actively viewed link in the sidebar
function updateActiveLink(currentPath) {
	document.querySelectorAll("nav .nav-link").forEach((link) => {
		if (link.getAttribute("data-path") === currentPath) {
			link.classList.add("active");
		} else {
			link.classList.remove("active");
		}
	});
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
