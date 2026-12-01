<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Solar explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription= 'An introduction to solar energy and types of solar energy conversion technologies including solar thermal and solar photovoltaics (PV).'; // Page description 
    $pageKeywords= 'renewable energy, solar, solar energy'; // Define keywords for search engines 
    $pageSection =  'solar'; // e.g. about or petroleum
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
                    <?php include('includes/solar-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy from the sun</h2>
						<p>The sun has been producing energy for billions of years, and it’s the original source for nearly all the energy we use. People have used the sun's rays (solar radiation) for thousands of years for warmth and for drying food. Over time, we’ve developed technologies to capture solar energy for heat and to convert it into electricity.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="solar/images/SOHO-EIT_Sun_med.jpg" alt="The sun"/>
								</div>
								<p>Radiant energy from the sun has powered life on earth for many millions of years.</p>
								<p class="image-source">Source: <a href="https://sohowww.nascom.nasa.gov/gallery/SolarCorona/eit027.html">NASA</a></p>
							</div>
						</div>
						
						<h2>Solar thermal (heat) energy</h2>

						<p>A <em>solar oven</em> (a box for collecting and absorbing sunlight) is a simple example of a solar energy collection device. In the 1830s, British astronomer John Herschel used a solar oven to cook during an expedition to Africa. Today, we use many different technologies to capture and convert solar energy into useful energy for various purposes.</p>

						<p class="list-header">We use <em>solar thermal energy systems</em> to heat:</p>
						<ul>
							<li>Water for homes, buildings, or swimming pools</li>
							<li>Air inside homes, greenhouses, and other buildings</li>
							<li>Fluids in solar thermal power plants</li>
						</ul>

						<h2>Solar photovoltaic systems</h2>

						<p><em>Solar photovoltaic</em> (PV) devices, or <em>solar cells</em>, convert sunlight directly into electricity. Small PV cells can power calculators, watches, and other small electronic devices. Larger solar cells are grouped to form <em>PV panels</em>, and PV panels are connected in <em>arrays</em> that can produce electricity for an entire house. Some PV power plants have large arrays covering many acres to generate electricity for thousands of homes.</p>

						<h2>Benefits and limitations of solar energy</h2>

						<p class="list-header"><strong>Benefits:</strong></p>
						<ul>
							<li>Solar energy systems do not produce air pollutants or carbon dioxide emissions while operating.</li>
							<li>Solar energy systems on buildings have minimal negative effects on the environment.</li>
						</ul>

						<p class="list-header"><strong>Limitations:</strong></p>
						<ul>
						  <li>The amount of available sunlight depends on the time of day, location, season, and weather conditions.</li>
						  <li>A large surface area is needed to capture enough energy to be useful.</li>
						</ul>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in solar section; this is shared across solar pages -->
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
								<li><a href="/todayinenergy/index.php?tg=%20solar">Articles on solar energy</a></li>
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

