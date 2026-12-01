<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Uses of hydrocarbon gas liquids - propane in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How propane demand changes during the year, and propane consumption in homes for heating and other uses.'; // Page description 
    $pageKeywords = 'propane, heating, water heating, heating fuels'; // Define keywords for search engines 
    $pageSection =  'hgl-consumption'; // e.g. about or petroleum
	$pageSectionTab =  'in-depth'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/uses-of-hydrocarbon-gas-liquids-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<p>Propane is the <a href="/tools/glossary/index.php?id=Hydrocarbon%20gas%20liquids">hydrocarbon gas liquid (HGL)</a> that many consumers may be familiar with or most likely consume directly. Consumer-grade propane sold as a fuel contains a minimum of 90% propane by volume. The remaining volume may include other hydrocarbon gas liquids. This product mixture is sometimes labeled LPG (liquid petroleum gas). Propane is an important fuel for some residential consumers and farmers and has distinct patterns in demand related to seasonal changes and other influences.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="propane-consumption-by-end-use-sector"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#propane-consumption-by-end-use-sector"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>The residential sector is top consumer of consumer-grade propane. Residential propane consumption is highest in the winter, mostly for space heating, and generally occurs in non-urban areas where other heating fuels (electricity, heating oil, natural gas, and wood fuels) are limited or expensive. Propane is also used throughout the year for water heating, cooking, and clothes drying. According to the <a href="/consumption/residential/data/2020/index.php?view=consumption">2020 <em>Residential Energy Consumption Survey</em></a>, about 11 million U.S. households <a href="/consumption/residential/data/2020/hc/pdf/HC 1.1.pdf">used propane as a major fuel</a> and about 42 million U.S. households used propane for outdoor grilling.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="residential-propane-consumption-by-end-use"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#residential-propane-consumption-by-end-use"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="residential-propane-consumption-by-census-region"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#residential-propane-consumption-by-census-region"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>The commercial sector shares the same propane uses as the residential sector, although in much smaller quantities overall. Some businesses in commercial and industrial sectors also use propane as fuel for forklifts and other equipment in construction, factories, and warehouses.</p>

						<p>The industrial sector includes the petrochemical industry and the agricultural sector. The petrochemical industry is generally flexible in its use of propane and tends to buy propane during the spring and summer when, because of lower  demand from other sectors, prices for propane are usually lower.</p>

						<p>Agricultural demand for propane generally has two peaks: in the late summer and early autumn after the harvest and again during the peak of winter. The late summer/early autumn rise in demand is mainly related to drying grain crops such as corn. If corn harvests are large and the weather is wet, propane demand may surge, as it did in the autumn and winter of 2013. Farmers also use propane to heat livestock housing and greenhouses. If the weather is cold and their onsite propane storage is insufficient, this additional demand from farmers can be significant.</p>

						<p>The transportation sector accounts for the smallest share of total U.S. propane consumption&mdash;less than 1% in 2022. Most of this propane use is by operators of vehicle fleets, such as delivery companies, utility companies, government agencies, and public transit agencies. Total transportation sector propane demand is generally flat throughout the year.</p>
						
						<p><em>Last updated: December 26, 2023.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Hydrocarbon Gas Liquids Explained section; this is shared across HGL pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/petroleum.php">U.S. petroleum flow (diagram)</a></li>
<li><a href="/totalenergy/data/monthly/pdf/flow/petroleum_2022.pdf">U.S. petroleum products consumption by source and sector (diagram)</a></li>
								<li><a href="/dnav/pet/pet_cons_psup_a_EPLLPA_VPP_mbbl_m.htm">Product supplied (consumption) of propane</a></li>
								<li><a href="/consumption/residential/">Residential Energy Consumption Survey</a></li>
								<li><a href="/state/seds/seds-data-complete.php?sid=US#Consumption">State-level data on HGL consumption by sector</a></li><li><a href="/outlooks/steo/report/us_oil.php">Short-Term Energy Outlook for petroleum products</a></li>
								<li><a href="/todayinenergy/index.php?tg=propane">Articles on propane</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="us-energy-facts/ ">U.S. energy facts</a></li>
								<li><a href="natural-gas/">Natural gas</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=5">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=169&t=5">Why am I being charged more for propane than the price on EIA’s website?</a></li>	
								<li><a href="/tools/faqs/faq.php?id=44&amp;t=5">Does EIA have energy consumption and price data for cities, counties, or by zip code?</a></li>
								<li><a href="/tools/faqs/faq.php?id=967&amp;t=5">Does EIA have projections for energy production, consumption, and prices for individual states?</a></li>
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

