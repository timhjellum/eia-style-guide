<!doctype html>
<?php
$globalTitle 	= 'U.S. Energy Information Administration (EIA)';
$pageTitle		= 'Style Guide';
?>

<html>

<head>
	<title>
		<?=$pageTitle?> -
		<?=$globalTitle?>
	</title>
	<link href="./style-guide/styles/style-guide.css" type="text/css" media="screen, projection" rel="stylesheet">
	<link href="./global/styles/global.css" type="text/css" media="screen, projection" rel="stylesheet">
	<script src="./vendor/jquery/jquery.min.js"></script>
	<script src="./vendor/jquery/jquery.migrate.min.js"></script>
	<script src="./vendor/jquery-ui/jquery-ui.min.js"></script>
	<script src="./vendor/jquery-ui/jquery.ui.touch-punch.min.js"></script>
	<link href="./includes/favicon.ico" rel="shortcut icon">
	<link href="./includes/favicon.ico" rel="icon" type="image/x-icon">
	<link href="./includes/favicon.ico" rel="shortcut icon" type="image/vnd.microsoft.icon">
	<?php
function path() {
	if($_SERVER['SERVER_NAME'] == 'localhost') {
        return '.';
    }
    return '';
}
?>
</head>

<body>
	<?php include('./includes/header.inc') ?>
	<div class="l-row l-two-col-right">
		<div class="l-col">

			<h1 class="h1">
				<?=$pageTitle?>
			</h1>

			<p class="p">The EIA Style Guide utilizes <a href="http://smacss.com/book/categorizing"><strong>SMACSS</strong></a> categorization CSS rules.</p>
			<h2 class="_h2">Categorizing CSS Rules</h2>
			<p class="p">At the very core of <strong>SMACSS</strong> is categorization. By categorizing CSS rules, we begin to see patterns and can define better practices around each of these patterns.</p>
			<p class="p"><strong>There are five types of categories:</strong></p>
			<ol class="ol">
				<li class="li base"><a href="base/">Base Home</a></li>
				<li class="li layouts"><a href="layouts/">Layouts</a></li>
				<li class="li modules"><a href="modules/">Modules</a></li>
				<li class="li states"><a href="states/">States</a></li>
				<li class="li themes"><a href="themes/">Themes</a></li>
			</ol>
			<p class="p">We often find ourselves mixing styles across each of these categories. If we are more aware of what we are trying to style, we can avoid the complexity that comes from intertwining these rules.</p>
			<p class="p">Each category has certain guidelines that apply to it. This somewhat succinct separation allows us to ask ourselves questions during the development process. How are we going to code things and why are we going to code them that way?</p>
			<p class="p">Much of the purpose of categorizing things is to codify patterns—things that repeat themselves within our design. Repetition results in less code, easier maintenance, and greater consistency in the user experience. These are all wins. Exceptions to the rule can be advantageous but they should be justified.</p><span class="base">
				<h1 class="h1"><a href="base/home">Base</a></h1>
				<p class="p">Base rules are the defaults. They are almost exclusively single element selectors but it could include attribute selectors, pseudo-class selectors, child selectors or sibling selectors. Essentially, a base style says that wherever this element is on the page, it should look like this.</p>
				<ul class="sub-nav">
					<li class="li base"><a href="base/">Base Home</a></li>
					<li class="li base"><a href="base/accessibility.php">Accessibility</a></li>
					<li class="li base"><a href="base/color-palette.php">Color Palette</a></li>
					<li class="li base"><a href="base/icons.php">Icons</a></li>
					<li class="li base"><a href="base/document-icons.php">Document Icons</a></li>
					<li class="li base"><a href="base/logos.php">Logos</a></li>
					<li class="li base"><a href="base/typography.php">Typography</a></li>
					<li class="li base"><a href="base/size-conversions.php">Size Conversions</a></li>
				</ul>
			</span>
			<span class="layouts">
				<h1 class="h1"><a href="layouts/">Layouts Home</a></h1>
				<ul class="sub-nav">
					<li class="li layouts"><a href="layouts/">Layouts Home</a></li>
					<li class="li layouts"><a href="layouts/rows.php">Rows</a></li>
					<li class="li layouts"><a href="layouts/nested-rows.php">Nested Rows</a></li>
					<li class="li layouts"><a href="layouts/full-page.php">Full Page Layout</a></li>
				</ul>
				<!--
						<p class="p">Layout rules divide the page into sections. Layouts hold one or more modules together.</p>
					<h3>Page Layouts</h3><a class="prototype-link l-full-width-col" href="layouts/default-layouts#l-full-width-col">
						<div class="prototype-thumb">
							<div class="prototype-column-container w100">
								<div class="prototype-column"></div>
							</div>
						</div>
					</a><a class="prototype-link l-two-col-left-wide" href="layouts/default-layouts#l-two-col-left-wide">
						<div class="prototype-thumb">
							<div class="prototype-column-container w58">
								<div class="prototype-column"></div>
							</div>
							<div class="prototype-column-container w42">
								<div class="prototype-column prototype-secondary"></div>
							</div>
						</div>
					</a><a class="prototype-link l-two-col-right" href="layouts/default-layouts#l-two-col-right">
						<div class="prototype-thumb">
							<div class="prototype-column-container w66">
								<div class="prototype-column"></div>
							</div>
							<div class="prototype-column-container w33">
								<div class="prototype-column prototype-secondary"></div>
							</div>
						</div>
					</a><a class="prototype-link l-two-col-right-narrow" href="layouts/default-layouts#l-two-col-right-narrow">
						<div class="prototype-thumb">
							<div class="prototype-column-container w75">
								<div class="prototype-column"></div>
							</div>
							<div class="prototype-column-container w25">
								<div class="prototype-column prototype-secondary"></div>
							</div>
						</div>
					</a><a class="prototype-link l-two-col-right-wide" href="layouts/default-layouts#l-two-col-right-wide">
						<div class="prototype-thumb">
							<div class="prototype-column-container w42">
								<div class="prototype-column prototype-secondary"></div>
							</div>
							<div class="prototype-column-container w58">
								<div class="prototype-column"></div>
							</div>
						</div>
					</a>
				-->
			</span>
			<span class="modules">
				<h1 class="h1"><a href="modules/">Modules</a></h1>
				<p class="p">Modules are the reusable, modular parts of our design. They are the callouts, the sidebar sections, the product lists and so on.</p>
				<ul class="sub-nav">
					<li class="li modules"><a href="modules/">Modules Home</a></li>
					<li class="li modules"><a href="modules/accordions.php">Accordions</a></li>
					<li class="li modules"><a href="modules/blockquote.php">Blockquote</a></li>
					<li class="li modules"><a href="modules/contact.php">Contact</a></li>
					<li class="li modules"><a href="modules/correction-update.php">Correction Update</a></li>
					<li class="li modules"><a href="modules/energy-education.php">Energy Education</a></li>
					<li class="li modules"><a href="modules/footnotes.php">Footnotes</a></li>
					<li class="li modules"><a href="modules/forms.php">Forms</a></li>
					<li class="li modules"><a href="modules/images.php">Images</a></li>
					<li class="li modules"><a href="modules/lists.php">Lists</a></li>
					<li class="li modules"><a href="modules/messaging.php">Messaging and Banners</a></li>
					<li class="li modules"><a href="modules/fancybox.php">Modals</a></li>
					<li class="li modules"><a href="modules/page-titles.php">Page Titles</a></li>
					<li class="li modules"><a href="modules/report-headers.php">Report Headers</a></li>
					<li class="li modules"><a href="modules/revision-notice.php">Revision Notice.php</a></li>
					<li class="li modules"><a href="modules/tables.php">Tables</a></li>
					<li class="li modules"><a href="modules/tabs.php">Tabs</a></li>
					<li class="li modules"><a href="modules/visualizations.php">visualizations</a></li>
				</ul>
			</span>
			<span class="states">
				<h1 class="h1"><a href="states/">States Home</a></h1>
				<p class="p">State rules are ways to describe how our modules or layouts will look when in a particular state. Is it hidden or expanded? Is it active or inactive? They are about describing how a module or layout looks on screens that are smaller or bigger. They are also about describing how a module might look in different views like the home page or the inside page.</p>
				<ul class="sub-nav">
					<li class="li states"><a href="states/">States Home</a></li>
					<li class="li states"><a href="states/build-anchor.php">Build Anchor</a></li>
					<li class="li states"><a href="states/calculated-numbered-lists.php">Calculated Numbered Lists</a></li>
					<li class="li states"><a href="states/empty-list-items.php">Empty List Items</a></li>
					<li class="li states"><a href="states/header-shrink-expand.php">Header Shrink/Expand</a></li>
					<li class="li states"><a href="states/link-lists.php">Link Lists</a></li>
					<li class="li states"><a href="states/sticky-table-headers.php">Sticky Table Headers</a></li>
					<li class="li states"><a href="states/toggle.php">Toggle</a></li>
					<li class="li states"><a href="states/videos.php">Videos</a></li>
				</ul>
			</span>
			<span class="themes">
				<h1 class="h1"><a href="themes/">Themes Home</a></h1>
				<p class="p">Theme rules are similar to state rules in that they describe how modules or layouts might look. Most sites don’t require a layer of theming but it is good to be aware of it.</p>
				<ul class="sub-nav">
					<li class="li themes"><a href="themes/">Themes Home</a></li>
					<li class="li themes"><a href="themes/article.php">Article Template</a></li>
					<li class="li themes"><a href="themes/faqs.php">Faqs Template</a></li>
					<!--
										<li class="li themes"><a href="themes/themes-primary-lists.php">themes-primary-lists</a></li>
										<li class="li themes"><a href="themes/themes-secondary-lists.php">themes-secondary-lists</a></li>
										<li class="li themes"><a href="themes/themes-tables.php">themes-tables</a></li>
										<li class="li themes"><a href="themes/themes-tabs.php">themes-tabs</a></li>
										-->
				</ul>
			</span>

		</div>
		<div class="l-col sticky">
		</div>
	</div>
	<?php include('./includes/footer.inc') ?>
</body>


</html>