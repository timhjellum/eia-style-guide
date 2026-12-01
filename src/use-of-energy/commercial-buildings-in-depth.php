<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Use of energy in commercial buildings in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and amounts of electricity use in commercial buildings'; // Page description 
    $pageKeywords = 'energy consumption, buildings, energy consumption in buildings, commercial buildings, CBECS, Commercial Buildings Energy Consumption Survey'; // Define keywords for search engines 
    $pageSection =  'use-commercial'; // e.g. about or petroleum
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
                    <?php include('includes/commercial-buildings-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						
						<h2>Energy use intensity in U.S. commercial buildings has decreased&mdash;efficiency has increased&mdash;over time</h2>
						
						<p>According to the <a href="/consumption/commercial/"><em>2018 Commercial Buildings Energy Consumption Survey</em></a> (CBECS), total floorspace in U.S. commercial buildings grew between 2012 and 2018, but energy consumption (use of energy in the buildings) did not. In addition, the number of both <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.10#/?f=A&start=2000&end=2022&charted=32-10">heating-degree days (HDD)</a> and <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.11#/?f=A&start=200001">cooling-degree days (CDD)</a> were higher nationally and in most regions of the country in 2018. Although the winter was generally colder and the summer was generally warmer in 2018 than in 2012, the lower consumption per square foot of building floorspace—or energy intensity—in 2018 suggests that the efficiency of energy use in <a href="/consumption/commercial/building-type-definitions.php">commercial buildings</a> likely increased between 2012 and 2018.</p>

						<p>The 2018 CBECS data show a 12% decrease in the average gross energy-use intensity in all U.S. commercial buildings, from 80,000 British thermal units (Btu) per square foot in 2012 to 70,400 Btu per square foot in 2018. Between 2012 and 2018, electricity-use intensity decreased 14% and natural gas use-intensity decreased 11%.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="commercial-bldgs-intensity-trend"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#commercial-bldgs-intensity-trend"> <span class="ico magnify"></span>Click to enlarge</a></p> 
							</div>
						</div>

						<H2>Energy intensity decreased in several U.S. commercial building types between 2012 and 2018</H2>

						<p>The average energy-use intensity of several <a href="/consumption/commercial/building-type-definitions.php">commercial building types</a> in the United States was lower in 2018 than in 2012. The most significant decreases in energy intensity between 2012 and 2018 occurred in education, inpatient healthcare, and office buildings. The 16% decrease in energy intensity in inpatient healthcare buildings was the largest percentage change of any building type. Despite this decrease in energy intensity, inpatient healthcare buildings were still among the most energy-intensive buildings, along with food sales and food service buildings. Warehouses were the most numerous and had the most floorspace of commercial buildings in 2018, but they were among the least energy-intensive building types, along with vacant buildings and buildings used for religious worship.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="commercial-buildings-types-intensity"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#commercial-buildings-types-intensity"> <span class="ico magnify"></span>Click to enlarge</a></p> 
							</div>
						</div>

						
						
						<p><em>Last updated: June 29, 2023, with most recent data available.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in use of energy section; this is shared across use of energy pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/consumption/commercial/">Commercial Buildings Energy Consumption Survey (CBECS)</a></li>
                                <li>2018 Commercial Buildings Energy Consumption Survey, <EM>Consumption and Expenditures Highlights</EM> <a href="https://www.eia.gov/consumption/commercial/data/2018/pdf/CBECS%202018%20CE%20Release%202%20Flipbook.pdf">PDF</a> <a href="/consumption/commercial/data/2018/ppt/CBECS%202018%20CE%20Release%202%20Flipbook.pptx">PPT</a></li>
                                <li><a href="/totalenergy/data/monthly/index.php#consumption">Energy consumption by sector (historical data)</a></li>
                                <li><a href="https://www.energy.gov/eere/buildings/building-technologies-office">U.S. Department of Energy: Buildings Technology Office</a></li>
                                <li><a href="/todayinenergy/index.php?tg=CBECS%20(Commercial%20Buildings%20Energy%20Consumption%20Survey)">Articles on Commercial Buildings Energy Consumption Survey</a></li>
                                <li><a href="/todayinenergy/index.php?tg=buildings">Articles on buildings</a></li>
                                <li><a href="/todayinenergy/index.php?tg=%20consumption">Articles on energy consumption</a></li>

							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="electricity/use-of-electricity.php">Use of electricity</a></li>
								<li><a href="natural-gas/use-of-natural-gas.php">Use of natural gas</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=86&amp;t=1">How much energy is consumed in U.S. residential and commercial buildings?</a></li>
								<li><a href="/tools/faqs/faq.php?id=97&amp;t=3">How much electricity does an American home use?</a></li>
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

