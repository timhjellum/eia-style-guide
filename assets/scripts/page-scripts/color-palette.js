/* ==========================================================================
   Base > Color Palette
   The library renders pattern pages inside a shadow root, where page <script>s
   never run. base/color-palette.html asks for this module with data-page-script,
   and the library calls it with that shadow root.

   Every value is read from the --eia-* custom properties in styles/eia-palette.less
   (set on :root, so they reach the shadow root). This file only lists the names and
   groups; change a color in the .less file and the page shows the new value.
   ========================================================================== */
import pageCss from "../../styles/color-palette.css?raw";

var RAMPS = ["blue", "red", "green", "yellow", "orange", "brown", "purple", "grey"];

// alias: the variable a token points at, shown under its name
var GROUPS = [
	{
		id: "accessibility",
		title: "Accessibility (508)",
		note: "Text and fills tuned to pass contrast on white.",
		names: [
			"--eia-508-red-color",
			"--eia-508-yellow-color",
			"--eia-508-yellow-bg-color",
			"--eia-508-green-color",
			"--eia-508-call-out-bg-color",
			{ name: "--eia-508-dark-grey", alias: "--eia-grey-8" },
			"--eia-508-link-color",
			"--eia-508-hover-underline-color",
			"--eia-508-focus-bg-color"
		]
	},
	{
		id: "links",
		title: "Links",
		note: "Link text, and the darker color for hover.",
		names: ["--eia-link-color", "--eia-dark-link-color"]
	},
	{
		id: "light-dark",
		title: "Light and dark",
		note: "Named tints and shades outside the ramps.",
		names: [
			"--eia-light-blue", "--eia-dark-blue", "--eia-darker-blue",
			"--eia-light-green", "--eia-dark-green",
			"--eia-light-red", "--eia-dark-red",
			"--eia-light-yellow", "--eia-dark-yellow",
			"--eia-light-orange", "--eia-dark-orange",
			"--eia-light-purple", "--eia-dark-purple"
		]
	},
	{
		id: "surfaces",
		title: "Surfaces and lines",
		note: "Backgrounds, dividers and the two absolutes.",
		names: [
			"--eia-white", "--eia-black", "--eia-table-highlight-color", "--gradient-background",
			"--eia-divider", "--eia-divider-color", "--eia-dash-color", "--eia-light-grey-45", "--transparent"
		]
	},
	{
		id: "muted",
		title: "Muted and mono",
		note: "Softer chart colors and their greyscale stand-ins.",
		names: ["--eia-muted-blue", "--eia-muted-green", "--eia-muted-brown", "--eia-blue-mono", "--eia-yellow-mono"]
	},
	{
		id: "one-offs",
		title: "One-offs",
		note: "Single-use colors kept for reference.",
		names: ["--report-green", "--button_green", "--eia-greyish-blue"]
	}
];

// ---------- Color math ----------
function parseHex(value) {
	var m = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(value);
	if (!m) return null;
	var h = m[1].length === 3 ? m[1].replace(/./g, "$&$&") : m[1];
	return [0, 2, 4].map(function (i) {
		return parseInt(h.slice(i, i + 2), 16);
	});
}

function luminance(rgb) {
	var c = rgb.map(function (v) {
		v /= 255;
		return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
	});
	return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
}

function contrastOnWhite(rgb) {
	return 1.05 / (luminance(rgb) + 0.05);
}

// White or near-black text, whichever reads better on the swatch
function textOn(rgb) {
	if (!rgb) return "#1f2433";
	var l = luminance(rgb);
	return 1.05 / (l + 0.05) >= (l + 0.05) / 0.05 ? "#fff" : "#1f2433";
}

function rating(ratio) {
	if (ratio >= 4.5) return { cls: "aa", text: "AA" };
	if (ratio >= 3) return { cls: "large", text: "Large" };
	return { cls: "fail", text: "Decor" };
}

// ---------- Copy ----------
// The Clipboard API can be refused (no permission, or an embedded browser that blocks it),
// so a refusal falls back to the older execCommand copy.
function copyWithSelection(text) {
	var area = document.createElement("textarea");
	area.value = text;
	area.setAttribute("readonly", "");
	area.style.position = "fixed";
	area.style.opacity = "0";
	document.body.appendChild(area);
	area.select();
	var ok = false;
	try {
		ok = document.execCommand("copy");
	} catch (e) {
		ok = false;
	}
	area.remove();
	return ok ? Promise.resolve() : Promise.reject(new Error("copy failed"));
}

function copyText(text) {
	if (navigator.clipboard && window.isSecureContext) {
		return navigator.clipboard.writeText(text).catch(function () {
			return copyWithSelection(text);
		});
	}
	return copyWithSelection(text);
}

function el(tag, className, text) {
	var node = document.createElement(tag);
	if (className) node.className = className;
	if (text != null) node.textContent = text;
	return node;
}

export default function mountColorPalette(root) {
	"use strict";
	var page = root.querySelector(".pg-palette");
	if (!page) return;

	var style = document.createElement("style");
	style.textContent = pageCss;
	root.prepend(style);

	var hostStyle = getComputedStyle(root.host);
	function read(name) {
		return hostStyle.getPropertyValue(name).trim().toLowerCase();
	}

	// Describe one token: its value, colors for the chip, and contrast
	function token(name) {
		var value = read(name);
		var rgb = parseHex(value);
		var ratio = rgb ? contrastOnWhite(rgb) : null;
		return { name: name, value: value || "not set", rgb: rgb, ratio: ratio };
	}

	function label(t) {
		var parts = [t.name, t.value];
		if (t.ratio) parts.push(t.ratio.toFixed(1) + " to 1 on white");
		return "Copy " + parts.join(", ");
	}

	function paint(node, t) {
		node.style.setProperty("--swatch", "var(" + t.name + ")");
		node.style.setProperty("--swatch-text", textOn(t.rgb));
		node.dataset.name = t.name;
		node.dataset.value = t.value;
		node.setAttribute("aria-label", label(t));
		node.title = t.name + "  " + t.value + (t.ratio ? "  ·  " + t.ratio.toFixed(1) + ":1 on white" : "");
	}

	var groupsEl = root.getElementById("pg-palette-groups");

	// Ramps
	var rampSection = el("section", "pg-palette__group");
	rampSection.setAttribute("aria-labelledby", "pg-group-ramps");
	var rampTitle = el("h2", null, "Ramps");
	rampTitle.id = "pg-group-ramps";
	rampSection.append(
		rampTitle,
		el("p", "pg-palette__note", "Nine steps per color, light to dark. Step 5, ringed, is the base color and is named without a number.")
	);
	RAMPS.forEach(function (color) {
		var row = el("div", "pg-ramp");
		row.setAttribute("role", "group");
		row.setAttribute("aria-label", color.charAt(0).toUpperCase() + color.slice(1) + " ramp");
		var steps = el("div", "pg-ramp__steps");
		for (var i = 1; i <= 9; i++) {
			var t = token(i === 5 ? "--eia-" + color : "--eia-" + color + "-" + i);
			var button = el("button", "pg-step" + (i === 5 ? " is-base" : ""));
			button.type = "button";
			var fill = el("span", "pg-step__fill");
			fill.setAttribute("aria-hidden", "true");
			fill.append(el("span", "pg-step__label", i === 5 ? "Base" : String(i)), el("span", "pg-step__hex", t.value));
			button.append(fill);
			paint(button, t);
			steps.append(button);
		}
		row.append(el("span", "pg-ramp__name", color.charAt(0).toUpperCase() + color.slice(1)), steps);
		rampSection.append(row);
	});
	groupsEl.append(rampSection);

	// Named groups
	GROUPS.forEach(function (group) {
		var section = el("section", "pg-palette__group");
		section.setAttribute("aria-labelledby", "pg-group-" + group.id);
		var title = el("h2", null, group.title);
		title.id = "pg-group-" + group.id;
		var list = el("ul", "pg-cards");
		group.names.forEach(function (entry) {
			var name = typeof entry === "string" ? entry : entry.name;
			var t = token(name);
			var button = el("button", "pg-card");
			button.type = "button";
			var chip = el("span", "pg-card__chip");
			var text = el("span", "pg-card__text");
			var meta = el("span", "pg-card__meta", t.value);
			if (t.ratio) {
				var r = rating(t.ratio);
				meta.append(el("span", "pg-badge pg-badge--" + r.cls, t.ratio.toFixed(1) + ":1 " + r.text));
			}
			text.append(el("span", "pg-card__name", name));
			if (entry.alias) text.append(el("span", "pg-card__alias", "var(" + entry.alias + ")"));
			text.append(meta);
			button.append(chip, text);
			paint(button, t);
			var item = el("li");
			item.append(button);
			list.append(item);
		});
		section.append(title, el("p", "pg-palette__note", group.note), list);
		groupsEl.append(section);
	});

	// Copy format
	var format = "hex";
	var formatButtons = page.querySelectorAll(".pg-palette__format button");
	formatButtons.forEach(function (button) {
		button.addEventListener("click", function () {
			format = button.dataset.format;
			formatButtons.forEach(function (b) {
				b.setAttribute("aria-pressed", String(b === button));
			});
		});
	});

	// Click to copy
	var status = root.getElementById("pg-palette-status");
	var hideTimer;
	function announce(message) {
		status.textContent = message;
		status.classList.add("is-on");
		clearTimeout(hideTimer);
		hideTimer = setTimeout(function () {
			status.classList.remove("is-on");
		}, 1600);
	}

	groupsEl.addEventListener("click", function (e) {
		var button = e.target.closest && e.target.closest("[data-name]");
		if (!button) return;
		var text = format === "var" ? "var(" + button.dataset.name + ")" : button.dataset.value;
		copyText(text).then(
			function () {
				announce("Copied " + text);
			},
			function () {
				announce("Couldn't copy " + text);
			}
		);
	});
}
