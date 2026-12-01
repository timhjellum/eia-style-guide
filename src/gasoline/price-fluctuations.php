<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Gasoline price fluctuations'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How and why gasoline prices fluctuate according to changes in gasoline markets.'; // Page description 
    $pageKeywords = 'gasoline, gasoline prices, gas prices, oil prices'; // Define keywords for search engines 
    $pageSection =  'gasoline-fluctuations'; // e.g. about or petroleum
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
                    <?php include('includes/price-fluctuations-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Why do gasoline prices fluctuate?</h2>
						
						<p>Retail gasoline prices are mainly affected by <a href="oil-and-petroleum-products/prices-and-outlook.php">crude oil prices</a> and the amount of gasoline available to meet demand. Strong and increasing demand for gasoline and other petroleum products in the United States and the rest of the world can place intense pressure on available supplies.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Gasoline prices generally follow crude oil prices.</p>
								</div>
							</div>
							<div class="article-image-slide wide">
								<div class="article-chart" id="average-monthly-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#average-monthly-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Gasoline prices tend to increase when the available gasoline supply decreases relative to real or expected gasoline demand or consumption. Gasoline prices can change rapidly if something disrupts crude oil supplies, refinery operations, or gasoline pipeline deliveries. Even when crude oil prices are stable, gasoline prices fluctuate because of seasonal changes in demand and in gasoline specifications.</p>

						<h3>Crude oil and gasoline prices reached record highs in 2008</h3>

						<p>The <a href="/dnav/pet/hist/RBRTED.htm">spot price for Brent crude oil</a> (the benchmark for world crude oil prices) reached record highs in 2008 as a result of high worldwide oil demand relative to supply. Significantly higher demand in China, the Middle East, and Latin America, combined with market uncertainty in world supply, contributed to the run-up in oil prices and, in turn, to record-high gasoline prices in the United States.</p>

						<h3>Seasonal demand and specifications for gasoline also affect prices</h3>
						
						<p>Historically, retail gasoline prices tend to gradually rise in the spring and peak in late summer, when people drive more frequently. Gasoline prices are generally lower in winter months. Gasoline specifications and formulations also change seasonally. Environmental regulations require that gasoline sold in the summer be less prone to evaporate during warm weather. This requirement means that refiners must replace cheaper (but more evaporative) gasoline components with less evaporative but more expensive components. In 2004 through 2023, the average monthly price of U.S. retail regular-grade gasoline in August was about 40 cents per gallon higher than the average price in January.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="regular-grade-gasoline-demand-retail-price"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#regular-grade-gasoline-demand-retail-price"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h3>Gasoline inventories can help to moderate price increases</h3>
          
						<p>The supply of gasoline is largely driven by crude oil supply and refining, gasoline imports, and gasoline inventories (stocks). Stocks are the cushion between major short-term supply and demand imbalances, and stock levels can have a significant impact on gasoline prices. </p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="us-gasoline-stocks"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#us-gasoline-stocks"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
								  
						<p>If refinery or pipeline problems or low imports cause unexpected declines in supply, gasoline inventories may drop rapidly. A drop in inventories may cause wholesalers to bid higher for available supply because of concern that future supplies may not be adequate.</p>
									   
						<p>Imbalances may also occur when a region changes from one gasoline formulation to another, and refiners, distributors, and marketers adjust supply for the new product.</p>
						
						<p><em>Last updated: September 6, 2024.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="/dnav/pet/pet_pri_rac2_dcu_nus_m.htm">Refiner acquisition cost of crude oil</a></li>
								<li><a href="/finance/markets/products/">What Drives Petroleum Product Prices?</a></li>
								<li><a href="/outlooks/steo/">Short-Term Energy Outlook</a></li>
								<li><a href="/petroleum/weekly/">This Week In Petroleum</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20gasoline">Articles on gasoline</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="diesel-fuel/factors-affecting-diesel-prices.php">Factors affecting diesel prices</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=22&amp;t=6">What do I pay for in a gallon of gasoline and diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=26&amp;t=10">Does EIA have historical gasoline prices for each state?</a></li>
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




