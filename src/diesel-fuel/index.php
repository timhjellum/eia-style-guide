<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Diesel fuel explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'What is diesel fuel and how is it made?'; // Page description 
    $pageKeywords = 'diesel, diesel fuel, ultra-low sulfur diesel, ULSD'; // Define keywords for search engines 
    $pageSection =  'diesel-fuel'; // e.g. about or petroleum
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
                    <?php include('includes/diesel-fuel-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is diesel fuel?</h2>
						<p>Diesel fuel is the common term for <a href="/tools/glossary/index.php?id=Distillate fuel oil">distillate fuel oil</a>, which is sold for motor vehicles that have a <a href="https://www1.eere.energy.gov/vehiclesandfuels/pdfs/basics/jtb_diesel_engine.pdf">compression ignition engine</a>. The inventor of the diesel engine, German engineer <a href="/kids/energy.php?page=fp_diesel">Rudolf Diesel</a>, patented his original design in 1892.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">One of the fuels that Rudolf Diesel originally considered for his engine was vegetable seed oil, an idea that eventually contributed to <a href="biofuels/biodiesel-rd-other-basics.php"><em>biodiesel</em></a> production and use today.</p>
								</div>
							</div>
						</div>
						<p>You can find diesel engines in many types of vehicles, including:</p>
						<ul>
							<li>Freight and delivery trucks</li>
							<li>Trains</li>
							<li>Buses</li>
							<li>Boats</li>
							<li>Farm, construction, and military vehicles</li>
							<li>Cars and light trucks</li>
							
						</ul>
						
						<p>Diesel fuel is also used in diesel-engine generators to generate electricity, for example, in remote villages in Alaska. Diesel generators often serve as backup and emergency power in:</p>

					<ul>

							<li>Industrial facilities</li>
							<li>Large buildings</li>
							<li>Institutional facilities</li>
							<li>Hospitals</li>
							<li>Electric utilities</li>
						</ul>


						<h2>What is diesel fuel made from?</h2>

						<p>Diesel fuel is refined from crude oil and from biomass materials. Most of the diesel fuel produced and consumed in the United States is refined from crude oil at petroleum refineries. U.S <a href="https://www.eia.gov/energyexplained/oil-and-petroleum-products/refining-crude-oil.php">petroleum refineries</a> produce an average of 11 gallons to 12 gallons of diesel fuel from each 42-gallon (U.S.) barrel of crude oil. The United States also produces and consumes <a href="biofuels/biodiesel-rd-other-basics.php">biomass-based diesel fuels</a>.</p>
						
						<p>Before 2006, most diesel fuel sold in the United States contained high quantities of <a href="/tools/glossary/index.php?id=Sulfur">sulfur</a>. The sulfur in diesel fuel produces air pollution emissions that are harmful to human health. In 2006, the U.S. Environmental Protection Agency issued requirements to reduce the sulfur content of diesel fuel sold for use in the United States. The requirements were phased in over time, beginning with diesel fuel sold for vehicles used on roadways and eventually including all non-road diesel fuel. Diesel fuel now sold in the United States for on-highway use is ultra-low sulfur diesel (ULSD), which has a sulfur content of 15 parts per million or less. Most diesel fuel sold for <a href="/tools/glossary/index.php?id=Off-highway%20use">off-highway</a> (or non-road) use is also ULSD.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="diesel-fuel/images/freight_truck_with_diesel_engine.jpg" alt="A photograph of a large freight truck that has a diesel engine"/>
								</div>
								<p>Freight truck with diesel engine</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							
						</div>

									
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
								<li><a href="oil-and-petroleum-products/">Oil: crude and petroleum products</a></li>
								<li><a href="gasoline/">Gasoline</a></li>
							</ul>
						</div>
						
											
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/dnav/pet/pet_cons_prim_a_EPD2DXL0_P00_Mgalpd_a.htm">Prime Supplier Sales Volumes&mdash;data on diesel sales by state</a></li>
								<li><a href="https://www.eia.gov/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="https://www.eia.gov/dnav/pet/pet_pri_gnd_dcus_nus_w.htm">Weekly Retail Gasoline and Diesel Fuel Prices</a></li>
								<li><a href="/todayinenergy/index.php?tg=diesel">Articles on diesel</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#diesel">Frequently Asked Questions: Diesel</a></li>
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

