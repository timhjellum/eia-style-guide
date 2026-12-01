<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Prices for hydrocarbon gas liquids - propane prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Factors that affect propane prices and how propane prices are related supply and demand for propane.'; // Page description 
    $pageKeywords = 'propane, propane prices, heating fuels'; // Define keywords for search engines 
    $pageSection =  'hgl-prices-propane'; // e.g. about or petroleum
	$pageSectionTab =  'propane'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/prices-for-hydrocarbon-gas-liquids-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Retail propane prices are affected by several factors</h2>
						<p class="list-header">In addition to the factors that affect <a href="hydrocarbon-gas-liquids/prices-for-hydrocarbon-gas-liquids.php">wholesale propane prices</a>, two other major factors affect the retail price for propane:</p>
						<ul>
						  <li>Levels of available supply sources relative to demand</li>
						  <li>Transportation costs</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="propane-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#propane-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="propane-prices-by-region"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#propane-prices-by-region"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Propane supply and demand</h2>
						<p>Propane production is generally consistent throughout the year because it results from crude oil refining and natural gas processing. Propane consumption, on the other hand, is highly seasonal. Propane stocks, or inventories, are generally built up during the spring and summer when consumption is lowest. The stocks are then used to meet propane demand in the autumn and winter when consumption is highest. Production and stocks are supplemented by imports. Wholesale and retail propane prices can increase quickly and significantly when supply sources are insufficient or when they lack the capacity to respond quickly to large and/or rapid increases in demand.</p>

						<h2>Transportation costs</h2>
						<p>Propane consumers who are the farthest from the major supply sources will generally pay higher prices for delivered propane. The higher cost is the result of the increased cost to transport propane by pipeline and by rail to bulk distributors and from bulk distribution points to individual consumers. Congestion along rail and water routes, especially in the winter, can contribute to price increases.</p>
						<p>Propane prices have historically been higher for consumers in states located in the <a href="/tools/glossary/index.php?id=Petroleum%20Administration%20for%20Defense%20District%20(PADD)">U.S. East Coast region</a> because they are farthest from sources of propane supply. Consumers with smaller onsite propane storage capacity, such as residential and commercial consumers, generally pay higher prices per gallon for propane because propane has to be delivered by truck in smaller quantities. As with most delivered fuels, the unit price (in cents per gallon) for propane is generally lower when the volume delivered is larger. Consumers in the most remote locations typically pay the highest prices for propane.</p>

						<h2>Case study: U.S. propane prices in the winter of 2013&ndash;14</h2>

						<p>Retail propane prices spiked in the winter of 2013&ndash;14 as a result of a confluence of factors. A late and large corn harvest in 2013, along with cold, wet weather, resulted in strong demand for propane by farmers in the Midwest for grain drying. After the harvest, logistical issues along supply pipelines and rail lines prevented propane stocks in the Midwest from being fully replenished before the onset of winter.</p>

						<p> The early, and sudden, arrival of cold weather during the first half of the winter (October through December), especially in the Midwest, caused increased propane demand for space heating at a time normally used by retailers to replenish inventories before the start of the winter heating season. The low stocks, along with out-of-the-ordinary logistical constraints and increased demand, resulted in  <a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&amp;s=W_EPLLPA_PRS_NUS_DPG&amp;f=W">large increases in residential propane prices</a>.</p>

						<p> In the fourth week of January 2014, the U.S. average residential propane price reached a record of more than $4.00 per gallon, almost 75% higher than the price in the same week of 2013. The average residential price in the Midwest reached nearly $4.20 per gallon, 137% higher than the price in the same week of 2013. Prices then dropped when the supply constraints and demand eased. </p>
						
						<p><em>Last updated: October 11, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Hydrocarbon Gas Liquids Explained section; this is shared across HGL pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/heatingoilpropane/">Heating Oil and Propane Update</a></li>
								<li><a href="/special/heatingfuels/#/US:propane:week">Winter Heating Fuels</a></li>
								<li>
								<li><a href="/special/heatingfuels/resources/Propane_Briefing.pdf">Winter Propane Market Update</a></li>
								<li><a href="/dnav/pet/PET_PRI_WFR_A_EPLLPA_PRS_DPGAL_M.htm">U.S. weekly residential propane price by region and state</a></li>
								<li><a href="/dnav/pet/pet_pri_refoth_dcu_nus_m.htm">Refiner Petroleum Product Prices by Sales Type-Propane (consumer grade)</a></li>
								<li><a href="/petroleum/data.php#prices">Petroleum and other liquids—Prices</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=44&amp;t=5">Does EIA have energy consumption and price data for cities, counties, or by zip code?</a></li>
								<li><a href="/tools/faqs/faq.php?id=967&amp;t=5">Does EIA have projections for energy production, consumption, and prices for individual states?</a></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=5">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=169&amp;t=5">Why am I being charged more for propane than the price on EIA’s website?</a></li>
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

