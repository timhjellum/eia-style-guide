<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Wind explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to wind energy and how it forms, and to of the daily wind cycle.'; // Page description 
    $pageKeywords = 'wind energy, wind power'; // Define keywords for search engines 
    $pageSection =  'wind'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/wind-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy from moving air</h2>
						
						<p>Wind is caused by uneven heating of the earth's surface by the sun. Because the earth's surface is made up of different types of land and water, the earth absorbs the sun's heat at different rates. One example of this uneven heating is the daily wind cycle.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="wind/images/WINDENERGY1.png" alt="Image of how uneven heating of water and land causes wind. Land heats up faster than water. Warm air over the land rises. Cool air over the water moves in."/>
								</div>
								<p>How uneven heating of water and land causes wind</p>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
						</div>

						<h2>The daily wind cycle</h2>

						<p>During the day, air above land heats up faster than air above water. Warm air above land expands and rises, and heavier, cooler air rushes in to take its place, creating wind. At night, the winds are reversed because air cools more rapidly over land than it does over water.</p>

						<p>In the same way, the atmospheric winds that circle the earth are created because the land near the earth's equator is hotter than the land near the North Pole and the South Pole.</p>

						<h2> Wind energy for electricity generation</h2>
						  
						<p>Today, wind energy is mainly used to generate electricity. Water-pumping windmills were once used throughout the United States, and some still operate on farms and ranches, mainly to supply water for livestock.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in wind section; this is shared across wind pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usages</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20wind">Articles on wind energy</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/renewables">Frequently Asked Questions: Renewables</a></li>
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

