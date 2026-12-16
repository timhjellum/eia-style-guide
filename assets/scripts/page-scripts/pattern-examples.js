/* ==========================================================================
   Pattern example pages
   A page opts in with <div class="pattern-page" data-page-script="pattern-examples">.
   Inside it, each <section class="example"> holds:
     .example__desc     – notes about the pattern (optional, may repeat)
     .example__preview  – the pattern markup itself, rendered with EIA's stylesheet
     .example__switcher – optional buttons that swap a class on the preview's first element
                          (or on the element matching its data-target selector inside the preview)
   This script adds "Copy HTML" and "Show HTML" to every preview. Copied HTML is the
   preview's markup, dedented, with style-guide-only classes (eia, eia-*) removed.
   Page options (on the .pattern-page element):
     data-keep-eia-classes   – keep eia-* classes in copied HTML (they're real EIA classes on that page)
     data-display-only       – no Copy HTML / Show HTML buttons (the page only shows the patterns)
     .pattern-page--gallery  – the card gallery look of Base > Icons: a stats strip, examples in a
                               responsive grid of cards, and each card's HTML shown from the start
   ========================================================================== */
import hljs from "highlight.js/lib/core";
import xml from "highlight.js/lib/languages/xml";
import hljsTheme from "highlight.js/styles/atom-one-dark.css?raw";
import pageCss from "../../styles/pattern-examples.css?raw";
// EIA component styles (tabs, flat tabs, select...) for the previews; see eia-components.less.
// Their :root custom properties are moved to :host, since :root matches nothing in a shadow root.
import eiaComponentsCss from "../../styles/eia-components.less?inline";

hljs.registerLanguage("html", xml);

var EIA_STYLESHEET = "https://www.eia.gov/global/styles/global.min.css";
var COPY_ICON =
	'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>';
var CODE_ICON = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/></svg>';

// ---------- Clean HTML for copying ----------
function stripStyleGuideClasses(node) {
	node.querySelectorAll("[class]").forEach(function (el) {
		var keep = el.className
			.split(/\s+/)
			.filter(function (c) {
				return c && c !== "eia" && c.indexOf("eia-") !== 0;
			});
		if (keep.length) el.setAttribute("class", keep.join(" "));
		else el.removeAttribute("class");
	});
}

function dedent(text) {
	var lines = text.replace(/\r\n/g, "\n").split("\n");
	while (lines.length && !lines[0].trim()) lines.shift();
	while (lines.length && !lines[lines.length - 1].trim()) lines.pop();
	var min = Infinity;
	lines.forEach(function (line) {
		if (!line.trim()) return;
		var lead = line.match(/^[ \t]*/)[0].length; // tabs or spaces
		if (lead < min) min = lead;
	});
	if (!isFinite(min)) min = 0;
	return lines
		.map(function (line) {
			return line.trim() ? line.slice(min).replace(/\s+$/, "") : "";
		})
		.join("\n");
}

function htmlFor(preview, keepClasses) {
	var clone = preview.cloneNode(true);
	if (!keepClasses) stripStyleGuideClasses(clone);
	return dedent(clone.innerHTML);
}

function copyText(text) {
	if (navigator.clipboard && window.isSecureContext) {
		return navigator.clipboard.writeText(text);
	}
	return new Promise(function (resolve, reject) {
		var area = document.createElement("textarea");
		area.value = text;
		area.setAttribute("readonly", "");
		area.style.position = "fixed";
		area.style.opacity = "0";
		document.body.appendChild(area);
		area.select();
		var ok = document.execCommand("copy");
		area.remove();
		ok ? resolve() : reject(new Error("copy failed"));
	});
}

function makeButton(className, icon, label) {
	var button = document.createElement("button");
	button.type = "button";
	button.className = "pe-btn " + className;
	button.innerHTML = icon + '<span class="pe-btn__label"></span>';
	button.querySelector(".pe-btn__label").textContent = label;
	return button;
}

var uid = 0;

export default function mountPatternExamples(root) {
	"use strict";
	var page = root.querySelector(".pattern-page");
	if (!page) return;

	// ---------- Styles inside the preview ----------
	var style = document.createElement("style");
	style.textContent = hljsTheme + "\n" + pageCss + "\n" + eiaComponentsCss.replace(/:root\b/g, ":host");
	root.prepend(style);

	var eiaLink = document.createElement("link");
	eiaLink.rel = "stylesheet";
	eiaLink.href = EIA_STYLESHEET;
	root.prepend(eiaLink);

	var liveRegion = document.createElement("p");
	liveRegion.className = "sr-only";
	liveRegion.setAttribute("aria-live", "polite");
	page.appendChild(liveRegion);

	// Previews are demos: their links and forms must not navigate. A "#..." link would also
	// replace the library's hash route and jump to another page.
	page.addEventListener("click", function (e) {
		var link = e.target.closest && e.target.closest(".example__preview a[href]");
		if (link) e.preventDefault();
	});
	page.addEventListener("submit", function (e) {
		if (e.target.closest(".example__preview")) e.preventDefault();
	});

	var sections = [].slice.call(page.querySelectorAll(".example"));
	var keepClasses = page.hasAttribute("data-keep-eia-classes");
	var gallery = page.classList.contains("pattern-page--gallery");
	var displayOnly = page.hasAttribute("data-display-only");

	// ---------- Gallery look: stats strip, and the examples in a grid of cards ----------
	if (gallery && sections.length) {
		var stats = document.createElement("ul");
		stats.className = "pattern-stats";
		stats.innerHTML =
			"<li><strong></strong>" + (sections.length === 1 ? "example" : "examples") + "</li>" +
			"<li><strong>1</strong>click to copy</li>";
		stats.querySelector("strong").textContent = String(sections.length);
		page.prepend(stats);

		var grid = document.createElement("div");
		grid.className = "example-grid";
		sections[0].before(grid);
		sections.forEach(function (section) {
			grid.appendChild(section);
		});
	}

	// ---------- Jump list (hash links would fight the library's hash routing, so these are buttons) ----------
	if (sections.length >= 6) {
		var toc = document.createElement("ul");
		toc.className = "pattern-toc";
		toc.setAttribute("aria-label", "Examples on this page");
		sections.forEach(function (section) {
			var title = section.querySelector(".example__title");
			if (!title) return;
			var li = document.createElement("li");
			var button = document.createElement("button");
			button.type = "button";
			button.textContent = title.textContent;
			button.addEventListener("click", function () {
				section.scrollIntoView({ behavior: "smooth", block: "start" });
				title.setAttribute("tabindex", "-1");
				title.focus({ preventScroll: true });
			});
			li.appendChild(button);
			toc.appendChild(li);
		});
		var intro = page.querySelector(".pattern-intro");
		if (intro) intro.after(toc);
		else page.prepend(toc);
	}

	// ---------- Copy / Show HTML for every preview (none on data-display-only pages) ----------
	(displayOnly ? [] : page.querySelectorAll(".example__preview")).forEach(function (preview) {
		var section = preview.closest(".example");
		var titleEl = section && section.querySelector(".example__title");
		var name = titleEl ? titleEl.textContent.trim() : "example";
		var codeId = "pe-code-" + ++uid;

		var tools = document.createElement("div");
		tools.className = "example__tools";

		var copyButton = makeButton("pe-copy", COPY_ICON, "Copy HTML");
		copyButton.setAttribute("aria-label", "Copy HTML for " + name);

		var showButton = makeButton("pe-show", CODE_ICON, gallery ? "Hide HTML" : "Show HTML");
		showButton.setAttribute("aria-expanded", String(gallery));
		showButton.setAttribute("aria-controls", codeId);

		tools.appendChild(copyButton);
		tools.appendChild(showButton);

		var codeWrap = document.createElement("div");
		codeWrap.className = "example__code";
		codeWrap.id = codeId;
		codeWrap.hidden = !gallery;
		codeWrap.innerHTML = '<pre><code class="hljs language-html"></code></pre>';
		var codeEl = codeWrap.querySelector("code");

		preview.after(tools);
		tools.after(codeWrap);

		function renderCode() {
			codeEl.innerHTML = hljs.highlight(htmlFor(preview, keepClasses), { language: "html" }).value;
		}
		if (gallery) renderCode();

		var resetTimer;
		copyButton.addEventListener("click", function () {
			copyText(htmlFor(preview, keepClasses)).then(
				function () {
					copyButton.classList.add("is-copied");
					copyButton.querySelector(".pe-btn__label").textContent = "Copied";
					liveRegion.textContent = "HTML for " + name + " copied to the clipboard.";
					clearTimeout(resetTimer);
					resetTimer = setTimeout(function () {
						copyButton.classList.remove("is-copied");
						copyButton.querySelector(".pe-btn__label").textContent = "Copy HTML";
					}, 2000);
				},
				function () {
					liveRegion.textContent = "Couldn't copy. Use Show HTML and copy the code by hand.";
				}
			);
		});

		showButton.addEventListener("click", function () {
			var open = codeWrap.hidden;
			if (open) renderCode();
			codeWrap.hidden = !open;
			showButton.setAttribute("aria-expanded", String(open));
			showButton.querySelector(".pe-btn__label").textContent = open ? "Hide HTML" : "Show HTML";
		});

		preview.addEventListener("pe:changed", function () {
			if (!codeWrap.hidden) renderCode();
		});
	});

	// ---------- Class switchers: swap a class on the preview's first element ----------
	page.querySelectorAll(".example__switcher").forEach(function (switcher) {
		var preview = switcher.parentNode.querySelector(".example__preview");
		var target = preview && (switcher.dataset.target ? preview.querySelector(switcher.dataset.target) : preview.firstElementChild);
		if (!target) return;
		var buttons = [].slice.call(switcher.querySelectorAll("button[data-class]"));
		var all = buttons.map(function (b) {
			return b.dataset.class;
		});
		buttons.forEach(function (button) {
			button.classList.add("pe-btn");
			button.addEventListener("click", function () {
				all.forEach(function (c) {
					target.classList.remove(c);
				});
				target.classList.add(button.dataset.class);
				buttons.forEach(function (b) {
					b.setAttribute("aria-pressed", String(b === button));
				});
				preview.dispatchEvent(new Event("pe:changed"));
			});
		});
	});
}
