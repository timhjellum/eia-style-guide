<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Gasoline prices and outlook'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How recent gasoline prices compare with historical prices in real and nominal terms.'; // Page description 
    $pageKeywords = 'gasoline, gasoline prices, gas prices, oil prices'; // Define keywords for search engines 
    $pageSection =  'gasoline-prices-outlook'; // e.g. about or petroleum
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
                    <?php include('includes/prices-and-outlook-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How do recent gasoline prices compare with historical prices?</h2>

						<p>Two ways to compare current gasoline prices with historical prices are by the <a href="/tools/glossary/index.php?id=Nominal%20price"><em>nominal</em> price</a> or the <a href="/tools/glossary/index.php?id=Real%20price"><em>real</em> price</a>. The graph below shows the average annual nominal and real prices of retail regular-grade gasoline from 1976 through 2027. The real prices are based on the value of the U.S. dollar in February 2026. The graph also shows the U.S. Energy Information Administration's (EIA) forecast for average annual prices for 2026 and 2027 in the February 2026 <em><a href="/steo">Short-Term Energy Outlook</a></em>.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="annual-regular-grade-gasoline-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#annual-regular-grade-gasoline-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p class="list-header">EIA publications that provide historical, recent, and projected U.S. retail gasoline prices (including federal, state, and local taxes) include:</p>
						<ul>
							<li><a href="/petroleum/gasdiesel/"><em>Gasoline and Diesel Fuel Update</em></a>&mdash;This weekly report provides the most recent available and historical nominal prices for retail gasoline nationally and by <a href="/tools/glossary/index.php?id=Petroleum%20Administration%20for%20Defense%20District%20(PADD)">PADD region</a>. Gasoline prices from the report are available by <a href="/dnav/pet/pet_pri_gnd_dcus_nus_w.htm">grade and formulation</a> and by <a href="/dnav/pet/pet_pri_gnd_a_epm0_pte_dpgal_w.htm">area</a>.</li>
							
							<li><a href="/outlooks/steo/"><em>Short-Term Energy Outlook</em> (STEO)</a> &mdash;This monthly report includes forecasts for average <a href="/outlooks/steo/data/browser/#/?v=8&f=M&s=&start=202201&end=202412&id=&maptype=0&ctype=linechart&map=&linechart=MGRARUS">monthly</a>, quarterly, and annual U.S. retail, regular-grade gasoline prices for the current year and for the next one to two years. The STEO <a href="https://www.eia.gov/outlooks/steo/realprices/">Real Prices Viewer</a> shows historical and forecast nominal and real prices for retail regular-grade gasoline.</li>
							
							<li><a href="/outlooks/aeo/"><em>Annual Energy Outlook</em> (AEO)</a>&mdash;This report includes projections for average real and nominal prices for U.S. retail gasoline out to the year 2050. You can find these projections in the Counterfactual Baseline case <a href="/outlooks/aeo/tables_ref.php">Table 12. Petroleum and Other Liquids Prices</a> and in the <a href="/outlooks/aeo/tables_side_xls.php">side cases</a>.</li> 
						</ul>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/dnav/pet/pet_pri_gnd_dcus_nus_w.htm">Weekly Retail Gasoline and Diesel Prices (including taxes)</a></li>
								<li><a href="/dnav/pet/pet_pri_spt_s1_d.htm">Spot Prices</a></li>
								<li><a href="/dnav/pet/pet_pri_refmg2_d_nus_PTR_dpgal_m.htm">U.S. Refiner Gasoline Prices Through Retail Outlets (excluding taxes)</a> Data series suspended in 2022.</li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="diesel-fuel/prices-and-outlook.php">Diesel fuel prices and outlook</a></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=22&amp;t=6">What do I pay for in a gallon of gasoline and diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=587&amp;t=10">Does EIA have gasoline prices by city, county, or zip code?</a></li>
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




