import getClientWindowWidth from "get-client-window-width"
//import $ from "jquery";

class SocialSticker {
	constructor() {

		/*
		
				window.addEventListener("resize", debounce(runSocialSticker, 300))
				window.addEventListener("load", runSocialSticker)
		
				const socialSticker = document.getElementById('sticker')
				function debounce(func, time) {
					var time = time || 100 // 100 by default if no param
					var timer
					return function (event) {
						if (timer) clearTimeout(timer)
						timer = setTimeout(func, time, event)
					};
				}
		
				function runSocialSticker() {
					if (socialSticker !== null) {
		
						const clientWidth = getClientWindowWidth()
						console.log('client width: ' + clientWidth)
						console.log("resize")
						if (clientWidth >= 1 && clientWidth <= 1100) {
							console.log('Hide Social Sticker if window width is less than 1100: ' + clientWidth)
							socialSticker.style.display = 'none'
						} else {
							console.log('Show Social Sticker if window width is greater than than 1101: ' + clientWidth)
							socialSticker.style.display = 'block'
							position();
							let positionable = document.querySelector('#sticker.positionable')
							function position() {
								positionable.position({
									of: $(".l-inner-wrapper"),
									my: "left top",
									at: "right top"
								});
								$("#sticker").offset({
									top: $(window).scrollTop() + $("header").height() + 2
								});
							}
							$("header").on("transitionend", function () {
								position();
							});
		
							window.addEventListener('scroll', function () {
								position();
							}, false);
		
							socialSticker.addEventListener('mouseover', function () {
								socialSticker.classList.add('hover')
								console.log('mouseover')
		
							})
							socialSticker.addEventListener("mouseout", function () {
								socialSticker.classList.remove('hover')
								console.log('mouseout')
							})
						}
					} else {
						console.log("social sticker not found")
					}
				}
				*/
	}
}
export default SocialSticker;

