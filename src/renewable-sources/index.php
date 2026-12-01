<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Renewable energy explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and sources of renewable energy and contribution of renewable energy to U.S. energy supply since 1776.'; // Page description 
    $pageKeywords = 'renewable energy, hydro, hydroelectric, hydropower, geothermal, geothermal energy, biomass, bioenergy, solar, solar energy, wind, wind energy, wind power, biofuels, ethanol, biodiesel'; // Define keywords for search engines 
    $pageSection =  'renewable-sources'; // e.g. about or petroleum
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
                    <?php include('includes/renewable-sources-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is renewable energy?</h2>
						
						<p>Renewable energy is energy from sources that are naturally replenishing but flow-limited; renewable resources are virtually inexhaustible, but they are limited by the availability of the resources.</p>
						
						<p class="list-header">The major types of renewable energy sources are:</p>

						<ul>
							<li><a href="biomass/">Biomass</a>
								<ul>
									<li><a href="biomass/wood-and-wood-waste.php">Wood and wood waste</a></li>
									<li><a href="biomass/waste-to-energy.php">Municipal solid waste</a></li>
									<li><a href="biomass/landfill-gas-and-biogas.php">Landfill gas and biogas</a></li>
									<li><a href="biofuels/">Biofuels</a></li>
								</ul>
							</li>
							<li><a href="hydropower/">Hydropower</a></li>
							<li><a href="geothermal/">Geothermal</a></li>
							<li><a href="wind/">Wind</a></li>
							<li><a href="solar/">Solar</a><br />
							</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="energy-consumption-by-major-source"><?php include('charts/energy-consumption-by-source.inc');?></div>
							</div>
						</div>

						<h2>What role does renewable energy play in the United States?</h2>

						<p>Until the mid-1800s, wood was the source of nearly all the nation's energy needs for heating, cooking, and lighting. From the late 1800s until today, fossil fuels—coal, petroleum, and natural gas—have been the primary sources of energy. Hydropower and wood were the most used renewable energy resources until the 1990s. Since then, U.S. energy consumption from biofuels, geothermal energy, solar energy, and wind energy have increased.</p>

							<p>In 2025, renewable energy provided about 9%, or 8.2 quadrillion British thermal units (quads)&mdash;1 quadrillion is the number 1 followed by 15 zeros&mdash;of total U.S. energy consumption. The <a href="/tools/glossary/index.php?id=Electric%20power%20sector">electric power sector</a> accounted for about 43% of total U.S. renewable energy consumption in 2025, and about 24% of total U.S. <a href="electricity/electricity-in-the-us.php">electricity generation</a> was from renewable energy sources.</p>
				
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="renewable-energy-consumption-major-sources"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#renewable-energy-consumption-major-sources"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Renewable energy can play an important role in U.S. energy security and in reducing greenhouse gas emissions. Using renewable energy can help to reduce energy imports and fossil fuel use, the largest source of U.S. <a href="energy-and-the-environment/where-greenhouse-gases-come-from.php">carbon dioxide emissions</a>. According to projections in the <a href="/outlooks/aeo/"><em>Annual Energy Outlook 2026</em></a> Counterfactual Baseline case, <a href="https://www.eia.gov/outlooks/aeo/data/browser/#/?id=24-AEO2026&region=0-0&cases=cb2026&start=2025&end=2050&f=A&linechart=cb2026-d021826b.31-24-AEO2026&ctype=linechart&sourcekey=0">U.S. renewable energy consumption</a> will continue to increase through 2050. The case generally assumes that current laws and regulations that affect the energy sector, including laws that have end dates, remain unchanged throughout the projection period.</p>

						

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in renewable sources section; this is shared across renewable sources pages -->
                        <?php include('includes/sidenav.inc');?>
					
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/">Monthly Energy Review</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/pdf/flow/total_energy_spaghettichart.pdf">U.S. energy consumption by source and sector</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/pdf/flow/renewable_spaghettichart.pdf">U.S. renewable energy consumption by source and sector</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#renewable">Monthly and annual data on renewable energy</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="http://www.dsireusa.org">Database of State Incentives for Renewables and Efficiency</a></li>
								<li><a href="https://www.afdc.energy.gov/laws">Federal and state laws and incentives for alternative fuels and vehicles</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20renewable">Articles on renewable energy</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy /">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=92&amp;t=4">How much U.S. energy consumption and electricity generation comes from renewable sources?</a></li>
								<li><a href="/tools/faqs/faq.php?id=527&amp;t=4">How much of world energy consumption and production is from renewable energy?</a></li>
								<li><a href="/tools/faqs/index.php#renewables">Renewable energy FAQs</a></li>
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


