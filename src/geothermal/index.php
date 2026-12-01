<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Geothermal explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'What is geothermal energy and what is the source of geothermal energy?'; // Page description 
    $pageKeywords = "geothermal energy, renewable energy, earth's core"; // Define keywords for search engines 
    $pageSection =  'geothermal'; // e.g. about or petroleum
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
                    <?php include('includes/geothermal-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is geothermal energy?</h2>

						<p>Geothermal energy is heat found inside the earth. The name comes from the Greek words <em>geo</em> (earth) and <em>therme</em> (heat). Geothermal energy is a renewable energy source because the earth constantly produces this heat. People use geothermal heat for many purposes, including: </p> 

						<ul>
							<li>Bathing in hot springs</li>
							<li>Heating buildings</li>
							<li>Generating electricity</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/geothermallayers1.png" alt="Image of the earth's interior, from the outside to the inside, with the crust, the mantle of magma and rock, the outer core of magma, and the innermost core of iron."/>
								</div>
								<p class="image-source">Source: Adapted from a National Energy Education Development Project graphic (public domain)</p>
							</div>
						</div>

						<h2>Where does geothermal energy come from?</h2>

						<p>Geothermal energy comes from deep inside the earth. It’s produced by the slow breakdown of radioactive particles in the earth's core. This process happens naturally in all rocks.</p> 

						<p class="list-header"><strong>The earth has four main layers:</strong>
						<ul>
						 <li><strong>Inner core:</strong> A solid ball of iron about 1,500 miles wide</li>
						 <li><strong>Outer core:</strong> Hot melted rock called <em>magma</em> about 1,500 miles thick</li>
						 <li><strong>Mantle:</strong> Magma and rock surrounding the outer core about 1,800 miles thick</li>
						 <li><strong>Crust:</strong> Outermost layer of solid rock that forms the continents and ocean floors; about 15 miles to 35 miles thick under the continents and 3 miles to 5 miles thick under the oceans</li>
						</ul>
						</p>
						
						<p class="list-header"><strong>Heat within the earth</strong></p>

						<p>The earth's inner core is incredibly hot, about 10,800 degrees Fahrenheit (°F), which is as hot as the sun’s surface. Temperatures in the mantle range from about 392°F near the crust to about 7,230°F closer to the core.</p>

						<p>Rocks and water absorb heat from magma deep underground. The deeper you go, the hotter the rocks and water.</p>

						<p class="list-header"><strong>Tectonic plates and magma</strong></p>

						<p>The earth's crust is broken into large pieces called <em>tectonic plates</em>. Magma gets close to the surface where these plates meet, which is where volcanoes occur. The molten rock that erupts from volcanoes is called lava. <em>Lava</em> is essentially magma that has reached the earth's surface.</p>
						
	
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

