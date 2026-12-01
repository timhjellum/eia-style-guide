<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Diesel prices and outlook'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The major cost components of retail diesel fuel pump prices including costs of crude oil; refinery processing; marketing and distribution; and taxes.'; // Page description 
    $pageKeywords = 'diesel, diesel fuel, diesel prices, diesel fuel price forecast'; // Define keywords for search engines 
    $pageSection =  'diesel-prices-outlook'; // e.g. about or petroleum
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
						
						<h2>What are the components of the retail price of diesel fuel?</h2>

						<p>The cost of producing and delivering diesel fuel to consumers includes the costs of crude oil, refinery processing, marketing and distribution, and retail station operation. The retail pump price reflects the costs and the profits (and sometimes losses) of the refiners, marketers, distributors, and retail station owners. The relative share of these cost components to the retail price of diesel fuel varies over time and varies among regions of the country. </p>
						
						<p>Federal, state, and local government taxes also contribute to the retail price of diesel. The federal tax on-highway diesel is 24.40 cents per gallon, which includes an excise tax of 24.30 cents per gallon and the federal Leaking Underground Storage Tank fee of 0.1 cents per gallon. As of January 2026, state taxes and fees for on-highway diesel averaged 35.86 cents per gallon. Local market conditions; location of the fueling station; sales taxes, along with local and municipal government taxes, can also affect the retail price of diesel. Some retail outlets are owned and operated by refiners, and others are independent businesses that purchase diesel fuel for resale to the public.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart"><?php include('charts/on-highway-diesel-fuel-per-gallon.inc');?></div>
							</div>
						</div>

						<h2>Why are diesel fuel prices higher than gasoline prices?</h2>

						<p>Before 2004, the average price of diesel fuel was often lower than the average price of regular gasoline. In some winters when the demand for distillate heating oil was high, the diesel price rose above the gasoline price. Since September 2004, the <a href="/totalenergy/data/browser/index.php?tbl=T09.04#/?f=M&start=200001&end=202403&charted=11-10">price of diesel</a> has been generally higher than the price of regular-grade gasoline throughout the year. This is because the worldwide demand for diesel and other distillate fuel oils steadily increased, with strong demand in China, Europe, and the United States. In the United States, the transition to ultra-low sulfur diesel (ULSD) fuel affected diesel fuel production and distribution costs.</p>

						
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="/dnav/pet/pet_pri_gnd_a_epd2d_pte_dpgal_w.htm">Weekly Retail On-Highway Diesel Prices</a></li>
								<li><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Federal and state motor fuel taxes (<span class="ico xls"></span> XLS)</a></li>
								<li><a href="/petroleum/weekly/">This Week In Petroleum</a></li>
								<li><a href="/finance/markets/products/">What drives petroleum product prices?</a></li>
								<li><a href="/todayinenergy/index.php?tg=diesel">Articles on diesel</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="diesel-fuel/diesel-fuel-surcharges.php">Diesel fuel surcharges</a></li>
								<li><a href="gasoline/factors-affecting-gasoline-prices.php">Factors affecting gasoline prices</a></li>
								<li><a href="gasoline/price-fluctuations.php">Gasoline price fluctuations</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=31&t=9">What are the projections for U.S. gasoline and diesel fuel prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=14&t=9">Does EIA publish off-road diesel fuel prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=10&t=9">How much tax do we pay on a gallon of gasoline and on a gallon of diesel fuel?</a></li>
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

