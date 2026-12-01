<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where do hydrocarbon gas liquids come from? - propane in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Sources of propane including crude oil refineries, natural gas processing plants, fractionization plants, and imports.'; // Page description 
    $pageKeywords = 'hydrocarbon gas liquids, propane, propane production'; // Define keywords for search engines 
    $pageSection =  'hgl-production'; // e.g. about or petroleum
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
                    <?php include('includes/where-do-hydrocarbon-gas-liquids-come-from-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Propane is produced from crude oil refining and natural gas processing</h2>

						<p>Propane production is generally consistent throughout the year because it results from natural gas processing and crude oil refining. Most U.S. propane production occurs during natural gas processing.</p>

						<p>In <a href="/tools/glossary/index.php?id=Natural%20gas%20processing%20plant">natural gas processing  plants</a>, propane enters the plant as a component of the <a href="/tools/glossary/index.php?id=Wet%20natural%20gas">wet natural gas</a> stream from natural gas and crude oil wells. When the raw, wet natural gas is cooled  and pressurized in the plant, the heavier hydrocarbons (including ethane, propane, normal butane, isobutane, and natural gasoline) turn into liquids and separate from the natural gas stream. The mixed liquids, also referred to as Y-grade, are then refined and separated in a fractionator into <em>purity products</em> (products that are at least 90% of one type of hydrocarbon gas liquid [HGL]).</p> 

						<p>Oil refineries can produce propane in two stages of the crude oil refining process. The first refining process that  yields propane is the <a href="/todayinenergy/detail.php?id=6970">atmospheric  distillation column</a>, where crude oil undergoes initial  distillation. In modern, complex refineries, propane (and propylene) is also produced in <a href="/todayinenergy/detail.php?id=9150">fluid  catalytic crackers</a> (FCC). During this process, long-chain hydrocarbon molecules are cracked under high temperatures and pressures to break these molecules into lighter hydrocarbons that are more suitable for motor gasoline production. In addition to those gasoline blending products, the refinery crackers  produce lighter molecules including propane, normal butane, isobutane, and  their olefins.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img"><img src="hydrocarbon-gas-liquids/images/propane_supply_disposition.png" alt="Image of propane supply and disposition"/></div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="hydrocarbon-gas-liquids/images/propane_supply_disposition.png" alt="Image of propane supply and disposition"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="propane-production-by-source"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#propane-production-by-source"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>Propane is imported from other countries to supplement U.S. sources</h2>

						<p>The United States generally imports propane to supplement U.S. propane production, especially during the autumn and winter months to meet demand from farmers and for space heating in buildings. Most propane imports come by rail from Canada into the Midwest, East Coast, and Rocky Mountain regions of the United States. Some propane imports arrive by ship, usually at times of high demand and in regions where infrastructure constraints limit the ability to deliver domestic supplies, such as New England or Hawaii.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="propane-by-regionofentry"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#propane-by-regionofentry"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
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
<li><a href="/totalenergy/data/monthly/pdf/flow/petroleum-spaghettichart-2021.pdf">U.S. petroleum products consumption by source and sector (diagram)</a></li>
<li><a href="/dnav/pet/pet_pnp_gp_dc_nus_mbblpd_a.htm">Natural gas plant field production</a></li>
								<li><a href="/dnav/pet/pet_pnp_refp_dc_nus_mbblpd_a.htm">Petroleum and other liquids—Refinery and blender net production</a></li>
								<li><a href="/special/heatingfuels/resources/Propane_Briefing.pdf">2020/21 Final Winter Propane Market Update</a></li>
								<li><a href="/outlooks/steo/report/us_oil.php">Short-Term Energy Outlook for U.S. liquid fuels</a></li>
								<li><a href="/analysis/hgl/">Hydrocarbon Gas Liquids: Recent Market Trends and Issues (2014)</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=448&amp;t=5">Does EIA have energy consumption and price data for cities, counties, or by zip code? </a></li>
								<li><a href="/tools/faqs/faq.php?id=967&amp;t=5">Does EIA have projections for energy production, consumption, and prices for individual states? </a></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=5">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=169&amp;t=5">Why am I being charged more for propane than the price on EIA’s website? </a></li>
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

