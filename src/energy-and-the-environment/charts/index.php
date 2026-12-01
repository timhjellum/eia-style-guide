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
                    <div id="greenhouse-gas-emissions-by-gas"></div>
                    <div id="carbon-dioxide-emissions-by-major-fuel-type"></div>
                    <div id="major-fuel-energy-sources"></div>
                    <div id="carbon-dioxide-end-use"></div>
                    <div id="energy-end-use-sector"></div>
                    <div id="world-carbon-dioxide-emissions"></div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
