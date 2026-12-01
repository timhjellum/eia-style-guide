<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Prices for hydrocarbon gas liquids'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Hydrocarbon gas liquid (HGL) prices are related to oil and natural gas prices and to supply and demand for HGL.'; // Page description 
    $pageKeywords = 'hydrocarbon gas liquids, propane, ethane, natural gasoline, pentanes, propylene, ethylene, normal butane, butane, normal butylene, isobutane'; // Define keywords for search engines 
    $pageSection =  'hgl-prices'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable"> <!-- required -->
                <div class="l-col">
                    <?php include('includes/prices-for-hydrocarbon-gas-liquids-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Hydrocarbon gas liquids prices are related to oil and natural gas prices and to supply and demand</h2>

						<p>Prices for <a href="/tools/glossary/index.php?id=Hydrocarbon%20gas%20liquids">hydrocarbon gas liquids (HGLs)</a> are related to their sources (crude oil and natural gas) and to their demand and supply. Until 2009, U.S. spot prices for natural gas and crude oil were closely related, in terms of dollars per million British thermal unit (Btu), and the U.S. spot price for propane generally tracked closely to the spot price for West Texas Intermediate (WTI) crude oil. This historical relationship, which reflected international market trends, was based on the general assumption that most fuels are interchangeable because the United States was a net importer of propane and other HGLs. As a result, prices of HGLs in the United States were bound by international market dynamics.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="spot-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#spot-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>In 2011, the spot prices of propane at the Mont Belvieu, Texas trading hub began to move away from the spot prices of crude oil and refined products such as gasoline and naphtha (on a dollar per Btu basis). Initially, this move reflected the switch in the U.S. trade position from a net importer to a net exporter of propane. By 2013 and 2014, the surplus of propane stocks in the United States (that resulted from continuing increases in propane production, particularly from natural gas processing plants) began to exceed the capacity of export terminals to send the product to overseas markets, depressing the U.S. price of propane even further.</p>

						<p>Normal butane prices began to exhibit similar behavior in early 2012, and isobutane prices began to fall closer to propane prices by early 2013, reflecting the high cost required to move U.S.-produced HGLs to overseas markets. Since early 2017, when the last of major liquefied petroleum gas (LPG: propane and butanes) export capacity expansion projects was completed, the difference in absolute terms (dollar per Btu) between LPG prices in the United States and in the international market has narrowed, as has the discount for LPG relative to crude oil. The export terminal capacity and growth in the tanker fleet capable of shipping LPG overseas have allowed the United States to become re-integrated into the international LPG market, though now as a net exporter rather than a net importer.</p>

						<p>U.S. spot prices for ethane generally tracked crude oil spot prices until 2008. Gradually, as production growth in the United States overwhelmed the ability of the domestic petrochemical industry to increase its consumption of ethane, the price of this commodity delinked from crude oil prices and, starting in mid-2012, began to closely track natural gas prices. This change was the result of a lack of alternative markets for ethane, which left natural gas processors with only the option of leaving the ethane as a component of pipeline natural gas (known as ethane rejection) and therefore setting ethane prices at the natural gas heating value. Since late 2017, however, ethane demand began to grow with the completion of new petrochemical projects and newly built ethane export capacity, which allowed U.S.-produced ethane to reach more distant markets. As a result, ethane prices began to move away from their link to natural gas prices, and they are now bracketed by propane at the top and natural gas at the bottom of the range.</p>
						
						<p><em>Last updated: August 1, 2023.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Hydrocarbon Gas Liquids Explained section; this is shared across HGL pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/dnav/pet/pet_pri_refoth_dcu_nus_m.htm">Refiner Petroleum Product Prices by Sales Type-Propane (consumer grade)</a></li>
								<li><a href="/petroleum/heatingoilpropane/">Heating Oil and Propane Update</a></li>
								<li><a href="/dnav/pet/PET_PRI_WFR_A_EPLLPA_PRS_DPGAL_M.htm">U.S. weekly residential propane price by region and state</a></li>
								<li><a href="/special/heatingfuels/#/US:propane:week">Winter Heating Fuels</a></li>
								<li><a href="/petroleum/data.php#prices">Petroleum and other liquids—Prices</a></li>
								<li><a href="/todayinenergy/index.php?tg=HGL%20(hydrocarbon%20gas%20liquid)">Articles on hydrocarbon gas liquids</a></li>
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

