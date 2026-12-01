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
                    <div id="motor-gasoline-consumption-trans-light-fuel"></div>
                    <div id="transportation-energy-source-fuels"></div>
                    <div id="us-energy-used-for-transportation"></div>
                    <div id="total-energy-consumption-by-end-use-sector"></div>
                    <div id="industrial-sector-energy-use-by-source"></div>
                    <div id="industrial-sector-energy-consumption-by-type-industry"></div>
                    <div id="residential-energy-consumption-by-source"></div>
                    <div id="transportation-by-type"></div>
                    <div id="air-conditioning-year-constructed"></div>
                    <div id="us-average-by-census-region-selected-years"></div>
                    <div id="us-households-total-by-census-region"></div>
                    <div id="end-use-consumption-by-housing-type"></div>
                    <div id="consumption-home-census-region"></div>
                    <div id="residential-site-electricity-consumption-by-enduse"></div>
                    <div id="percentage-of-homes-with-refrigerators-freezers"></div>
                    <div id="energy-consumption-by-end-use-sectors"></div>
					<div id="total-energy-consumption-by-end-use-sector-column"></div>
                    <div id="total-fuel-consumption-in-manufacturing"></div>
                    <div id="consumption-of-electricity-has-generally-declined"></div>
                    <div id="commercial-buildings-by-major-end-uses"></div>
                    <!---div id="major-energy-sources-used-in-commercial-buildings"></div--->
                    <div id="energy-use-by-type-commercial-building"></div>
                    <!---div id="electricity-use-commercial-buildings-by-major-enduse"></div--->
					<div id="commercial-buildings-number"></div>
					<div id="commercial-buildings-floorspace"></div>
					<div id="commercial-buildings-fuel-use"></div>
					<div id="commercial-buildings-energy-end-use-type"></div>
					<div id="commercial-buildings-energy-use-type"></div>
					<div id="commercial-buildings-electricity-end-uses"></div>
					<div id="commercial-buildings-census-region-energy-use-type"></div>
                    <div id="commercial-building-floorspace-by-census-region"></div>
					<div id="commercial-buildings-electricity-natgas-use"></div>
                    <div id="energy-consumption-commercial-buildings-by-census-region"></div>
					<div id="commercial-bldgs-intensity-trend"></div>
					<div id="commercial-buildings-types-intensity"></div>
					<div id="energy-indicators-ratio"></div>
					<div id="energy-indicators-index"></div>
					<div id="energy-indicators-absolute"></div>
					<div id="ev-cars-projections"></div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
