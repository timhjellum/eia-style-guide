<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Use of energy in industry in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and amounts of energy use by U.S. manufacturers with data on natural gas consumption, and on electricity use and generation by manufacturers.'; // Page description 
    $pageKeywords = 'energy, industrial energy, industrial energy consumption, NAICS, manufacturing energy consumption survey, MECS'; // Define keywords for search engines 
    $pageSection =  'use-industry'; // e.g. about or petroleum
	$pageSectionTab =  'in-depth'; // e.g. basics or in-depth
?>
<html>
    <head>
	<meta http-equiv="refresh" content="0; url= https://www.eia.gov/energyexplained/use-of-energy/">
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/industry-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>The industrial sector consists of all facilities and equipment used for producing, processing, or assembling goods. The industrial sector includes <a href="/tools/glossary/index.php?id=Manufacturing">manufacturing</a>, agriculture (farming), construction, fishing, forestry, and mining (which includes oil and natural gas extraction).</p>

						<p>In 2018, manufacturing accounted for about 78% of total U.S. industrial sector end-use energy consumption. The U.S. Energy Information Administration (EIA) conducts the <a href="/consumption/manufacturing//about.php">Manufacturing Energy Consumption Survey (MECS)</a> to collect detailed information on energy use and expenditures from U.S. manufacturing establishments.</p>

						<h2>Natural gas accounts for the largest share of U.S. manufacturing energy consumption</h2>

						<p>According to the <a href="/consumption/manufacturing/data/2018/">2018 MECS</a><sup>1</sup>, natural gas accounted for about 38% of total energy consumption as fuel and nonfuel (feedstock) by manufacturers to make products. As a fuel, natural gas accounted for 41% of total manufacturing fuel use in 2018, and as a feedstock, for 16% of total manufacturing energy use as feedstocks. Nearly all 98% of hydrocarbon gas liquids (HGLs) use by manufacturers is as feedstocks. Use of coal, coke, and breeze and of fuel oils for fuel and as feedstocks declined in each MECS from 2002 to 2018. In 2018, coal, coke, and breeze accounted for 6% of manufacturing energy consumption, and 62% of that was used as fuel and 38% was used as feedstocks. Fuel oils (distillate and residual fuels combined) accounted for 3% of manufacturing energy use in 2018, and 92% of that was used as a fuel. Biomass was mainly used as fuel and almost all by the wood and paper products industries.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="total-fuel-consumption-in-manufacturing"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#total-energy-consumption-in-manufacturing"> <span class="ico magnify"></span>Click to enlarge</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="/consumption/manufacturing/index.php" class="data-link">More data</a></p>
							</div>
						</div>

						<h2>Manufacturers consume and generate energy</h2>

						<p>The amount of electricity used by U.S. manufacturers varied from the 2002 MECS to the 2018 MECS. However, electricity's percentage share of annual energy use (excluding nonfuel and feedstock uses for energy) by manufacturers has been relatively consistent at about 14%. Most of the electricity consumed by manufacturers is purchased, but some manufacturers generate their own electricity at their facilities. Onsite electricity generation by U.S. manufacturers was about 15% of manufacturing electricity use in 2018.</p>

						<p>In 2018, about 96% of the electricity generated onsite by manufacturers was from <a href="/tools/glossary/index.php?id=C#comb_heat_power"> combined heat and power (CHP) systems</a>, which is about the same proportion as in 2006, 2010, and 2014.  Natural gas accounted for 90% and coal for 9% of fuel use in manufacturers' CHP systems in 2018.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="consumption-of-electricity-has-generally-declined"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#consumption-of-electricity-has-generally-declined"> <span class="ico magnify"></span>Click to enlarge</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="/consumption/manufacturing/index.php" class="data-link">More data</a></p>
							</div>
						</div>

<br>
<p><sup>1</sup> 2018 is the most recent year for which MECS data are available.</p>

						<p><em>Last reviewed: January 15, 2025</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in use of energy section; this is shared across use of energy pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/consumption/manufacturing/index.php">Manufacturing Energy Consumption Survey</a></li>
								<li><a href="/consumption/manufacturing/data/2018/">Manufacturing Energy Consumption Survey data</a></li>
								<li><a href="/todayinenergy/index.php?tg=manufacturing">Articles on manufacturing</a></li>
								<li><a href="/todayinenergy/index.php?tg=industrial">Articles on industrial energy</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="natural-gas/use-of-natural-gas.php">Use of natural gas</a></li>
								<li><a href="electricity/use-of-electricity.php">Use of electricity</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=87&amp;t=1">What is the United States' share of world energy consumption?</a></li>
								<li><a href="/tools/faqs/faq.php?id=447&amp;t=1">How much energy does the world consume by each energy end-use sector?</a></li>
								<li></li>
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

