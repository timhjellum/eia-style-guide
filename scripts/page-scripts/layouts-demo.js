/* ==========================================================================
   Layouts demo for the Layouts > Index pattern page
   Pattern pages render inside a shadow root, where page <script>s never run.
   layouts/index.html asks for this module with data-page-script, and the library
   calls it with that shadow root.

   layout.css says what each layout looks like (column spans per breakpoint).
   flex.css and grid.css draw those spans; the toggle turns one on at a time.
   ========================================================================== */
import demoCss from "../../styles/layouts-demo/demo.css?raw";
import layoutCss from "../../styles/layouts-demo/layout.css?raw";
import flexCss from "../../styles/layouts-demo/flex.css?raw";
import gridCss from "../../styles/layouts-demo/grid.css?raw";

function addStyle(root, css) {
	var style = document.createElement("style");
	style.textContent = css;
	root.prepend(style);
	return style;
}

export default function mountLayoutsDemo(root) {
	// prepend in reverse so the order in the shadow root is demo, layout, flex, grid
	var gridStyle = addStyle(root, gridCss);
	var flexStyle = addStyle(root, flexCss);
	addStyle(root, layoutCss);
	addStyle(root, demoCss);

	var currentLayout = "flex";

	var toggle = root.getElementById("layout-toggle");
	var labelFlex = root.getElementById("label-flex");
	var labelGrid = root.getElementById("label-grid");
	if (!toggle) return;

	function setLayout(layout) {
		var isGrid = layout === "grid";
		currentLayout = layout;
		gridStyle.disabled = !isGrid;
		flexStyle.disabled = isGrid;
		toggle.setAttribute("aria-checked", String(isGrid));
		labelGrid.classList.toggle("is-active", isGrid);
		labelFlex.classList.toggle("is-active", !isGrid);
	}

	toggle.addEventListener("click", function () {
		setLayout(toggle.getAttribute("aria-checked") === "true" ? "flex" : "grid");
	});

	// Clicking a label picks that layout too
	labelFlex.addEventListener("click", function () { setLayout("flex"); });
	labelGrid.addEventListener("click", function () { setLayout("grid"); });

	// ---------- Copy HTML ----------
	// Flex rows use .l-row, grid rows use .l-grid-row; one empty .l-col per column.
	function snippetFor(row, layout) {
		var layoutClass = [].slice.call(row.classList).filter(function (c) {
			return c !== "l-row";
		}).join(" ");
		var rowClass = layout === "grid" ? "l-grid-row" : "l-row";
		var cols = "";
		for (var i = 0; i < row.children.length; i++) {
			cols += '<div class="l-col"></div>\n';
		}
		return '<div class="' + rowClass + " " + layoutClass + '">\n' + cols + "</div>";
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

	var liveRegion = document.createElement("p");
	liveRegion.className = "sr-only";
	liveRegion.setAttribute("aria-live", "polite");
	root.querySelector(".layouts-demo").appendChild(liveRegion);

	// Put a copy button beside each layout's name
	root.querySelectorAll(".layouts-demo__body .l-row").forEach(function (row) {
		var label = row.previousElementSibling;
		if (!label || !label.classList.contains("demo-label")) return;
		var name = label.textContent.trim();

		var head = document.createElement("div");
		head.className = "demo-head";
		label.parentNode.insertBefore(head, label);
		head.appendChild(label);

		var button = document.createElement("button");
		button.type = "button";
		button.className = "copy";
		button.setAttribute("aria-label", "Copy HTML for " + name);
		button.innerHTML =
			'<svg class="copy__icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>' +
			'<span class="copy__label">Copy HTML</span>';
		head.appendChild(button);

		button.addEventListener("click", function () {
			var label = button.querySelector(".copy__label");
			var mode = currentLayout === "grid" ? "Grid" : "Flex";
			copyText(snippetFor(row, currentLayout)).then(function () {
				button.classList.add("is-copied");
				label.textContent = "Copied " + mode;
				liveRegion.textContent = "Copied the " + mode + " HTML for " + name;
			}, function () {
				label.textContent = "Couldn't copy";
				liveRegion.textContent = "Couldn't copy automatically.";
			}).then(function () {
				clearTimeout(button._reset);
				button._reset = setTimeout(function () {
					button.classList.remove("is-copied");
					label.textContent = "Copy HTML";
				}, 1600);
			});
		});
	});

	setLayout("flex"); // default
}
