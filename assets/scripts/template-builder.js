import { firstPagePath, patternHref, topics } from "./pages.js";

/* ============================================================
   Template builder
   Fills the EIA page template from a few fields.
   To add or rename sections, edit SECTIONS: `name` fills
   {sectionName} and the sub-navigation folder, `number` fills
   {sectionNumber}.
   ============================================================ */
const SECTIONS = [
	{ name: "a", number: 1 },
	{ name: "b", number: 2 },
	{ name: "c", number: 3 },
	{ name: "d", number: 4 },
	{ name: "e", number: 5 },
	{ name: "f", number: 6 },
	{ name: "g", number: 7 },
	{ name: "h", number: 8 },
	{ name: "i", number: 9 },
	{ name: "j", number: 10 },
	{ name: "k", number: 11 },
	{ name: "l", number: 12 },
	{ name: "m", number: 13 },
	{ name: "n", number: 14 },
];

// The page template. {pageTitle}, {sectionName}, {sectionNumber} and { section } are filled in.
const TEMPLATE = `<!doctype html>
<?php
$globalTitle    = 'U.S. Energy Information Administration (EIA)';
$pageTitle      = '{pageTitle}';
$L2T            = '{sectionName}';
$locale            = '{sectionName}';
$l2id           = "{sectionNumber}";
?>
<html>
<head>
    <title><?=$pageTitle?> - <?=$globalTitle?></title>
    <meta property="og:title" content="<?=$pageTitle?> - <?=$globalTitle?>">
    <?php include('global/head/includes/head.inc'); ?>
</head>
 
<body>
<?php
include('global/header/includes/header.inc');
include('/{ section }/includes/sub-navigation.inc');
?>
   
    <div class="l-row l-full-width-col">
        <div class="l-col">
        </div>
    </div>
    <?php include('global/footer/includes/footer.inc'); ?>
</body>
 
</html>
`;

const TOKEN = /\{pageTitle\}|\{sectionName\}|\{sectionNumber\}|\{ section \}/g;

// Values go into PHP strings: escape backslashes and the string's own quote.
const phpSingle = (s) => s.replace(/\\/g, "\\\\").replace(/'/g, "\\'");
const phpDouble = (s) => s.replace(/\\/g, "\\\\").replace(/"/g, '\\"').replace(/\$/g, "\\$");

const escapeHtml = (s) =>
	s.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");

function slugify(s) {
	return s
		.toLowerCase()
		.normalize("NFKD")
		.replace(/[̀-ͯ]/g, "")
		.replace(/[^a-z0-9]+/g, "-")
		.replace(/^-+|-+$/g, "");
}

function readFields() {
	const pageTitle = document.getElementById("page-title").value.trim();
	const section = SECTIONS[Number(document.getElementById("section").value)] || SECTIONS[0];
	return { pageTitle, section };
}

function valuesFor({ pageTitle, section }) {
	return {
		"{pageTitle}": phpSingle(pageTitle || "Page title"),
		"{sectionName}": phpSingle(section.name),
		"{sectionNumber}": phpDouble(String(section.number)),
		"{ section }": section.name,
	};
}

// Plain text, for copy and download
function buildText(fields) {
	const values = valuesFor(fields);
	return TEMPLATE.replace(TOKEN, (t) => values[t]);
}

// Highlighted HTML, for the preview: filled-in values are marked
function highlight(values) {
	let out = "";
	let last = 0;
	for (const match of TEMPLATE.matchAll(TOKEN)) {
		out += escapeHtml(TEMPLATE.slice(last, match.index));
		const empty = match[0] === "{pageTitle}" && !document.getElementById("page-title").value.trim();
		out += `<mark class="${empty ? "is-empty" : ""}">${escapeHtml(values[match[0]])}</mark>`;
		last = match.index + match[0].length;
	}
	return out + escapeHtml(TEMPLATE.slice(last));
}

function fileName({ pageTitle }) {
	const typed = document.getElementById("file-name").value.trim();
	let name = typed || slugify(pageTitle) || "new-page";
	if (!/\.php$/i.test(name)) name += ".php";
	return name.replace(/[\\/:*?"<>|]+/g, "-");
}

let statusTimer;
function setStatus(message) {
	const status = document.getElementById("builder-status");
	status.textContent = message;
	clearTimeout(statusTimer);
	statusTimer = setTimeout(() => (status.textContent = ""), 2500);
}

function render() {
	const fields = readFields();
	document.getElementById("template-output").innerHTML = highlight(valuesFor(fields));
	document.getElementById("section-number").textContent = fields.section.number;
	document.getElementById("file-name").placeholder = fileName({ pageTitle: fields.pageTitle || "" }).replace(/^new-page/, "page-title");
}

async function copyTemplate() {
	const text = buildText(readFields());
	try {
		await navigator.clipboard.writeText(text);
		setStatus("Copied to clipboard.");
	} catch {
		// Fallback for browsers that block the clipboard API
		const area = document.createElement("textarea");
		area.value = text;
		document.body.appendChild(area);
		area.select();
		const ok = document.execCommand("copy");
		area.remove();
		setStatus(ok ? "Copied to clipboard." : "Couldn't copy. Select the code and copy it instead.");
	}
}

function downloadTemplate() {
	const fields = readFields();
	if (!fields.pageTitle) {
		setStatus("Add a page title first.");
		document.getElementById("page-title").focus();
		return;
	}
	const blob = new Blob([buildText(fields)], { type: "text/plain" });
	const url = URL.createObjectURL(blob);
	const link = document.createElement("a");
	link.href = url;
	link.download = fileName(fields);
	document.body.appendChild(link);
	link.click();
	link.remove();
	setTimeout(() => URL.revokeObjectURL(url), 1000);
	setStatus(`Downloaded ${link.download}.`);
}

function init() {
	const select = document.getElementById("section");
	if (!select) return;
	select.innerHTML = SECTIONS.map(
		(s, i) => `<option value="${i}">${escapeHtml(s.name)} (${s.number})</option>`,
	).join("");

	const browse = document.getElementById("topbar-browse-link");
	if (browse && firstPagePath) browse.href = patternHref(firstPagePath);

	// "Click here" goes to the first page of the Layouts section
	const layoutsLink = document.getElementById("layouts-link");
	if (layoutsLink && topics.layouts && topics.layouts.length) layoutsLink.href = patternHref(topics.layouts[0].path);

	document.getElementById("builder-form").addEventListener("input", render);
	document.getElementById("builder-form").addEventListener("submit", (e) => e.preventDefault());
	document.getElementById("copy-button").addEventListener("click", copyTemplate);
	document.getElementById("download-button").addEventListener("click", downloadTemplate);
	render();
}

if (document.readyState === "loading") {
	document.addEventListener("DOMContentLoaded", init);
} else {
	init();
}
