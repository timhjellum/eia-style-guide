<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Factors affecting heating oil prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The major factors that affect heating oil prices.'; // Page description 
    $pageKeywords = 'heating oil, heating oil prices'; // Define keywords for search engines 
    $pageSection =  'heating-factors-prices'; // e.g. about or petroleum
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
                    <?php include('includes/factors-affecting-heating-oil-prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Why do heating oil prices fluctuate?</h2>
						
						<p class="list-header">Heating oil prices fluctuate for a variety of reasons, including:</p>
						<ul>
							<li><strong>Heating oil demand is seasonal.</strong> Even when crude oil prices are stable, home heating oil prices  tend to rise in the winter&mdash;October through March&mdash;when demand for heating oil is highest. A homeowner in the Northeast might use 850 gallons to 1,200 gallons of heating oil during a typical winter and consume very little during the rest of the year.
							</li>
							<li><strong>The cost of crude oil changes.</strong> Worldwide supply and demand determine <a href="oil-and-petroleum-products/prices-and-outlook.php">crude oil prices</a>. Demand varies, depending on factors such as the economy and the weather. Weather and geopolitical events can affect crude oil supply. The amount of crude oil that members of the <a href="/tools/glossary/index.php?id=O#opec">Organization of the Petroleum Exporting Countries</a> (OPEC) produce can also affect crude oil prices</a>.</li>
							
							<li><strong>Competition in local markets varies.</strong> The number of heating oil suppliers in a region can affect price competition in that region. Heating oil prices and service offerings can vary substantially in places with fewer suppliers compared with areas that have a large number of competing suppliers. Consumers in rural locations that have fewer competitors may pay higher prices for heating oil.
							</li>
							<li><strong>Regional operating costs can vary.</strong> The cost of delivering heating oil to remote locations can also affect heating oil prices. The cost of doing business can vary substantially depending on the area of the country where the dealer is located.</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Heating oil prices generally follow crude oil prices.</p>
								</div>
							</div>
							<div class="article-image-slide wide">
								<div class="article-chart" id="average-monthly-heating-crude"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#average-monthly-heating-crude"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>What causes large increases in heating oil prices?</h2>

						<p>Home heating oil prices can sometimes increase dramatically, especially during cold weather and winter storms. A large cold weather system can affect supply, demand, and prices. People are typically using more fuel at the same time that a winter storm interrupts the delivery systems.</p>

						<p>Increases in consumption can draw down the amount of heating oil in storage much faster than it can be replenished, and refineries may not be able to keep up with demand. Wholesale buyers may bid up prices for available product if they think that supplies are not adequate to cover short-term customer demand.</p>

						<p>In the Northeast, for example, additional supplies of heating oil might come from other parts of the United States or the world, such as the U.S. Gulf Coast or Europe. Transporting heating oil from these sources to the Northeast is expensive, and delivery can take several weeks. During that time, storage inventories may drop further, buyers' anxiety about available short-term supply may rise, and prices may increase&mdash;sometimes sharply&mdash;until new supply arrives.</p>
						
						<p><em>Last updated:  October 19, 2023, with data available at the time of update.</em></p>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in heating oil section; this is shared across heating oil pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/heatingoilpropane/">Heating Oil and Propane Update</a></li>
								<li><a href="/dnav/pet/pet_pri_wfr_a_EPD2F_prs_dpgal_w.htm">Residential heating oil prices (winter)</a></li>
								<li><a href="/outlooks/steo/data/browser/#/?v=8&f=M&s=0&start=201701&end=202312&map=&maptype=0&ctype=linechart&linechart=D2RCAUS">Short-Term Energy Outlook: Heating oil retail price</a></li>
								<li><a href="/outlooks/steo/winter_outlooks.php">Short-Term Energy Outlook: Winter Fuels Outlook</a></li>
								<li><a href="/finance/markets/crudeoil/">What Drives Crude Oil Prices?</a></li>
								<li><a href="/finance/markets/products">What Drives Petroleum Product Prices?</a></li>
								<li><a href="/todayinenergy/index.php?tg= heating oil">Articles on heating oil</a></li>
								
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Where our oil comes from</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=5">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=867&amp;t=5">What can I expect to pay for heating this winter?</a></li>
								<li><a href="/tools/faqs/index.php#prices">Prices FAQs</a></li>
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

