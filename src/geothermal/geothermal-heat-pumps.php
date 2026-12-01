<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Geothermal heat pumps'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Geothermal heat pumps for heating and cooling buildings.'; // Page description 
    $pageKeywords = 'geothermal heat pumps, ground-source heat pumps, water-source heat pumps, heat pumps'; // Define keywords for search engines 
    $pageSection =  'geothermal-heat-pumps'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/geothermal-heat-pumps-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Geothermal heat pumps heat and cool buildings</h2>
						
						<p>Although air temperatures above ground change throughout the day and with the seasons, the temperature of the earth 10 feet below ground is surprisingly steady, between 50 degrees Fahrenheit (°F) and 60°F. For much of the United States, the soil temperature is usually warmer than the air temperature in winter and cooler than in summer. Geothermal heat pumps use the earth's steady temperature to heat and cool buildings.</p>

						<h2>Geothermal heat pumps transfer heat into or out of buildings</h2>

						<p>In winter, geothermal heat pumps draw heat from the warmer ground (or nearby water) into buildings.</p>

						<p>In summer, the process is reversed. The system pumps unwanted heat from inside buildings into the cooler ground.</p>

						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/closed-loop.png" alt="A diagram of a closed loop geothermal heat pump system"/>
								</div>
								<p>A type of geothermal heat pump system</p>
								<p class="image-source">Source: U.S. Department of Energy, Office of Energy Efficiency and Renewable Energy (public domain)</p>
							</div>
						</div>
 
						<h2>Geothermal heat pumps are energy efficient and cost effective</h2>
							
						<p>According to the U.S. Environmental Protection Agency (EPA), geothermal heat pumps are the most energy-efficient, environmentally friendly, and cost-effective systems for heating and cooling buildings. Many types of buildings can use geothermal heat pumps, including homes, office buildings, schools, and hospitals.</p>
						
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in geothermal section; this is shared across geothermal pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usages</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/renewable/annual/#geohp">Geothermal heat pump manufacturing activities</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20geothermal">Articles on geothermal</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/renewables">Frequently Asked Questions: Renewables</a></li>
							</ul>
						</div>
	
                    </div>
                </div>

            </div>
            <div class="push"></div> <!-- required -->

            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../includes/energy-dependencies.inc');?> <!-- required -->

</html>

