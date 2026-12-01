class Modals {
	constructor() {
	}
}
export default Modals;



				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
				/* $$$$$                 enlarge content                 $$$$$ */
				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ 




		Fancybox.bind('[data-type="inline"]', {
			type: "inline",
			on: {
				done: () => {
					let closeButton = document.createElement("span")
					closeButton.classList.add("close")
					let modalWindow = document.querySelector(".fancybox__content")
					modalWindow.appendChild(closeButton)
					modalWindow.style.overflow = "visible"
				}
			}
		})
		

		var hasEnlargeChart = document.querySelectorAll(".enlarge-chart")
		for (var k = 0; k < hasEnlargeChart.length; k++) {
			hasEnlargeChart[k].setAttribute("data-fancybox", "")
			hasEnlargeChart[k].setAttribute("data-type", "inline")
		}

				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$           FancyApps v4 enlarge content          $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		//var hasEnlargeContent = document.querySelectorAll(".enlarge-content")

			/*
			for (var k = 0; k < hasEnlargeContent.length; k++) {
				hasEnlargeContent[k].setAttribute("data-fancybox", "")
				hasEnlargeContent[k].setAttribute("data-type", "inline")
			}











































				const enlargeImage = document.getElementsByClassName("enlarge-image");
				if (typeof enlargeImage != "undefined" && enlargeImage != null) {
					//const enlargeImage = document.getElementsByClassName("enlarge-image");
		
					for (let i = 0; i < enlargeImage.length; i++) {
						enlargeImage[i].setAttribute("data-fancybox", "");
						enlargeImage[i].addEventListener("click", () => {
							//Fancybox.show('[data-fancybox"]')
							Fancybox.bind("[data-fancybox]", {
								on: {
									done: () => {
										let span = document.createElement("span");
										span.classList.add("close");
										let dilly = document.querySelector(".fancybox__content");
										dilly.appendChild(span);
									},
									shouldClose: () => {
										let closeButton = document.querySelector('.close');
										closeButton.style.display = 'none'
									},
								}
							});
						})
					}
				}
				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
				/* $$$$$                      iframe                     $$$$$ */
				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ 
		
				const iFrameModal = document.getElementsByClassName("iframe");
				if (typeof iFrameModal != "undefined" && iFrameModal != null) {
					//const enlargeImage = document.getElementsByClassName("enlarge-image");
		
					for (let i = 0; i < iFrameModal.length; i++) {
						iFrameModal[i].setAttribute("data-fancybox", "");
						iFrameModal[i].setAttribute("data-type", "iframe");
		
		
						iFrameModal[i].addEventListener("click", () => {
							//Fancybox.show('[data-fancybox"]')
							Fancybox.bind("[data-fancybox]", {
								on: {
									done: () => {
										let span = document.createElement("span");
										span.classList.add("close");
										let dilly = document.querySelector(".fancybox__content");
										dilly.appendChild(span);
									},
									shouldClose: () => {
										let closeButton = document.querySelector('.close');
										closeButton.style.display = 'none'
									},
								}
							});
						})
					}
				}
				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
				/* $$$$$                      iframe                     $$$$$ */
				/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ 
		
				const iFramePrintModal = document.getElementsByClassName(".iframe-print");
				if (typeof iFramePrintModal != "undefined" && iFramePrintModal != null) {
					iFramePrintModal[i].setAttribute("data-fancybox", "");
					iFramePrintModal[i].setAttribute("data-type", "iframe");
					iFramePrintModal[i].setAttribute("data-id", "iframe-print");
		
					iFramePrintModal[i].addEventListener("click", () => {
		
						Fancybox.bind("[data-fancybox]", {
							on: {
								done: () => {
									let span = document.createElement("span");
									span.classList.add("close");
									let dilly = document.querySelector(".fancybox__content");
									dilly.appendChild(span);
								},
								shouldClose: () => {
									let closeButton = document.querySelector('.close');
									closeButton.style.display = 'none'
								},
							}
						});
					})
				}
		
				/*
				var fancyBoxWidth = 816; // 816 = 8.5 inches
			$(".iframe-print").click(function (event) {
				var target = $(this).attr("href");
				$.fancybox({
					href: target,
					//scrolling: 'true',
					scrolling: "no",
					type: "iframe",
					width: fancyBoxWidth,
					autoSize: false, // required for width
					margin: [40, 0, 20, 0],
					height: "80%",
					padding: 0,
					fitToView: false,
					topRatio: 0,
					autoDimension: false,
					overlayShow: false,
					tpl: {
						closeBtn:
							'<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>',
					},
					beforeLoad: function () {
						if (getWindowWidth() <= fancyBoxWidth) {
							this.width = getWindowWidth();
							this.fitToView = true;
						} else {
							this.width = fancyBoxWidth;
							this.fitToView = false;
						}
					},
				});
				target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
				//console.log(target);
				event.preventDefault();
			});
			
					
					iFrame() {
						var viewPortHeight = window.innerHeight - 150
						//console.log(viewPortHeight);
						var fancyBoxWidth = 980
						$(".iframe").click(function (event) {
							var target = $(this).attr("href")
							$.fancybox({
								href: target,
								//scrolling: 'true',
								scrolling: "no",
								type: "iframe",
								width: fancyBoxWidth,
								autoSize: false, // required for width
								margin: [40, 0, 20, 0],
								height: viewPortHeight,
								padding: 0,
								fitToView: false,
								topRatio: 0,
								autoDimension: false,
								overlayShow: false,
								tpl: {
									closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
								},
								beforeLoad: function () {
									if (getWindowWidth() <= fancyBoxWidth) {
										this.width = getWindowWidth()
										this.fitToView = true
									} else {
										this.width = fancyBoxWidth
										this.fitToView = false
									}
								},
								onComplete: function () {
									$(".fancybox-iframe").load(function () {
										// wait for frame to load and then gets it's height
										//$('.fancybox-inner').height($(this).contents().find('body').height()+30);
										//console.log($('.fancybox-iframe body').height());
									})
								}
							})
					
							target = target.length ? target : $("[name=" + this.hash.slice(1) + "]")
							//console.log(target);
							event.preventDefault()
						})
					}
					


				Fancybox.show("[data-fancybox]", {
					mainClass: "primary-navigation",
					//infinite: false,
					on: {
						done: () => {
							var options = {};
							switch (target) {
								case "nav-sources":
									options.active = 0;
									break;
								case "nav-topics":
									options.active = 1;
									break;
								case "nav-geography":
									options.active = 2;
									break;
								case "nav-tools":
									options.active = 3;
									break;
								case "nav-learn":
									options.active = 4;
									break;
								case "nav-news":
									options.active = 5;
									break;
								case "nav-default":
									options.active = 0;
							}
							console.log("fa found")
							$(".section-tabs").tabs(options);
						}


					}
				})
		
		*/

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$ add [data-fancybox="gallery"] to enlarge image  $$$$$ */
		/* $$$$$           if it doesn't already have it         $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/*
		var hasDataFancyboxGallery = 0;
		var hasEnlargeImage = document.querySelectorAll('.enlarge-image')
		for (var k = 0; k < hasEnlargeImage.length; k++) {
			if (hasEnlargeImage[k].hasAttribute("data-fancybox")) {
				hasDataFancyboxGallery++;
				hasEnlargeImage[k].setAttribute("data-fancybox", "gallery");
			} else if (!hasEnlargeImage[k].hasAttribute("data-fancybox")) {
				hasDataFancyboxGallery++;
				hasEnlargeImage[k].setAttribute("data-fancybox", "gallery");
			}
		}
		*/
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$                   Legacy Modal                  $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */

		/*
		var hasLightbox = document.querySelectorAll('.lightbox')
		for (var k = 0; k < hasLightbox.length; k++) {
			if (hasLightbox[k].setAttribute("data-fancybox", "gallery"));
		}
		*/
		//const hasLightbox = document.getElementsByClassName("lightbox");
		/*
		for (let i = 0; i < hasLightbox.length; i++) {
			hasLightbox[i].addEventListener("click", (event) => {
				var href = hasLightbox[i].getAttribute("href");
				event.preventDefault();
				console.log(href);
				Fancybox.show(
					[
						{
							src: href,
							type: "image",
							Thumbs: false,
							Toolbar: false,
							infinite: false,
							Image: {
								zoom: false,
								click: close
								//wheel: "slide"
							}
						}
					],

					{
						on: {
							done: () => {
								let closeButton = document.createElement("a");
								closeButton.classList.add("close");
								closeButton.setAttribute('data-fancybox-close', '');
								closeButton.setAttribute('href', 'Javascript:;')
								closeButton.setAttribute('onclick', 'closeModal()')
								let modalWindow = document.querySelector(".fancybox__content");
								modalWindow.appendChild(closeButton);
							}
						}
					}
				);
			});
		}
		function closeModal() {
			Fancybox.close()
			console.log("close clicked")
		}
		*/
		//var result = hasLightbox.length + hasDataFancyboxType;
		//var numberOfLightbox = hasLightbox.length
		//var numberWithDataFancyboxType = hasDataFancyboxType
		//console.log("number of .lightbox " + numberOfLightbox + " number with legacy [fancy-box-type] " + numberWithDataFancyboxType)

		/*
				if (document.querySelector('a.lightbox') !== null) {
					console.log("modal found!!!")
					//let lightBox = document.querySelector('a.lightbox')
		
					const legacyModal = document.getElementsByClassName("lightbox");
					for (let i = 0; i < legacyModal.length; i++) {
						legacyModal[i].setAttribute("data-fancybox", "")
						legacyModal[i].addEventListener("click", () => {
							console.log("NO data-fancybox-type found")
							Fancybox.bind("[data-fancybox]", {
								on: {
									done: () => {
										let closeButton = document.createElement("span");
										closeButton.classList.add('close');
										//let modalWindow = document.querySelector(".fancybox__content");
										//modalWindow.appendChild(closeButton)
									},
									shouldClose: () => {
										let modalWindow = document.querySelector('.close');
										modalWindow.style.display = 'none'
									},
								}
							});
						})
						//}
					}
		*/
		// data-fancybox-type="iframe"
		//const legacyModal = document.getElementsByClassName("lightbox");


		/*
		var fancyBoxWidth = 816; // 816 = 8.5 inches
	$(".iframe-print").click(function (event) {
		var target = $(this).attr("href");
		$.fancybox({
			href: target,
			//scrolling: 'true',
			scrolling: "no",
			type: "iframe",
			width: fancyBoxWidth,
			autoSize: false, // required for width
			margin: [40, 0, 20, 0],
			height: "80%",
			padding: 0,
			fitToView: false,
			topRatio: 0,
			autoDimension: false,
			overlayShow: false,
			tpl: {
				closeBtn:
					'<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>',
			},
			beforeLoad: function () {
				if (getWindowWidth() <= fancyBoxWidth) {
					this.width = getWindowWidth();
					this.fitToView = true;
				} else {
					this.width = fancyBoxWidth;
					this.fitToView = false;
				}
			},
		});
		target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
		//console.log(target);
		event.preventDefault();
	});
		
			
			iFrame() {
				var viewPortHeight = window.innerHeight - 150
				//console.log(viewPortHeight);
				var fancyBoxWidth = 980
				$(".iframe").click(function (event) {
					var target = $(this).attr("href")
					$.fancybox({
						href: target,
						//scrolling: 'true',
						scrolling: "no",
						type: "iframe",
						width: fancyBoxWidth,
						autoSize: false, // required for width
						margin: [40, 0, 20, 0],
						height: viewPortHeight,
						padding: 0,
						fitToView: false,
						topRatio: 0,
						autoDimension: false,
						overlayShow: false,
						tpl: {
							closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
						},
						beforeLoad: function () {
							if (getWindowWidth() <= fancyBoxWidth) {
								this.width = getWindowWidth()
								this.fitToView = true
							} else {
								this.width = fancyBoxWidth
								this.fitToView = false
							}
						},
						onComplete: function () {
							$(".fancybox-iframe").load(function () {
								// wait for frame to load and then gets it's height
								//$('.fancybox-inner').height($(this).contents().find('body').height()+30);
								//console.log($('.fancybox-iframe body').height());
							})
						}
					})
			
					target = target.length ? target : $("[name=" + this.hash.slice(1) + "]")
					//console.log(target);
					event.preventDefault()
				})
			}
			
			*/

	/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$                      iframe                     $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */


		/*
				if (document.querySelector('a.iframe-print') !== null) {
		
					const iFramePrintModal = document.getElementsByClassName(".iframe-print")
					iFramePrintModal[i].setAttribute("data-fancybox", "");
					iFramePrintModal[i].setAttribute("data-type", "iframe");
					iFramePrintModal[i].setAttribute("data-id", "iframe-print");
		
					iFramePrintModal[i].addEventListener("click", () => {
		
						Fancybox.bind("[data-fancybox]", {
							on: {
								done: () => {
									let closeButton = document.createElement("span");
									closeButton.classList.add('close');
									let modalWindow = document.querySelector(".fancybox__content");
									modalWindow.appendChild(closeButton)
									modalWindow.style.overflow = 'visible'
								},
								shouldClose: () => {
									let modalWindow = document.querySelector('.close');
									modalWindow.style.display = 'none'
								},
							}
						});
					})
				}
		*/

		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/* $$$$$                  class="iframe"                 $$$$$ */
		/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
		/*
				if (document.querySelector(".iframe") !== null) {
					const openInIframe = document.getElementsByClassName("iframe");
					for (let i = 0; i < openInIframe.length; i++) {
						openInIframe[i].addEventListener("click", (event) => {
							event.preventDefault();
							var href = openInIframe[i].getAttribute("href");
							Fancybox.show(
								[
									// Gallery item
									{
										src: href,
										type: "iframe"
										//preload: false
									}
								]
								// Gallery options
							);
							console.log(href + " is the clicked HREF");
						});
					}
				}
	




		const modalVisible = document.getElementsByClassName('fancybox__backdrop')

		// Debounce
		function debounce(func, time) {
			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
				//console.log("resize")
			}
		}
		function runModalFunctions() {
			console.log("modal visible on resize")
			//var elemWrapper = document.getElementsByClassName('fancybox__content')[0]

			if (modalVisible) {

				if (getWindowWidth() < 980) {
					//elemWrapper.style.width = '100%'
				} else if (getWindowWidth() > 980) {
					//elemWrapper.style.width = '980px'

				}
			}
		}
		window.addEventListener("resize", debounce(runModalFunctions, 300))
		
		this.enlargeImage()
		//this.enlargeContent()
		//this.enlargeChart()
		//this.fullScreen()
		//this.iFrame()
		//this.iFrameFullWidth()
		//this.fancyBoxInlineTrigger = $(".inline-content-trigger")


		//var sectionTabs = document.querySelector('.section-tabs').tabs();




		//this.initMenu();
		//this.primaryNavigation();

		//this.checkForBaseAndCorrectTabHrefs();

		}
	
			checkForBaseAndCorrectTabHrefs() {
				var base = $("base");
				if (base.length > 0) {
					//var baseHref = base.attr("href"); // undifined
					$.each($("ul:first a", $(".section-tabs")), function (
						index,
						anchor
					) {
						if (!$(anchor).data("orig-href")) {
							$(anchor).data("orig-href", $(anchor).attr("href"));
						}
						$(anchor).attr(
							"href",
							window.location.pathname +
							window.location.search +
							$(anchor).data("orig-href")
						);
					});
				}
			}
			
	}

	primaryNavigation() {
		const menuLink = document.getElementsByClassName('fancybox-menu')

		for (let i = 0; i < menuLink.length; i++) {
			//menuLink[i].setAttribute("data-fancybox", "");
			//menuLink[i].setAttribute("data-src", "#menu")
			menuLink[i].addEventListener("click", () => {
				console.log("yo")
				Fancybox.show([{
					src: "#menu", type: "inline",

//					init	Initialization has started, plugins have been added
//					initLayout	Layout has been initialized
//					initCarousel	Main carousel has initialized
//					ready	Initialization has completed
//					load	Content is loaded on one of the slides but is not yet displayed
//					reveal	Content is ready to be displayed on one of the slides
//					done	Content is revealed on one of the slides
//					keydown	A key is pressed
//					shouldClose	Closing has begun and can be prevented; demo
//					closing	Closing is not prevented and continues
//					destroy	Closing is complete

					once: {
						ready: () => {
							//let span = document.createElement("span");
							//span.classList.add("close");
							//document.querySelector('.section-tabs').tabs();
						},
						shouldClose: () => {
							let closeButton = document.querySelector('.close');
							closeButton.style.display = 'none'
						},
					}

				}]);
				let dilly = document.querySelector(".fancybox__container");
				dilly.addClass('dilly-dally');
				console.log("Add Dilly Dally")
				//Fancybox.defaults.ScrollLock = true;


//					Fancybox.bind("[data-fancybox]", {
//					on: {
//						done: () => {
//							let span = document.createElement("span");
//							span.classList.add("close");
//							let dilly = document.querySelector(".fancybox__content");
//							dilly.appendChild(span);
//						},
//						shouldClose: () => {
//							let closeButton = document.querySelector('.close');
//							closeButton.style.display = 'none'
//						},
//						}
//				});
			});
*/

			/*
			let setActiveTab = document.querySelector('.section-tabs')
	
			setActiveTab(section) {
				var options = { active: 0 };
				switch (section) {
					case "nav-sources":
						options.active = 0;
						break;
					case "nav-topics":
						options.active = 1;
						break;
					case "nav-geography":
						options.active = 2;
						break;
					case "nav-tools":
						options.active = 3;
						break;
					case "nav-learn":
						options.active = 4;
						break;
					case "nav-news":
						options.active = 5;
						break;
					case "nav-default":
						options.active = 0;
				}
				$(".section-tabs").tabs("option", "active", options.active);
			}

		}
	}

initMenu() {

	var fancyBoxWidth = 980;
	var self = this;
	$(".fancybox-menu").fancybox({
		scrolling: "visible",
		type: "inline",
		width: fancyBoxWidth,
		autoSize: false, // required for width
		margin: [40, 0, 20, 0],
		height: "auto",
		padding: 0,
		fitToView: false,
		topRatio: 0,
		autoDimension: false,
		tpl: {
			closeBtn:
				'<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
		},
		beforeLoad: function () {
			//self.checkForBaseAndCorrectTabHrefs();
			if (getWindowWidth() <= fancyBoxWidth) {
				this.width = getWindowWidth();
				this.fitToView = true;
			} else {
				this.width = fancyBoxWidth;
				this.fitToView = false;
			}
		},
		beforeShow: function () {
			$(".section-tabs")
				.parents(".fancybox-wrap")
				.addClass("global-nav");
			self.setActiveTab($(this.element).data("target"));
		},
		onUpdate: function () {
			if (window.innerWidth <= fancyBoxWidth) {
				this.margin = [0, 0, 0, 0];
				this.fitToView = true;
			} else {
				this.margin = [40, 0, 20, 0];
				this.width = fancyBoxWidth;
				this.fitToView = false;
			}
			$.fancybox.reposition();
			$(".section-tabs .ui-tabs-anchor").click(function () {
				$.fancybox.update();
			});
		},
		helpers: {
			overlay: {
				locked: true // try changing to true and scrolling around the page
			}
		}
	});

}
*/



















/*
	enlargeImage() {

		const enlargeImage = document.getElementsByClassName("enlarge-image");

		for (let i = 0; i < enlargeImage.length; i++) {
			enlargeImage[i].setAttribute("data-fancybox", "");
			enlargeImage[i].addEventListener("click", () => {
				//Fancybox.show('[data-fancybox"]')
				Fancybox.bind("[data-fancybox]", {
					on: {
						done: () => {
							let span = document.createElement("span");
							span.classList.add("close");
							let dilly = document.querySelector(".fancybox__content");
							dilly.appendChild(span);
						},
						shouldClose: () => {
							let closeButton = document.querySelector('.close');
							closeButton.style.display = 'none'
						},
					}
				});
			});
		}
		*/
/*
const iFrame = document.getElementsByClassName("iframe")[0];
iFrame.addEventListener("click", (event) => {
  event.preventDefault();
  Fancybox.show(
	// Array containing gallery items
	[
	  // Gallery item
	  {
		src: "https://www.w3.org/",
		type: "iframe",
		preload: false
	  }
	],
	// Gallery options
	{
	  mainClass: "dilly"
	}
  );
});
*/
/*
$(".enlarge-image").fancybox({
padding: 0,
closeBtn: true,
scrolling: false,
tpl: {
closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
}
})
*/
	//					}

/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                  enlarge chart                  $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
enlargeChart() {
	$(".enlarge-chart").click(function (event) {
		event.preventDefault()
	})
	$(".enlarge-chart").fancybox({
		fitToView: true,
		width: "70%",
		height: "auto",
		autoSize: false,
		openEffect: "none",
		closeEffect: "none",
		afterShow: function () {
			$(this.href).highcharts().reflow()
			return
		},
		afterClose: function () {
			$(this.href).css("display", "block")
			$(this.href).highcharts().reflow()
			return
		}
	})
}
*/
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                 enlarge content                 $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
enlargeContent() {

	//var fancyBoxWidth = 'auto';
	$(".enlarge-content").fancybox({
		type: "inline",
		padding: 0,
		margin: [40, 0, 20, 0],
		height: "auto",
		padding: 0,
		fitToView: false,
		closeBtn: true,
		scrolling: false,
		tpl: {
			closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
		},
		beforeLoad: function () {
			if (getWindowWidth() <= 599) {
				this.fitToView = true
				this.margin = [0, 0, 0, 0]
			} else {
				this.fitToView = false
			}
		}
	})
}
*/
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                 enlarge content                 $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
fullScreen() {
	$(".full-screen").fancybox({
		type: "inline",
		padding: 0,
		margin: [20, 0, 20, 0],
		width: "90%",
		autoSize: false,
		fitToView: false,
		closeBtn: true,
		scrolling: false,
		tpl: {
			closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
		}

	})
}
*/
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                      iframe                     $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
iFrame() {
	var viewPortHeight = window.innerHeight - 150
	//console.log(viewPortHeight);
	var fancyBoxWidth = 980
	$(".iframe").click(function (event) {
		var target = $(this).attr("href")
		$.fancybox({
			href: target,
			//scrolling: 'true',
			scrolling: "no",
			type: "iframe",
			width: fancyBoxWidth,
			autoSize: false, // required for width
			margin: [40, 0, 20, 0],
			height: viewPortHeight,
			padding: 0,
			fitToView: false,
			topRatio: 0,
			autoDimension: false,
			overlayShow: false,
			tpl: {
				closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
			},
			beforeLoad: function () {
				if (getWindowWidth() <= fancyBoxWidth) {
					this.width = getWindowWidth()
					this.fitToView = true
				} else {
					this.width = fancyBoxWidth
					this.fitToView = false
				}
			},
			onComplete: function () {
				$(".fancybox-iframe").load(function () {
					// wait for frame to load and then gets it's height
					//$('.fancybox-inner').height($(this).contents().find('body').height()+30);
					//console.log($('.fancybox-iframe body').height());
				})
			}
		})

		target = target.length ? target : $("[name=" + this.hash.slice(1) + "]")
		//console.log(target);
		event.preventDefault()
	})
}
*/
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                      iframe                     $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
iFramePrint() {
	var fancyBoxWidth = 816; // 816 = 8.5 inches
	$(".iframe-print").click(function (event) {
		var target = $(this).attr("href");
		$.fancybox({
			href: target,
			//scrolling: 'true',
			scrolling: "no",
			type: "iframe",
			width: fancyBoxWidth,
			autoSize: false, // required for width
			margin: [40, 0, 20, 0],
			height: "80%",
			padding: 0,
			fitToView: false,
			topRatio: 0,
			autoDimension: false,
			overlayShow: false,
			tpl: {
				closeBtn:
					'<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>',
			},
			beforeLoad: function () {
				if (getWindowWidth() <= fancyBoxWidth) {
					this.width = getWindowWidth();
					this.fitToView = true;
				} else {
					this.width = fancyBoxWidth;
					this.fitToView = false;
				}
			},
		});
		target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
		//console.log(target);
		event.preventDefault();
	});
}
*/
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/* $$$$$                      iframe                     $$$$$ */
/* $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ $$$$$ */
/*
	iFrameFullWidth() {
		//const iFrameWidth = ($('footer').width() - 60);
		$(".iframe-full-width").click(function (event) {
			var target = $(this).attr("href")
			$.fancybox({
				href: target,
				scrolling: "yes",
				type: "iframe",
				width: "100%",
				autoSize: false,
				margin: [0, 0, 0, 0],
				height: "auto",
				padding: 0,
				fitToView: false,
				topRatio: 0,
				autoDimension: false,
				overlayShow: false,
				tpl: {
					closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
				},
				iframe: {
					preload: false
				}
			})
			target = target.length ? target : $("[name=" + this.hash.slice(1) + "]")
			event.preventDefault()
			//var iFrameHeight = $('.fancybox-inner').height();
			//$('iframe').css('height', iFrameHeight);
		})
	}
	
	iFrameScrollTo() {
		var viewPortHeight = window.innerHeight - 150
		console.log(viewPortHeight)
		var fancyBoxWidth = 980
		$(".iframe").click(function (event) {
			event.preventDefault()
		})
		$(".iframe").fancybox({
			type: "iiframe",
			width: fancyBoxWidth,
			autoSize: false, // required for width
			margin: [40, 0, 20, 0],
			height: viewPortHeight,
			padding: 0,
			fitToView: false,
			closeBtn: true,
			scrolling: true,
			autoDimension: false,
			tpl: {
				closeBtn: '<a title="Close" class="close-menu" href="javascript:;"><span class="ico close"><span>Close</span></span></a>'
			},
			beforeLoad: function () {
	
				if (getWindowWidth() <= fancyBoxWidth) {
					this.width = getWindowWidth()
					this.fitToView = true
				} else {
					this.width = fancyBoxWidth
					this.fitToView = false
				}
			}
		})
		*/


