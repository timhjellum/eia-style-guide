<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Tidal power'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Tidal power for electricity generation and locations of tidal power facilities around the world.'; // Page description 
    $pageKeywords = 'tidal power, tidal energy, tidal energy barrage'; // Define keywords for search engines 
    $pageSection =  'hydropower-tidal'; // e.g. about or petroleum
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
                    <?php include('includes/tidal-power-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Tidal power in the United States</h2>
						
						<p>The gravitational pull of the moon and sun along with the rotation of the earth create tides in the oceans. In some places, tides cause water levels near the shore to rise and fall up to 40 feet. People in Europe harnessed this movement of water to operate grain mills more than 1,000 years ago. Today, tidal energy systems generate electricity. Producing tidal energy economically requires a tidal range of at least 10 feet.</p>

						<p>The United States does not have any commercially operating tidal power plants. However, a few places in the United States have potential for tidal power, including <a href="https://alaskarenewableenergy.org/technologies/ocean-and-river-hydrokinetic">Cook Inlet of Alaska</a>, which has the second-highest tidal range in North America; several places in <a href="https://www.maine.gov/dep/land/dams-hydro/documents/is_tidal_wave_reg.html">Maine</a>; and in New York. Demonstration projects that have been implemented or are in various stages of development include:</p>

						<ul>
							<li>Roosevelt Island Tidal Energy (RITE) Project Pilot in the East River of New York</li>
							<li>Western Passage Tidal Energy Project in Maine</li>
							<li>Cobscook Bay Tidal Energy Project in Maine</li>
						</ul>

						<h2>Types of tidal energy systems</h2>
						<p>Three types of tidal energy systems are used around the world:</p>
						<ul>
							<li>Tidal barrages</li>
							<li>Tidal turbines</li>
							<li>Tidal fences</li>
						</ul>

						
						<p class="list-header"><strong>Tidal barrages</strong></p>

						<p>A <em>barrage</em>, which is similar to a dam, is installed across a <em>tidal basin</em>. A tidal basin is an inlet of an ocean bay or lagoon that fills with water during high tide and empties during low tide. Sluice gates on the barrage control water levels and flow rates to allow the tidal basin to fill on the incoming high tides and to empty through an electricity turbine system on the outgoing ebb during low tide. A two-way tidal power system generates electricity from both the incoming and outgoing tides.</p>

						<p>A potential disadvantage of tidal power is the effect a tidal station can have on plants and animals in estuaries of the tidal basin. Tidal barrages can change the tidal level in the basin and increase turbidity (the amount of matter in suspension in the water). They can also affect navigation and recreation.</p>

						<p>Several tidal power plants operate around the world. The largest is the Sihwa Lake Tidal Power Station in South Korea, at 254 megawatts (MW) of electricity-generation capacity. The oldest and second-largest operating tidal power plant is in La Rance, France, with 240 MW of electricity-generation capacity. Canada has the third-largest tidal power plant, at 20 MW of electricity-generation capacity, which is in Annapolis Royal in Nova Scotia. China, Russia, and South Korea also have tidal power plants.</p>
																		
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/800px-Rance_tidal_power_plant.JPG" alt="Dam of the tidal power plant on the estuary of the Rance River, Bretagne, France"/>
								</div>
								<p>Barrage of the tidal power plant on the estuary of the Rance River in Bretagne, France</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/tidalturbine.gif" alt="altDescription"/>
								</div>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
						</div>

						<p class="list-header"><strong>Tidal turbines</strong></p>

						<p>Tidal turbines are similar to wind turbines because they both have blades that turn a rotor to power a generator. They can be placed on the sea floor where the tidal flow is strong. Because water is about 800 times denser than air, tidal turbines must be much sturdier and heavier than wind turbines. Tidal turbines are more expensive to build than wind turbines but can capture more energy with the same size blades.</p>
						
						<p class="list-header"><strong>Tidal fences</strong></p>

						<p>A tidal fence has vertical-axis turbines mounted on the sea bed in a fence or row, similar to tidal turbines. Water passing through the turbines generates electricity.</p>
						
				
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in hydropower section; this is shared across hydropower pages -->
                        <?php include('includes/sidenav.inc');?>

							<!--Also on Energy Explained section-->
							<div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="electricity/how-electricity-is-generated.php">How electricity is generated</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/todayinenergy/index.php?tg=hydroelectric">Articles on hydroelectricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#renewables">Frequently Asked Questions: Renewables</a></li>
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

