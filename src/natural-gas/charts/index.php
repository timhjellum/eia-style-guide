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

                    <div id="average-wellhead-citygate-residential-prices"></div>
                    <div id="customer-choice-program"></div>
                    <div id="nat-gas-consumption-by-sector"></div>
                    <div id="total-natgas-proved-reserves"></div>
                    <div id="lng-imports-exports"></div>
                    <div id="ng-consumption-dryprod-netimports"></div>
                    <div id="natgas-imports-exports-netimports"></div>
                    <!---div id="monthly-shale-production"></div--->
                    <div id="comsumption-by-sector-area-chart"></div>
                    <div id="monthly-dry-citygate"></div>
                    <div id="top-nat-gas-producing-states"></div>
                    <div id="average-annual-residential-natgas-prices-by-state"></div>
                    <div id="natgas-proved-reserves-by-statearea"></div>
                    <div id="dry-natgas-production-by-source-refcase"></div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
