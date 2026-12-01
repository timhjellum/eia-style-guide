<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Offshore oil and natural gas'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Offshore U.S. oil and natural gas production in the exclusive economic zone of U.S. coastal waters.'; // Page description 
    $pageKeywords = 'oil, crude oil, oil production, offshore oil production, oil drilling platforms, Gulf of America'; // Define keywords for search engines 
    $pageSection =  'oil-offshore'; // e.g. about or petroleum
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
                    <?php include('includes/offshore-oil-and-gas-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>The coastlines of the United States are not borders of the United States</h2>
						
						<p>The U.S. border is actually 200 miles away from the U.S. coastline. This area around the country is called the Exclusive Economic Zone (EEZ), and energy production in the area is called <em>offshore production</em>.</p>

						<p>In 1983, President Ronald Reagan claimed the EEZ in the name of the United States. In 1994, all countries were granted an EEZ of 200 miles from their coastlines under the International Law of the Sea.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/offshore.gif" alt="Image of a coastline"/>
								</div>
								<p>Image of a coastline</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/EEZmap.png" alt="Map showing Exclusive Economic Zone around the United States and Territories"/>
								</div>
								<p>Map showing Exclusive Economic Zone around the United States and Territories</p>
								<p class="image-source">Source: National Energy Education Development Project (public domain)</p>
							</div>
						</div>
						
						<p>The ocean floor gradually descends from the shoreline into the ocean on a <em>continental shelf</em>. The width of the U.S. continental shelf varies from 10 miles to 250 miles (16 kilometers to 400 kilometers). The water on the continental shelf is relatively shallow, rarely more than 500 feet to 650 feet (150 meters to 200 meters) deep. The ocean floor drops sharply from the shelf down a <em>continental slope</em> to <em>abyssal plains</em> that are 2 miles to 3 miles (3 kilometers to 5 kilometers) below sea level. Many of the plains are flat, but others have jagged mountain ridges, deep canyons, and valleys. The tops of some of these mountain ridges form islands where they extend above the water.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/continentalshelf.gif" alt="diagram of land and ocean overlayed with 3 miles of territorial sea, 200 miles of Exclusive Economic Zone, the Continental Shelf, and Continetal Slope."/>
								</div>
								<p>Diagram of shore and ocean overlaid with territorial sea, Exclusive Economic Zone, the Continental Shelf, and Continental Slope</p>
								<p class="image-source">Source: National Energy Education Development Project (public domain)</p>
							</div>
						</div>
						
						<p>Several federal government agencies manage the natural resources in the EEZ. The U.S. Department of the Interior's Bureau of Ocean Energy Management and Bureau of Safety and Environmental Enforcement manage the development of offshore energy resources by private companies. These companies lease some offshore areas for energy development from the federal government. These companies pay royalties to the government on the energy resources they produce from the leased areas in the ocean. Most states control the 3-mile area that extends off their coasts, but Florida, Texas, and some other states control the waters for as much as 9 miles to 12 miles off their coasts.</p>

					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=MCRFP3FM2&f=A">Federal Offshore U.S. Gulf of America crude oil production</a></li>
								<li><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=MCRFP5F2&f=A">Federal Offshore PADD 5 (California and Alaska) crude oil production</a></li>
								<li><a href="/dnav/ng/hist/na1160_r3fm_2a.htm">Federal Offshore Gulf of America dry natural gas production</a></li>
								<li><a href="/dnav/ng/ng_prod_sum_a_EPG0_FPD_mmcf_a.htm">U.S. dry natural gas state onshore and offshore production</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20offshore">Articles on offshore energy</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/petroleum">Frequently Asked Questions: Crude oil</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#naturalgas">Frequently Asked Questions: Natural gas</a></li>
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

