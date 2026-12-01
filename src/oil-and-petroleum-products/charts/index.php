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
					<div id="top-oil-countries"></div>
					<div id="petroleum-imports"></div>
					<div id="petroleum-consumption"></div>
					<div id="refiner-acquisition-cost"></div>
                    <div id="top-crude-oil-producing-states"></div>
                    <div id="refiner-blender-net-production"></div>
                    <div id="net-imports-petroleum-shares-consumption"></div>
                    <div id="refiner-blender-netinput-by-type-share-total"></div>
					<div id="crude-oil-production"></div>
					<div id="net-petroleum-imports-by-type"></div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
