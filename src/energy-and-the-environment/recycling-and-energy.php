<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Recycling and energy'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to recycling and how recycling can conserve energy.'; // Page description 
    $pageKeywords = 'energy, environment, recycling'; // Define keywords for search engines 
    $pageSection = 'environment-recycling'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/recycling-and-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>Recycling saves energy and other resources</h2>
						
						<p>Recycling is the process of collecting and processing materials that would otherwise be thrown away as trash and turning them into new products. Recycling often saves energy and natural resources.</p>

						<p>Natural resources include land, plants, minerals, and water. When we use materials more than once, we conserve natural resources.</p>
						
						<p>Making a product from recycled materials almost always requires less energy than it does to make the product from new materials. For example, using recycled aluminum cans to make new aluminum cans uses 95% less energy than using bauxite ore, the raw material aluminum is made from.</p> 
						
											
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="energy-and-the-environment/images/kids_recycling.jpg" alt="Kids recycling"/>
								</div>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in energy and the environment section; this is shared across energy and the environment pages -->
                        <?php include('includes/sidenav.inc');?>
						
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="use-of-energy/efficiency-and-conservation.php">Energy efficiency and conservation</a></li>
								<li><a href="biomass/waste-to-energy.php">Waste-to-energy (Municipal Solid Waste)</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/index.php#environment">Frequently Asked Questions: Environment</a></li>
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

