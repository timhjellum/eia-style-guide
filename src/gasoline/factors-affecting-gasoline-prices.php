<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Factors affecting gasoline prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The major factors that affect gasoline prices and the components of retail gasoline pump prices.'; // Page description 
    $pageKeywords = 'gasoline, gasoline prices, gas prices, oil prices, gasoline taxes'; // Define keywords for search engines 
    $pageSection =  'gasoline-factors-prices'; // e.g. about or petroleum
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
                    <?php include('includes/factors-affecting-gasoline-prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Gasoline types</h2>
						<p class="list-header">Gasoline is sold based on <a href=" gasoline/octane-in-depth.php">octane</a> levels in three primary grades of gasoline:</p>
						<ul>
						  <li>Regular</li>
						  <li>Midgrade</li>
						  <li>Premium</li>
						</ul>
						<p>The octane level indicates gasoline's resistance to combustion. Gasoline with a higher octane is less prone to pre-ignition and detonation, also known as engine knocking. Refiners charge more for higher-octane fuel, and premium-grade gasoline is the most expensive. From 1995 through 2006, the price difference among grades of gasoline was typically about 10 cents per gallon. Since 2006, the price difference among gasoline grades has generally increased. In 2025, the national annual average price of midgrade gasoline was about 57 cents per gallon more than regular-grade gasoline, and the average price for premium-grade gasoline was about 93 cents per gallon more than regular-grade gasoline.</p>
						
						<h2>Gasoline retail prices</h2>
						<p class="list-header">The retail price of gasoline includes:</p>

						<ul>
							<li>The cost of crude oil</li>
							<li>Taxes</li>
							<li>Refining costs and profits</li>
							<li>Distribution and marketing</li>
						</ul>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart"><?php include('charts/retail-regular-gasoline-per-gallon.inc');?></div>
							</div>
						</div>
						
						<p>Retail pump prices reflect these components and the profits (and losses) of refiners, marketers, distributors, and retail station owners.</p>

						<p class="list-header"><strong>The cost of crude oil</strong></p>

						<p>The largest component of the retail price of gasoline is the cost of crude oil, and its share of the retail gasoline price varies over time and across regions of the country. Many <a href="/finance/markets/crudeoil/">factors</a> influence crude oil prices. In the past several years, higher U.S. oil production has helped to slow the rise of oil and gasoline prices. 

						<p class="list-header"><strong>Gasoline taxes</strong></p>
						<p>Federal, state, and local government taxes also contribute to the retail price of gasoline. The federal tax on motor gasoline is 18.40 cents per gallon, which includes an excise tax of 18.30 cents per gallon and the federal Leaking Underground Storage Tank fee of 0.1 cents per gallon. As of January 2026, state taxes and fees on gasoline averaged 33.55 cents per gallon. Sales taxes, along with local and municipal government taxes, may have a large effect on the retail price of gasoline in some locations.</p>

						<p class="list-header"><strong>Refining costs and profits</strong></p>
						<p>Refining costs and profits vary seasonally and by region in the United States, partly because different gasoline formulations are required to reduce air pollution in different parts of the country. The characteristics of the gasoline produced depend on the type of crude oil that is used and the type of processing technology available at the refinery where it is produced. Gasoline prices are also affected by the cost of other ingredients that may be blended into the gasoline, including fuel ethanol. Gasoline demand usually increases in the summer, which generally results in higher prices.</p>

						<p class="list-header"><strong>Distribution and marketing</strong></p>
						<p>Distribution, marketing, and retail dealer costs and profits are also included in the retail price of gasoline. Most gasoline is shipped from refineries by pipeline to terminals near consuming areas, where it may be blended with other products&mdash;such as fuel ethanol&mdash;to meet local government and market specifications. Tanker trucks deliver gasoline to individual gasoline stations.</p>

						<p>Some retail outlets are owned and operated by refiners, and others are independent businesses that purchase gasoline from refiners and marketers for resale to the public. The price at the pump also reflects local market conditions and factors, such as the fueling location and the marketing strategy of the owner.</p>

						<p>The cost of doing business by individual gasoline retailers can vary greatly depending on where a gasoline fueling station is located. These costs include wages and salaries, benefits, equipment, lease or rent  payments, insurance, overhead, and state and local fees. Even retail stations close to each other can have different traffic patterns, rent, and sources of supply that affect their prices. The number and location of local competitors can also affect prices.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://www.youtube.com/watch?v=MK5i4J3bVjs">What determines gasoline prices? (video)</a></li>
								<li><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="/petroleum/weekly/">This Week in Petroleum</a></li>
								<li><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Federal and state motor fuel taxes (XLS) </a>
								<li><a href="/finance/markets/products/">What Drives Petroleum Product Prices?</a></li>
								<li><a href="/finance/markets/crudeoil/">What Drives Crude Oil Prices?</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20gasoline">Articles on gasoline</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="gasoline/price-fluctuations.php">Gasoline price fluctuations</a></li>
								<li><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Where our oil comes from</a></li>
								<li><a href="diesel-fuel/prices-and-outlook.php">Diesel prices and outlook</a></li>
							</ul>
						</div>
						
						<!--Also on EIA.gov-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=22&amp;t=6">What do I pay for in a gallon of gasoline and diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=10&amp;t=10">How much tax do we pay on a gallon of gasoline and on a gallon of diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=587&amp;t=10">Does EIA have gasoline prices by city, county, or zip code?</a></li>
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


