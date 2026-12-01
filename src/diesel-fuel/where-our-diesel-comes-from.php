<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where our diesel comes from'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Sources of diesel fuel from petroleum refining and how diesel fuel is transported to consumers by pipeline, ships, trains, and trucks.'; // Page description 
    $pageKeywords = 'diesel, diesel fuel production'; // Define keywords for search engines 
    $pageSection =  'diesel-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-our-diesel-comes-from-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Where does the diesel fuel consumed in the United States get produced?</h2>

						<p>U.S. petroleum refineries produce most of the diesel fuel the United States consumes. Most of the diesel fuel consumed in the United States is <a href="/tools/glossary/index.php?id=Distillate%20fuel%20oil">distillate fuel</a> with a sulfur content of 15 parts per million or less, which is called <em>ultra-low sulfur distillate</em> or ULSD. ULSD is used as diesel fuel and as <a href="heating-oil/">heating oil</a>. Biomass-based diesel fuels (<a href="biofuels/biodiesel-rd-other-basics.php">biodiesel and renewable diesel</a>) also contribute to the supply of diesel fuel.
							
							<p>In 2025, U.S. refineries <a href="/dnav/pet/pet_pnp_refp_a_EPDXL0_ypr_mbbl_a.htm">produced</a> about 1.76 billion barrels (73.80 billion gallons) of ULSD. Total ULSD <a href="/dnav/pet/pet_cons_psup_a_EPDXL0_VPP_mbbl_a.htm ">consumption</a> in the United States for all uses was about 1.42 billion barrels (59.56 billion gallons). Although ULSD production was higher than ULSD consumption, the United States <a href="/dnav/pet/pet_move_impcus_a2_nus_EPDXL0_im0_mbbl_a.htm">imported</a> about 0.06 billion barrels (2.40 billion gallons) of ULSD, and about 84% of those imports were from Canada. In 2025, total ULSD imports were equal to about 4% of total ULSD consumption in the United States. The United States <a href="/dnav/pet/pet_move_expc_a_EPDXL0_EEX_mbbl_a.htm">exported</a> about 0.40 billion barrels (16.77 billion gallons) of ULSD in 2025. You can find more information in our <a href="https://www.eia.gov/petroleum/supply/monthly/"><em>Petroleum Supply Monthly</em></a>. </p>
												
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="diesel-fuel/images/crudeoil.png" alt="A diagram showing the flow of crude oil, gasoline, and diesel fuel from supply sources to retail fueling stations."/>
								</div>
								<p class="image-source">Source: U.S. Energy Information Administration (public domain)</p>
								<p class="click-to-enlarge"><a class="enlarge-image" href="diesel-fuel/images/crudeoil.png" alt="A diagram showing the flow of crude oil, gasoline, and diesel fuel from supply sources to retail fueling stations."><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="diesel-fuel/images/ist2_8037455-blue-sky-over-white-truck.jpg" alt="Diesel Fuel Tanker Truck"/>
								</div>
								<p>Diesel fuel tanker truck</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>

						<h2>How does diesel fuel get to a refueling station?</h2>

						<p>Most diesel fuel moves by pipeline from refineries and ports to terminals near major consuming areas. Barges and trains also move diesel fuel to terminals. Trucks transport the diesel fuel from the terminals to retail service stations and to large-volume consumers such as vehicle-fleet operators.</p>

						<p>Diesel fuel and other petroleum products are sent through shared pipelines in <em>batches.</em> These batches are not physically separated in pipelines, and some mixing, or <em>commingling</em>, of products may occur. Because mixing is possible, the quality of the diesel fuel and other products must be tested to make sure they meet required specifications as they enter and leave pipelines. When products fail to meet local, state, or federal specifications, they are either removed and transported back to a refinery for further processing or are sold as different products.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/petroleum.php">U.S. petroleum flow</a></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/petroleum_2022.pdf">U.S. petroleum products consumption by source and sector</a></li>
								
								<li>Monthly Energy Review, <a href="/totalenergy/data/monthly/index.php#petroleum">Petroleum Consumption By Sector&mdash;Tables 3.7a to 3.7c</a></li>
								<li><a href="/dnav/pet/pet_move_impcus_a2_nus_EPDXL0_im0_mbbl_a.htm">U.S. Imports by Country of Origin: Distillate fuel oil</a></li>
								<li><a href="/petroleum/data.php#imports">Data on imports and exports of petroleum</a></li>
								<li><a href="/petroleum/imports/companylevel/">Company Level Imports</a></li>
									<li><a href="/petroleum/fueloilkerosene">Fuel Oil and Kerosene Sales</a>; report suspended</li>
								
								<li><a href="/todayinenergy/index.php?tg=diesel">Articles on diesel</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Where our oil comes from</a></li>
								<li><a href="gasoline/where-our-gasoline-comes-from.php">Where our gasoline comes from</a></li>
								<li><a href="oil-and-petroleum-products/refining-crude-oil.php">Refining crude oil</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=327&t=9">How many gallons of diesel fuel and gasoline are made from one barrel of oil?</a></li>
								<li><a href="/tools/faqs/faq.php?id=32&t=6">How much oil consumed by the United States comes from foreign countries?</a></li>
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

