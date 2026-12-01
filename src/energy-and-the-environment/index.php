<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy and the environment explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = "A list of links to EIA's overviews of the environmental effects of different energy sources."; // Page description 
    $pageKeywords = 'energy, environment, pollution, air pollution'; // Define keywords for search engines 
    $pageSection = 'environment'; // e.g. about or petroleum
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
                    <?php include('includes/energy-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy has environmental impact</h2>
						
						<p>Producing, delivering, and using energy can affect the environment. The type and size of the effects vary.</p>
						
						<h2>Overview of each major energy source's effects on the environment</h2>
						<div class="l-row l-three-col-even">
							<div class="l-col">
								<ul>
									<li class="header">Nonrenewable energy</li>
									<li><a href="coal/coal-and-the-environment.php">Coal</a></li>
									<li><a href="natural-gas/natural-gas-and-the-environment.php">Natural gas</a></li>

									<li><a href="nuclear/nuclear-power-and-the-environment.php">Nuclear</a></li>
									<li><a href="oil-and-petroleum-products/oil-and-the-environment.php">Oil and petroleum products</a>
										<ul>
										<li><a href="gasoline/gasoline-and-the-environment.php">Gasoline</a></li>
										<li><a href="diesel-fuel/diesel-and-the-environment.php">Diesel fuel</a></li>
										</ul>
									</li>
								</ul>
							</div>
							<div class="l-col">
								<ul>
									<li class="header">Renewable energy</li>
									<li><a href="biomass/biomass-and-the-environment.php">Biomass</a></li>
									<li><a href="biofuels/biofuels-and-the-environment.php">Biofuels</a></li>
									<li><a href="geothermal/geothermal-energy-and-the-environment.php">Geothermal</a></li>
									<li><a href="hydropower/hydropower-and-the-environment.php">Hydropower</a></li>
									<li><a href="solar/solar-energy-and-the-environment.php">Solar</a></li>
									<li><a href="wind/wind-energy-and-the-environment.php">Wind</a></li>
								</ul>
							</div>
							<div class="l-col">
								<ul>
									<li class="header">Secondary energy</li>
									<li><a href="electricity/electricity-and-the-environment.php">Electricity</a></li>
								</ul>
							</div>
						</div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in energy and the environment section; this is shared across energy and the environment pages -->
                        <?php include('includes/sidenav.inc');?>
						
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

