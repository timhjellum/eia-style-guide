import getWindowWidth from '../get-window-width';

// ─── State ───────────────────────────────────────────────────────────────────
let ignoreHashChange = false;
let ignoreTagAdd = false;
let interceptCreateTag = false;
let customTagAdded = false;
let cannedReports;
let tags = [];
let frequencyTagCounts = [];
let filter = "all";
let trimmedTagCategories;
let frequencyMenuEl, frequencyButtonEl;
let datePickersActivated = false;

const scrollArea = window.innerHeight - 100;

// ─── localStorage (replaces $.cookie) ────────────────────────────────────────
const store = {
	get: key => localStorage.getItem(key),
	set: (key, value) => value == null
		? localStorage.removeItem(key)
		: localStorage.setItem(key, String(value))
};

// ─── DOM helpers ─────────────────────────────────────────────────────────────
const qs  = (sel, ctx = document) => ctx.querySelector(sel);
const qsa = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

// ─── Init ─────────────────────────────────────────────────────────────────────
checkSelectedTags();
qs('.report-count').classList.add('load');

// ─── Event bindings ───────────────────────────────────────────────────────────

qs('.overlay-button').addEventListener('click', () => {
	qs('.overlay').classList.add('overlay-show');
	qs('.g-filters-back-button').style.display = '';
	qs('.g-filters-back-button > div').style.display = 'none';
	qs('.g-search-tags').style.display = '';
	qs('.g-search-tags-container').style.display = 'none';
	qs('.g-a-z-label .ui-button-text').textContent = 'A-Z';
	qs('.g-a-z-label').style.display = '';
	qs('.az-index').style.display = 'none';
	qs('.az-container').style.display = 'none';
	qs('.g-breadcrumb-container').style.display = 'none';
	qs('.g-filter-by').style.display = 'block';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	Object.assign(qs('.g-panel').style, { marginLeft: '-599px', display: 'block' });
	qs('.g-search-tags-container').style.display = 'none';
});

qs('.close-overlay').addEventListener('click', () => resetMobileOnly());

qs('button#resetOne').addEventListener('click', e => {
	e.preventDefault();
	clearAllTags();
});

qs('button#resetTwo').addEventListener('click', e => {
	e.preventDefault();
	clearAllTags();
	checkSelectedTags();
});

qs('.g-filters-back-button > div').addEventListener('click', () => backButtonClicked());

qs('.node-two').addEventListener('click', () => {
	qs('.node-thr').textContent = '';
	qs('.node-two').classList.remove('g-breadcrumb');
	qs('.node-two').classList.add('g-breadcrumb-active');
	qs('#tags-container').style.display = '';
	qs('#tag_categories').style.display = '';
	qs('#tag_categories .bookshelftags').style.display = '';
	qs('#inner-tags-container').style.display = 'none';
	qs('#tags').style.display = 'none';
});

qs('.node-one').addEventListener('click', () => filterByLinkClicked());
qs('.g-filter-by').addEventListener('click', () => filterByLinkClicked());

qs('.g-search-tags').addEventListener('click', () => {
	if (getWindowWidth() <= 599) searchButtonClicked();
});

qs('.g-a-z-label').addEventListener('click', () => {
	if (getWindowWidth() <= 599) aZButtonClicked();
});

window.addEventListener('resize', resetFilter);
window.addEventListener('load', resetFilter);

frequencyMenuEl   = qs('#frequency-menu');
frequencyButtonEl = qs('#frequency-button');

// jQuery UI buttonset — requires jQuery UI on page
qs('.g-filters-container #filter-radio').addEventListener('change', filterChangeHandler);
$(qs('.g-filters-container #filter-radio')).buttonset();

qsa('#filter-radio label').forEach(lbl => lbl.addEventListener('click', showHideTagSelection));

// Delegated: #tag_categories h5/h4
qs('#tag_categories').addEventListener('click', e => {
	const header = e.target.closest('h5, h4');
	if (header) ctrlCategoryList.call(header, e);
});

// Delegated: selected tags remove
qs('div.selected-tags-container .selected_tags').addEventListener('click', e => {
	const div = e.target.closest('div');
	if (div) {
		removeTag(div.dataset.value);
		checkSelectedTags();
	}
});

qsa("a[id^='tbd']").forEach(a => a.addEventListener('click', e => e.preventDefault()));

// Delegated: az-list
qs('div.az-list').addEventListener('click', e => {
	const a = e.target.closest('a');
	if (a) adjIndexTags.call(a, e);
});

qs('#input-search').addEventListener('keyup', handleSearchInput);

// Delegated: tag checkbox change
qs('#tags-holder').addEventListener('change', e => {
	if (e.target.matches('input[name="tag-input"]')) tagChangeHandler(e);
});

// Delegated: search tag selection
qs('#tags_search .bookshelftags').addEventListener('click', e => {
	const div = e.target.closest('div');
	if (div) searchElementSelectedHandler.call(div, e);
});

qs('.top_input_box .tags_search').style.display = 'none';
qs('.top_input_box #input-search').value = '';
qs('.top_input_box').addEventListener('mouseleave', () => {
	qs('.top_input_box .tags_search').style.display = 'none';
	qs('div.top_input_box #input-search').value = '';
});

// Delegated: more-options close button
qs('#more-options').addEventListener('click', e => {
	if (e.target.closest('#close')) {
		const input = qs('input[name="filter"]:checked');
		if (input) {
			input.checked = false;
			$(input.parentElement).buttonset('refresh'); // jQuery UI
		}
		showTagOptions(false);
		checkSelectedTags();
	}
});

qs('button#reset').addEventListener('click', e => {
	e.preventDefault();
	clearAllTags();
});

// Delegated: report link click
qs('div.reports-container').addEventListener('click', e => {
	const link = e.target.closest('div.b_content > h3 > a');
	if (link) setRptPgRtn.call(link, e);
});

window.addEventListener('resize', movePointer);

ignoreHashChange = false;
ignoreTagAdd     = false;
interceptCreateTag = false;
customTagAdded   = false;

cannedReports = qs('#reports-holder').innerHTML;

activateDatePickers();

qs('#timeSeriesFormContainer').addEventListener('change', e => {
	if (e.target.matches('input#start-date, input#end-date')) dateChanged();
});

// ─── Hasher init ──────────────────────────────────────────────────────────────
hasher.separator = ',';
hasher.initialized.add(hasherInit);
hasher.changed.add(hasherChanged);
hasher.init();

// ─── Frequency menu ───────────────────────────────────────────────────────────
function positionFrequencyMenu() {
	const left = frequencyButtonEl.offsetLeft - frequencyMenuEl.offsetWidth + frequencyButtonEl.offsetWidth;
	frequencyMenuEl.style.left = `${left}px`;
}

frequencyButtonEl.addEventListener('click', () => {
	frequencyButtonEl.classList.toggle('open', true);
	if (frequencyMenuEl.style.display === 'none' || !frequencyMenuEl.style.display) {
		frequencyMenuEl.style.display = '';
		positionFrequencyMenu();
		window.addEventListener('resize', positionFrequencyMenu);
		setTimeout(() => {
			window.addEventListener('click', () => {
				frequencyButtonEl.classList.toggle('open', false);
				frequencyMenuEl.style.display = 'none';
				window.removeEventListener('resize', positionFrequencyMenu);
			}, { once: true });
		}, 0);
	}
});

frequencyMenuEl.addEventListener('change', () => {
	setFrequencyButtonText();
	frequencyButtonEl.classList.toggle('open', false);
	frequencyMenuEl.style.display = 'none';
	window.removeEventListener('resize', positionFrequencyMenu);
});
frequencyMenuEl.addEventListener('change', tagChangeHandler);

// ─── Initial filter state ─────────────────────────────────────────────────────
const showTagOptionsCookieValue = store.get('SHOWTAGOPTIONS');

if (showTagOptionsCookieValue === null || showTagOptionsCookieValue !== 'false') {
	const selectedFilter = store.get('lastFilter') ?? 'all';
	const input = qs(`input[name="filter"][value="${selectedFilter}"]`);
	if (input) {
		input.checked = true;
		$(input.parentElement).buttonset('refresh'); // jQuery UI
	}
	showTagOptions(false);
} else {
	showTagOptions(false);
}

qs('div.dat_block')?.closest('*')
	&& qsa('div.dat_block a').forEach(a => {
		a.addEventListener('click', () => {
			qs('li.dropdown.active.on')?.classList.remove('on');
			qs('div.dat_block').style.display = 'none';
		});
	});

qs('form#date-form').addEventListener('submit', e => e.preventDefault());

qsa('input#start-date, input#end-date').forEach(inp =>
	inp.addEventListener('keyup', eventObject => dateTyped(eventObject))
);

// Mobile filter label handlers — set once at top level
qs('.g-filters-source')?.addEventListener('click', () => {
	if (getWindowWidth() <= 599) sharedLabelClicked();
});
qs('.g-filters-report')?.addEventListener('click', () => {
	if (getWindowWidth() <= 599) reportLabelClicked();
});
qs('.g-filters-geography')?.addEventListener('click', () => {
	if (getWindowWidth() <= 599) sharedLabelClicked();
});
qs('.g-filters-topic')?.addEventListener('click', () => {
	if (getWindowWidth() <= 599) sharedLabelClicked();
});

// ─── Hasher functions ─────────────────────────────────────────────────────────
function hasherInit(newHash) {
	const hash_array = getCleanHashArray();
	if (L2tagId.length !== 0 && hash_array.length === 0 && hash_array.indexOf(L2tagId) === -1) {
		hash_array.push(L2tagId);
		hasher.setHash(hash_array.join(','));
	} else {
		ajaxCall();
	}
}

function hasherChanged(newHash, oldHash) {
	checkSelectedTags();
	if (!ignoreHashChange) {
		setSelectedTags();
		ajaxCall();
	}
}

function getCleanHashArray() {
	const hashArray = hasher.getHashAsArray();
	for (let i = hashArray.length - 1; i >= 0; i--) {
		if (hashArray[i] === '') hashArray.splice(i, 1);
	}
	return hashArray;
}

function clearAllTags() {
	qs('input#start-date').value = '';
	qs('input#end-date').value = '';
	qs('#input-tags').value = '';
	hasher.setHash('/');
}

// ─── Tag management ───────────────────────────────────────────────────────────
function createTag(newTag, newID) {
	interceptCreateTag = false;
	if (typeof newTag !== 'undefined') addOption(newTag, newID);
	interceptCreateTag = true;
}

function addOption(value, data) {
	if (interceptCreateTag) customTagAdded = true;
}

function addTag(newID) {
	const tagSelected = hasher.getHash().split(',').indexOf(newID);
	if (tagSelected === -1) addItem(newID);
}

function addItem(value) {
	if (!ignoreTagAdd) {
		if (typeof _gaq !== 'undefined' && typeof _gaq.push === 'function') {
			_gaq.push(['_trackEvent', 'Bookshelf report tagging', 'Tag added']);
		}

		let hash_array = !hasher.getHash().length ? [] : getCleanHashArray();

		if (customTagAdded) {
			const newText  = `Keyword: ${this.options[value].text}`;
			const newValue = `K${this.options[value].value}`;
			const data     = Object.assign({}, this.options[value], { text: newText, value: newValue });
			this.updateOption(value, data);
			value = newValue;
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

function removeItem(value) {
	if (typeof _gaq !== 'undefined' && typeof _gaq.push === 'function') {
		_gaq.push(['_trackEvent', 'Bookshelf report tagging', 'Tag removed']);
	}
	const hash_array = getCleanHashArray();
	if (hash_array.length === 1) {
		clearAllTags();
	} else {
		hash_array.splice(hash_array.indexOf(value), 1);
		hasher.setHash(hash_array.toString());
	}
}

function defaultTagRemoved() {
	const hash_array = getCleanHashArray();
	hash_array.splice(hash_array.indexOf(L2tagId), 1);
	window.location.href = `/reports/#${hash_array.join(',')}`;
}

// ─── Event handlers ───────────────────────────────────────────────────────────
function searchElementSelectedHandler(event) {
	const tagId = this.getAttribute('value');
	qs('.top_input_box .tags_search').style.display = 'none';
	qs('.top_input_box #input-search').value = '';
	addTag(tagId);
}

function tagChangeHandler(event) {
	const tagId  = event.target.value;
	const checked = event.target.checked;
	if (checked) addTag(tagId); else removeTag(tagId);
}

// ─── Date filtering ───────────────────────────────────────────────────────────
function dateTyped(eventObject) {
	if (eventObject.keyCode === 13) dateChanged();
}

function dateChanged() {
	filterByDates();
}

function filterByDates() {
	const startDate = qs('input#start-date').value;
	const endDate   = qs('input#end-date').value;

	if (startDate && !/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(startDate)) {
		alert('Please enter or select a valid start date (M/D/YYYY)');
		setTimeout(() => qs('input#start-date').focus(), 1);
		return false;
	}
	if (endDate && !/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(endDate)) {
		alert('Please enter or select a valid end date (M/D/YYYY)');
		setTimeout(() => qs('input#end-date').focus(), 1);
		return false;
	}

	const hash_array      = getCleanHashArray();
	const hash_array_temp = [];

	for (const hash of hash_array) {
		const hashType = hash.substring(0, 1);
		if (hashType !== 'B' && hashType !== 'E') hash_array_temp.push(hash);
	}

	if (startDate) hash_array_temp.push(`B${startDate}`);
	if (endDate)   hash_array_temp.push(`E${endDate}`);
	hasher.setHash(hash_array_temp.toString());
}

function activateDatePickers() {
	// jQuery UI datepicker — requires jQuery UI on page
	$(qs('input#start-date.datepicker')).datepicker({
		dateFormat: 'm/d/yy',
		defaultDate: '1/1/#DateFormat(Now(), "yyyy")#'
	});
	$(qs('input#end-date.datepicker')).datepicker({
		dateFormat: 'm/d/yy'
	});
}

function formatDate(dateObject) {
	const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
	return `${months[dateObject.getMonth()]} ${dateObject.getDate()}, ${dateObject.getFullYear()}`;
}

// ─── AJAX ─────────────────────────────────────────────────────────────────────
function ajaxCall() {
	setUIActive(false);

	qs('#tags-container').className = '';
	qs('#tags-container').classList.toggle('loading', true);
	qs('.report-count').innerHTML = '';
	qs('#reports-holder').innerHTML = '<br><em>Loading reports ...</em><br><br>';
	qs('.reports-container').classList.toggle('show-side', true);
	qs('#input-search').innerHTML = '';

	ignoreTagAdd = true;

	const hash_array = getCleanHashArray();
	let realTags = '', useKeywords = '', useStartDate, useEndDate;

	qs('input#start-date').value = '';
	qs('input#end-date').value   = '';

	for (const hash of hash_array) {
		const hashType  = hash.substring(0, 1);
		const hashValue = hash.substring(1);

		switch (hashType) {
			case 'T':
				if (allAvailableTags[hashValue] !== undefined) {
					createTag(allAvailableTags[hashValue], `T${hashValue}`);
					addTag(hash);
					realTags += `${realTags.length > 0 ? ',' : ''}${hashValue}`;
				} else if (frequencyTags[hashValue] !== undefined) {
					realTags += `${realTags.length > 0 ? ',' : ''}${hashValue}`;
				}
				break;
			case 'B':
				useStartDate = hashValue;
				createTag(`Start date: ${hashValue}`, `B${hashValue}`);
				addTag(hash);
				qs('input#start-date').value = hashValue;
				break;
			case 'E':
				useEndDate = hashValue;
				createTag(`End date: ${hashValue}`, `E${hashValue}`);
				addTag(hash);
				qs('input#end-date').value = hashValue;
				break;
		}
	}

	ignoreTagAdd = false;

	const useData = {};
	if (realTags.length > 1)          useData.tags      = realTags;
	if (useKeywords.length)            useData.keywords  = useKeywords;
	if (typeof useStartDate !== 'undefined') useData.startdate = useStartDate;
	if (typeof useEndDate   !== 'undefined') useData.enddate   = useEndDate;

	const params = new URLSearchParams(useData);

	fetch(`/global/includes/bookshelf/index.php?${params}`)
		.then(async r => {
			if (!r.ok) {
				const text = await r.text();
				throw { statusText: r.statusText, responseText: text };
			}
			return r.json();
		})
		.then(data => {
			tags              = data.tags;
			frequencyTagCounts = data.frequencyTags;

			populateTrimmedTagCategories();

			if (!tags.length) {
				qs('#tags-container').className = '';
				qs('#tags-container').classList.toggle('no_tags', true);
			} else {
				for (const tag of tags) {
					createTag(`${tag.label} (${tag.numreports})`, tag.identifier);
				}
				renderTags();
			}

			renderFrequencyTags();

			if (typeof data.reports === 'undefined') {
				qs('#reports-title h2').style.display = 'none';
				qs('#reports-heading').classList.add('hidden');
				qs('#reports-holder').innerHTML = cannedReports;
				qs('.reports-container').classList.toggle('show-side', false);
				qs('.no-results').style.display = '';
			} else {
				const reportsJSON = filterReportsByFrequency(data.reports);
				qs('#reports-title h2').style.display = '';
				qs('#reports-heading').classList.remove('hidden');
				qs('#timeSeriesFormContainer').classList.remove('hidden');
				qs('#reports-holder').innerHTML = '';

				if (!reportsJSON.length) {
					qs('#reports-holder').insertAdjacentHTML('beforeend', '<br><em>No reports to display</em><br><br>');
				} else {
					reportsJSON.sort((a, b) => {
						const b_rd = Date.parse(b.release_date);
						const a_rd = Date.parse(a.release_date);
						if (b_rd === a_rd) return 0;
						return b_rd < a_rd ? -1 : 1;
					});
					for (const report of reportsJSON) {
						qs('#reports-holder').appendChild(formatReport(report));
					}
				}

				qs('.report-count').textContent = `Results (${reportsJSON.length})`;

				qsa('.arc').forEach(arc => {
					arc.addEventListener('click', function () {
						const parent = this.parentElement;
						let sibling = parent.nextElementSibling;
						while (sibling && !sibling.classList.contains('grey_side')) {
							sibling = sibling.nextElementSibling;
						}
						if (sibling) {
							sibling.style.display = sibling.style.display === 'none' ? '' : 'none';
						}
					});
				});
			}

			setUIActive(true);
		})
		.catch(err => {
			console.log(`error, statusText= ${err.statusText}`);
			qs('#tags-holder').innerHTML =
				`<em>There was an error:</em><br><span style="color:#f00"><strong>${err.statusText}</strong></span><br><span style="color:#f00"><strong>${err.responseText}</strong></span>`;
			qs('#reports-holder').innerHTML = '';
		});
}

// ─── UI state ─────────────────────────────────────────────────────────────────
function setUIActive(toggle) {
	if (toggle) {
		qs('#cover-everything')?.remove();
	} else {
		const cover = document.createElement('div');
		cover.id = 'cover-everything';
		Object.assign(cover.style, {
			position: 'fixed', top: '0', left: '0', height: '100%', width: '100%',
			margin: '0', padding: '0', background: '#000000', opacity: '.15',
			filter: 'alpha(opacity=15)', zIndex: '101'
		});
		document.body.appendChild(cover);
	}
}

function isDisplayable(theVar) {
	return typeof theVar !== 'undefined' && theVar !== null && theVar.length > 0;
}

// ─── Frequency tags ───────────────────────────────────────────────────────────
function filterReportsByFrequency(reports) {
	const selectedFrequencies = [];
	const hash_array = getCleanHashArray();

	Object.entries(frequencyTags).forEach(([key]) => {
		if (hash_array.indexOf(`T${key}`) !== -1) selectedFrequencies.push(key);
	});

	if (selectedFrequencies.length === 0) return reports;

	function shouldShow(report) {
		let show = false;
		const reportTags = report.alltags.toString().split(',');
		for (const freq of selectedFrequencies) {
			if (freq === '-1') {
				show = true;
				Object.entries(frequencyTags).forEach(([key]) => {
					if (reportTags.indexOf(key) !== -1) { show = false; return false; }
				});
			} else if (reportTags.indexOf(freq) > -1) {
				show = true;
				break;
			}
		}
		return show;
	}

	return reports.filter(r => shouldShow(r));
}

function setFrequencyButtonText() {
	const selectedInputs = qsa('input:checked', frequencyMenuEl);
	const allInputs      = qsa('input', frequencyMenuEl);
	let text = 'All available';
	if (selectedInputs.length === allInputs.length || selectedInputs.length === 0) {
		text = 'All available';
	} else if (selectedInputs.length > 1) {
		text = 'Multiple';
	} else {
		text = selectedInputs[0].value;
		text = frequencyTags[text.substr(1)];
		text = text.substr(0, 1).toUpperCase() + text.substr(1);
	}
	qs('.text', frequencyButtonEl).textContent = text;
}

// ─── Filter/render ────────────────────────────────────────────────────────────
function filterChangeHandler(event) {
	const input = event.target;
	if (input.checked) {
		filter = input.value;
		qs('#tags-holder').dataset.filter = filter;
		store.set('lastFilter', filter);
		movePointer();
		renderTags(filter);
		showTagOptions(true);
	} else {
		store.set('lastFilter', null);
	}
}

function showHideTagSelection(event) {
	const input = document.getElementById(event.currentTarget.getAttribute('for'));
	if (input.checked) {
		event.preventDefault();
		showTagOptions(false);
		input.checked = false;
		$(input.parentElement).buttonset('refresh'); // jQuery UI
	} else {
		showTagOptions(true);
	}
}

function showTagOptions(newSetting) {
	console.log(newSetting);
	store.set('SHOWTAGOPTIONS', newSetting);
	if (getWindowWidth() > 599) {
		const moreOptions = qs('#more-options');
		if (newSetting) {
			moreOptions.style.display = 'block';
		} else {
			moreOptions.style.display = 'none';
			qs('.g-filters-pointer').classList.add('hide');
		}
	}
}

function movePointer() {
	const selectedFilter = qs('input[name="filter"]:checked');
	if (!selectedFilter) return;

	const filterVal = selectedFilter.value.replace(' ', '');
	qs('.g-filters-pointer').classList.remove('hide');

	let pointerPositionLeft, pointerPositionTop;

	if (filterVal !== 'all') {
		const selectedEl  = qs(`.g-filters-${filterVal}`);
		const rect        = selectedEl.getBoundingClientRect();
		const parentRect  = selectedEl.offsetParent.getBoundingClientRect();
		pointerPositionLeft = (rect.left - parentRect.left) + selectedEl.clientWidth / 2 - 50;
		pointerPositionTop  = rect.top - parentRect.top;
	} else {
		const filterAll  = qs('.g-search-tags.g-filter-all');
		const rect       = filterAll.getBoundingClientRect();
		const parentRect = filterAll.offsetParent.getBoundingClientRect();
		pointerPositionLeft = (rect.left - parentRect.left) + filterAll.clientWidth / 2 - 50;
		pointerPositionTop  = rect.top - parentRect.top;
	}

	Object.assign(qs('.g-filters-pointer').style, {
		left: `${pointerPositionLeft}px`,
		top:  `${Math.round(pointerPositionTop) + 107}px`
	});
}

function renderFrequencyTags() {
	const list = qs('#frequency-menu > ul');
	list.innerHTML = '';
	for (const tag of frequencyTagCounts) {
		list.appendChild(createTagElement(tag));
	}
	setFrequencyButtonText();
}

function renderTags() {
	const filterInput = qs('input[name=filter]:checked');
	if (!filterInput) return;

	const filterVal = filterInput.value;
	qs('#tags-holder').dataset.filter = filterVal;
	qs('#num-tags').className = '';
	qs('#num-tags').classList.add(filterVal);
	qs('.inner-tags-container').dataset.filter = filterVal;

	switch (filterVal) {
		case 'all':       renderAllTags(); break;
		case 'source':    renderHierarchicalTags('Source'); break;
		case 'report':    renderHierarchicalTags('Report'); break;
		case 'geography': renderHierarchicalTags('Geography'); break;
		case 'topic':     renderHierarchicalTags('Topic'); break;
	}

	movePointer();

	if (filterVal === 'all') {
		qs('#tags').classList.remove('tag_category_tags');
		qs('#tags').style.display = '';
		qs('#tag_categories').style.display = 'none';
		qs('.top_input_box').style.display = '';
		if (getWindowWidth() > 599) {
			qs('.az-index').style.display = '';
			qs('.az-container').style.display = '';
		}
		qs('div.az-list > a.active')?.click();
	} else if (filterVal === 'report') {
		qs('.top_input_box').style.display = 'none';
		qs('.az-index').style.display = 'none';
		qs('.az-container').style.display = 'none';
		qs('#tags').classList.remove('tag_category_tags');
		qs('#tags').style.display = '';
		const secondHier = qs('#tags-container #tags-holder #tags > ul li.hierarchical:nth-child(2)');
		if (secondHier) secondHier.style.display = 'none';
		if (getWindowWidth() > 599) {
			qs('#tag_categories').style.display = 'none';
		} else {
			qs('#tag_categories').style.display = '';
		}
	} else {
		qs('.top_input_box').style.display = 'none';
		qs('.az-index').style.display = 'none';
		qs('.az-container').style.display = 'none';
		qsa('#tag_categories .bookshelftags > li > ul > li').forEach(el => el.remove());
		qsa('#tag_categories ul.bookshelftags > li > h4').forEach(el => el.remove());
		qs('#tag_categories').style.display = '';
		qsa('#tags ul.bookshelftags > li').forEach(el => el.style.display = 'none');
		qs('#tags').classList.add('tag_category_tags');
		qs('#tags').style.display = 'none';
		setLastCatDspy(filterVal);
	}

	setSelectedTags();
}

function setSelectedTags() {
	const filterTagsList   = hasher.getHash();
	const selectedTagsArray = filterTagsList.split(',');

	qsa('#tags [name="tag-input"]').forEach(inp => inp.checked = false);
	qsa('.selected_tags').forEach(c => c.innerHTML = '');

	for (const tag of selectedTagsArray) {
		const isNotFrequency = !frequencyTags[tag.substr(1)];
		if (tag.length > 1 && isNotFrequency) {
			qsa('#tags [name="tag-input"]')
				.filter(inp => inp.value === tag)
				.forEach(inp => inp.checked = true);

			const prefix = tag.substr(0, 1);
			const val    = tag.substr(1);
			let html = '';

			if (prefix === 'B') {
				html = `<div data-value="${tag}" class="item">After ${val}&nbsp;<a href="javascript:void(0)" class="ico cancel" tabindex="-1" title="Remove"></a></div>`;
			} else if (prefix === 'E') {
				html = `<div data-value="${tag}" class="item">Before ${val}&nbsp;<a href="javascript:void(0)" class="ico cancel" tabindex="-1" title="Remove"></a></div>`;
			} else if (prefix !== 'T') {
				html = `<div data-value="${tag}" class="item">${tag}&nbsp;<a href="javascript:void(0)" class="ico cancel" tabindex="-1" title="Remove"></a></div>`;
			} else {
				const found = tags.find(t => t.identifier === tag);
				if (found) {
					html = `<div data-value="${tag}" class="item">${found.label}&nbsp;<a href="javascript:void(0)" class="ico cancel" tabindex="-1" title="Remove"></a></div>`;
				}
			}

			if (html) {
				qsa('.selected-tags-container .selected_tags').forEach(c => {
					c.insertAdjacentHTML('beforeend', html);
				});
			}
		}
	}
}

// ─── DOM builders ─────────────────────────────────────────────────────────────
function createTagElement(tag) {
	const selectedTags = getCleanHashArray();

	const li = document.createElement('li');
	li.className = 'tag-item';

	const input = document.createElement('input');
	input.className = 'checkbox-custom';
	Object.assign(input, { name: 'tag-input', value: tag.identifier, id: tag.identifier, type: 'checkbox' });
	input.checked  = selectedTags.indexOf(tag.identifier) > -1;
	input.disabled = tag.numreports === 0;

	const label = document.createElement('label');
	label.setAttribute('for', tag.identifier);
	label.className = 'checkbox-custom-label';

	const tagItemContainer = document.createElement('span');
	tagItemContainer.className = 'tag-item-container';

	const link = document.createElement('a');
	if (tag.numreports === 0) link.className = 'disabled';
	link.dataset.identifier = tag.identifier;
	link.textContent = tag.label;

	const span = document.createElement('span');
	span.className = 'instances';
	span.textContent = tag.numreports !== null ? `(${tag.numreports})` : '';

	tagItemContainer.appendChild(link);
	tagItemContainer.appendChild(span);
	label.appendChild(tagItemContainer);
	li.appendChild(input);
	li.appendChild(label);

	return li;
}

function formatReport(report) {
	const div = document.createElement('div');
	div.className = 'b_content';

	const h3 = document.createElement('h3');
	if (isDisplayable(report.link_html)) {
		const a = document.createElement('a');
		a.href = report.link_html;
		a.textContent = report.title;
		h3.appendChild(a);
	} else {
		h3.textContent = report.title;
	}
	if (isDisplayable(report.report_number)) {
		const em = document.createElement('em');
		em.textContent = `(${report.report_number})`;
		h3.appendChild(em);
	}
	h3.appendChild(formatReportID(report));
	div.appendChild(h3);

	if (isDisplayable(report.release_date)) {
		const dateObject = new Date(report.release_date);
		if (dateObject.getFullYear() <= 2027) {
			const h4 = document.createElement('h4');
			h4.className = 'dat bookshelf';
			h4.textContent = formatDate(dateObject);
			div.appendChild(h4);
		}
	}

	if (isDisplayable(report.summary_descript)) {
		const p = document.createElement('p');
		p.className = 'desc';
		p.textContent = report.summary_descript;
		div.appendChild(p);
	}

	if (isDisplayable(report.link_html) || isDisplayable(report.link_pdf)) {
		const p = document.createElement('p');
		p.className = 'report_format';
		const em = document.createElement('em');
		em.textContent = 'Available formats: ';
		p.appendChild(em);
		if (isDisplayable(report.link_html)) {
			const a = document.createElement('a');
			a.className = 'ico html';
			a.href = report.link_html;
			a.innerHTML = '<span>HTML</span>';
			p.appendChild(a);
			if (isDisplayable(report.link_pdf)) p.insertAdjacentHTML('beforeend', '&nbsp;&nbsp;|&nbsp;&nbsp;');
		}
		if (isDisplayable(report.link_pdf)) {
			const a = document.createElement('a');
			a.className = 'ico pdf';
			a.href = report.link_pdf;
			a.innerHTML = '<span>PDF</span>';
			p.appendChild(a);
		}
		div.appendChild(p);
	}

	if (
		(isDisplayable(report.has_data)     && report.has_data     === 'Y') ||
		(isDisplayable(report.has_forecast) && report.has_forecast === 'Y') ||
		(isDisplayable(report.has_analysis) && report.has_analysis === 'Y')
	) {
		const p = document.createElement('p');
		p.className = 'report_type';
		const em = document.createElement('em');
		em.textContent = 'Report type: ';
		p.appendChild(em);
		if (isDisplayable(report.has_data)     && report.has_data     === 'Y') p.appendChild(makeReportBadge('has-data', 'Includes Data', 'D'));
		if (isDisplayable(report.has_forecast) && report.has_forecast === 'Y') p.appendChild(makeReportBadge('has-projections', 'Includes Projections', 'P'));
		if (isDisplayable(report.has_analysis) && report.has_analysis === 'Y') p.appendChild(makeReportBadge('has-analysis', 'Includes Analysis', 'A'));
		div.appendChild(p);
	}

	if (isDisplayable(report.alltags)) {
		const p = document.createElement('p');
		p.className = 'tags';
		const em = document.createElement('em');
		em.textContent = 'Tags: ';
		p.appendChild(em);
		const allTags_array = report.alltags.toString().split(',');
		let first = true;
		for (const tagId of allTags_array) {
			if (tagId == 0) continue;
			if (!first) p.insertAdjacentText('beforeend', ', ');
			p.appendChild(formatTag(tagId, report.id));
			first = false;
		}
		div.appendChild(p);
	}

	return div;
}

function makeReportBadge(cls, title, text) {
	const span = document.createElement('span');
	span.className = `report-contents ${cls}`;
	span.title = title;
	span.textContent = text;
	return span;
}

function formatTag(tag, reportID) {
	const a = document.createElement('a');
	a.href = `#/T${tag}`;
	const filterTagsList = hasher.getHash();
	a.textContent = isDisplayable(allAvailableTags[tag]) ? allAvailableTags[tag]
		: isDisplayable(frequencyTags[tag]) ? frequencyTags[tag]
		: tag;
	a.classList.toggle('selected', filterTagsList.search(`T${tag}`) > -1);
	return a;
}

// ─── Tag category rendering ───────────────────────────────────────────────────
function renderAllTags() {
	const tag_container = qs('#inner-tags-container .bookshelftags');
	qs('#tags-container').classList.toggle('loading', false);
	tag_container.innerHTML = '';
	for (const tag of tags) {
		const tagId = tag.identifier.substr(1);
		if (allAvailableTags[tagId]) tag_container.appendChild(createTagElement(tag));
	}
	qs('#num-tags').textContent = 'All tags';
}

function renderHierarchicalTags(filterType) {
	const tag_container = qs('#tags-holder .bookshelftags');
	qs('#tags-container').classList.toggle('loading', false);
	tag_container.innerHTML = '';

	const category_keyArray = Object.keys(trimmedTagCategories[filterType]).sort((a, b) => {
		if (filterType === 'Report') return a < b ? 1 : a > b ? -1 : 0;
		return a > b ? 1 : a < b ? -1 : 0;
	});

	for (const category of category_keyArray) {
		const item = trimmedTagCategories[filterType][category];
		const categoryId = category
			.replace(/ /g, '-')
			.replace(/-\/-/, '-')
			.replace(/-\+-/, '-')
			.replace(/\./g, '')
			.replace(/-$/, '');

		const li = document.createElement('li');
		li.className = 'tag-item hierarchical';
		const h4 = document.createElement('h4');
		h4.dataset.category = categoryId.toLowerCase();
		h4.textContent = category;
		li.appendChild(h4);

		const sub_ul = document.createElement('ul');
		sub_ul.id = filterType;

		const sub_keyArray = Object.keys(item).sort((a, b) => {
			const a_test = item[b].label !== undefined && (item[a].label === undefined || item[a].label.toLowerCase() > item[b].label.toLowerCase());
			const b_test = item[a].label !== undefined && (item[b].label === undefined || item[a].label.toLowerCase() < item[b].label.toLowerCase());
			return a_test ? 1 : b_test ? -1 : 0;
		});

		for (let i = 0; i < sub_keyArray.length; i++) {
			const sub_item = item[sub_keyArray[i]];
			let sub_li;

			if (typeof sub_item.numreports !== 'undefined') {
				sub_li = createTagElement(sub_item);
			} else {
				sub_li = document.createElement('li');
				sub_li.className = 'tag-item related';

				const subsub_ul = document.createElement('ul');
				subsub_ul.id = filterType;

				const subsub_keyArray = Object.keys(sub_item).sort((a, b) => {
					const a_test = sub_item[a].label.toLowerCase() > sub_item[b].label.toLowerCase();
					const b_test = sub_item[a].label.toLowerCase() < sub_item[b].label.toLowerCase();
					return a_test ? 1 : b_test ? -1 : 0;
				});

				for (const key of subsub_keyArray) {
					subsub_ul.appendChild(createTagElement(sub_item[key]));
				}

				const subH4 = document.createElement('h4');
				subH4.textContent = sub_keyArray[i];
				sub_li.appendChild(subH4);
				sub_li.appendChild(subsub_ul);
			}
			sub_ul.appendChild(sub_li);
		}

		li.appendChild(sub_ul);
		tag_container.appendChild(li);
	}

	qs('#num-tags').textContent = filterType;
}

function populateTrimmedTagCategories() {
	const validTagIds = tags.map(t => parseInt(t.identifier.substring(1)));
	trimmedTagCategories = structuredClone(tagCategories);

	function trimObject(obj, level) {
		for (const key in obj) {
			if (typeof obj[key] === 'object') {
				const isEmpty = trimObject(obj[key], level + 1);
				if (isEmpty && level > 0) delete obj[key];
			} else {
				const idx = validTagIds.indexOf(parseInt(key));
				if (idx === -1) delete obj[key];
				else obj[key] = tags[idx];
			}
		}
		return Object.keys(obj).length === 0;
	}

	trimObject(trimmedTagCategories, 0);
}

// ─── Cookie/index helpers ─────────────────────────────────────────────────────
function setRptPgRtn(e) {
	store.set('lastTop', this.parentElement.offsetTop);
}

function adjIndexTags(event) {
	event.preventDefault();
	qsa('div.az-list .active').forEach(el => el.className = '');
	const adjMax   = qsa('#tags a').length;
	const adjAlpha = event.target.textContent.toLowerCase();

	for (let k = 0; k < adjMax; k++) {
		const tagLink = qs(`#tags .tag-item-container a:nth-child(${k + 1})`);
		const tagAlpha = tagLink ? tagLink.textContent.toLowerCase().substring(0, 1) : '';
		const hideTag = adjAlpha !== tagAlpha ||
			(adjAlpha === 'xyz' && (tagAlpha === 'x' || tagAlpha === 'y' || tagAlpha === 'z'));
		const tagItem = qsa('#tags .bookshelftags .tag-item')[k];
		if (tagItem) tagItem.classList.toggle('hidden', hideTag);
	}

	this.classList.add('active');
}

function setLastCatDspy(filterVal) {
	const lastState = `lastCatIdx_${filterVal.toLowerCase()}`;
	const curCatIdx = store.get(lastState) ?? 0;
	const categoryEl = qs(`#tags ul.bookshelftags > li:nth-child(${parseInt(curCatIdx) + 1}) h4`);
	const categoryId = categoryEl?.dataset.category;
	qs('#tags').dataset.category = categoryId;
	qsa('#tag_categories h4[data-category]').forEach(el => el.classList.remove('active'));
	qs(`#tag_categories h4[data-category="${categoryId}"]`)?.classList.add('active');
	qs(`#tags ul.bookshelftags > li:nth-child(${parseInt(curCatIdx) + 1})`)?.style && (qs(`#tags ul.bookshelftags > li:nth-child(${parseInt(curCatIdx) + 1})`).style.display = '');
	qs('#tags').style.display = '';
}

function ctrlCategoryList() {
	const curCatIdx = [...this.parentElement.parentElement.children].indexOf(this.parentElement);
	const curCTRL   = this.style.transform;
	const lastState = `lastCatIdx_${this.nextElementSibling?.id?.toLowerCase()}`;

	store.set(lastState, curCatIdx);
	qsa('#tags ul.bookshelftags > li').forEach(el => el.style.display = 'none');
	qsa('#tag_categories h4[data-category]').forEach(el => el.classList.remove('active'));

	if (curCTRL === 'none') {
		this.classList.add('active');
		qs('#tags').dataset.category = this.dataset.category;
		const target = qsa('#tags ul.bookshelftags > li')[curCatIdx];
		if (target) target.style.display = '';
	} else {
		const target = qsa('#tags ul.bookshelftags > li')[curCatIdx];
		if (target) target.style.display = 'none';
	}

	if (getWindowWidth() <= 599) mobileOnly();
}

function handleSearchInput() {
	const srchStr = qs('#input-search').value.toLowerCase();
	const filterTagsList = getCleanHashArray();
	qs('#tags_search .bookshelftags').innerHTML = '';

	for (const tag of tags) {
		const initCap = tag.label.substring(0, 1);
		const remDsc  = tag.label.substring(1);
		const fullDsc = tag.label.toLowerCase();
		const srchTag = tag.identifier;

		if (fullDsc.search(srchStr) === 0 && filterTagsList.indexOf(srchTag) === -1) {
			qs('#tags_search .bookshelftags').insertAdjacentHTML('beforeend',
				`<div name="tag-input" value="${srchTag}" data-selectable class="option"><span class="highlight">${initCap}</span>${remDsc}</div>`
			);
		}
	}
	qs('.tags_search').style.display = '';
	checkSelectedTags();
}

// ─── checkSelectedTags ────────────────────────────────────────────────────────
function checkSelectedTags() {
	const sourceElement       = qs('.g-panel');
	const targetElement       = qs('.has-tags .selected-tags-container');
	const targetPointer       = qs('.g-filters-pointer');
	const overLaySelectedTags = qs('.overlay-selected-tags-container');

	const observer = new MutationObserver(() => {
		const currentDisplay = window.getComputedStyle(sourceElement).display;
		targetElement.style.display = currentDisplay === 'none' ? 'none' : 'flex';
		targetPointer.style.display = currentDisplay === 'none' ? 'none' : 'flex';
	});
	observer.observe(sourceElement, { attributes: true, attributeFilter: ['style'] });

	if (getWindowWidth() < 599) {
		console.log('< 599');
		const selectedTags = qs('.selected_tags');
		if (selectedTags && selectedTags.childElementCount === 0) {
			overLaySelectedTags.style.display = 'flex';
		} else {
			overLaySelectedTags.style.display = 'none';
		}
	}
}

// ─── resetFilter ──────────────────────────────────────────────────────────────
function resetFilter() {
	if (getWindowWidth() > 599) {
		qs('.g-filters-source').style.display   = '';
		qs('.g-filters-report').style.display   = '';
		qs('.g-filters-geography').style.display = '';
		qs('.g-filters-topic').style.display    = '';
		qs('#tags-container').style.display     = '';
		qs('#inner-tags-container').style.display = '';
		qs('#tags').style.display = '';
		checkSelectedTags();
	} else {
		resetMobileOnly();
		checkSelectedTags();
	}
}

// ─── Mobile functions ─────────────────────────────────────────────────────────
function resetMobileOnly() {
	qs('.overlay').classList.remove('overlay-show');
}

function backButtonClicked() {
	qs('.g-filters-back-button > div').style.display = 'none';
	qs('.g-search-tags').style.display = 'block';
	qs('.g-search-tags-container').style.display = 'none';
	qs('.g-panel').style.marginLeft = '-599px';
	qs('.g-a-z-label').style.display = 'block';
	qs('.az-index').style.display = 'none';
	qs('.az-container').style.display = 'none';
	qs('.g-breadcrumb-container').style.display = 'none';
	qs('.g-filter-by').style.display = 'block';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	qs('#tags-container').style.display = 'none';
	qs('#tag_categories .bookshelftags').style.display = '';
}

function sharedLabelClicked() {
	qs('.node-one').classList.replace('g-breadcrumb-active', 'g-breadcrumb');
	qs('.node-two').classList.replace('g-breadcrumb', 'g-breadcrumb-active');
	qs('.node-two').style.display = '';
	qs('.node-thr').textContent = '';
	qs('.g-filter-by').style.display = 'none';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	Object.assign(qs('.g-panel').style, { margin: '0', width: `${getWindowWidth()}px`, height: `${scrollArea}px`, overflow: 'scroll', display: '' });
	qs('#tags-container').style.display = '';
	qs('#tag_categories').style.display = '';
	qs('#tag_categories .bookshelftags').style.display = '';
	qs('#inner-tags-container').style.display = 'none';
	qs('#tags').style.display = 'none';
	setTimeout(updateBreadcrumb, 500);
	console.log('shared Label Clicked');
}

function reportLabelClicked() {
	qs('.node-one').classList.replace('g-breadcrumb-active', 'g-breadcrumb');
	qs('.node-two').classList.replace('g-breadcrumb', 'g-breadcrumb-active');
	qs('.node-two').style.display = '';
	qs('#tag_categories').style.display = '';
	qs('#tag_categories .bookshelftags').style.display = '';
	checkSelectedTags();
	qs('.node-thr').textContent = '';
	qs('.g-filter-by').style.display = 'none';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	Object.assign(qs('.g-panel').style, { margin: '0', width: `${getWindowWidth()}px`, height: `${scrollArea}px`, overflow: 'scroll', display: '' });
	qs('#tags-container').style.display = '';
	qs('#tag_categories').style.display = '';
	qs('#tag_categories .bookshelftags').style.display = '';
	qs('#inner-tags-container').style.display = 'none';
	qs('#tags').style.display = 'none';
	setTimeout(updateBreadcrumb, 500);
	console.log('Report Label Clicked');
}

function updateBreadcrumb() {
	const sourceFiltersVisible   = qs('h4[data-category=all-sources]')?.offsetParent !== null;
	const reportFiltersVisible   = qs('#tags-holder[data-filter=report]')?.offsetParent !== null;
	const geographyFiltersVisible = qs('h4[data-category=country-international]')?.offsetParent !== null;
	const topicFiltersVisible    = qs('h4[data-category=capacity]')?.offsetParent !== null;

	if (sourceFiltersVisible) {
		qs('.node-two').textContent = 'Fuel source';
		qs('.overlay-selected-tags-container').style.display = 'none';
	} else if (reportFiltersVisible) {
		qs('.node-two').textContent = 'Reports';
		qs('.overlay-selected-tags-container').style.display = '';
	} else if (geographyFiltersVisible) {
		qs('.node-two').textContent = 'Geography';
		qs('.overlay-selected-tags-container').style.display = 'none';
	} else if (topicFiltersVisible) {
		qs('.node-two').textContent = 'Subject';
		qs('.overlay-selected-tags-container').style.display = 'none';
	}

	qs('#tag_categories').style.display = '';
	qs('#tag_categories .bookshelftags').style.display = '';
}

function filterByLinkClicked() {
	qs('.g-filters-back-button > div').style.display = 'inline-block';
	qs('.g-search-tags').style.display = 'none';
	qs('.g-search-tags-container').style.display = 'none';
	qs('.g-a-z-label').style.display = 'none';
	qs('.az-index').style.display = 'none';
	qs('.az-container').style.display = 'none';
	qs('.g-breadcrumb-container').style.display = 'table';
	qs('.node-one').classList.remove('g-breadcrumb');
	qs('.node-one').classList.add('g-breadcrumb-active');
	qs('.node-two').textContent = '';
	qs('.node-two').classList.remove('g-breadcrumb', 'g-breadcrumb-active');
	qs('.node-two').style.display = 'none';
	qs('.node-thr').textContent = '';
	qs('.g-filter-by').style.display = 'none';
	qs('.g-filters-source').style.display = 'block';
	qs('.g-filters-report').style.display = 'block';
	qs('.g-filters-geography').style.display = 'block';
	qs('.g-filters-topic').style.display = 'block';
	Object.assign(qs('.g-panel').style, { margin: '0', width: `${getWindowWidth()}px`, height: `${scrollArea}px`, overflow: 'scroll', display: '' });
	qs('#tags-container').style.display = 'none';
	qs('#inner-tags-container').style.display = 'none';
	qs('#tags').style.display = 'none';
	qs('#tag_categories').style.display = 'none';
	console.log('Filter By Link Clicked');
}

function aZButtonClicked() {
	qs('.g-filters-back-button > div').style.display = 'inline-block';
	qs('.g-search-tags').style.display = 'none';
	qs('.g-search-tags-container').style.display = 'none';
	qs('.g-a-z-label').style.display = 'none';
	qs('.az-index').style.display = '';
	qs('.az-container').style.display = '';
	qs('.g-breadcrumb-container').style.display = 'none';
	qs('.g-filter-by').style.display = 'none';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	Object.assign(qs('.g-panel').style, { margin: '0', width: `${getWindowWidth()}px`, height: `${scrollArea}px`, overflow: 'scroll', display: '' });
	qs('#tags-container').style.display = '';
	qs('#tags-holder').style.display = '';
	qs('#inner-tags-container').style.display = '';
	console.log('A-Z Clicked');
}

function searchButtonClicked() {
	qs('.g-filters-back-button > div').style.display = 'inline-block';
	qs('.g-search-tags').style.display = 'none';
	qs('.g-search-tags-container').style.display = 'inline-block';
	Object.assign(qs('.g-panel').style, { margin: '0', width: `${getWindowWidth()}px`, display: '' });
	qs('.g-breadcrumb-container').style.display = 'none';
	qs('.g-filter-by').style.display = 'none';
	qs('.g-filters-source').style.display = 'none';
	qs('.g-filters-report').style.display = 'none';
	qs('.g-filters-geography').style.display = 'none';
	qs('.g-filters-topic').style.display = 'none';
	qs('#tags-container').style.display = '';
	qs('#tags-holder').style.display = 'none';
	if (qs('.g-search-tags-container').style.display === 'inline-block') {
		qs('.g-a-z-label').style.display = 'none';
		qs('.az-index').style.display = 'none';
		qs('.az-container').style.display = 'none';
	}
	console.log('Search Button Clicked');
}

function mobileOnly() {
	const breadcrumbNodeTwo   = qs('.node-two');
	const breadcrumbNodeThree = qs('.node-thr');
	Object.assign(qs('.g-filter-sub-category').style, { visibility: 'visible', border: '5px solid green' });
	qs('#tag_categories').style.display = 'none';
	qs('#tag_categories .bookshelftags').style.display = 'none';
	qs('#inner-tags-container').style.display = '';
	qs('#tags').style.display = '';
	checkSelectedTags();
	breadcrumbNodeThree.textContent = qsa('li[style*="list-item"] h4[data-category]').map(el => el.textContent).join('');
	breadcrumbNodeTwo.classList.remove('g-breadcrumb-active');
	breadcrumbNodeTwo.classList.add('g-breadcrumb');
}

// ─── Exports ──────────────────────────────────────────────────────────────────
export function formatReportID(report) {
	return document.createDocumentFragment();
}
