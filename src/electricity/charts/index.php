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
                    <!--chart containers-->
					<div id="generation-capacity-by-type"></div>
					<div id="retail-sales-major"></div>
					<div id="generation-capacity-major"></div>
					<div id="generating-capacity-major-source"></div>
					<div id="generation-renewable-sources"></div>
					<div id="generation-major-source"></div>
                    <div id="residential-sector-electricity-consumption-by-major-end-uses"></div>
					<div id="retail-major-sectors"></div>
                    <div id="commercial-sector-electricity-consumption-by-major-end-uses"></div>
                    <div id="manufacturing-electricity-consumption-by-major-end-uses"></div>
                    <div id="major-components-average-price-of-electricity"></div>
					<div id="electric-storage-psh-gen"></div>
					<div id="electric-storage-bess-capacity"></div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
