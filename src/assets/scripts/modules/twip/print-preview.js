class PrintPreview {
	constructor() {
		if (window.location.href.indexOf("archive") != -1) {
			//console.log("archive page, not print page!")
		} else {
			//console.log("print page, not archive page!")
			var ifPrintPage = document.querySelector(".print")
			if (typeof ifPrintPage != "undefined" && ifPrintPage != null) {
				runCreatePrintButton()
			}
			//console.log("run create print button function")

			var head = document.getElementsByTagName("head")[0]

			var printPreviewCSS = document.createElement("link")
			printPreviewCSS.rel = "stylesheet"
			printPreviewCSS.type = "text/css"
			printPreviewCSS.href = "/global/styles/global.twip.print-preview.min.css"
			printPreviewCSS.media = "screen"
			head.appendChild(printPreviewCSS)

			var printCSS = document.createElement("link")
			printCSS.rel = "stylesheet"
			printCSS.type = "text/css"
			printCSS.href = "/global/styles/global.print-preview.min.css"
			printCSS.media = "all"
			head.appendChild(printCSS)
		}
		function runCreatePrintButton() {
			//console.log("create print button function complete")
			var printButton = document.createElement("button")
			var printButtonLabel = document.createTextNode("Print")
			printButton.setAttribute("onclick", "window.print();")
			printButton.appendChild(printButtonLabel)
			printButton.classList.add("print-button")
			document.querySelector(".print").appendChild(printButton)
		}
	}
}
export default PrintPreview
