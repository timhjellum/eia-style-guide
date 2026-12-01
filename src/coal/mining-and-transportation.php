<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Coal mining and transportation'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How coal is mined with illustrations of underground coal mines and surface coal mines, and on how coal is transported from mines to consumers.'; // Page description 
    $pageKeywords = 'coal, coal mining, coal mines, coal transportation, mountain top removal, strip mines, surface mines'; // Define keywords for search engines 
    $pageSection =  'coal-mining'; // e.g. about or petroleum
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
                    <?php include('includes/mining-and-transportation-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Mining coal</h2>
						
						<p>Coal miners use large machines to remove coal from the earth. Many U.S. coal deposits (called <em>coal beds</em> or <em>seams</em>) are near the earth's surface, but others are deep underground. Modern mining methods allow U.S. coal miners to easily reach most of the nation's coal reserves and to produce about three times more coal in one hour than in 1978.</p>

						<h3>Removing coal</h3>

						<p><em>Surface mining</em> is often used when coal is less than 200 feet underground. In surface mining, large machines remove the topsoil and layers of rock known as <em>overburden</em> to expose coal seams. <em>Mountaintop removal</em> is a form of surface mining where the tops of mountains are removed to access coal seams. After the coal is removed, the disturbed area may be covered with topsoil for planting grass and trees. About two-thirds of U.S. coal production is from surface mines because surface mining is less expensive than underground mining.</p>

						<p><em>Underground mining</em>, sometimes called <em>deep mining</em>, is used when the coal is more than 200 feet below the surface. Some underground mines are thousands of feet deep with tunnels that extend out from the vertical mine shafts for miles. Miners ride elevators down deep mine shafts and travel on small trains in long tunnels to get to the coal. The miners use large machines to dig out coal.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="coal/images/surfacemining.png" alt="Diagram of surface mining. A huge backhoe digs through the top soil, the overburden and then into a shallow coal seam."/>
								</div>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="coal/images/mining-cross-section.png" alt="Artist's rendering of a typical deep mine."/>
								</div>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
						</div>

						<h2>Processing coal</h2>

						<p>After removing the coal from the ground, miners may send it to a preparation plant near the mining site. The plant cleans and processes coal to remove rocks, dirt, ash, sulfur, and other unwanted materials. This process increases the heating value of the coal.</p>

						<h2>Transporting coal</h2>

						<p class="list-header">Coal can be transported from mines and processing plants to consumers in several different ways:</p>

						<ul>
							<li>Conveyors, trams, and trucks move coal around mines, short distances from the mine to consumers close to the mine (such as power plants), or to other modes of long-distance transportation.</li>
							<li>Trains transport nearly 70% of coal deliveries in the United States for at least part of the way from mines to consumers.</li>
							<li>Barges transport coal on rivers and lakes.</li> 
							<li>Ships transport coal on the Great Lakes and the oceans to consumers in the United States and other countries.</li>
							<li>Slurry pipelines move mixtures of crushed coal and water. This method is not currently used in the United States.</li>
						</ul>

						<p>Transporting coal can be more expensive than the cost of mining coal. Some coal consumers, such as coal-fired electric power plants, are near coal mines to lower transportation costs.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="coal/images/coaltrain_sm265.jpg" alt="Picture of coal being transported by rail."/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>A train transporting coal</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in coal section; this is shared across coal pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/coal/annual/">Annual Coal Report</a></li>
								<li><a href="/coal/distribution/annual/">Annual Coal Distribution Report</a></li>
								<li><a href="/coal/transportationrates/">Coal Transportation Rates to the Electric Power Sector</a></li>
								<li><a href="/todayinenergy/index.php?tg=coal">Articles on coal</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/coal">Frequently Asked Questions: Coal</a></li>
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



