import $ from "jquery";
window.jQuery = $;


class Legacy {
	constructor() {

		$(".tabs").tabs({
			classes: {
				"ui-tabs": "",
				"ui-tabs-nav": "",
				"ui-tabs-tab": "",
				"ui-tabs-panel": ""
			}
		})

		$(".page_tabs").tabs();
		$(".page_tabs").localScroll({
			target: ".page_tabs",
			duration: 0,
			hash: true
		});
	}
}
export default Legacy
