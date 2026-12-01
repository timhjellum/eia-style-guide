class Videos {
	constructor() {
		const videoContainer = document.querySelector('.video-container')
		function debounce(func, time) {
			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
			};
		}
		function runVideoSizer() {
			let videoContainerExists = document.querySelector('.video-container .iframe');
			if (typeof videoContainerExists != "undefined" && videoContainerExists != null) {
				let videoContainerWidth = videoContainer.offsetWidth;
				let iFrame = document.querySelector('.video-container .iframe')
				iFrame.style.width = Math.round(videoContainerWidth) + 'px'
				iFrame.style.height = Math.round(videoContainerWidth) * .54 + 'px'
				//console.log(Math.round(videoContainerWidth) + 'px and ' + Math.round(videoContainerWidth) * .54 + 'px')
			} else {
				console.log("no videos found on this page")
			}

		}
		window.addEventListener("resize", debounce(runVideoSizer, 150))
		window.addEventListener("load", runVideoSizer)
	}
}
export default Videos;

