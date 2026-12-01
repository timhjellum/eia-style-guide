
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'History of gasoline'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A brief history of gasoline.'; // Page description 
    $pageKeywords = 'history of gasoline'; // Define keywords for search engines 
    $pageSection =  'gasoline-history'; // e.g. about or petroleum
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
                    <?php include('includes/history-of-gasoline-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Gasoline was initially discarded</h2>
						<p>Edwin Drake dug the first U.S. crude oil well in Pennsylvania in 1859 and distilled the oil to produce kerosene for  lighting. Although other petroleum products, including gasoline, were also produced in the distillation process, Drake had no use for them, so he discarded them. It wasn't until 1892, when the automobile was invented, that gasoline was recognized as a valuable fuel. By 1920, 9 million vehicles powered by gasoline were on the road, and service stations selling gasoline were opening around the country. Today, gasoline is the fuel for nearly all light-duty vehicles in the United States.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="gasoline/images/ist2_6960181-model-t-car.jpg" alt="Model T vehicle">
								</div>
							</div>
							<div class="article-image-slide">
								<p>Model T car</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						<h2>Gasoline octane and lead levels increased over time</h2>
						<p>By the 1950s, cars were becoming bigger and faster. Gasoline octane increased, and lead was added to improve engine performance. </p>

						<h2>Leaded gasoline was eventually taken off the U.S. market</h2>
						<p>Unleaded gasoline was introduced in the 1970s, when health problems from lead became apparent. In the United States, leaded gasoline for use in on-road vehicles was completely phased out as of January 1, 1996. Most other countries have also stopped using leaded gasoline in vehicles. In the United States, retail gasoline is usually sold in <a href="gasoline/">three grades</a> based on octane levels: regular, midgrade, and premium.</p>
						
						<h2>Ethanol is added to gasoline</h2>
						
						<p>In 2005, the U.S. Congress enacted a Renewable Fuel Standard (RFS) that set minimum requirements for using renewable fuels, including <a href="biofuels/ethanol-use.php">ethanol</a>, in motor fuels. In 2007, the RFS targets were set to rise steadily to 36 billion gallons by 2022. In 2022, about 13.6 billion gallons of fuel ethanol were added to motor gasoline in the United States. In most areas of the country, retail <a href="/tools/glossary/index.php?id=Motor gasoline">finished motor gasoline</a> is about 10% fuel ethanol by volume.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
							<li class="head"><h2>Also on Energy Explained</h2></li>
							<li><a href="us-energy-facts/">U.S. energy facts</a></li>
							<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							<li><a href="biofuels/">Biofuels</a></li>

							</ul>
						</div>

						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/dnav/pet/pet_cons_prim_a_EPM0_P00_Mgalpd_m.htm">Data on U.S. state-level gasoline consumption</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#consumption">Table 2.5 Transportation sector energy consumption (historical data for the United States)</a></li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#gasoline">Frequently Asked Questions: Gasoline</a></li>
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



