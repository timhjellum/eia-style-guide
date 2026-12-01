<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Wind energy and the environment'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Environmental issues, effects, impacts, and benefits of wind energy production and use.'; // Page description 
    $pageKeywords = 'wind energy, wind power, environmental impacts of wind energy, environmental benefits of wind energy'; // Define keywords for search engines 
    $pageSection =  'wind-environment'; // e.g. about or petroleum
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
                    <?php include('includes/wind-energy-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Wind is an emissions-free source of energy</h2>
						
						<p>Wind is a renewable energy source. Overall, using wind to produce energy has fewer effects on the environment than many other energy sources. Wind turbines do not release emissions that can pollute the air or water (with rare exceptions), and they do not require water for cooling. Wind turbines may also reduce electricity generation from fossil fuels, which results in lower total air pollution and carbon dioxide emissions. </p>

						<p>An individual wind turbine has a relatively small physical footprint. Groups of wind turbines, sometimes called <em>wind farms</em>, are located on open land, on mountain ridges, or offshore in lakes or the ocean.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="wind/images/wind_turbines.jpg" alt="Wind Farm at The Cerro Gordo Project, West of Mason City, Iowa"/>
								</div>
								<p>Wind turbines at the Cerro Gordo Project, west of Mason City, Iowa</p>
								<p class="image-source">Source: National Renewable Energy Laboratory (public domain)</p>
							</div>
						</div>

						<h2>Wind turbines can affect the environment</h2>

						<p>Modern wind turbines are very large machines. Wind turbine blades are noisy when they turn in the wind, and some people do not like the sound. Birds and bats are at risk of injury or death if they fly into turbine blades. The wind energy industry and the U.S. government are researching ways to reduce the effect of wind turbines on birds and bats.</p>

						<p>A small number of wind turbines have caught fire, and some have leaked lubricating fluids, but these occurrences are rare. Producing the metals and other materials used to make wind turbine components can also affect the environment, and fossil fuels may be used to produce those components. Although most materials used to make wind turbines can be reused or recycled, turbine blades, as currently constructed, cannot be recycled. Researchers at the U.S. Department of Energy’s National Renewable Energy Laboratory (NREL) established an approach to manufacturing wind turbine blades using a thermoplastic resin system. These thermoplastic resins allow wind turbine blades to be recycled and reduce the energy required to manufacture blades.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in wind section; this is shared across wind pages -->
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
								<li><a href="/todayinenergy/index.php?tg=%20wind">Articles on wind energy</a></li>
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


