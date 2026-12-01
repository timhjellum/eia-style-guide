<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Diesel fuel surcharges'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'What are diesel fuel surcharges and  how are diesel fuel surcharges are calculated?'; // Page description 
    $pageKeywords = 'diesel, diesel prices, diesel fuel surcharge, fuel surcharge'; // Define keywords for search engines 
    $pageSection =  'diesel-surcharges'; // e.g. about or petroleum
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
                    <?php include('includes/diesel-fuel-surcharges-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>Many shipping and delivery companies and freight carriers include a fuel-cost surcharge in their rates and invoices to cover the cost of diesel fuel.</p>

						<p>We collect and publish retail diesel fuel price data, and many shippers and truckers use that information in their fuel-pricing formulas. We do not calculate, assess, or regulate diesel fuel surcharges, and we cannot tell transportation companies and freight carriers how to calculate a fuel surcharge.</p>

						<p>Every company has its own method for calculating fuel surcharges. Many major transportation companies have information about how they calculate surcharges on their websites. We do not endorse or recommend any method for calculating fuel surcharges.</p>

						<p>You can find <a href="/dnav/pet/pet_pri_gnd_a_epd2d_pte_dpgal_w.htm">weekly retail on-highway diesel fuel prices</a> in our petroleum and other liquids data.</p>

						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="diesel-fuel/prices-and-outlook.php">Diesel prices and outlook</a></li>
								<li><a href="gasoline/prices-and-outlook.php">Gasoline prices and outlook</a></li>
								<li><a href="oil-and-petroleum-products/prices-and-outlook.php">Oil prices and outlook</a></li>
							</ul>
						</div>
												
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="/dnav/pet/pet_pri_gnd_dcus_nus_w.htm">Weekly Retail Gasoline and Diesel Fuel Update</a></li>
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

