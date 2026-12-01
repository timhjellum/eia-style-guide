<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Solar thermal collectors'; // e.g. Contact Us or Petroleum Data 
    $pageDescription= 'Types of solar thermal energy collectors including concentrating and nonconcentrating solar energy collectors, and what they are used for.'; // Page description 
    $pageKeywords= 'renewable energy, solar, solar energy, solar collectors, solar water heating, solar pool heating'; // Define keywords for search engines 
    $pageSection =  'solar-collectors'; // e.g. about or petroleum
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
                    <?php include('includes/solar-thermal-collectors-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Heating with the sun's energy</h2>
						
						<p>We use the sun’s energy (solar thermal energy) for many things, including heating water, air, and the inside of buildings and generating electricity. There are two general types of solar heating systems: <em>passive systems</em> and <em>active systems</em>.</p>

						<p class="list-header"><strong>Passive solar heating systems</strong></p>

						<p>When the sun shines through the windows of a building and warms the interior, it’s called <em>passive solar heating</em>. Buildings designed for optimal passive solar heating usually have large windows facing south (in the Northern Hemisphere). The sun shines through the windows onto special walls or floors that absorb solar heat. These building materials then release the stored heat, warming the interior naturally. Window overhangs or shades block the sun from entering the windows during the summer to keep the building cool.</p>

						<p class="list-header"><strong>Active solar heating systems</strong></p>

						<p><em>Active solar heating systems</em> use fans or pumps to move air or liquid through collectors. The air or liquid is heated at the collector then flows into a building or heat-storage system, where the heat can be used later. The fans or pumps recirculate the air or liquid from the building or storage system back to the collector to be reheated. Active solar water heating systems usually have a tank for storing solar-heated water.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="solar/images/solarheatingsystem.png" alt="Basic components of a solar water heating system"/>
								</div>
							</div>
						</div>

						
						<h2>Types of solar collectors</h2>
						<p></p>
						
						<p class="list-header"><strong>Non-concentrating solar collectors</strong></p>

						<p>Typically, buildings that use solar energy systems have <em>non-concentrating collectors</em>, which means they don’t amplify the sunlight with mirrors or lenses. The surface collecting the sunlight is the same surface absorbing the solar energy. <em>Flat-plate collectors</em> are the most common type of non-concentrating collectors and are used when temperatures lower than 200°F are sufficient, for example, the solar panels on the roof of a home or building.</p>

						<p class="list-header">Flat-plate solar collectors usually have three main components:</p>
						<ul>
							<li>A flat metal plate that collects and absorbs solar energy</li>
							<li>A transparent cover that allows solar energy to pass through the cover and reduces heat loss from the absorber</li>
							<li>A layer of insulation on the back of the absorber to reduce heat loss</li>
						</ul>

						<p>Solar water heaters use a metal pipe attached to the solar collector that runs in a loop from the collector, through a water storage tank, and back to the collector. A heat-transfer fluid flows through the metal pipe. The fluid inside the pipe absorbs heat at the collector, flows down through the tube, and then heats the water inside the storage tank. The fluid continuously moves through this loop, absorbing heat at the collector, heating the water in the tank, and returning to the solar collector to be reheated.</p>

						<p>Solar systems for heating swimming pool water usually have flat-plate collectors that do not have covers or insulation for the collector, and the pool water circulates from the pool through the collector and back to the pool.</p>
						
						<p>Solar air-heating systems use fans to move air through flat-plate collectors and into buildings.</p>

						<p class="list-header"><strong>Concentrating solar collectors</strong></p>

						<p>These systems have a highly reflective collector that focuses, or concentrates, solar energy onto an absorber. The collector usually moves during the day with the sun to keep the sunlight focused on the absorber. <a href="solar/solar-thermal-power-plants.php">Solar thermal power plants</a> use concentrating solar collector systems because they can produce the high-temperature heat needed to generate electricity.</p>
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in solar section; this is shared across solar pages -->
                        <?php include('includes/sidenav.inc');?>

							<!--Also on Energy Explained section-->
							<div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usage</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20solar">Articles on solar energy</a></li>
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

