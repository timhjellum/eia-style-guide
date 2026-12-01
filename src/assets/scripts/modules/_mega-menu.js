<<<<<<< HEAD
$(window).on("scroll", function () {
	if ($(this).scrollTop() > 100) {
		$('header').addClass('shrink');
		console.log("add shrink")
	} else {
		$('header').removeClass('shrink');
		console.log("remove shrink")
	}
});
$(".nav-primary-item-link").on('click', function (event) {
	var $target = $(this);
	var dataId = $target.data('topic');
	console.log(dataId + " dataId")
	selectTopic(dataId);
	$(".mega-menu").addClass("active");
	openMegaMenuOverlay();
});

$(".mega-menu .close").on('click', function () {
	closeMegaMenuOverlay();
	$(".mega-menu").removeClass("active");
	$(".topic").attr("data-topic", "inactive");
	$(".topic-selector").attr("data-topic-selector", "inactive");
});

$(".mega-menu-overlay").on('click', function (event) {
	if (event.target === event.currentTarget) {
		closeMegaMenuOverlay();
		$(".mega-menu").removeClass("active");
		console.log(event.target + " = " + event.currentTarget)
		$(".topic").attr("data-topic", "inactive");
		$(".topic-selector").attr("data-topic-selector", "inactive");
	}
});
$(window).on("keydown", (event) => {
	if (event.key === "Escape") {
		console.log("Escape key was pressed!");
		closeMegaMenuOverlay();
		$(".mega-menu").removeClass("active");
		$(".topic").attr("data-topic", "inactive");
		$(".topic-selector").attr("data-topic-selector", "inactive");
	}
});
$(".topic-selector").on('click', function (event) {
	$(".topic").attr("data-topic-panel", "inactive")
	$(".topic-selector").attr("data-topic-selector", "inactive");
	var $target = $(this);
	var dataId = $target.data('topic');
	console.log(dataId + " topic selector clicked")
	selectTopic(dataId);
});

function openMegaMenuOverlay() {
	$(".mega-menu-overlay").attr("role", "dialog");
	$(".mega-menu-overlay").attr("tabindex", "-1");
	$(".mega-menu-overlay").attr("aria-modal", "true");
	$(".mega-menu-overlay").attr("aria-hidden", "false");
	$(".mega-menu-overlay").attr("aria-label", "You can close this modal content with the ESC key");
	$(".mega-menu-overlay").addClass("active")
	$("body").addClass("no-scroll");
	const scrollY = $(window).scrollTop();
	$("body").css("top", scrollY);
}

function closeMegaMenuOverlay() {
	$(".mega-menu-overlay").removeAttr("role");
	$(".mega-menu-overlay").removeAttr("tabindex");
	$(".mega-menu-overlay").removeAttr("aria-modal");
	$(".mega-menu-overlay").removeAttr("aria-hidden");
	$(".mega-menu-overlay").removeAttr("aria-label");
	$(".mega-menu-overlay").removeClass("active")
	$("body").removeClass("no-scroll");
	//const scrollY = $("body").css("top", "");
	$("body").css("position", "");
	$("body").css("top", "");
	window.scrollTo(0, parseInt(scrollY || "0") * -1);
}

function selectTopic(topic) {
	console.log(topic + " is the topic")
	var topic1 = $(".topic-1");
	var topic2 = $(".topic-2");
	var topic3 = $(".topic-3");
	var topic4 = $(".topic-4");
	var topic5 = $(".topic-5");

	var topicSelector1 = $(".topic-selector-1");
	var topicSelector2 = $(".topic-selector-2");
	var topicSelector3 = $(".topic-selector-3");
	var topicSelector4 = $(".topic-selector-4");
	var topicSelector5 = $(".topic-selector-5");
	switch (topic) {
		case "topic-1":
			topic1.attr("data-topic-panel", "active");
			topicSelector1.attr("data-topic-selector", "active");
			break;
		case "topic-2":
			topic2.attr("data-topic-panel", "active");
			topicSelector2.attr("data-topic-selector", "active");
			break;
		case "topic-3":
			topic3.attr("data-topic-panel", "active");
			topicSelector3.attr("data-topic-selector", "active");
			break;
		case "topic-4":
			topic4.attr("data-topic-panel", "active");
			topicSelector4.attr("data-topic-selector", "active");
			break;
		case "topic-5":
			topic5.attr("data-topic-panel", "active");
			topicSelector5.attr("data-topic-selector", "active");
			break;
		default:
			topic1.attr("data-topic-panel", "dilly");
			topicSelector1.attr("data-topic-selector", "dilly");
	}
}
/*
function checkOverflow() {
	const visibleHeight = $(".mega-menu").scrollHeight; // Height of the visible area (includes padding)
	const totalContentHeight = window.innerHeight; // Total height of content (even hidden overflow)
	const isOverflowingV = visibleHeight > totalContentHeight;
	if (isOverflowingV === true) {

		$(".mega-menu-overlay").css("height = visibleHeight + "px";
	} else {

		$(".mega-menu-overlay").css("height = "";
	}
}
*/

$(".topic .column>div").each(function (index) {
	const delay = index * 40 + "ms";
	$(this).attr("--d", "delay");
})




=======
$(window).on("scroll", function () {
	if ($(this).scrollTop() > 100) {
		$('header').addClass('shrink');
		console.log("add shrink")
	} else {
		$('header').removeClass('shrink');
		console.log("remove shrink")
	}
});
$(".nav-primary-item-link").on('click', function (event) {
	var $target = $(this);
	var dataId = $target.data('topic');
	console.log(dataId + " dataId")
	selectTopic(dataId);
	$(".mega-menu").addClass("active");
	openMegaMenuOverlay();
});

$(".mega-menu .close").on('click', function () {
	closeMegaMenuOverlay();
	$(".mega-menu").removeClass("active");
	$(".topic").attr("data-topic", "inactive");
	$(".topic-selector").attr("data-topic-selector", "inactive");
});

$(".mega-menu-overlay").on('click', function (event) {
	if (event.target === event.currentTarget) {
		closeMegaMenuOverlay();
		$(".mega-menu").removeClass("active");
		console.log(event.target + " = " + event.currentTarget)
		$(".topic").attr("data-topic", "inactive");
		$(".topic-selector").attr("data-topic-selector", "inactive");
	}
});
$(window).on("keydown", (event) => {
	if (event.key === "Escape") {
		console.log("Escape key was pressed!");
		closeMegaMenuOverlay();
		$(".mega-menu").removeClass("active");
		$(".topic").attr("data-topic", "inactive");
		$(".topic-selector").attr("data-topic-selector", "inactive");
	}
});
$(".topic-selector").on('click', function (event) {
	$(".topic").attr("data-topic-panel", "inactive")
	$(".topic-selector").attr("data-topic-selector", "inactive");
	var $target = $(this);
	var dataId = $target.data('topic');
	console.log(dataId + " topic selector clicked")
	selectTopic(dataId);
});

function openMegaMenuOverlay() {
	$(".mega-menu-overlay").attr("role", "dialog");
	$(".mega-menu-overlay").attr("tabindex", "-1");
	$(".mega-menu-overlay").attr("aria-modal", "true");
	$(".mega-menu-overlay").attr("aria-hidden", "false");
	$(".mega-menu-overlay").attr("aria-label", "You can close this modal content with the ESC key");
	$(".mega-menu-overlay").addClass("active")
	$("body").addClass("no-scroll");
	const scrollY = $(window).scrollTop();
	$("body").css("top", scrollY);
}

function closeMegaMenuOverlay() {
	$(".mega-menu-overlay").removeAttr("role");
	$(".mega-menu-overlay").removeAttr("tabindex");
	$(".mega-menu-overlay").removeAttr("aria-modal");
	$(".mega-menu-overlay").removeAttr("aria-hidden");
	$(".mega-menu-overlay").removeAttr("aria-label");
	$(".mega-menu-overlay").removeClass("active")
	$("body").removeClass("no-scroll");
	//const scrollY = $("body").css("top", "");
	$("body").css("position", "");
	$("body").css("top", "");
	window.scrollTo(0, parseInt(scrollY || "0") * -1);
}

function selectTopic(topic) {
	console.log(topic + " is the topic")
	var topic1 = $(".topic-1");
	var topic2 = $(".topic-2");
	var topic3 = $(".topic-3");
	var topic4 = $(".topic-4");
	var topic5 = $(".topic-5");

	var topicSelector1 = $(".topic-selector-1");
	var topicSelector2 = $(".topic-selector-2");
	var topicSelector3 = $(".topic-selector-3");
	var topicSelector4 = $(".topic-selector-4");
	var topicSelector5 = $(".topic-selector-5");
	switch (topic) {
		case "topic-1":
			topic1.attr("data-topic-panel", "active");
			topicSelector1.attr("data-topic-selector", "active");
			break;
		case "topic-2":
			topic2.attr("data-topic-panel", "active");
			topicSelector2.attr("data-topic-selector", "active");
			break;
		case "topic-3":
			topic3.attr("data-topic-panel", "active");
			topicSelector3.attr("data-topic-selector", "active");
			break;
		case "topic-4":
			topic4.attr("data-topic-panel", "active");
			topicSelector4.attr("data-topic-selector", "active");
			break;
		case "topic-5":
			topic5.attr("data-topic-panel", "active");
			topicSelector5.attr("data-topic-selector", "active");
			break;
		default:
			topic1.attr("data-topic-panel", "dilly");
			topicSelector1.attr("data-topic-selector", "dilly");
	}
}
/*
function checkOverflow() {
	const visibleHeight = $(".mega-menu").scrollHeight; // Height of the visible area (includes padding)
	const totalContentHeight = window.innerHeight; // Total height of content (even hidden overflow)
	const isOverflowingV = visibleHeight > totalContentHeight;
	if (isOverflowingV === true) {

		$(".mega-menu-overlay").css("height = visibleHeight + "px";
	} else {

		$(".mega-menu-overlay").css("height = "";
	}
}
*/

$(".topic .column>div").each(function (index) {
	const delay = index * 40 + "ms";
	$(this).attr("--d", "delay");
})




>>>>>>> ded9afb40c0e5479dd3a9681cad116aacbed8297
