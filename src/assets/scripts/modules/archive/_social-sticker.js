



class SocialSticker {
	constructor() {


		let windowWidth = window.clientWidth

		if (windowWidth < 1114) {
			let socialSticker = document.getElementById('sticker')
			socialSticker.style.display = 'none'
		} else if (windowWidth > 1115) {
			let socialSticker = document.getElementById('sticker')
			socialSticker.style.display = 'block'


			function update() {
				const container = document.getElementById("controls");
				const elem = document.getElementById("example");
				const rect = elem.getBoundingClientRect();
				const top = window.scrollY

				container.innerHTML = '';
				for (let key in rect) {
					if (typeof rect[key] !== 'function') {
						let para = document.createElement('p');
						//para.textContent  = `${ key } : ${ rect[key] }`;
						para.textContent = rect.right;
						container.appendChild(para);
					}
				}

				const socialSticker = document.getElementById('sticker')
				//socialSticker.style.position = 'absolute';
				socialSticker.style.top = top + 'px';
				//socialSticker.style.right = rect.right + 400 + 'px';
				console.log(rect.right + 400 + 'px')
			}





			document.addEventListener('scroll', update);
			update();

			/*
			
								window.addEventListener('scroll', function () {
									var top = this.scrollY,
										header = document.getElementsByTagName('header')
			
									//let shrinkStatus = document.querySelector(".search-menu-toggle")
									if (top > 50) {
										header[0].classList.add('shrink')
										//shrinkStatus.setAttribute('aria-hidden', 'false')
									} else if (top < 51) {
										header[0].classList.remove('shrink');
										//shrinkStatus.setAttribute('aria-hidden', 'true')
									}
								}, false);
			*/
			/*
			socialSticker.addEventListener('mouseover', function (event) {
				//socialSticker.classList.add('hover')
				event.target.classList.add('hover')
			})
			socialSticker.addEventListener("mouseout", function (event) {
				//socialSticker.classList.remove('hover')
				event.target.classList.remove('hover')
			})
			window.addEventListener('resize', (position))
			document.addEventListener('scroll', (position))
			/*
			$(window).scroll(function () {
				position();
			});
 
			$(window).resize(function () {
				position();
			});
*/
			/*
			let header = document.querySelector('header')

			header.addEventListener('transitionend', function () {
				console.log('transition end fired')
				position();
			});
*/
			/*
			$("header").on("transitionend", function () {
				position();
			});
*/
			/*
			const load = () => {
				position()
			}
			window.addEventListener("load", load)
			//window.onload = load;
			*/

		}
	}
	/*
	hover(target) {
		let $hoverTarget = $(target);
		let rolloverClass = "hover";
		$hoverTarget.hover(
			event => {
				$(event.currentTarget).addClass(rolloverClass);
			},
			event => {
				$(event.currentTarget).removeClass(rolloverClass);
			}
		);
	}
	*/
}
export default SocialSticker;


