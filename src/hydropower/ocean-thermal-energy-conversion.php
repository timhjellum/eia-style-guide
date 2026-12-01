<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Ocean thermal energy conversion'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to ocean thermal energy conversion (OTEC) and a brief history of OTEC.'; // Page description 
    $pageKeywords = 'ocean thermal energy conversion, OTEC'; // Define keywords for search engines 
    $pageSection =  'hydropower-ocean'; // e.g. about or petroleum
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
                    <?php include('includes/ocean-thermal-energy-conversion-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Temperature differences in ocean waters can produce electric power</h2>

						<p>Ocean thermal energy conversion (OTEC) is a process or technology for producing energy by harnessing the temperature differences (thermal gradients) between ocean surface waters and deep ocean waters.</p>

						<p>Energy from the sun heats the surface water of the ocean. In tropical regions, surface water can be much warmer than deep water. This temperature difference can be used to produce electricity and to desalinate ocean water. Ocean Thermal Energy Conversion (OTEC) systems use a temperature difference (of at least 20&deg; Celsius or 36&deg; Fahrenheit) to power a turbine to produce electricity. Warm surface water is pumped through an evaporator containing a working fluid. The vaporized fluid drives a turbine or generator. The vaporized fluid is turned back to a liquid in a condenser cooled with cold ocean water pumped from deeper in the ocean. OTEC systems using seawater as the working fluid produce desalinated water through the condensation process.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/oceanthermal.png" alt="A Diagram of an Ocean Thermal Energy Conversion (OTEC) system"/>
								</div>
								<p>A simple diagram of an open-cycle ocean thermal energy conversion system</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/OTEC_in_Hawaii.jpg" alt="An aerial photo of OTEC Plant on the Kona Coast of Hawaii"/>
								</div>
								<p>An experimental OTEC plant on the Kona Coast in Hawaii</p>
								<p class="image-source">Source: U.S. Department of Energy (public domain)</p>
							</div>
						</div>

						<p>The United States became involved in OTEC research in 1974 when the Natural Energy Laboratory of Hawaii Authority was established. The laboratory is one of the world's leading test facilities for OTEC technology. The laboratory operated a 250 kilowatt (kW) demonstration OTEC plant for six years in the 1990s. The United States Navy supported the development of a 105 kW demonstration OTEC plant at the laboratory site. This facility became operational in 2015 and supplies electricity to the local electricity grid.</p>

						<p>Other larger OTEC systems are in development or planned in several countries, mostly to supply electricity and desalinated water for island communities.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in hydropower section; this is shared across hydropower pages -->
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
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=hydroelectric">Articles on hydroelectricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#renewables">Frequently Asked Questions: Renewables</a></li>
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

