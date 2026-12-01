<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Natural gas prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Natural gas prices and the two major components of the delivered price: the commodity cost and natural gas transmission and delivery.'; // Page description 
    $pageKeywords = 'natural gas, natgas, natural gas prices'; // Define keywords for search engines 
    $pageSection =  'natgas-prices'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p class="list-header">The price that consumers pay for natural gas has two main components, which include various taxes and fees: <sup>1</sup></p>
						<ul>
						  <li>Commodity cost&mdash;The cost of the natural gas itself, either as produced natural gas or as natural gas purchased at a market trading hub or under a contract by marketers and utilities.</li>
						  <li>Transmission and distribution costs&mdash;The costs to move the natural gas by pipeline from where it is produced or stored to local natural gas distribution utilities and the cost to deliver it to consumers.</li>
						</ul>
						
						<p>The shares of these two cost components vary according to natural gas market conditions.</p>

						<h2>Average natural gas prices in the United States</h2>

						<p class="list-header">Retail prices for natural gas can vary greatly between states and cities. The differences are a result of six major factors:</p>
						<ul>
						  <li>Distance from where natural gas is produced or stored</li>
							 <li>Availability and capacity of transmission pipelines to move natural gas from producing areas, storage facilities, and trading hubs to distribution hubs</li>
							 <li>Volumes and characteristics (such as timing and volatility) of consumer demand</li>
							 <li>Costs of distribution, taxes, and other charges</li>
							 <li>State regulations</li>
							 <li>Availability of competing suppliers</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="average-wellhead-citygate-residential-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#average-wellhead-citygate-residential-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide wide">
								<div class="article-chart map" id="average-annual-residential-natgas-prices-by-state"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#average-annual-residential-natgas-prices-by-state"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>How can residential natural gas consumers reduce their natural gas bills?</h2>

						<p class="list-header">Consumers can reduce their natural gas bills in several ways:</p>
						<ul>
							<li>Shop for lower-priced natural gas if <a href="natural-gas/customer-choice-programs.php">customer choice programs</a> are available.</li>
							<li>Participate in a local natural gas utility's yearly budget plan (if available) to spread natural gas bills evenly throughout the year.</li>
							<li>Check natural gas <a href="https://energy.gov/energysaver/furnaces-and-boilers">space-heating equipment</a> for efficient operation.</li>
							<li>Lower <a href="https://energy.gov/energysaver/thermostats">building thermostat settings</a>, especially when buildings are unoccupied.</li>
							<li>Obtain an <a href="https://energy.gov/energysaver/home-energy-audits">energy audit</a> to identify other ways to reduce energy consumption.</li>
						</ul>
						 
						<p class="list-header">Federal government programs provide grants to state government agencies for energy assistance to households that have limited budgets:</p>
						<ul>
							<li><a href="https://liheapch.acf.hhs.gov/">Low Income Home Energy Assistance Program (LIHEAP)</a> distributes funds to states to help low-income households pay heating bills.</li>
							<li><a href="https://www.energy.gov/eere/wap/how-apply-weatherization-assistance">Weatherization Assistance Program</a> provides grants to states, territories, and some Indian tribes to improve the energy efficiency of the homes of low-income families.</li>
						</ul>

						<p>Additional state energy assistance and fuel fund programs may be available to help households pay energy bills during winter emergencies. Consumers can find out if they qualify for assistance in their states by contacting the state public utility or service commission or by contacting the local natural gas utility.</p>

						<div class="footnotes"><p><sup>1</sup> Unless otherwise indicated, prices are <a href=" /tools/glossary/index.php?id=Nominal price ">nominal prices</a> or prices that have not been adjusted to remove the effect of changes in the purchasing power of the U.S. dollar. Prices that are adjusted for changes in the purchasing power of the U.S. dollar are identified as <a href=" /tools/glossary/index.php?id=Real price">real prices</a>.</p></div>
						
						<p><em>Last updated: December 21, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/naturalgas/weekly/">Natural Gas Weekly Update</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#naturalgas">Natural gas (monthly and annual data)</a></li>
								<li><a href="/naturalgas/data.php#prices">Natural gas prices</a></li>
								<li><a href="/outlooks/steo/report/natgas.php">Short-Term Energy Outlook: Natural Gas</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=natural gas">Articles on natural gas</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="hydrocarbon-gas-liquids/prices-for-hydrocarbon-gas-liquids-propane.php">Propane prices</a></li>
								<li><a href="heating-oil/prices-and-outlook.php">Heating oil prices</a></li>
								<li><a href="electricity/prices-and-factors-affecting-prices.php">Factors affecting electricity prices</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=43&amp;t=8">What are the major factors affecting natural gas prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=8">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=448&amp;t=8">Does EIA have energy consumption and price data for cities, counties, or by zip code? </a></li>
								<li><a href="/tools/faqs/faq.php?id=967&amp;t=8">Does EIA have projections for energy production, consumption, and prices for individual states?</a></li>
								<li><a href="/tools/faqs/faq.php?id=13&t=5">Are prices published by EIA adjusted for inflation?</a></li>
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



