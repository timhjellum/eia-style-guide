<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Factors affecting diesel prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How cost of crude oil, international and regional demand and supply of diesel fuel, and transportation and delivery costs affects diesel fuel prices.'; // Page description 
    $pageKeywords = 'diesel, diesel fuel, diesel prices, diesel fuel prices'; // Define keywords for search engines 
    $pageSection =  'diesel-factors-prices'; // e.g. about or petroleum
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
                    <?php include('includes/factors-affecting-diesel-prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Diesel fuel prices account for expenses</h2>
						<p class="list-header">The retail price of a gallon of diesel fuel reflects the costs and profits (or losses) of producing and delivering the product to customers. The retail price of diesel fuel has four components:</p>
						<ul>
						  <li>The refinery's cost for purchasing crude oil</li>
						  <li>Refining costs and profits</li>
						  <li>Distribution, marketing, and retail station costs and profits</li>
						  <li>Taxes (federal, state, county, and local government)</li>
						</ul>

						<p>The <a href="diesel-fuel/prices-and-outlook.php">share of these components</a> in the retail price of a gallon of diesel fuel varies over time and by the region of the United States where it is sold.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="crude-retail-prices"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#crude-retail-prices"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>The cost of crude oil is the largest component in the retail price of diesel fuel</h2>

						<p>The cost of crude oil accounted for about 51% of the monthly average U.S. retail on-highway diesel fuel prices from 2004 through 2025.</p>

						<p>Worldwide crude oil demand and supply <a href="/finance/markets/crudeoil/index.php">determines crude oil prices</a>. World economic conditions contribute to the demand for petroleum products made from crude oil. Because diesel fuel is a major transportation fuel, the demand for diesel fuel generally follows economic trends.</p>

						<h2>International distillate fuel demand can affect U.S. diesel fuel prices</h2>
						<p><a href="https://www.eia.gov/international/data/world/petroleum-and-other-liquids/annual-refined-petroleum-products-consumption?pd=5&p=00000000004&u=0&f=A&v=line&a=-&i=none&vo=value&t=R&g=none&l=249--249&l=2--2&l=9-01000002&l=48--48&l=72--72&l=73--73&l=140--140&l=163-000000000000000000000000000000002000000000000002&s=315532800000&e=1672531200000&ev=false&vb=52">International demand</a> for <a href="/tools/glossary/index.php?id=Distillate%20fuel%20oil">distillate fuel</a> affects U.S. diesel fuel prices. Because <a href="heating-oil/">heating oil</a> and diesel fuel are practically the same fuels, changes in demand for one fuel may affect the price of the other fuel. In many countries, diesel engine cars are more common than in the United States, and many use distillate fuel for a large share of their electricity generation.</p>

						<h2>U.S. diesel fuel supply and demand imbalances can cause price fluctuations</h2>
						<p>Prices of transportation  fuels in the United States are generally more volatile than prices of other  commodities. The U.S. vehicle fleet depends almost completely on <a href="use-of-energy/transportation.php">petroleum</a>. If petroleum supply declines unexpectedly as a result of refinery problems or lagging  imports, diesel inventories (stocks) may decline rapidly. When stocks are low or falling, some wholesalers and marketers may bid higher for available  supplies. If the diesel fuel transportation system cannot support the flow of supplies from one region to another quickly enough, prices will remain comparatively high. These fluctuations are normal in all commodity markets.</p>

						<h2>Demand for distillate fuels is seasonal</h2>
						<p>Although U.S. diesel fuel demand is fairly consistent and  generally reflects the overall health of the economy, diesel fuel prices often fluctuate  during the year. During the fall and winter, the demand for heating oil affects diesel fuel prices. Because heating oil and diesel fuel are produced at  the same time, seasonal increases in heating oil demand can also put pressure  on the diesel fuel market. In some regions, seasonal swings in farmers' demand for diesel fuel can influence diesel fuel prices.</p>
						<h2>Transportation costs affect prices</h2>
						<p>Transportation costs generally increase based on the distance between the retail location and the  sources of supply. Areas farthest from the Gulf Coast, the source of about half of U.S. diesel fuel production, tend to have higher diesel fuel prices.</p>

						<h2>Regional operating costs and local competition also affect prices</h2>
						<p>The retail price of diesel fuel also reflects local market  conditions and factors such as the location and ownership of retail outlets. Refiners own and operate some retail outlets, and other retail outlets are independent businesses that purchase diesel fuel on the wholesale market.</p>
						<p>The cost of doing business, ranging from overhead to local real estate costs and taxes, can vary greatly depending on where a dealer is located. Even retail stations near each other can have different traffic patterns, costs, and sources of supply. The number and location of local competitors can also affect prices. High-volume truck stops that cater to large commercial vehicles tend to sell diesel fuel at lower prices than smaller-volume service stations.</p>
						

						<p>Diesel fuel prices on the West Coast, especially in California, are higher than in other regions of the country because of taxes and supply issues. Unlike other U.S. markets, which are interconnected by pipelines and river systems, the West Coast liquid fuels market is relatively isolated and largely supplied by in-region refinery production. Because of this relative isolation, it can be costly to transport supply from outside the region when a refinery outage occurs.</p>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/dnav/pet/pet_pri_rac2_dcu_nus_m.htm">Refiner Acquisition Cost of Crude Oil</a></li>
								<li><em><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></em></li>
								<li><a href="/dnav/pet/pet_pri_gnd_a_epd2d_pte_dpgal_w.htm">Weekly Retail On-Highway Diesel Prices</a></li>
								<li><a href="/finance/markets/products/">What Drives Petroleum Product Prices?</a></li>
								<li><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Federal and state motor fuel taxes (<span class="ico xls"></span> XLS)</a></li>
								<li><a href="https://ww2.arb.ca.gov/our-work/programs/diesel-fuel">California Diesel Fuel Program</a></li>
								<li><a href="/todayinenergy/index.php?tg=diesel">Articles on diesel</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
								<li><a href="gasoline/factors-affecting-gasoline-prices.php">Factors affecting gasoline prices</a></li>
								<li><a href="gasoline/price-fluctuations.php">Gasoline price fluctuations</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=31&t=9">What are the projections for U.S. gasoline and diesel fuel prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=9&t=9">Why are diesel fuel prices higher than gasoline prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=14&t=9">Does EIA publish off-road diesel fuel prices?</a></li>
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

