<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where geothermal energy is found'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Where geothermal energy can be tapped for energy.'; // Page description 
    $pageKeywords = 'geothermal, geothermal energy, ring of fire, renewables, renewable energy, geothermal energy'; // Define keywords for search engines 
    $pageSection =  'geothermal-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-geothermal-energy-is-found-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How does geothermal heat reach the surface?</h2>
						
						<p>Geothermal reservoirs are natural underground areas where heat and water are found together. These reservoirs are usually deep underground and cannot easily be seen.</p> 

						<p>Geothermal energy comes to the earth's surface in three ways:</p>			
						 <ul>
							<li><strong>Volcanoes and steam vents called <em>fumaroles</em></strong> (where volcanic gases are released) bring heated air to the surface.</li>
							<li><strong>Hot springs</strong> produce naturally heated water from underground.</li>
							<li><strong>Geysers</strong> are rare hot springs that send powerful eruptions of hot water and steam into the air. </li>
						</ul>

						<h2>Where are most geothermal resources found?</h2>

						<p>Most major geothermal resources are found near the edges of the earth’s major tectonic plates, which is also where most volcanoes are located. One of the most active geothermal areas in the world is called the Ring of Fire, which circles the Pacific Ocean.</p>

						<p>When magma is close to the earth's surface, it heats ground water. This water may be trapped in porous rock or running through fractured rocks or faults. Hydrothermal features have two common ingredients: water (hydro) and heat (thermal).</p>

						<p>Geologists use various methods to find geothermal reservoirs. The most reliable method is to drill a well and test the temperature deep underground.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/ringoffire_lg.png" alt="Image of a map of the world titled Ring of Fire. The ring of fire goes around the edges of the Pacific. The map shows that volcanic activity occurs around the Pacific rim."/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="geothermal/images/ringoffire_lg.png" alt="Image of a map of the world titled Ring of Fire. The ring of fire goes around the edges of the Pacific. The map shows that volcanic activity occurs around the Pacific rim."><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/geothermal-map-large.png" alt="U.S. Geothermal Resource Map"/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="geothermal/images/geothermal-map-large.png" alt="U.S. Geothermal Resource Map"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Where are most U.S. geothermal power plants located?</h2>

						<p>Most geothermal power plants in the United States are in western states and Hawaii, where geothermal energy resources are close to the earth's surface. California leads the United States in generating electricity from geothermal energy. <em>The Geysers</em> in Northern California is the largest known <em>dry steam</em> field in the world and has been producing electricity since 1960.</p>
						
				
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

