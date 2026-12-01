<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Regional gasoline price differences'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Why there are regional differences in gasoline prices in the United States.'; // Page description 
    $pageKeywords = 'gasoline, gasoline prices, gas prices, oil prices'; // Define keywords for search engines 
    $pageSection =  'gasoline-regional'; // e.g. about or petroleum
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
                    <?php include('includes/regional-price-differences-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Gasoline prices may be higher in other regions</h2>
						
						<p>Gasoline prices vary over time and among states and regions. In addition to differences in state and local taxes, other factors contribute to regional differences in gasoline prices, including distance from supply, supply disruptions, retail competition, and operating costs.</p>
						
						<div class="article-image">
							<div class="article-image-slide table-wrapper">
								<table class="basic-table">
									
									<h3>Annual average prices for regular grade gasoline at retail outlets by PADD region, 2025</h3>
									
									<table class="basic-table wide">
								
								<thead>  
									<tr>
										<th>Region</th>
										<th colspan="2">$/gallon</th>
									</tr>
								
							
								</thead>
								<tbody>
				
									<tbody>
										<tr>
											<td>East Coast</td>
											<td>$2.980</td>
										</tr>
										<tr>
											<td class="level1-indent">New England</td>
											<td>$2.988</td>
										</tr>
										<tr>
											<td class="level1-indent">Central Atlantic</td>
											<td>$3.118</td>
										</tr>
										<tr>
											<td class="level1-indent">Lower Atlantic</td>
											<td>$2.892</td>
										</tr>
										<tr>
											<td>Midwest</td>
											<td>$2.944</td>
										</tr>
										<tr>
											<td>Gulf Coast</td>
											<td>$2.677</td>
										</tr>
										<tr>
											<td>Rocky Mountain</td>
											<td>$3.022</td>
										</tr>
										<tr>
											<td>West Coast</td>
											<td>$4.094</td>
										</tr>
										<tr>
											<td> Data source: U.S. Energy Information Administration <a href="/dnav/pet/pet_pri_gnd_a_epmr_pte_dpgal_a.htm">Retail regular gasoline prices</a></td>
											<td></td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="gasoline/images/paddmap-gasoline-prices.png" alt="A map of the United States showing states and cities in Petroleum for Administration for Defense Districts."/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="gasoline/images/paddmap-gasoline-prices.png" alt="A map of the United States showing states and cities in Petroleum for Administration for Defense Districts."><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h3>Distance from supply usually means higher prices</h3>

						<p>Retail gasoline prices tend to be higher the further gasoline must be transported to the point of sale because transportation costs are higher. Supply sources include refineries, ports, and pipeline and blending terminals.</p>
						
						<h3>Supply disruptions can cause price increases</h3>
						<p>Anything that slows or stops gasoline production can result in increased bidding for available gasoline supplies. Pipeline disruptions, planned or unplanned refinery maintenance, or refinery shutdowns&mdash;such as those that occur when hurricanes hit the United States&mdash;may cause gasoline prices to rise. If the gasoline transportation system cannot deliver surplus supplies from one region to another, prices will remain relatively high.</p>
							
						<h3>Retail competition and operating costs play a role in pump prices</h3>
						<p>Prices at gasoline stations are often highest in locations with fewer gasoline stations. Even stations located close together may have different traffic patterns, rent, and sources of supply that influence pricing.</p>

						<h3>Environmental programs add to the cost of production, storage, and distribution</h3>
						<p>Some areas of the country are required to use special, reformulated gasoline that includes additives to help reduce carbon monoxide, smog, and toxic air pollutants from evaporating and burning gasoline. About one-third of the gasoline sold in the United States is reformulated. Other environmental programs have restrictions on fuel transportation and storage. These programs tend to add to the cost of producing, storing, and distributing gasoline.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="gasoline/images/EE-gasoline_regional-prices_us-petroleum-map.png" alt="A map of the United States locations of petroluem refineries, pipelines, and ports."/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="gasoline/images/EE-gasoline_regional-prices_us-petroleum-map.png" alt="A map of the United States locations of petroluem refineries, pipelines, and ports."><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Gasoline prices in California are more variable than other states</h2>
						 <p>California gasoline prices are generally higher and more variable than in other states because relatively few refineries produce California's unique blend of gasoline. California's reformulated gasoline program is more stringent than the federal government's program. California's tax on gasoline is also higher than most states' gasoline tax.</p>

						<p>California refineries need to run at near-full capacity to meet the state's gasoline demand. If more than one of its refineries experiences operating problems, California's gasoline prices can increase substantially. Even when supplies are available from other West Coast refineries, U.S. Gulf Coast refineries, or from foreign refineries, they can still take a relatively long time to arrive in California.</p>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/dnav/pet/pet_pri_gnd_a_epmr_pte_dpgal_w.htm">Weekly Retail Gasoline and Diesel Prices </a></li>
								<li><a href="/state/">State Energy Profiles</a></li>
								<li><a href="/petroleum/weekly/">This Week In Petroleum</a></li>
								<li><a href="/outlooks/steo/">Short-Term Energy Outlook</a>. <a href="/outlooks/steo/data/browser/#/?v=8&f=M&s=0&start=202001&end=202512&linechart=MGRARUS&ctype=linechart&maptype=0&map=">Table 2. Energy Prices: Regular-grade gasoline</a> 
</li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="oil-and-petroleum-products/use-of-oil.php">Use of oil</a></li>
								<li><a href="use-of-energy/transportation.php">Use of energy for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=22&amp;t=6">What do I pay for in a gallon of gasoline and diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=10&amp;t=10">How much tax do we pay on a gallon of gasoline and on a gallon of diesel fuel?</a></li>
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




