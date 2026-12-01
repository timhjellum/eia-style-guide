<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'U.S. energy facts explained - consumption and production'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'U.S. energy supply by types of energy sources and energy consumption by transportation, industrial, commercial, residential, and electric power sectors.'; // Page description 
    $pageKeywords = 'energy, U.S. energy consumption, U.S. energy production'; // Define keywords for search engines 
    $pageSection =  'facts'; // e.g. about or petroleum
	$pageSectionTab =  'consumption-production'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/us-energy-facts-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>The energy mix</h2>

						<p>The United States uses and produces many different types and <a href="https://www.eia.gov/energyexplained/what-is-energy/sources-of-energy.php">sources of energy</a>, which can be grouped into general categories:</p>

						<ul>
							<li><a href="https://www.eia.gov/tools/glossary/index.php?id=Primary%20energy">Primary</a> energy sources include fossil fuels (<a href="https://www.eia.gov/energyexplained/oil-and-petroleum-products/">petroleum</a>, <a href="https://www.eia.gov/energyexplained/natural-gas/">natural gas</a>, and <a href="https://www.eia.gov/energyexplained/coal/">coal</a>), <a href="https://www.eia.gov/energyexplained/nuclear/">nuclear energy</a>, and <a href="https://www.eia.gov/energyexplained/renewable-sources/">renewables</a>.</li>
							<li>Secondary energy sources, such as <a href="https://www.eia.gov/energyexplained/electricity/">electricity</a> or <a href="https://www.eia.gov/energyexplained/hydrogen/">hydrogen</a>, are produced from primary energy.</li>
							<li><a href="https://www.eia.gov/energyexplained/renewable-sources/">Renewable</a> energy sources are naturally replenished sources, such as solar energy.</li>
							<li><a href="https://www.eia.gov/tools/glossary/index.php?id=nonrenewable_fuels">Nonrenewable</a> energy sources are mined or extracted from the earth, such as crude oil.</li>
							<li><a href="https://www.eia.gov/tools/glossary/index.php?id=Fossil%20fuel">Fossil fuels</a> formed underground from decayed organic material.</li>
					</ul>


					<h2>Measuring consumption and production</h2>

					<p>Energy sources are measured in different physical <a href="https://www.eia.gov/energyexplained/units-and-calculators/">units</a>:</p> 
					
						<ul>
							<li>Liquid fuels in barrels or gallons</li>
							<li>Natural gas in cubic feet</li>
							<li>Coal in short tons</li>
							<li>Electricity in kilowatts and kilowatthours</li>
					</ul>

					<p>In the United States, the <a href="https://www.eia.gov/energyexplained/units-and-calculators/british-thermal-units.php">British thermal unit (Btu)</a>, a measure of heat energy, is commonly used for comparing different types of energy to each other. We measure <a href="https://www.eia.gov/totalenergy/data/browser/">total U.S. primary energy consumption</a> in Btus.</p>

						
					
						<p class="list-header"><strong>Energy-use sectors</strong></p>
						<p>We break energy consumption down into five energy-use sectors:<sup>1</sup>

						<ul>
							<li>Electric power</li>
							<li>Transportation</li>
							<li>Industrial</li>
							<li>Residential</li>
							<li>Commercial</li>
						</ul>
						
						<p>The <a href="/tools/glossary/index.php?id=Electric power sector">electric power sector</a> generally accounts for most U.S. <a href="/totalenergy/data/browser/index.php?tbl=T07.01#/?f=A">utility-scale electricity generation</a>, which it sells to the other end-use sectors. Utility-scale electricity generation includes generation from power plants with at least one megawatt of <a href="electricity/electricity-in-the-us-generation-capacity-and-sales.php">electric generation capacity</a>.</p>

						<p class="list-header"><strong>End-use sectors</strong></p>

						<p>The transportation, industrial, residential, and commercial sectors are called <em><a href="https://www.eia.gov/tools/glossary/index.php?id=end-use_sectors">end-use sectors</a></em> because they consume primary energy and electricity produced by and purchased from the electric power sector. We collect data on <a href="https://www.eia.gov/totalenergy/data/monthly/index.php#consumption">how much energy each sector uses</a> every year.</p>

					
						<p><a href="use-of-energy/">Total energy consumption</a> by the end-use sectors includes:</p>
						<ul>
							<li>Primary energy use</li>
							<li>Purchased electricity</li>
							<li>Electrical system energy losses (<a href="/totalenergy/data/flow-graphs/electricity.php">energy conversion and other losses</a> associated with generating, transmitting, and distributing purchased electricity)</li>
							<li><a href="/totalenergy/data/monthly/pdf/sec2_n.pdf">Other energy losses</a></p>
					</ul>

					
<p class="list-header"><strong>Energy consumption by sector</strong></p>


						<p>The energy sources each sector primarily uses vary widely. For example, petroleum is the primary fuel in the transportation sector's energy consumption mix, but petroleum accounts for almost none of the electric power sector's primary energy consumption. You can find more information in our <a href="https://www.eia.gov/totalenergy/data/monthly/">Monthly Energy Review</a> on related topics, such as:</p>

						<ul>
							<li>The types and amounts of primary energy sources consumed in the United States</li>
							<li>The amounts of primary energy consumed by the electric power sector and the energy end-use sectors</li>
							<li>Sales of electricity by the electric power sector to the energy end-use sectors</li>
					</ul>

						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="us-energy-facts/images/consumption-by-source-and-sector.png" alt="U.S. Primary Energy Consumption by Source and Sector graphic. Shares by source in 2024: Petroleum 38%, Natural Gas 36%, Renewable Energy 9%, Coal 8%, Nuclear Electric Power 9%. Shares by sector: Transportation 38%, Industrial 35%, Residential 15%, and Commercial 13%">
								</div>
								<p class="click-to-enlarge"><a href="us-energy-facts/images/consumption-by-source-and-sector.pdf" alt="U.S. Primary Energy Consumption by Source and Sector graphic. Shares by source in 2024: Petroleum 38%, Natural Gas 36%, Renewable Energy 9%, Coal 8%, Nuclear Electric Power 9%. Shares by sector: Transportation 38%, Industrial 35%, Residential 15%, and Commercial 13%"><span class="ico magnify"></span>Click to enlarge diagram and see extended chart notes</a></p>
							</div>
						</div>						
												
						<!---  SUPPRESS <div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="primary-consumption-by-major-source" alt="A flow chart showing historical U.S. energy consumption by major energy source from 1950 through 2024.">
								</div>	
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#primary-consumption-by-major-source"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>/!--->
							
												
						<h2>U.S. energy production and consumption</h2>

						<p>In the 1950s, U.S. total annual <a href="/totalenergy/data/browser/index.php?tbl=T01.01#/?f=A&start=1949&end=2023&charted=4-14">energy production and total annual energy consumption</a> were similar. In the following decades, total primary consumption exceeded total primary energy production, particularly from 1990–2010. However, since 2019 total energy production has been greater than consumption in the United States.</p>


						<p><a href="/totalenergy/data/browser/index.php?tbl=T01.02#/?f=A&start=1949&end=2023&charted=5-14">Fossil fuels</a>&mdash;petroleum, natural gas, and coal&mdash;account for most total U.S. primary energy production. <a href="https://www.eia.gov/energyexplained/renewable-sources/types-and-usage.php">Renewable energy</a> and <a href="https://www.eia.gov/energyexplained/nuclear/nuclear-power-plants.php">nuclear electric power</a> generally have similar shares of total energy production.</p>


						<h2>Historical U.S. energy consumption and production</h2>
						
						<p>Fossil fuels have dominated the U.S. energy mix for more than 100 years, but <a href="/todayinenergy/detail.php?id=56980">the mix has changed over time</a>.<sup>2</sup></p>

				
<p class="list-header"><strong>Petroleum</strong></p>


						<p><a href="/totalenergy/data/browser/index.php?tbl=T01.03#/?f=A&start=1949&end=2023&charted=3-13">Petroleum's share of total U.S. energy consumption</a> peaked in the 1970s. In 1978, total petroleum consumption was about 49%, or 37.9 quadrillion British thermal units (quads) of total U.S. energy consumption. U.S. petroleum consumption decreased in 2020 during the COVID-19 pandemic and increased in subsequent years as the economy returned to pre-pandemic activity. In 2025, petroleum's share of total U.S. energy consumption was about 38% (35.9 quads).</p>

				
<p class="list-header"><strong>Crude oil</strong></p>


						<p><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Annual crude oil production</a> generally decreased between 1970 and 2008. The trend reversed in 2009, and crude oil production reached a record high in 2025. More cost-effective oil well drilling and production technologies, notably in tight oil and shale deposits, have helped to drive increases in annual crude oil production. U.S. total annual crude oil production was lower in 2020 and 2021, in part, because of the COVID-19 pandemic’s effect on U.S. petroleum product demand. Total annual U.S. crude oil production increased post-pandemic as U.S. oil producers responded to increased U.S. and world petroleum demand and oil prices.</p>



<p class="list-header"><strong>Natural gas</strong></p>


						<p><a href="natural-gas/use-of-natural-gas.php">Natural gas consumption</a> has increased both in amount and share of U.S. energy consumption. In 1950, natural gas consumption was about 18% (5.97 quads) of total U.S. primary energy consumption, and in 2025, natural gas consumption was about 36% (34.6 quads) of total U.S. primary energy consumption. U.S. annual <a href="natural-gas/where-our-natural-gas-comes-from.php">dry natural gas production</a> has exceeded U.S. annual natural gas consumption in both <a href="https://www.eia.gov/todayinenergy/detail.php?id=40833">volume and heat content</a> since 2017. More efficient natural gas and oil well drilling and production techniques have resulted in increased natural gas production from shale and tight geologic formations. The higher production generally contributed to lower U.S. <a href="natural-gas/prices.php">natural gas prices</a> through 2020, which, in turn, contributed to higher natural gas consumption by the electric power and industrial sectors.</p>

					
<p class="list-header"><strong>Natural gas liquids</strong></p>


						<p>Annual <a href="/tools/glossary/index.php?id=Natural gas plant liquids (NGPL)">natural gas plant liquids (NGPL)</a> production has generally increased since 2005&mdash;coinciding with increases in natural gas production&mdash;and reached a record high in 2025. Of all U.S. <a href="hydrocarbon-gas-liquids/where-do-hydrocarbon-gas-liquids-come-from.php">hydrocarbon gas liquid (HGL)</a> production, NGPLs are produced the most. Annual increases in HGL production since 2008 have contributed to lower HGL prices and to increased U.S. HGL <a href="hydrocarbon-gas-liquids/uses-of-hydrocarbon-gas-liquids.php ">consumption </a> and <a href="hydrocarbon-gas-liquids/imports-and-exports-of-hydrocarbon-gas-liquids.php">exports</a>.</p>

					


					
<p class="list-header"><strong>Renewable energy</strong></p>

						<p><a href="renewable-sources/types-and-usage.php">Renewable energy production and consumption</a> both reached record highs in 2025: production was about 9% (9.2 quads) of total primary energy production, and consumption was about 9% (8.8 quads) of <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.02#/?f=A">total primary energy consumption</a>. These increases have primarily been driven by large increases in <a href="/totalenergy/data/browser/index.php?tbl=T01.02#/?f=A&start=1949&end=2023&charted=10-11">solar and wind energy production</a>.

<p class="list-header"><strong>Coal</strong></p>

					
						<p><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.03#/?f=A">Coal’s share</a> of total U.S. energy consumption declined from about 37% in 1950 to 9% in 2025, largely because the U.S. electric power sector increased its use of other energy sources in place of coal. In terms of coal's total primary energy content, annual U.S. coal consumption peaked in 2005 at about 22.8 quads and production peaked in 1998 at about 24.1 quads. The <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=TA5#/?f=A&start=1991&end=2023&charted=9-8?????">energy content of total annual coal consumption</a> has declined largely because the electric power sector has been shifting to lower-heat-content coal.</p>


						<p class="list-header"><strong>Nuclear energy</strong></p>
						
						<p><a href="https://www.eia.gov/energyexplained/nuclear/us-nuclear-industry.php">Nuclear energy production</a> in commercial nuclear power plants in the United States began in 1957, grew each year through 1990 as the <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T08.01#/?f=A&start=1957&end=2023&charted=0">number of nuclear power plants</a> and nuclear <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T08.01#/?f=A&start=1967&end=2023&charted=1">electricity generation capacity</a> increased, and generally leveled off from 2001 through 2019. Since the 1990s, reactor upgrades and shorter refueling and maintenance cycles at nuclear power plants helped offset some plant retirements. However, from 2013 to 2021, 10 nuclear plants were retired because of economic reasons and competition from other electric-generating technologies (such as natural gas-fired plants) and renewables (such as wind and solar). More recently, the outlook for existing and future nuclear reactors has changed due to significant financial support from the federal government. <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T07.02A#/?f=A&start=1949&end=2023&charted=5">Nuclear electricity generation</a> has increased as a result of two new, large reactors that went into operation in 2023 and 2024.</p>
						
						<div class="footnotes">
						<p>
						<sup>1</sup> U.S. Energy Information Administration, <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, <a href="/totalenergy/data/monthly/#consumption">Energy consumption by sector</a>, Tables 2.1.a and 2.1.b, April 2025, preliminary data.
						<br>
						<sup>2</sup> U.S. Energy Information Administration, <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, <a href="/totalenergy/data/monthly/#summary">Energy Overview</a>, Table 1.2, April 2025, preliminary data.
						</p>
						</div>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in U.S. energy facts section; this is shared across U.S. energy facts pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/">Use of energy in the United States</a></li>
								<li><a href="renewable-sources/">Renewable energy sources</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/totalenergy/">Total U.S. energy data</a></li>
								<li>Estimated Primary Energy Consumption in the United States, Selected Years, 1635-1945 (<a href="https://www.eia.gov/totalenergy/data/monthly/pdf/sec12_24.pdf">pdf</a>) (<a href="https://www.eia.gov/totalenergy/data/monthly/xls/Table_D1.xlsx">xls</a>)</li>
								<li><a href="https://www.eia.gov/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=production/supply">Articles on energy production and supply</a></li>
								<li><a href="/todayinenergy/index.php?tg=consumption/demand">Articles on energy consumption and demand</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

