import $ from "jquery";
import get_window_width from '../get-window-width'
(function () {
	var ignoreHashChange,
		ignoreTagAdd,
		interceptCreateTag,
		customTagAdded,
		cannedReports,
		selectize,
		selectize2,
		boxStatus,
		datePickersActivated = false; var tags = [];
	var frequencyTagCounts = [];
	var sort = "alphabetical";
	var filter = "all";
	var fidSuffix, trimmedTagCategories;
	var frequencyMenu, frequencyButton;
	var heightMeasurement = window.innerHeight;
	var scrollArea = heightMeasurement - 100;

	$(".report-count").addClass("load");


	$(".overlay-button").on('click', function () {
		$(".overlay").addClass("overlay-show");
		$(".g-filters-back-button").show();
		$(".g-filters-back-button > div").hide();
		$(".g-search-tags").show();
		$(".g-search-tags-container").hide();
		$(".g-a-z-label .ui-button-text").text("A-Z");
		$(".g-a-z-label").show();
		$(".az-index").hide();
		$(".az-container").hide();
		$(".g-breadcrumb-container").hide();
		$(".g-filter-by").css("display", "block");
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$(".g-panel").css({
			"margin-left": "-599px",
			"display": "block"
		});
		$(".g-search-tags-container").hide();
	});
	$(".close-overlay").on('click', function () {
		resetMobileOnly();
	});
	$("button#resetOne").on("click", function resetHandler(event) {
		event.preventDefault();
		clearAllTags();
	});
	$("button#resetTwo").on("click", function resetHandler(event) {
		event.preventDefault();
		clearAllTags(); checkSelectedTags();
	});
	$(".g-filters-back-button > div").on('click', function () {
		backButtonClicked();
	});/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** ***  breadcrumb click functions *** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	$(".node-two").on('click', function () {
		$(".node-thr").text("");
		$(".node-two")
			.removeClass("g-breadcrumb")
			.addClass("g-breadcrumb-active"); $("#tags-container").show();
		$("#tag_categories").show();
		$("#tag_categories .bookshelftags").css("display", "");
		$("#inner-tags-container").hide();
		$("#tags").hide();
	});
	$(".node-one").on('click', function () {
		filterByLinkClicked();
	});
	$(".g-filter-by").on('click', function () {
		filterByLinkClicked();
	});
	$(".g-search-tags").on('click', function () {
		if (get_window_width() <= 599) {
			searchButtonClicked();
		}
	});
	$(".g-a-z-label").on('click', function () {
		if (get_window_width() <= 599) {
			aZButtonClicked();
		}
	});
	$(window).resize(resetFilter); $(window).on('load', resetFilter)
	frequencyMenu = $("#frequency-menu");
	frequencyButton = $("#frequency-button");
	$(".g-filters-container  #filter-radio").buttonset().on("change", filterChangeHandler); $("#filter-radio label").on("click", showHideTagSelection); $("#tag_categories").on("click", "h5, h4", ctrlCategoryList);
	$("div.selected-tags-container .selected_tags").on(
		"click",
		"div",
		function () {
			removeTag($(this).attr("data-value")); checkSelectedTags();
		}
	); $("a[id^='tbd']").on('click', function (event) {
		event.preventDefault();
	}); $("div.az-list").on("click", "a", adjIndexTags);
	$("#input-search").on("keyup", handleSearchInput); $("#tags-holder").on("change", 'input[name="tag-input"]', tagChangeHandler);
	$("#tags_search .bookshelftags").on(
		"click",
		"div",
		searchElementSelectedHandler
	); $(".top_input_box .tags_search").hide();
	$(".top_input_box #input-search").val("");
	$(".top_input_box").on("mouseleave", function () {
		$(".top_input_box .tags_search").hide();
		$("div.top_input_box #input-search").val("");
	}); $("#more-options").on("click", "#close", function () {
		var input = $('input[name="filter"]:checked'); $(input.parent()).buttonset("refresh");
		console.log("Close button")
		showTagOptions(false);
	}); $("button#reset").on("click", function resetHandler(event) {
		event.preventDefault();
		clearAllTags();
	});
	$("div.reports-container").on(
		"click",
		"div.b_content > h3 > a",
		setRptPgRtn
	);
	$(window).on("resize", movePointer); ignoreHashChange = false;
	ignoreTagAdd = false;
	interceptCreateTag = false;
	customTagAdded = false; cannedReports = $("#reports-holder").html();
	activateDatePickers();
	$("#timeSeriesFormContainer").on(
		"change",
		"input#start-date,input#end-date",
		dateChanged
	);
	hasher.separator = ",";
	hasher.initialized.add(hasherInit);
	hasher.changed.add(hasherChanged);
	hasher.init(); function positionFrequencyMenu() {
		frequencyMenu.position({
			left: frequencyButton.position().left -
				frequencyMenu.outerWidth() +
				frequencyButton.outerWidth()
		});
	}

	frequencyButton.on("click", function openFrequencyMenu(event) {
		frequencyButton.toggleClass("open", true);
		if (!frequencyMenu.is(":visible")) {
			frequencyMenu.show();
			positionFrequencyMenu();
			$(window).on("resize", positionFrequencyMenu); setTimeout(function () {
				$(window).one("click", function (event) {
					frequencyButton.toggleClass("open", false);
					frequencyMenu.hide();
					$(window).off("resize", positionFrequencyMenu);
				});
			}, 0);
		}
	});
	frequencyMenu.on("change", function frequencySelected(event) {
		setFrequencyButtonText();
		frequencyButton.toggleClass("open", false);
		frequencyMenu.hide();
		$(window).off("resize", positionFrequencyMenu);
	});
	frequencyMenu.on("change", tagChangeHandler); var showTagOptionsCookieValue = getCookie("SHOWTAGOPTIONS"); if (showTagOptionsCookieValue === null || showTagOptionsCookieValue !== "false") {
		var selectedFilter = $.cookie("lastFilter") ?
			$.cookie("lastFilter") :
			"all";
		var input = $('input[name="filter"][value="' + selectedFilter + '"]');
		input.prop("checked", true);
		$(input.parent()).buttonset("refresh");
		console.log("buttonset refresh")
		showTagOptions(false);

	} else {
		showTagOptions(false);
	}
	$("div.dat_block a").on('click', function () {
		$("li.dropdown.active.on").removeClass("on");
		$("div.dat_block").hide();
	});
	$("form#date-form").submit(function (e) {
		e.preventDefault();
	}); $("input#start-date,input#end-date").on("keyup", function (eventObject) {
		dateTyped(eventObject);
	}); function filterReportsByFrequency(reports) {
		var ret = [],
			selectedFrequencies = [],
			i,
			hash_array = getCleanHashArray(); $.each(frequencyTags, function (key, value) {
				if (hash_array.indexOf("T" + key.toString()) !== -1) {
					selectedFrequencies.push(key.toString());
				}
			}); if (selectedFrequencies.length === 0) {
				return reports;
			}

		function showReport(report) {
			var showReport = false;
			var tags = report.alltags.toString().split(","); for (var i = 0; i < selectedFrequencies.length; i++) {
				if (selectedFrequencies[i] === "-1") {
					showReport = true; $.each(frequencyTags, function (key, value) {
						if (tags.indexOf(key.toString()) !== -1) {
							showReport = false;
							return false;
						}
					});
				} else {
					if (tags.indexOf(selectedFrequencies[i]) > -1) {
						showReport = true;
						break;
					}
				}
			}

			return showReport;
		}

		for (i = 0; i < reports.length; i++) {
			if (showReport(reports[i])) {
				ret.push(reports[i]);
			}
		}

		return ret;
	}

	function setFrequencyButtonText() {
		var selectedInputs = $("input:checked", frequencyMenu);
		var text = "All available";
		if (selectedInputs.length == $("input", frequencyMenu).length || selectedInputs.length == 0) {

			text = "All available";
		} else if (selectedInputs.length > 1) {
			text = "Multiple";
		} else {
			text = selectedInputs.val();
			text = frequencyTags[text.substr(1)];
			text = text.substr(0, 1).toUpperCase() + text.substr(1);
		}
		$(".text", frequencyButton).text(text);
	}

	function createTag(newTag, newID) {
		interceptCreateTag = false; if (typeof newTag != "undefined") {


			addOption(newTag, newID);
		}
		interceptCreateTag = true;
	}

	function addOption(value, data) {
		if (interceptCreateTag) {
			customTagAdded = true;
		}
	}


	function addTag(newID) {
		var tagSelected = hasher
			.getHash()
			.split(",")
			.indexOf(newID); if (tagSelected == -1) {
				addItem(newID);
			}
	}

	function addItem(value) {
		if (!ignoreTagAdd) {

			if (typeof _gaq !== "undefined" && typeof _gaq.push === "function") {
				_gaq.push(["_trackEvent", "Bookshelf report tagging", "Tag added"]);
			}
			var hash_array;
			if (!hasher.getHash().length) {

				hash_array = [];
			} else {
				hash_array = getCleanHashArray();
			}



			if (customTagAdded) {
				customTagAdded = false;
			}


			hash_array.push(value);
			hasher.setHash(hash_array.toString());
		}

		setSelectedTags();
	}

	function removeTag(newID) {
		interceptCreateTag = false;
		removeItem(newID);
		interceptCreateTag = true;
	}

	function defaultTagRemoved() {
		var hash_array = getCleanHashArray();
		hash_array.splice(hash_array.indexOf(L2tagId), 1);
		window.location.href = "/reports/#" + hash_array.join(",");
	}

	function removeItem(value) {

		if (typeof _gaq !== "undefined" && typeof _gaq.push === "function") {
			_gaq.push(["_trackEvent", "Bookshelf report tagging", "Tag removed"]);
		}

		var hash_array = getCleanHashArray(); if (hash_array.length == 1) {
			clearAllTags();
		} else {

			hash_array.splice(hash_array.indexOf(value), 1);
			hasher.setHash(hash_array.toString());
		}
	}

	function searchElementSelectedHandler(event) {
		var tagId = $(this).attr("value");
		$(".top_input_box .tags_search").hide();
		$(".top_input_box #input-search").val("");
		addTag(tagId);
	}

	function tagChangeHandler(event) {
		var tagId = $(event.target).val();
		var checked = $(event.target).prop("checked"); if (checked) {
			addTag(tagId);
		} else {
			removeTag(tagId);
		}
	}


	function hasherInit(newHash) {


		var hash_array = getCleanHashArray();


		if (
			L2tagId.length !== 0 &&
			hash_array.length === 0 &&
			hash_array.indexOf(L2tagId) === -1
		) {
			hash_array.push(L2tagId);
			hasher.setHash(hash_array.join(","));
		} else {

			ajaxCall();
		}
	}


	function hasherChanged(newHash, oldHash) {
		/*
		if(L2tagId.length !== 0 && newHash.indexOf(L2tagId) === -1) {
		defaultTagRemoved();
		}
		*/


		checkSelectedTags();
		if (!ignoreHashChange) {
			setSelectedTags();
			ajaxCall();
		}
	}


	function filterByDates() {
		var startDate = $("input#start-date").val();
		var endDate = $("input#end-date").val(); console.log(startDate + ", " + endDate)


		if (startDate && !/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(startDate)) {
			alert("Please enter or select a valid start date (M/D/YYYY)"); setTimeout(function () {

				$("input#start-date").trigger("focus");
			}, 1);
			return false;
		}


		if (endDate && !/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(endDate)) {
			alert("Please enter or select a valid end date (M/D/YYYY)"); setTimeout(function () {

				$("input#end-date").trigger("focus");
			}, 1);
			return false;
		}



		var hash_array = getCleanHashArray();
		var hash_array_temp = [],
			hashType,
			hashValue; for (var oneHash = 0; oneHash < hash_array.length; oneHash++) {
				hashType = hash_array[oneHash].substring(0, 1);
				hashValue = hash_array[oneHash].substring(1); if (hashType != "B" && hashType != "E") {


					hash_array_temp.push(hash_array[oneHash]);
				}
			}
		hash_array = hash_array_temp;
		if (startDate) {
			hash_array.push("B" + startDate);
		}
		if (endDate) {
			hash_array.push("E" + endDate);
		}

		hasher.setHash(hash_array.toString());
	}


	function clearAllTags() {
		$("input#start-date").val("");
		$("input#end-date").val("");
		$("#input-tags").val("");
		hasher.setHash("/");
	}



	function getTenths(num) {
		num = Math.round(num / 100) / 10; if (num.toString().length == 1) {
			return num + ".0s";
		} else {
			return num + "s";
		}
	}

	function getCleanHashArray() {
		var hashArray = hasher.getHashAsArray();
		for (var i = hashArray.length - 1; i >= 0; i--) {
			if (hashArray[i] === "" || hashArray[i] === "/") {
				hashArray.splice(i, 1);
			} else if (hashArray[i].charAt(0) === "/") {

				hashArray[i] = hashArray[i].substring(1);
			}
		}
		return hashArray;
	}

	function ajaxCall() {

		setUIActive(false);
		$("#tags-container").removeClass();
		$("#tags-container").toggleClass("loading", true); $(".report-count").empty(); $("#reports-holder")
			.empty()
			.append("<br><em>Loading reports ...</em><br><br>");
		$(".reports-container").toggleClass("show-side", true);
		$("#input-search").empty();









		ignoreTagAdd = true;
		var hash_array = getCleanHashArray();
		var hashType, hashValue; var realTags = "",
			useKeywords = "",
			useStartDate,
			useEndDate; $("input#start-date").val("");
		$("input#end-date").val("");
		for (var oneHash = 0; oneHash < hash_array.length; oneHash++) {

			hashType = hash_array[oneHash].substring(0, 1);
			hashValue = hash_array[oneHash].substring(1); hashTypeSwitch: switch (hashType) {
				case "T":
					if (allAvailableTags[hashValue] !== undefined) {


						createTag(allAvailableTags[hashValue], "T" + hashValue); addTag(hash_array[oneHash]); realTags += (realTags.length > 0 ? "," : "") + hashValue;
					} else if (frequencyTags[hashValue] !== undefined) {
						realTags += (realTags.length > 0 ? "," : "") + hashValue;
					}
					break hashTypeSwitch; case "B":

					useStartDate = hashValue;
					createTag("Start date: " + hashValue, "B" + hashValue); addTag(hash_array[oneHash]);
					$("input#start-date").val(hashValue); break hashTypeSwitch; case "E":

					useEndDate = hashValue;
					createTag("End date: " + hashValue, "E" + hashValue); addTag(hash_array[oneHash]);
					$("input#end-date").val(hashValue);
					break hashTypeSwitch;
				default:

					break hashTypeSwitch;
			}
		}

		ignoreTagAdd = false;









		var useData = {};
		if (realTags.length > 0) {
			useData.tags = realTags;
		}

		if (useKeywords.length) {
			useData.keywords = useKeywords;
		}


		if (typeof useStartDate != "undefined") {
			useData.startdate = useStartDate;
		}

		if (typeof useEndDate != "undefined") {
			useData.enddate = useEndDate;
		}


		var jqHXR = $.ajax({
			url: "/global/includes/bookshelf/index.php",
			dataType: "json",
			type: "GET",
			data: useData
		})

			.always(function () { })

			.fail(function (jqXHR, textStatus, errorThrown) {
				window.console &&
					console.log(
						"error, textStatus= " + textStatus + ", errorThrown= " + errorThrown
					); var errMsgEl = $("<span>").css("color", "#f00");
				var errDetailEl = $("<span>").css("color", "#f00");
				errMsgEl.append($("<strong>").text(errorThrown));
				errDetailEl.append($("<strong>").text(jqHXR.responseText));
				$("#tags-holder").empty().append($("<em>").text("There was an error:")).append("<br>").append(errMsgEl).append("<br>").append(errDetailEl);
				$("#reports-holder").empty();
			})

			.done(function (data, textStatus, jqHXR) {
				tags = data.tags;
				frequencyTagCounts = data.frequencyTags; populateTrimmedTagCategories();
				if (!tags.length) {
					$("#tags-container").removeClass();
					$("#tags-container").toggleClass("no_tags", true);
				} else {
					for (var i = 0; i < tags.length; i++) {
						createTag(
							tags[i].label + " (" + tags[i].numreports + ")",
							tags[i].identifier
						);
					}
					var curFilter =
						typeof $.cookie("lastFilter") == "string" ?
							$.cookie("lastFilter").toLowerCase() :
							"all"; renderTags();
				}

				renderFrequencyTags();
				if (typeof data.reports == "undefined") {

					$("#reports-title h2").hide(); $("#reports-heading").addClass("hidden"); $("#reports-holder")
						.empty()
						.html(cannedReports);
					$(".reports-container").toggleClass("show-side", false);
					$(".no-results").show();
				} else {

					var reportsJSON = filterReportsByFrequency(data.reports); $("#reports-title h2").show(); $("#reports-heading").removeClass("hidden");
					$("#timeSeriesFormContainer").removeClass("hidden"); $("#reports-holder").empty();
					if (!reportsJSON.length) {
						$("#reports-holder").append(
							"<br><em>No reports to display</em><br><br>"
						);
					} else {
						reportsJSON.sort(function (a, b) {
							var b_rd = Date.parse(b.release_date);
							var a_rd = Date.parse(a.release_date);
							if (b_rd == a_rd) return 0;
							if (b_rd < a_rd) return -1;
							if (b_rd > a_rd) return 1;
						});
						for (
							var oneReport = 0; oneReport < reportsJSON.length; oneReport++
						) {
							$("#reports-holder").append(formatReport(reportsJSON[oneReport]));
						}
					}



					$(".report-count")
						.empty()
						.append("Results (" + reportsJSON.length + ")");
					$(".arc").on('click', function () {
						$(this)
							.parent()
							.next(".grey_side")
							.toggle();
					});
				}

				setUIActive(true);
			});



	}


	function setUIActive(toggle) {
		if (toggle) {

			$("#cover-everything").remove();
		} else {

			$("body").append(
				'<div id="cover-everything" style="position:fixed; top:0; left:0; height: 100%; width: 100%; margin: 0; padding: 0; background: #000000; opacity: .15; filter: alpha(opacity=15); -moz-opacity: .15; z-index: 101;"></div>'
			);
		}
	}


	function isDisplayable(theVar) {
		return typeof theVar != "undefined" && theVar != null && theVar.length > 0;
	}


	function getCookie(name) {
		var re = new RegExp(name + "=([^;]+)");
		var value = re.exec(document.cookie);
		return value != null ? value[1] : null;
	}


	function formatReport(report) {
		var reportElement = $("<div></div>").addClass("b_content");
		var reportTitle = $("<h3></h3>");
		if (isDisplayable(report.link_html)) {
			$("<a></a>")
				.attr("href", report.link_html)
				.text(report.title)
				.appendTo(reportTitle);
		} else {
			reportTitle.text(report.title);
		}

		if (isDisplayable(report.report_number)) {
			$("<em></em>")
				.text("(" + report.report_number + ")")
				.appendTo(reportTitle);
		}

		reportTitle.append(formatReportID(report));
		reportElement.append(reportTitle);
		if (isDisplayable(report.release_date)) {

			var dateObject = new Date(report.release_date); if (dateObject.getFullYear() > 2027) {

			} else {

				var dateElement = $("<h4></h4>")
					.addClass("dat bookshelf")
					.text(formatDate(dateObject));
				reportElement.append(dateElement);
			}
		}


		if (isDisplayable(report.summary_descript)) {
			$("<p></p>")
				.addClass("desc")
				.text(report.summary_descript)
				.appendTo(reportElement);
		}


		if (isDisplayable(report.link_html) || isDisplayable(report.link_pdf)) {
			var reportFormatElement = $("<p></p>")
				.addClass("report_format")
				.append($("<em></em>").text("Available formats: "));
			if (isDisplayable(report.link_html)) {
				reportFormatElement.append(
					$("<a></a>")
						.addClass("ico html")
						.attr("href", report.link_html)
						.html("<span>HTML</span>")
				);
				if (isDisplayable(report.link_pdf)) {
					reportFormatElement.append("&nbsp;&nbsp;|&nbsp;&nbsp;");
				}
			}
			if (isDisplayable(report.link_pdf)) {
				reportFormatElement.append(
					$("<a></a>")
						.addClass("ico pdf")
						.attr("href", report.link_pdf)
						.html("<span>PDF</span>")
				);
			}
			reportElement.append(reportFormatElement);
		}


		if (
			(isDisplayable(report.has_data) && report.has_data == "Y") ||
			(isDisplayable(report.has_forecast) && report.has_forecast == "Y") ||
			(isDisplayable(report.has_analysis) && report.has_analysis == "Y")
		) {
			var reportTypeElement = $("<p></p>")
				.addClass("report_type")
				.append($("<em></em>").text("Report type: "));
			if (isDisplayable(report.has_data) && report.has_data == "Y") {
				reportTypeElement.append(
					$("<span></span>")
						.addClass("report-contents has-data")
						.attr("title", "Includes Data")
						.html("D")
				);
			}
			if (isDisplayable(report.has_forecast) && report.has_forecast == "Y") {
				reportTypeElement.append(
					$("<span></span>")
						.addClass("report-contents has-projections")
						.attr("title", "Includes Projections")
						.html("P")
				);
			}
			if (isDisplayable(report.has_analysis) && report.has_analysis == "Y") {
				reportTypeElement.append(
					$("<span></span>")
						.addClass("report-contents has-analysis")
						.attr("title", "Includes Analysis")
						.html("A")
				);
			}
			reportElement.append(reportTypeElement);
		}

		if (isDisplayable(report.alltags)) {
			var tagsElement = $("<p></p>")
				.addClass("tags")
				.append($("<em></em>").text("Tags: ")); var allTags_array = report.alltags.toString().split(",");
			var first = true; for (var oneTag = 0; oneTag < allTags_array.length; oneTag++) {

				if (allTags_array[oneTag] == 0) continue;
				if (!first) {
					tagsElement.append(", ");
				}
				tagsElement.append(formatTag(allTags_array[oneTag], report.id));
				first = false;
			}

			reportElement.append(tagsElement);
		}

		return reportElement;
	}

	function formatTag(tag, reportID) {
		var tagElement = $("<a></a>").attr("href", "#/T" + tag);
		var filterTagsList = hasher.getHash();
		var tagText = isDisplayable(allAvailableTags[tag]) ?
			allAvailableTags[tag] :
			isDisplayable(frequencyTags[tag]) ?
				frequencyTags[tag] :
				tag; tagElement
					.text(tagText)
					.toggleClass("selected", filterTagsList.search("T" + tag) > -1);
		return tagElement;
	}



	function showTagOptions(newSetting) {


		$.cookie("SHOWTAGOPTIONS", newSetting);
		if (get_window_width() > 599) {
			if (newSetting) {
				$("#more-options").stop().slideDown(500);
			} else {
				$("#more-options")
					.stop().slideUp(500);
				$(".g-filters-pointer").addClass("hide");
			}
		}
	}

	function dateTyped(eventObject) {
		if (eventObject.keyCode == 13) {
			dateChanged();
		}
	}

	function activateDatePickers() {

		$("input#start-date.datepicker").datepicker({
			dateFormat: "m/d/yy",
			defaultDate: '1/1/#DateFormat(Now(), "yyyy")#'
		}); $("input#end-date.datepicker").datepicker({
			dateFormat: "m/d/yy"
		});
	}


	function dateChanged() {
		filterByDates();
	}

	function formatDate(dateObject) {
		var months = [
			"January",
			"February",
			"March",
			"April",
			"May",
			"June",
			"July",
			"August",
			"September",
			"October",
			"November",
			"December"
		];
		return (
			months[dateObject.getMonth()] +
			" " +
			dateObject.getDate() +
			", " +
			dateObject.getFullYear()
		);
	}

	function filterChangeHandler(event) {
		console.log("button set")
		var input = $(event.target);
		if (input.is(":checked")) {
			filter = $(event.target).val();
			$("#tags-holder").attr("data-filter", filter);
			$.cookie("lastFilter", filter); movePointer();
			renderTags(filter);
			showTagOptions(true);
		} else {
			$.cookie("lastFilter", null);
		}
	}

	function showHideTagSelection(event) {
		var input = $("input#" + $(event.currentTarget).attr("for")); if (input.is(":checked")) {
			event.preventDefault();
			showTagOptions(false);
			input.prop("checked", false);
			$(input.parent()).buttonset("refresh");
			console.log("buttonset ++ refresh")
		} else {
			showTagOptions(true);
		}
	}

	function movePointer() {
		var selectedFilter = $('input[name="filter"]:checked');
		if (selectedFilter.length > 0) {
			var filter = selectedFilter.val();
			filter = filter.replace(" ", "");
			$(".g-filters-pointer").removeClass("hide"); if (filter != "all") {
				var selectedFilter = $(".g-filters-" + filter);
				var pointerPosition = selectedFilter.position(); var pointerPositionLeft =
					pointerPosition.left +
					$(".g-filters-" + filter).innerWidth() / 2 -
					50;
				var pointerPositionTop = pointerPosition.top;
			} else {
				var filterAll = $(".g-search-tags.g-filter-all");
				var pointerPosition = filterAll.position(); var pointerPositionLeft =
					pointerPosition.left +
					$(".g-search-tags.g-filter-all").innerWidth() / 2 -
					50;
				var pointerPositionTop = pointerPosition.top;
			}
			$(".g-filters-pointer").css({
				left: pointerPositionLeft,
				top: Math.round(pointerPositionTop) + 107
			});
		}
	}

	function renderFrequencyTags() {
		var frequencyMenu = $("#frequency-menu > ul");
		frequencyMenu.empty();
		for (var i = 0; i < frequencyTagCounts.length; i++) {
			frequencyMenu.append(createTagElement(frequencyTagCounts[i]));
		}
		setFrequencyButtonText();
	}

	function renderTags() {
		var filterInput = $("input[name=filter]:checked"); if (filterInput.length == 0) {
			setSelectedTags();
			return;
		}

		var filter = filterInput.val();
		$("#tags-holder").attr("data-filter", filter); $("#num-tags").removeClass();
		$("#num-tags").addClass(filter);
		$(".inner-tags-container").attr("data-filter", filter); switch (filter) {
			case "all":
				renderAllTags();
				break;
			case "source":
				renderHierarchicalTags("Source");
				break;
			case "report":
				renderHierarchicalTags("Report");
				break;
			case "geography":
				renderHierarchicalTags("Geography");
				break;

			case "topic":
				renderHierarchicalTags("Topic");
				break;
		}

		movePointer(); if (filter == "all") {
			$("#tags").removeClass("tag_category_tags");
			$("#tags").show();
			$("#tag_categories").hide();
			$(".top_input_box").show(); if (get_window_width() > 599) {
				$(".az-index").show();
				$(".az-container").show();
			}
			$("div.az-list > a.active").click();
		} else if (filter == "report") {
			$(".top_input_box").hide();
			$(".az-index").hide();
			$(".az-container").hide();
			$("#tags").removeClass("tag_category_tags");
			$("#tags").show();
			$("#tags-container #tags-holder #tags > ul li.hierarchical:eq(1)").hide();
			if (get_window_width() > 599) {
				$("#tag_categories").hide();
			} else if (get_window_width() <= 599) {
				$("#tag_categories").show();
			}
		} else {
			$(".top_input_box").hide();
			$(".az-index").hide();
			$(".az-container").hide();
			$("#tag_categories .bookshelftags > li > ul > li").remove();
			$("#tag_categories ul.bookshelftags > li > h4").remove(" related tags");
			$("#tag_categories").show();
			$("#tags ul.bookshelftags > li").hide();
			$("#tags").addClass("tag_category_tags");
			$("#tags").hide();
			setLastCatDspy(filter);
		}

		setSelectedTags();
	}

	function setSelectedTags() {



		var selectedTagsArray = getCleanHashArray(); var sltdTagName = "",
			i,
			j;
		$('#tags [name="tag-input"]').prop("checked", false); $(".selected_tags").empty(); for (var i = 0; i < selectedTagsArray.length; i++) {
			var isNotFrequency = !frequencyTags[selectedTagsArray[i].substr(1)];
			if (selectedTagsArray[i].length > 1 && isNotFrequency) {
				$('#tags [name="tag-input"]').filter("[value='" + selectedTagsArray[i] + "']").prop("checked", true);
				var cancelLink = $("<a href='javascript:void(0)' class='ico cancel' tabindex='-1' title='Remove'></a>");
				var tagItem = $("<div></div>").addClass("item").attr("data-value", selectedTagsArray[i]);
				if (selectedTagsArray[i].substr(0, 1) == "B") {
					tagItem.text("After " + selectedTagsArray[i].substr(1) + " ").append(cancelLink);
					$(".selected-tags-container .selected_tags").append(tagItem);
				} else if (selectedTagsArray[i].substr(0, 1) == "E") {
					tagItem.text("Before " + selectedTagsArray[i].substr(1) + " ").append(cancelLink);
					$(".selected-tags-container .selected_tags").append(tagItem);
				} else if (selectedTagsArray[i].substr(0, 1) !== "T") {
					tagItem.text(selectedTagsArray[i] + " ").append(cancelLink);
					$(".selected-tags-container .selected_tags").append(tagItem);
				} else {
					sltdTagName = "";
					for (var j = 0; j < tags.length; j++) {
						if (tags[j].identifier == selectedTagsArray[i]) {
							sltdTagName = tags[j].label;
							break;
						}
					}


					if (sltdTagName === "") {
						var tagIdNum = selectedTagsArray[i].substr(1);
						if (typeof allAvailableTags !== "undefined" && allAvailableTags[tagIdNum]) {
							sltdTagName = allAvailableTags[tagIdNum];
						}
					}
					if (sltdTagName !== "") {
						tagItem.text(sltdTagName + " ").append(cancelLink);
						$(".selected-tags-container .selected_tags").append(tagItem);
					}
				}
			}
		}
		checkSelectedTags();
	}
	function createTagElement(tag) {
		var li,
			input,
			label,
			tagItemContainer,
			a,
			tagSpan,
			span,
			selectedTags = getCleanHashArray(); li = $("<li></li>").addClass("tag-item");
		input = $("<input></input>")
			.addClass("checkbox-custom")
			.attr({
				name: "tag-input",
				value: tag.identifier,
				id: tag.identifier,
				type: "checkbox"
			})
			.prop({
				checked: selectedTags.indexOf(tag.identifier) > -1,
				disabled: tag.numreports === 0
			});
		label = $("<label>")
			.attr("for", tag.identifier)
			.addClass("checkbox-custom-label");
		tagItemContainer = $("<span></span>").addClass("tag-item-container");
		a = $("<a></a>")
			.data("identifier", tag.identifier)
			.text(tag.label);
		tagSpan = $('<a class="disabled"></a>')
			.data("identifier", tag.identifier)
			.text(tag.label);
		span = $("<span></span>")
			.addClass("instances")
			.text(tag.numreports !== null ? "(" + tag.numreports + ")" : ""); li.append(input).append(
				label.append(
					tagItemContainer.append(tag.numreports > 0 ? a : tagSpan).append(span)
				)
			); return li;
	}




	function renderAllTags() {
		var tag_container = $("#inner-tags-container .bookshelftags");
		$("#tags-container").toggleClass("loading", false);
		tag_container.empty(); for (var i = 0; i < tags.length; i++) {
			var tagId = tags[i].identifier.substr(1);
			if (allAvailableTags[tagId]) {
				tag_container.append(createTagElement(tags[i]));
			}
		}

		$("#num-tags").text("All tags");
	}

	function renderHierarchicalTags(filterType) {
		var tag_container = $("#tags-holder .bookshelftags");
		$("#tags-container").toggleClass("loading", false);
		tag_container.empty();
		var category_keyArray = Object.keys(trimmedTagCategories[filterType]).sort(
			function (a, b) {
				if (filterType == "Report") {
					return a < b ? 1 : a > b ? -1 : 0;
				} else {
					return a > b ? 1 : a < b ? -1 : 0;
				}
			}
		);
		var category,
			item,
			li,
			sub_ul,
			sub_keyArray,
			a_test,
			b_test,
			sub_item,
			sub_li,
			subsub_ul,
			subsub_keyArray,
			i,
			j,
			k,
			itemNumRpts;
		var totalTags = 0; for (k = 0; k < category_keyArray.length; k++) {
			category = category_keyArray[k];
			item = trimmedTagCategories[filterType][category];
			var categoryId = category.replace(/\ /g, "-");
			var newCategoryId = categoryId.replace(/\-\/\-/, "-");
			categoryId = newCategoryId.replace(/\-\+\-/, "-");
			newCategoryId = categoryId.replace(/\./g, "");
			categoryId = newCategoryId.replace(/-$/, ""); li = $("<li></li>")
				.addClass("tag-item hierarchical")
				.html(
					'<h4 data-category="' +
					categoryId.toLowerCase() +
					'">' +
					category +
					"</h4>"
				); sub_ul = $('<ul id="' + filterType + '"></ul>'); sub_keyArray = Object.keys(item).sort(function (a, b) {
					a_test =
						item[b].label !== undefined &&
						(item[a].label === undefined ||
							item[a].label.toLowerCase() > item[b].label.toLowerCase());
					b_test =
						item[a].label !== undefined &&
						(item[b].label === undefined ||
							item[a].label.toLowerCase() < item[b].label.toLowerCase());
					return a_test ? 1 : b_test ? -1 : 0;
				});
			for (i = 0; i < sub_keyArray.length; i++) {
				sub_item = item[sub_keyArray[i]];
				sub_li = $("<li></li>").addClass("tag-item related"); if (typeof sub_item.numreports !== "undefined") {

					sub_li = createTagElement(sub_item);
				} else {

					subsub_ul = $('<ul id="' + filterType + '"></ul>');
					subsub_keyArray = Object.keys(sub_item).sort(function (a, b) {
						a_test =
							sub_item[a].label.toLowerCase() > sub_item[b].label.toLowerCase();
						b_test =
							sub_item[a].label.toLowerCase() < sub_item[b].label.toLowerCase();
						return a_test ? 1 : b_test ? -1 : 0;
					});
					for (j = 0; j < subsub_keyArray.length; j++) {
						subsub_ul.append(createTagElement(sub_item[subsub_keyArray[j]]));
					}
					sub_li.html("<h4>" + sub_keyArray[i] + "</h4>").append(subsub_ul);
				}
				totalTags++;
				sub_ul.append(sub_li);
			}
			li.append(sub_ul);
			tag_container.append(li);
		}
		$("#num-tags").text(filterType);/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
		/* ***** ***** ***** mobile only breadcrumb  ***** ***** ***** */
		/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

		$(".g-filters-source").on('click', function () {
			if (get_window_width() <= 599) {
				sharedLabelClicked();
			}
		});
		$(".g-filters-report").on('click', function () {
			if (get_window_width() <= 599) {
				reportLabelClicked();
			}
		});
		$(".g-filters-geography").on('click', function () {
			if (get_window_width() <= 599) {
				sharedLabelClicked();
			}
		});
		$(".g-filters-topic").on('click', function () {
			if (get_window_width() <= 599) {
				sharedLabelClicked();
			}
		});
	}

	function populateTrimmedTagCategories() {
		var validTagIds = []; trimmedTagCategories = $.extend(true, {}, tagCategories); for (var i = 0; i < tags.length; i++) {
			validTagIds.push(parseInt(tags[i].identifier.substring(1)));
		}

		function trimObject(obj, level) {
			var indexOfTag;
			var deleteKey;
			for (var i in obj) {
				if (typeof obj[i] === "object") {
					deleteKey = trimObject(obj[i], level + 1);
					if (deleteKey && level > 0) {
						delete obj[i];
					}
				} else {
					indexOfTag = validTagIds.indexOf(parseInt(i));
					if (indexOfTag === -1) {
						delete obj[i];
					} else {
						obj[i] = tags[indexOfTag];
					}
				}
			}
			return Object.keys(obj).length === 0;
		}

		trimObject(trimmedTagCategories, 0);
	}

	function setRptPgRtn() {
		$.cookie(
			"lastTop",
			$(this)
				.parent()
				.position().top
		);
	}


	function adjIndexTags(event) {
		event.preventDefault();
		$("div.az-list .active").removeClass();
		var adjMax = $("#tags a").length;
		var adjAlpha = event.target.text.toLowerCase(); for (var k = 0; k < adjMax; k++) {
			var tagAlpha = $("#tags .tag-item-container a:eq(" + k + ")")
				.text()
				.toLowerCase()
				.substring(0, 1);
			var hideTag =
				adjAlpha !== tagAlpha ||
				(adjAlpha === "xyz" &&
					(tagAlpha === "x" || tagAlpha === "y" || tagAlpha === "z"));
			$("#tags .bookshelftags .tag-item:eq(" + k + ")").toggleClass(
				"hidden",
				hideTag
			);
		}

		$(this).addClass("active");
	}


	function setLastCatDspy(filter) {
		var lastState = "lastCatIdx_" + filter.toLowerCase();
		var curCatIdx =
			typeof $.cookie(lastState) == "string" ? $.cookie(lastState) : 0;
		var categoryId = $(
			"#tags ul.bookshelftags > li:eq(" + curCatIdx + ") h4"
		).attr("data-category");
		$("#tags").attr("data-category", categoryId);
		$("#tag_categories h4[data-category]").removeClass("active");
		$("#tag_categories h4[data-category=" + categoryId + "]").addClass(
			"active"
		);
		$("#tags ul.bookshelftags > li:eq(" + curCatIdx + ")").show();
		$("#tags").show();
	}

	function ctrlCategoryList() {
		var curCatIdx = $(this)
			.parent()
			.index();
		var curCTRL = $(this).css("transform");
		var lastState =
			"lastCatIdx_" +
			$(this)
				.next()
				.attr("id")
				.toLowerCase(); $.cookie(lastState, curCatIdx);
		$("#tags ul.bookshelftags > li").hide();
		$("#tag_categories h4[data-category]").removeClass("active"); if (curCTRL == "none") {
			$(this).addClass("active");
			$("#tags").attr("data-category", $(this).attr("data-category"));
			$("#tags ul.bookshelftags > li:eq(" + curCatIdx + ")").show();
		} else {
			$("#tags ul.bookshelftags > li:eq(" + curCatIdx + ")").hide();
		}

		/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
		/* ***** ***** ***** ***** mobile only ***** ***** ***** ***** */
		/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

		if (get_window_width() <= 599) {
			mobileOnly();
		}
	}

	function handleSearchInput() {
		var srchStr = $("#input-search")
			.val()
			.toLowerCase(); var filterTagsList = getCleanHashArray();
		var searchArray = tags;
		$("#tags_search .bookshelftags").empty(); for (var t = 0; t < searchArray.length; t++) {
			var initCap = searchArray[t].label.substring(0, 1);
			var remDsc = searchArray[t].label.substring(1, tags[t].label.length);
			var fullDsc = searchArray[t].label.toLowerCase();
			var srchTag = searchArray[t].identifier; if (fullDsc.search(srchStr) == 0 && filterTagsList.indexOf(srchTag) == -1) {
				$("#tags_search .bookshelftags").append('<div name="tag-input" value=' + tags[t].identifier + ' data-selectable class="option"><span class="highlight">' + initCap + "</span>" + remDsc + "</div>");
			}
		}
		$(".tags_search").show();
		checkSelectedTags()
	} function checkSelectedTags() {

		var selectedTags = document.querySelector('.selected_tags');
		if (get_window_width() < 600) {
			var overLaySelectedTags = document.querySelector('.overlay-selected-tags-container');
			console.log("< 600");
			if (overLaySelectedTags) {
				if (selectedTags && selectedTags.childElementCount === 0) {
					overLaySelectedTags.style.display = 'flex';
				} else {
					overLaySelectedTags.style.display = 'none';
				}
			}
		} else {
			console.log(">= 600");
			var container = document.querySelector('.selected-tags-container');
			if (container) {
				if (selectedTags && selectedTags.childElementCount > 0) {
					container.style.display = 'flex';
				} else {
					container.style.display = 'none';
				}
			}
		}
	}

	function resetFilter() {
		if (get_window_width() > 599) {
			$(".g-filters-source").show();
			$(".g-filters-report").show();
			$(".g-filters-geography").show();
			$(".g-filters-topic").show();
			$("#tags-container").css("display", "");
			$("#inner-tags-container").css("display", "");
			$("#tags").css("display", "");

			setSelectedTags();
		} else if (get_window_width() <= 599) {
			resetMobileOnly();
			checkSelectedTags();
		}
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *****    Reset Mobile-Only    ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function resetMobileOnly() {
		$(".overlay").removeClass("overlay-show");

	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *****   Back Button Clicked   ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function backButtonClicked() {
		$(".g-filters-back-button > div").css("display", "none");
		$(".g-search-tags").css("display", "block");
		$(".g-search-tags-container").css("display", "none");
		$(".g-panel").css("margin-left", "-599px");
		$(".g-a-z-label").css("display", "block");
		$(".az-index").hide();
		$(".az-container").hide();
		$(".g-breadcrumb-container").hide();
		$(".g-filter-by").css("display", "block");
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$("#tags-container").hide();
		$("#tag_categories .bookshelftags").css("display", "");
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** ***** Shared Filter-by Clicked **** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function sharedLabelClicked() {
		$(".node-one")
			.removeClass("g-breadcrumb-active")
			.addClass("g-breadcrumb");
		$(".node-two")
			.removeClass("g-breadcrumb")
			.addClass("g-breadcrumb-active")
			.show();
		$(".node-thr").text("");
		$(".g-filter-by").hide();
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$(".g-panel").animate({
			margin: "0"
		});
		$(".g-panel").css("width", get_window_width());
		$(".g-panel").css("height", scrollArea);
		$(".g-panel").css("overflow", "scroll");
		$(".g-panel").show();
		$("#tags-container").show();
		$("#tag_categories").show();
		$("#tag_categories .bookshelftags").css("display", "");
		$("#inner-tags-container").hide();
		$("#tags").hide();
		setTimeout(updateBreadcrumb, 500);
		console.log("shared Label Clicked")
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** ***** Shared Filter-by Clicked **** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function reportLabelClicked() {
		$(".node-one")
			.removeClass("g-breadcrumb-active")
			.addClass("g-breadcrumb");
		$(".node-two")
			.removeClass("g-breadcrumb")
			.addClass("g-breadcrumb-active")
			.show();
		$("#tag_categories").show();
		$("#tag_categories .bookshelftags").css("display", ""); checkSelectedTags();
		$(".node-thr").text("");
		$(".g-filter-by").hide();
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$(".g-panel").animate({
			margin: "0"
		});
		$(".g-panel").css("width", get_window_width());
		$(".g-panel").css("height", scrollArea);
		$(".g-panel").css("overflow", "scroll");
		$(".g-panel").show();
		$("#tags-container").show();
		$("#tag_categories").show();
		$("#tag_categories .bookshelftags").css("display", "");
		$("#inner-tags-container").hide();
		$("#tags").hide();
		setTimeout(updateBreadcrumb, 500);
		console.log("Report Label Clicked")
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** ***** ** update breadcrumb ** ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function updateBreadcrumb() {
		var sourceFilters = $("h4[data-category=all-sources]");
		var sourceFiltersVisible = $(sourceFilters).is(":visible"); var reportFilters = $("#tags-holder[data-filter=report]");
		var reportFiltersVisible = $(reportFilters).is(":visible"); var geographyFilters = $("h4[data-category=country-international]");
		var geographyFiltersVisible = $(geographyFilters).is(":visible"); var topicFilters = $("h4[data-category=capacity]");
		var topicFiltersVisible = $(topicFilters).is(":visible"); if (sourceFiltersVisible == true) {
			$(".node-two").text("Fuel source");
			$(".overlay-selected-tags-container").hide();
		} else if (reportFiltersVisible == true) {
			$(".node-two").text("Reports");
			$(".overlay-selected-tags-container").show();
		} else if (geographyFiltersVisible == true) {
			$(".node-two").text("Geography");
			$(".overlay-selected-tags-container").hide();
		} else if (topicFiltersVisible == true) {
			$(".node-two").text("Subject");
			$(".overlay-selected-tags-container").hide();
		}

		$("#tag_categories").show();
		$("#tag_categories .bookshelftags").css("display", "");
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *****    Filter by Clicked    ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function filterByLinkClicked() {
		$(".g-filters-back-button > div").css("display", "inline-block");
		$(".g-search-tags").hide();
		$(".g-search-tags-container").hide();
		$(".g-a-z-label").hide();
		$(".az-index").hide();
		$(".az-container").hide();
		$(".g-breadcrumb-container").css("display", "table");
		$(".node-one")
			.removeClass("g-breadcrumb")
			.addClass("g-breadcrumb-active");
		$(".node-two")
			.text("")
			.removeClass("g-breadcrumb", "g-breadcrumb-active")
			.hide();
		$(".node-thr").text("");
		$(".g-filter-by").hide();
		$(".g-filters-source").css("display", "block");
		$(".g-filters-report").css("display", "block");
		$(".g-filters-geography").css("display", "block");
		$(".g-filters-topic").css("display", "block");
		$(".g-panel").animate({
			margin: "0"
		});
		$(".g-panel").css("width", get_window_width());
		$(".g-panel").css("height", scrollArea);
		$(".g-panel").css("overflow", "scroll");
		$(".g-panel").show();
		$("#tags-container").hide();
		$("#inner-tags-container").hide();
		$("#tags").hide();
		$("#tag_categories").hide();
		console.log("Filter By Link Clicked")
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *****       A-Z Clicked       ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function aZButtonClicked() {
		$(".g-filters-back-button > div").css("display", "inline-block");
		$(".g-search-tags").hide();
		$(".g-search-tags-container").hide();
		$(".g-a-z-label").hide();
		$(".az-index").show();
		$(".az-container").show();
		$(".g-breadcrumb-container").hide();
		$(".g-filter-by").hide();
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$(".g-panel").animate({
			margin: "0"
		});
		$(".g-panel").css("width", get_window_width());
		$(".g-panel").css("height", scrollArea);
		$(".g-panel").css("overflow", "scroll");
		$(".g-panel").show();
		$("#tags-container").show();
		$("#tags-holder").show();
		$("#inner-tags-container").show();
		console.log("A-Z Clicked")
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *****      Search Clicked     ***** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function searchButtonClicked() {
		$(".g-filters-back-button > div").css("display", "inline-block");
		$(".g-search-tags").css("display", "none");
		$(".g-search-tags-container").css("display", "inline-block");
		$(".g-panel").animate({
			margin: "0"
		});
		$(".g-panel").css("width", get_window_width());
		$(".g-panel").show();
		$(".g-breadcrumb-container").hide();
		$(".g-filter-by").hide();
		$(".g-filters-source").hide();
		$(".g-filters-report").hide();
		$(".g-filters-geography").hide();
		$(".g-filters-topic").hide();
		$("#tags-container").show();
		$("#tags-holder").hide();
		if ($(".g-search-tags-container").css("display") == "inline-block") {
			$(".g-a-z-label").hide();
			$(".az-index").hide();
			$(".az-container").hide();
		}
		console.log("Search Button Clicked")
	}

	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */
	/* ***** ***** *** Check Selected Tags Onload **** ***** ***** */
	/* ***** ***** ***** ***** ***** ***** ***** ***** ***** ***** */

	function mobileOnly() {
		var breadcrumbNodeTwo = $(".node-two");
		var breadcrumbNodeThree = $(".node-thr");
		$(".g-filter-sub-category").css("visibility", "visible");
		$(".g-filter-sub-category").css("border", "5px solid green");
		$("#tag_categories").hide();
		$("#tag_categories .bookshelftags").hide();
		$("#inner-tags-container").show();
		$("#tags").show(); checkSelectedTags();
		breadcrumbNodeThree.text(
			$('li[style*="list-item"] h4[data-category]').text()
		);
		breadcrumbNodeTwo
			.removeClass("g-breadcrumb-active")
			.addClass("g-breadcrumb");
	}
})();
function formatReportID(report) {
	return "";
}