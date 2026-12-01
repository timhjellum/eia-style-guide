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
					<div id="biofuels-production-major-type"></div>
					<div id="biofuels-consumption-major-type"></div>
					<div id="biofuels-trade-by-type"></div>
					<div id="us-biodiesel-consumption"></div>
					<div id="feedstock-inputs-biodiesel-production"></div>
                    <div id="feedstocks-for-biofuels-production"></div>
					<div id="fuel-ethanol-motor-gasoline"></div>
					<div id="ethanol-supply-production-states"></div>
					<div id="biodiesel-renewdiesel-other-consumption"></div>
					<div id="biodiesel-renewdiesel-other-production"></div>
				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
