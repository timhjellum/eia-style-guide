<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy Explained'; // e.g. Contact Us or Petroleum Data
    $pageDescription = ''; // Page description
    $pageKeywords = ''; // Define keywords for search engines
    $pageSection =  'Chart Index'; // e.g. about or petroleum
?>
<html>
    <head>
        <?php include('../../includes/project-level.inc');?>
    </head>
    <body>

            <?php include('global/header/includes/header.inc');?> <!-- required -->
            <div class="l-row l-full-width-col">
                <div class="l-col chart-index">

					<div id="production-by-source"></div>
					<div id="consumption-by-type"></div>
					<div id="production-by-type"></div>
					<div id="supply-disposition"></div>
					<div id="spot-prices"></div>
					<div id="consumption-by-end-use-sector"></div>
					<div id="production-natural-gas-processing"></div>
					<div id="exports-by-type"></div>
					<div id="production-from-petroleum-refining"></div>
					<div id="propane-production-by-source"></div>
					<div id="propane-by-regionofentry"></div>
					<div id="propane-consumption-by-end-use-sector"></div>
					<div id="residential-propane-consumption-by-census-region"></div>
					<div id="propane-prices-by-region"></div>
					<div id="residential-propane-consumption-by-end-use"></div>
					<div id="propane-prices"></div>
				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
