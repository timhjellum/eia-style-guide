<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Geothermal energy and the environment'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Environmental issues and benefits related to use of geothermal energy.'; // Page description 
    $pageKeywords = 'geothermal, renewables, environment, renewable energy'; // Define keywords for search engines 
    $pageSection =  'geothermal-environment'; // e.g. about or petroleum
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
                    <?php include('includes/geothermal-energy-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>Clean energy</h2>
						
						<p>The environmental effects of geothermal energy depend on how it’s used. <a href="geothermal/use-of-geothermal-energy.php">Direct-use applications (like heating buildings) and geothermal heat pumps</a> have almost no negative effects on the environment. In fact, they can be good for the environment because the more we use geothermal resources, the less we use energy sources that are more harmful to the environment.</p>
						
						<h2>Geothermal power plant emissions </h2>
    
						<p>Unlike power plants that burn fossil fuels, such as coal or natural gas, geothermal power plants do not burn fuel to generate electricity. Although they may release small amounts of sulfur dioxide and carbon dioxide, their emissions are far lower than fossil fuel-fired power plants:</p>

						<ul>
						
							<li>About 97% less sulfur compounds (which cause acid rain)</li>
							<li>About 99% less carbon dioxide (a <a href="https://www.eia.gov/tools/glossary/?id=greenhouse_gas">greenhouse gas</a>)

						</ul>

						<p>Geothermal power plants use <em>scrubbers</em> to remove hydrogen sulfide, a gas naturally found in geothermal reservoirs. Most geothermal power plants also inject the steam and water they use back into the earth. This recycling helps renew the geothermal resource and further reduces emissions from the power plant.</p>

						<h2>Protecting natural geothermal features</h2>

						<p>Many beautiful geothermal features, such as geysers and fumaroles in Yellowstone National Park, are protected by law because they are considered natural treasures.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="geothermal/images/ist2_8602849-grand-prismatic-spring.jpg" alt="Grand Prismatic Sprinag, Yellowstone National Park, Wyoming"/>
								</div>
								<p>Grand Prismatic Spring, Yellowstone National Park, Wyoming</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in geothermal section; this is shared across geothermal pages -->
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
								<li><a href="/todayinenergy/index.php?tg=%20geothermal">Articles on geothermal</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/renewables">Frequently Asked Questions: Renewables</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/environment">Frequently Asked Questions: Environment</a></li>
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


