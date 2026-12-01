<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Refining crude oil'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'What oil/petroleum refineries are, and the amounts of the major petroleum products produced from one barrel of oil.'; // Page description 
    $pageKeywords = 'oil refining, oil refineries, petroleum refineries , gasoline, diesel fuel, jet fuel, residual fuel oil'; // Define keywords for search engines 
    $pageSection =  'oil-refining'; // e.g. about or petroleum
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
                    <?php include('includes/refining-crude-oil-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is a refinery?</h2>

						<p>Petroleum refineries convert crude oil and other liquids into many petroleum products that people use every day. Most refineries focus on producing transportation fuels. On average, U.S. refineries produce, from a 42-gallon barrel of crude oil: 
						<ul>
						<li>About 19 to 20 gallons of <a href="gasoline/">motor gasoline</a></li>
						<li>11 to 13 gallons of <a href="/tools/glossary/index.php?id=Distillate%20fuel%20oil">distillate fuel</a>, most of which is sold as <a href="diesel-fuel/">diesel fuel</a></li>
						<li>3 to 5 gallons of jet fuel</li>
						 </ul>
						 </p>

						<p>More than a dozen other petroleum products are also produced in refineries, including liquids the petrochemical industry uses to make a variety of chemicals and plastics. The amount (volume) of individual <a href="oil-and-petroleum-products/refining-crude-oil-inputs-and-outputs.php">products produced</a> varies from month to month and year to year as refineries adjust production to meet market demand and to maximize profitability.</p>
						
						<p>A refinery runs 24 hours a day, 365 days a year and requires a large number of employees. A refinery can occupy as much land as several hundred football fields.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/products_from_barrel_crude_oil.png" alt="graphic illustration of a barrel to show the major products that are produced from refining a barrel of crude oil">
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="oil-and-petroleum-products/images/products_from_barrel_crude_oil.png" alt="graphic illustration of a barrel to show the major products that are produced from refining a barrel of crude oil"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="oil-and-petroleum-products/images/pascagoula.jpg" alt="A night photo of the Pascagoula Refinery, Mississippi"/>
								</div>
								<p>A photo of the Pascagoula Refinery in Mississippi</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="oil-and-petroleum-products/refining-crude-oil-inputs-and-outputs.php">Refining crude oil&mdash;Inputs and outputs</a>
								<li><a href="/dnav/pet/pet_pnp_pct_dc_nus_pct_m.htm">Refinery yield</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20refining">Articles on oil/petroleum refining</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="gasoline/">Gasoline</a></li>
								<li><a href="diesel-fuel/">Diesel fuel</a></li>
								<li><a href="heating-oil/">Heating oil</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=547&amp;t=6">Does EIA have data on the type or quality of crude oil?</a></li>
								<li><a href="/tools/faqs/faq.php?id=41&amp;t=6">What are petroleum products, and what is petroleum used for?</a></li>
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

