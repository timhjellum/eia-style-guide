function triggerDownload(imgURI) {
  var a = document.createElement('a');
  a.download = 'image.png'; // filename
  a.target = '_blank';
  a.href = imgURI;

  // trigger download button
  // (set `bubbles` to false here.
  // or just `a.click()` if you don't care about bubbling)
  a.dispatchEvent(new MouseEvent('click', {
    view: window,
    bubbles: false,
    cancelable: true
  }));
}
var svgImages = document.querySelectorAll('.svg-image-download');

if(svgImages.length > 0) {
	svgImages.forEach((exportButton) => {
		exportButton.addEventListener('click', function () {
		  var svgNode = document.querySelector('#'+exportButton.nextElementSibling.id);
		  var svgString = (new XMLSerializer()).serializeToString(svgNode);
		  var svgBlob = new Blob([svgString], {
			type: 'image/svg+xml;charset=utf-8'
		  });

		  var DOMURL = window.URL || window.webkitURL || window;
		  var url = DOMURL.createObjectURL(svgBlob);

		  var image = new Image();
		  image.width = svgNode.width.baseVal.value;
		  image.height = svgNode.height.baseVal.value;
		  image.src = url;
		  image.onload = function () {
			// get the size of the svg image
			var { width, height } = svgNode.getBBox();
			width = width*3;
			height = height*3;
			// create a canvas and set its size
			var canvas = document.createElement('canvas');
			canvas.setAttribute('width', width);
			canvas.setAttribute('height', height);

			var ctx = canvas.getContext('2d');
			ctx.drawImage(image, 0, 0, width, height);
			DOMURL.revokeObjectURL(url);

			var imgURI = canvas
			  .toDataURL('image/png');
			triggerDownload(imgURI);
		  };
		});
	});
}


