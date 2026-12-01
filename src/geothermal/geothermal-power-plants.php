<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Geothermal power plants'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types of geothermal power plants: dry steam geothermal, flash steam geothermal, and binary cycle geothermal.'; // Page description 
    $pageKeywords = 'geothermal energy, renewables, renewable energy, geothermal power plants,  dry steam geothermal, flash steam geothermal, and binary cycle geothermal'; // Define keywords for search engines 
    $pageSection =  'geothermal-power-plants'; // e.g. about or petroleum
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
                    <?php include('includes/geothermal-power-plants-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Geothermal resources</h2>
						
						<p>Geothermal power plants use special underground areas called hydrothermal resources, which have both water (hydro) and heat (thermal). </p>

						<p>These power plants need very hot water or steam&mdash;from 300 degrees Fahrenheit (°F) to 700° F&mdash;found in either <em>dry steam wells</em> or from <em>hot water wells</em>. We get these resources by drilling wells into the earth and then piping the steam or hot water to the surface. The hot water or steam then powers a turbine that generates electricity. Some geothermal wells are as much as 2 miles deep.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/ist2_3963187-geothermal-energy.jpg" alt="A geothermal power plant emitting steam."/>
								</div>
								<p>A geothermal power plant emitting steam</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						<h2>Types of geothermal power plants</h2>
						<p class="list-header">There are three basic types of geothermal power plants:</p>

						<ul>
							<li><strong>Dry steam plants</strong> use steam directly from a geothermal reservoir to spin generator turbines. The first geothermal power plant, built in 1904 in Italy, used the natural steam that came out of the ground.</li>
							<li><strong>Flash steam plants</strong>, the most common type, use high-pressure hot water from deep inside the earth. When this hot water reaches the surface, its pressure drops, and some of it <em>flashes</em> (instantly turns) into the steam that drives a generator turbine. Once the steam cools, it turns back into water and is injected back into the ground to be used again.</li>
							<li><strong>Binary-cycle power plants</strong> transfer the heat from geothermal hot water to another liquid with a lower boiling point. The heat from the geothermal water causes the second liquid to turn to steam, and the steam drives a generator turbine. In this type of plant, the geothermal water never touches the turbine and is returned to the earth. This closed system produces no air emissions.</li>
						</ul>

						<div class="article-image">
							<div class="article-image-slide wide">
							
								
								<div class="image-img">
									<img src="geothermal/images/geothermal.jpg" alt="Illustration of a Dry Steam Power Plant - Geothermal steam comes up from the reservoir through a production well. The steam spins a turbine, which in turn spins a generator that creates electricity.  Excess steam condenses to water, which is put back into the reservoir via an injection well. Illustration of a Flash Steam Power Plant - Pressurized geothermal hot water comes up from the reservoir through a production well. The water enters a flash tank where it depressurizes and flashes to steam.  The steam then spins the turbine, which in turn spins a geneator that creates electricity. Excess steam condenses to water, which is put back into the reservoir via an injection well. Illustration of a Binary Cycle Power Plant. Geothermal hot water comes up from the reservoir through a production well. The hot water passes by a heat exchanger that is connected to a tank containing a secondary hydrocarbon fluid. The hot water heats the fluid, which turns to vapor. The vapor spins a turbine, which in turn spins a generator that creates electricity. The hot water continues back into the reservoir via an injection well.  This closed-loop system produces no emissions."/>
								</div>
								
							</div>
						</div>
						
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

