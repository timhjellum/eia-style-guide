<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Oil and petroleum products explained in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A definition of petroleum and a brief introduction to how crude oil formed.'; // Page description 
    $pageKeywords = 'oil, petroleum, crude oil, oil refining, refineries, petroleum refineries, oil refineries, petroleum products, gasoline, diesel, distillate, jet fuel, heating oil, residual fuel oil, hydrocarbon gas liquids'; // Define keywords for search engines 
    $pageSection =  'oil-products'; // e.g. about or petroleum
	$pageSectionTab =  'in-depth'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/oil-and-petroleum-products-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How was crude oil formed? </h2>
						<p>Crude oil was formed from the remains of animals and plants (diatoms) that lived millions of years ago in a marine environment before the existence of dinosaurs. Over millions of years, the remains of these animals and plants were covered by layers of sand, silt, and rock. Heat and pressure from these layers turned the remains into what we now call crude oil.  The word <em>petroleum</em> means <em>rock oil</em> or <em>oil from the earth.</em> </p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/petroleumandnatgasformation.jpg" alt="Three images,  about Petroleum & Natural Gas Formation. Adapted from the National Energy Education Development Project.
									The first image is about the Ocean 300 to 400 million years ago. Tiny sea plants and animals died and were buried on the ocean floor. Over time, they were covered by layers of sand and silt.
									The second image is about the Ocean 50 to 100 million years ago. Over millions of years, the remains were buried deeper and deeper. The enormous heat and pressure turned them into oil and gas.
									The third image is about Oil & Gas Deposits. Today, we drill down through layers of sand, silt, and rock to reach the rock formations that contain oil and gas deposits."/>
								</div>
								<p class="image-source">Source: U.S. Energy Information Administration (public domain)</p>
								<p class="click-to-enlarge"><a class="enlarge-image" href="oil-and-petroleum-products/images/petroleumandnatgasformation.jpg"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/diatoms.jpg" alt="Diatom image: Group of cleaned frustules"/>
								</div>
								<p>Diatoms magnified under a microscope.</p>
								<p class="image-source">Source: Image used by permission from <a href="http://www.micrographia.com/specbiol/alg/diato/diat0200/diatom05.htm">Micrographia</a></p>
							</div>
						</div>
						
						<p><em>Last updated: December 11, 2018</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://www.energy.gov/fe/about-us/students-and-teachers">Learning About Fossil Fuels-For Younger Students</a></li>
								<li><a href="https://energy.usgs.gov/">United States Geological Survey—Energy Resources</a></li>
								<li><a href="/todayinenergy/index.php?tg=crude%20oil">Articles on crude oil</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/imports-and-exports.php">Oil: crude and petroleum products</a></li>
								<li><a href="oil-and-petroleum-products/offshore-oil-and-gas.php">Offshore oil and gas</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=38&amp;t=6">Does the world have enough oil to meet our future needs?</a></li>
								<li><a href="/tools/faqs/faq.php?id=41&amp;t=6">What are petroleum products, and what is petroleum used for?</a></li>
								<li><a href="/tools/faqs/index.php#oil/petroleum">More oil/petroleum FAQs</a></li>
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

