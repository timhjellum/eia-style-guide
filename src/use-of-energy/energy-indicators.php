<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Use of energy - energy indicators explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Energy indicators - what they are and how used.'; // Page description 
    $pageKeywords = 'energy, energy consumption, energy indicators, energy use per capita, energy use per dollar GDP, real prices, chained dollars'; // Define keywords for search engines 
    $pageSection =  'use-indicators'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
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
                    <?php include('includes/energy-indicators-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>Energy consumption indicators</h2> 
						<p>Energy indicators are metrics that help analysts, policy makers, and researchers understand how energy <a href="us-energy-facts/">consumption</a> changes over time and compare changes in geographic regions, types of end user, or types of end use. For example, with the right amount of data, energy consumption indicators can assess how energy consumption changes after new technology, <a href="use-of-energy/efficiency-and-conservation.php">energy efficiency programs, or energy conservation efforts </a> are introduced. These examples are just a few ways that you can use energy indicators to analyze energy markets.</p>
						<p>Energy indicators can explore trends in total energy consumption or in a specific end-use sector or subsector. The four end-use sectors are <a href="use-of-energy/commercial-buildings.php ">commercial</a>, <a href=" use-of-energy/industry.php">industrial</a>, <a href="use-of-energy/homes.php">residential</a>, and <a href=" use-of-energy/transportation.php">transportation</a>. Depending on data availability and the purpose of the analysis, the energy indicator could include total end-use energy consumption for one of the end-use sectors or energy consumption for a fuel's specific purpose within an end-use sector, among other options. </p>
						<h2>Types of indicators</h2>
						<p>Energy indicators have three major categories: absolute value, a ratio, or an index. The energy indicator you use will depend on the scope of your analysis, your purpose, and the data availability. </p>
						<h3>Type 1: Absolute value indicator</h3>
						<p>An absolute value is the easiest indicator to develop because it requires only energy consumption data—for example, energy consumption in the commercial sector. In addition to being easy to use, it can also be valuable to highlight where you should explore more. For example, you might notice an unexpected change from a long-run trend or a lack of a change following the start of new energy efficiency or conservation programs. </p>
						<p>The benefits of the absolute value indicator hint at the limitations of the indicator. The absolute value indicator lacks context about why changes occur. Using the commercial sector example, reduced energy consumption could be due to a new energy efficiency or conservation program, an economic downturn, or mild winter or summer weather that require less energy-intensive heating and air conditioning. For example, from the absolute indicator alone, we don't know why Texas total energy consumption decreased between 2000 and 2010 then increased between 2010 and 2020.</p>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide wide">
								<div class="article-chart" id="energy-indicators-absolute"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#energy-indicators-absolute"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h3>Type 2: Ratio indicator</h3>
						<p>Ratios are commonly used energy indicators that divide energy data by non-energy data, such as population or economic output or activity, which you can use to draw inferences. Common ratio indicators of energy intensity are energy consumption per person (per capita) and by dollar of <a href=" /tools/glossary/index.php?id=Gross%20domestic%20product%20(GDP)">GDP</a>. Energy analysts often look at ratios for economy-wide energy consumption and for energy consumption in each of the four end-use sectors. Although these indicators provide more context than the absolute value indicators, they probably won't completely explain why energy consumption changes at the economy or sector-wide levels. To better understand the cause, you could construct a more detailed ratio by using a lower level of aggregation of data. For example, you could calculate energy consumption for space heating in the residential sector per floor area and adjust for <a href="units-and-calculators/degree-days.php">heating degree days</a>. This type of detailed ratio indicator is a typical energy efficiency indicator. </p>
						<p>When working with ratio indicators, use physical-based measures of activity (such as tons of steel produced) instead of value-based measures (such as value-added in the steel industry) when possible. Outside factors unrelated to energy consumption (such as inflation or trade) could affect value-based measures. If you use value-based measures, use inflation-adjusted indicators, such as <a href="/tools/glossary/index.php?id=Real%20dollars">real</a> GDP, when evaluating the energy consumption ratios across time. For example, despite an absolute increase in total annual energy consumption in 2020 from 2000 in Texas, the state had less energy consumption per unit of real GDP in Texas in 2020 than in 2000.</p>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide wide">
								<div class="article-chart" id="energy-indicators-ratio"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#energy-indicators-ratio"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h3>Type 3: Index indicator</h3>
						<p>Index indicators build on ratio indicators to determine the change over time in energy consumption per unit of non-energy data, such as population or economic activity. Index indicators divide all years by a base year. This method allows you to compare variables across time as well as compare a number of index indicators. For example, you can use the index indicator to show the magnitude of changes in the ratio indicator.</p>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide wide">
								<div class="article-chart" id="energy-indicators-index"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#energy-indicators-index"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Indicator levels</h2> 
						<p>You can create and analyze three types of indicators&mdash;absolute value, ratio, and index&mdash;at various levels of disaggregation. Each level tells a different part of the energy story. Aggregate indicators, which include the ratio of energy consumption and GDP or population, are common because the data required are typically available across time and geographic regions. Although aggregate indicators will help you track change over time or compare geographic regions (states, census regions, or countries), these indicators cannot explain why the changes occurred. Often when considering energy intensities, the changes that occur over time or across geographic regions are likely due to structural change or differences rather than changes in energy efficiency or conservation. A decrease in energy intensity across time could be due to a shift from more energy-intensive manufacturing to less energy-intensive manufacturing or a switch away from manufacturing altogether. An increase in energy intensity could happen if incomes for a large portion of the population rose, resulting in more private vehicle use and less public transportation or walking and biking.</p>
						<p>The <a href="https://iea.blob.core.windows.net/assets/6862080c-8614-494e-a8aa-52c3c0d4291b/IEA_EnergyEfficiencyIndicatorsFundamentalsonStatistics.pdf">International Energy Agency</a> lists four indicator levels. As you move down the indicator levels, the data requirements increase but so does the ability to explain key changes in energy consumption and provide policy-relevant analysis. You can also apply the general principles of the four indicator levels to analyze energy production and expenditures.</p>
						<h3>Level 1: Total energy consumption</h3> 
						<p>A common indicator at this level is the ratio of energy consumption to GDP; however, you could use other macroeconomic indicators, such as population. These indicators are commonly used because the data they need are often easily available, but they do not provide details about why energy consumption changes over time or is different across geographic regions. </p>
						<h3>Level 2: Energy consumption by end-use sector</h3>
						<p>When analyzing energy consumption by end-use sector, use sector-specific physical or value-based measures of activity to develop ratio or index indicators. When data are available, evaluate both physical and monetary units. An example of a physical unit is the number of residential households you use to develop the ratio indicator of residential energy consumption per household. An example of a value-based unit is the industrial sector dollar of value added, which you can use to create the ratio indicator of industrial sector electricity consumption per dollar of value added. </p>
						<h3>Level 3: Energy consumption by end-use subsector</h3>
						<p>Each end-use sector is made up of many subsectors. Analyzing the subsectors can help you better understand the changes you see when analyzing the entire end-use sector. For example, several <a href="use-of-energy/industry.php">industrial subsectors</a> (such as basic chemicals, refining, and iron and steel) are more energy intensive than other subsectors. As a country shifts either to more energy-intensive industries or away from these industries, the shift will affect the overall energy consumption for the industrial sectors. Looking at energy consumption by subsector will help you better understand how energy consumption within the sector is changing and may provide high-level insights on how energy efficiency and conservation programs are working </p>
						<h3>Level 4: Energy consumption by appliance, physical process, or energy service within an end-use sector</h3>
						<p>Analysis at this level results in the clearest picture of how energy efficiency and conservation programs affect energy consumption. However, data at this level are not always available. Examples of analysis you can conduct at this level are electricity consumption by refrigerators within the residential sector or diesel consumption by buses per passenger mile within the transportation sector.  </p>
						<p>When data are available, calculate indicators from the most detailed level possible and then aggregate up to help explain the changes in higher-level indicators. You often need several indicators to develop a holistic picture of energy consumption.</p>
						<h2>Production and expenditure energy indicators</h2>
						<p>Energy indicators and the types and levels of indicators discussed above are not limited to energy consumption. You can apply these concepts to energy production and energy expenditures. Examples of energy production indicators include the amount of oil extracted from a single well or the <a href="/electricity/data/browser/#/topic/3?agg=2,0,1&fuel=vtvv&geo=g&sec=g&linechart=ELEC.CONS_EG.NG-US-99.M&columnchart=ELEC.CONS_EG.COW-US-99.M&map=ELEC.CONS_EG.COW-US-99.M&freq=M&start=200101&end=202210&ctype=linechart&ltype=pin&rtype=s&maptype=0&rse=0&pin="> amount of natural gas used to produce electricity</a>. <a href="/totalenergy/data/browser/index.php?tbl=T01.07#/?f=A&start=1949&end=2021&charted=5">Energy expenditure indicators </a> can quantify energy costs for end users or the costs to produce or transform energy. </p>

						<p><em>Last reviewed: July 16, 2023.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in use of energy section; this is shared across use of energy pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/">Monthly Energy Review</a></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/total_energy_2023.pdf">U.S. energy consumption by source and sector</a></li>
								<li><a href="/totalenergy/data/flow-graphs/total-energy.php">U.S. energy flow</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20consumption">Articles on energy consumption</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="renewable-sources/">Renewable energy sources</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								
								<li><a href="use-of-energy/efficiency-and-conservation.php">Energy efficiency and conservation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=87&amp;t=1">What is the United States’ share of world energy consumption?</a></li>
								<li><a href="/tools/faqs/faq.php?id=447&amp;t=1">How much energy is consumed in the world by each energy end-use sector?</a></li>
								<li><a href="/tools/faqs/faq.php?id=33&amp;t=6">How much oil is consumed in the United States?</a></li>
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

