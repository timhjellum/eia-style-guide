/* ==========================================================================
   EIA Icon Library
   One list of icon sets drives the whole page: each set renders a section of
   cards (preview, class name, HTML snippet, copy button).
   ========================================================================== */
(function () {
	"use strict";

	// ---------- Icon sets ----------
	// kind "link": <a class="ico NAME" href> with a visible label (off by default) + REQUIRED sr-only text
	// kind "menu": <span class="NAME" aria-hidden="true"></span> (decorative)
	var ICON_SETS = [
		{
			id: "file-types",
			title: "File types",
			blurb: "Format badges for download links.",
			kind: "link",
			names: ["api", "csv", "doc", "efile", "html", "image", "interactive", "json", "pdf", "pedro", "ppt", "txt", "xls", "zip"]
		},
		{
			id: "grid",
			title: "Grid & map",
			blurb: "Controls for switching between grid, map and pin views.",
			kind: "link",
			names: ["grid-column", "grid-key", "grid-line", "grid-map", "grid-parent-column", "grid-parent-line", "grid-parent-map", "grid-parent-pin", "grid-pin"]
		},
		{
			id: "interface",
			title: "Interface",
			blurb: "Buttons and controls for charts, tables, maps and forms.",
			kind: "link",
			names: [
				"close-menu", "search-submit", "analysis", "cancel", "column-chart", "compare", "d-arrow", "download", "edit",
				"filter", "grab-dot", "help", "key", "l-arrow", "l-range", "line-chart", "map", "pause", "pin", "play",
				"r-arrow", "r-range", "remove", "reset", "reset-animation", "scroll-h", "scroll-v", "search-icon", "slide",
				"sort", "sort-down", "sort-up", "submit", "checkmark", "dash", "dot", "add-chart", "add-download",
				"full-screen", "options", "table", "lock", "unlock", "clone", "print", "info", "tour", "external-link"
			]
		},
		{
			id: "menu",
			title: "Menu",
			blurb: "Section icons for the main navigation menu.",
			kind: "menu",
			names: [
				"ico-menu analysis-projections-icon", "ico-menu a-z-index-icon", "ico-menu beta-icon", "ico-menu coal-icon",
				"ico-menu upcoming-icon", "ico-menu consumption-icon", "ico-menu data-tools-model-icon", "ico-menu electricity-icon",
				"ico-menu email-complex-icon", "ico-menu email-simple", "ico-menu energy-explained-icon",
				"ico-menu energy-in-brief-icon", "ico-menu environment-icon", "ico-menu disruptions-icon", "ico-menu faq-icon",
				"ico-menu featured-reports-icon", "ico-menu markets-finance-icon", "ico-menu follow-us-icon",
				"ico-menu eia-glossary-icon", "ico-menu international-icon", "ico-menu maps-icon", "ico-menu natural-gas-icon",
				"ico-menu nuclear-icon", "ico-menu open-data-icon", "ico-menu petroleum-icon", "ico-menu press-room-icon",
				"ico-menu regional-icon", "ico-menu renewable-icon", "ico-menu reports-icon", "ico-menu rss-complex-icon",
				"ico-menu survey-forms-icon", "ico-menu teachers-icon", "ico-menu today-in-energy-icon",
				"ico-menu total-energy-icon", "ico-menu states-icon", "ico-menu whats-new-icon"
			]
		},
		{
			id: "social",
			title: "Social",
			blurb: "Share and follow links.",
			kind: "link",
			names: ["facebook", "twitter", "youtube", "flickr", "linkedin", "email", "rss"]
		}
	];

	// ---------- Helpers ----------
	function escapeHtml(text) {
		return String(text).replace(/[&<>"]/g, function (c) {
			return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c];
		});
	}

	// ---------- Accessible text for each icon ----------
	// Visible label (hidden unless --label: inline) and the REQUIRED screen-reader text.
	// These are starting points: the screen-reader text should say what the specific link does.
	var FILE_LABELS = { efile: "eFile", image: "Image", interactive: "Interactive" };
	var FILE_SR = {
		api: "Get this data through the API",
		efile: "File electronically (eFile)",
		html: "View as a web page",
		image: "Download as an image",
		interactive: "Open the interactive version",
		pedro: "Open in PEDRO"
	};
	var WORDS = {
		"d-arrow": "Down arrow", "l-arrow": "Left arrow", "r-arrow": "Right arrow",
		"l-range": "Range start", "r-range": "Range end",
		"scroll-h": "Scroll horizontally", "scroll-v": "Scroll vertically",
		"search-icon": "Search", "search-submit": "Submit search", "grab-dot": "Drag to reorder",
		"info": "More information", "tour": "Take a tour", "external-link": "Opens in a new window",
		"youtube": "YouTube", "linkedin": "LinkedIn", "rss": "RSS"
	};
	var SOCIAL_SR = { email: "Share this page by email", rss: "Subscribe to the RSS feed" };

	function humanize(name) {
		if (WORDS[name]) return WORDS[name];
		var text = name.replace(/-/g, " ");
		return text.charAt(0).toUpperCase() + text.slice(1);
	}

	function labelFor(set, name) {
		if (set.id === "file-types") return FILE_LABELS[name] || name.toUpperCase();
		return humanize(name);
	}

	function srTextFor(set, name) {
		if (set.id === "file-types") return FILE_SR[name] || "Download in " + name.toUpperCase() + " format";
		if (set.id === "social") return SOCIAL_SR[name] || "EIA on " + humanize(name);
		return humanize(name);
	}

	// The markup a developer copies; the preview renders exactly this
	function snippetFor(set, name) {
		if (set.kind === "menu") {
			// decorative: the menu link's own text names the section
			return '<span class="' + name + '" aria-hidden="true"></span>';
		}
		return (
			'<a class="ico ' + name + '" href="#">\n' +
			"\t<!-- Visible label: set --label: inline to show it after the icon -->\n" +
			'\t<span aria-hidden="true" style="--label: none">' + labelFor(set, name) + "</span>\n" +
			"\t<!-- REQUIRED: what the link does, for screen readers -->\n" +
			'\t<span class="sr-only">' + srTextFor(set, name) + "</span>\n" +
			"</a>"
		);
	}

	// What people search for and what the card is titled
	function displayName(name) {
		return name.replace(/^ico-menu\s+/, "");
	}

	// ---------- Render ----------
	var sectionsEl = document.getElementById("icon-sections");
	var filtersEl = document.getElementById("filters");
	var total = 0;

	ICON_SETS.forEach(function (set) {
		// drop accidental duplicates (the original list had "submit" twice)
		set.names = set.names.filter(function (name, i, all) {
			return all.indexOf(name) === i;
		});
		total += set.names.length;

		var cards = set.names.map(function (name) {
			var code = snippetFor(set, name);
			return (
				'<li class="icon-card" data-name="' + escapeHtml(displayName(name)) + '">' +
				'<div class="icon-card__preview">' +
				'<div class="icon-card__live">' + code + "</div>" +
				'<span class="icon-card__mono" aria-hidden="true">placeholder</span>' +
				"</div>" +
				'<div class="icon-card__body">' +
				'<h3 class="icon-card__name">' + escapeHtml(displayName(name)) + "</h3>" +
				'<pre class="icon-card__code"><code class="language-html">' + escapeHtml(code) + "</code></pre>" +
				'<button class="copy" type="button" data-copy="' + escapeHtml(code) + '">' +
				'<svg class="copy__icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>' +
				'<span class="copy__label">Copy HTML</span>' +
				"</button>" +
				"</div></li>"
			);
		}).join("");

		var section = document.createElement("section");
		section.className = "icon-set";
		section.id = set.id;
		section.setAttribute("aria-labelledby", set.id + "-title");
		section.innerHTML =
			'<div class="icon-set__head">' +
			'<h2 id="' + set.id + '-title">' + escapeHtml(set.title) + ' <span class="icon-set__count">' + set.names.length + "</span></h2>" +
			"<p>" + escapeHtml(set.blurb) + "</p>" +
			"</div>" +
			'<ul class="icon-grid">' + cards + "</ul>";
		sectionsEl.appendChild(section);

		var chip = document.createElement("button");
		chip.type = "button";
		chip.className = "chip";
		chip.dataset.filter = set.id;
		chip.setAttribute("aria-pressed", "false");
		chip.innerHTML = escapeHtml(set.title) + ' <span class="chip__count">' + set.names.length + "</span>";
		filtersEl.appendChild(chip);
	});

	document.getElementById("total-count").textContent = total;
	document.getElementById("set-count").textContent = ICON_SETS.length;

	// ---------- Syntax highlighting ----------
	// highlight.js is optional: if it didn't load, the code still shows, just uncolored.
	if (window.hljs) {
		document.querySelectorAll("pre code[class*='language-']").forEach(function (el) {
			window.hljs.highlightElement(el);
		});
	}

	// Preview links are examples, not navigation
	sectionsEl.addEventListener("click", function (e) {
		if (e.target.closest(".icon-card__live a")) e.preventDefault();
	});

	// ---------- Real icon or placeholder? ----------
	// When the EIA icon stylesheet is linked, the element draws itself (background,
	// mask or ::before). Until then each card shows a "placeholder" tile.
	function paints(s) {
		var transparent = /^(transparent|rgba\(0, 0, 0, 0\))$/;
		return (s.backgroundImage && s.backgroundImage !== "none") ||
			!transparent.test(s.backgroundColor) ||
			(s.maskImage && s.maskImage !== "none") ||
			(s.webkitMaskImage && s.webkitMaskImage !== "none") ||
			parseFloat(s.borderTopWidth) > 0;
	}

	function drawsSomething(el) {
		if (paints(getComputedStyle(el))) return true;
		return ["::before", "::after"].some(function (pseudo) {
			var s = getComputedStyle(el, pseudo);
			if (s.content === "none" || s.content === "normal") return false; // no pseudo-element
			return s.content !== '""' || paints(s); // icon-font glyph, or an empty box that paints
		});
	}

	var styledCount = 0;
	document.querySelectorAll(".icon-card").forEach(function (card) {
		var el = card.querySelector(".icon-card__live > *");
		var styled = el && drawsSomething(el);
		card.classList.toggle("is-placeholder", !styled);
		if (styled) styledCount++;
	});
	document.getElementById("stylesheet-notice").hidden = styledCount > 0;

	// ---------- Copy ----------
	var liveRegion = document.getElementById("live-region");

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

	sectionsEl.addEventListener("click", function (e) {
		var button = e.target.closest(".copy");
		if (!button) return;
		var label = button.querySelector(".copy__label");
		var what = "the HTML for " + button.closest(".icon-card").dataset.name;
		var text = button.dataset.copy;

		copyText(text).then(function () {
			button.classList.add("is-copied");
			label.textContent = "Copied";
			liveRegion.textContent = "Copied " + what;
		}, function () {
			label.textContent = "Select and copy";
			liveRegion.textContent = "Couldn't copy automatically. Select the code and copy it.";
		}).then(function () {
			clearTimeout(button._reset);
			button._reset = setTimeout(function () {
				button.classList.remove("is-copied");
				label.textContent = "Copy HTML";
			}, 1600);
		});
	});

	// ---------- Search + set filter ----------
	var searchEl = document.getElementById("icon-search");
	var emptyEl = document.getElementById("no-results");
	var activeSet = "all";

	function applyFilters() {
		var query = searchEl.value.trim().toLowerCase();
		var shown = 0;

		document.querySelectorAll(".icon-set").forEach(function (section) {
			var inSet = activeSet === "all" || section.id === activeSet;
			var visible = 0;
			section.querySelectorAll(".icon-card").forEach(function (card) {
				var match = inSet && card.dataset.name.indexOf(query) !== -1;
				card.hidden = !match;
				if (match) visible++;
			});
			section.hidden = visible === 0;
			shown += visible;
		});

		emptyEl.hidden = shown !== 0;
		document.getElementById("shown-count").textContent =
			shown === total ? "Showing all " + total + " icons" : "Showing " + shown + " of " + total + " icons";
	}

	searchEl.addEventListener("input", applyFilters);

	filtersEl.addEventListener("click", function (e) {
		var chip = e.target.closest(".chip");
		if (!chip) return;
		activeSet = chip.dataset.filter;
		filtersEl.querySelectorAll(".chip").forEach(function (c) {
			c.setAttribute("aria-pressed", String(c === chip));
		});
		applyFilters();
	});

	// "/" jumps to search
	document.addEventListener("keydown", function (e) {
		if (e.key === "/" && document.activeElement !== searchEl) {
			e.preventDefault();
			searchEl.focus();
		}
	});

	applyFilters();
})();
