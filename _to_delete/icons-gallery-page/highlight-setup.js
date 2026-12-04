// highlight.js, bundled from npm (no CDN): only the two languages the gallery shows.
// Exposed as window.hljs, which the gallery script uses to color its code blocks.
import hljs from "highlight.js/lib/core";
import xml from "highlight.js/lib/languages/xml";
import css from "highlight.js/lib/languages/css";
import "highlight.js/styles/atom-one-dark.css";

hljs.registerLanguage("html", xml);
hljs.registerLanguage("css", css);

window.hljs = hljs;
