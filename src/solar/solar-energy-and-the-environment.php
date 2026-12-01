<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Solar energy and the environment'; // e.g. Contact Us or Petroleum Data 
    $pageDescription= 'Environmental issues, effects, impacts, and benefits of solar energy production and use.'; // Page description 
    $pageKeywords= 'renewable energy, solar, environmental impacts of solar energy, environmental benefits of solar energy'; // Define keywords for search engines 
    $pageSection =  'solar-environment'; // e.g. about or petroleum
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
                    <?php include('includes/solar-energy-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Solar energy emissions</h2>

						<p>Solar energy technologies and power plants do not produce air pollution or greenhouse gases when operating. Using solar energy can help the environment indirectly when solar energy replaces energy sources that produce harmful emissions. Although using solar energy technologies is generally environmentally friendly, producing and disposing of solar energy technologies have some effect on the environment.</p>

						<h2>Manufacturing and materials</h2>

						<p>Solar energy technologies require materials, such as metal and glass, that take a lot of energy to produce. The environmental impact related to producing these materials could be associated with the environmental impact of solar energy systems. Studies have shown that a photovoltaic (PV) system can produce energy equal to the energy used to manufacture it within 1 to 4 years. Most PV systems operate for 30 years or more, which means they continue to operate long after the initial energy investment is repaid.</p>

						<h2>Hazardous chemical use and disposal</h2>

						<p>Manufacturing PV cells and panels involves hazardous chemicals. These chemicals must be handled carefully to prevent them from being released into the environment. Some types of PV cells contain heavy metals, which require special handling when they are retired. Some solar thermal systems use potentially hazardous fluids to transfer heat, and leaks could be harmful. U.S. environmental laws regulate how these hazardous materials are used and disposed of. The U.S. Department of Energy supports various projects  to address end-of-life issues  for solar energy technologies, including recycling materials from old cells and panels. Several states have also enacted laws that encourage solar panel recycling.</p>

						<h2>Land use</h2>

						<p>Like any large power plant, solar power plants can affect the local environment. Clearing land for a power plant can affect the habitats of native plants and animals. However, installing solar power plants on farm land that isn’t ideal for farming or integrating them into farms may offer economic and environmental benefits to farmers.</p>
						
						<h2>Water use and wildlife</h2>

						<p>Some solar power plants need water to clean solar collectors and concentrators or to cool equipment. In dry environments, using large volumes of ground water or surface water for cleaning could affect the ecosystems that depend on those water sources. In addition, the intense beam of concentrated sunlight from <a href="https://www.eia.gov/energyexplained/solar/solar-thermal-power-plants.php#SolarPowerTowers">solar power towers</a> can harm birds and insects that fly into it.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="solar/images/solar_array_Marine_Corps_Air_Ground_Combat_Center.jpg" alt="An array of solar panels supplies energy for necessities at Marine Corps Air Ground Combat Center in Twentynine Palms, Calif."/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>An array of solar photovoltaic panels supplies electricity at Marine Corps Air Ground Combat Center in Twentynine Palms, California</p>
								<p class="image-source">Source: U.S. Marine Corps photo by Pfc. Jeremiah Handeland/<a href="http://commons.wikimedia.org/wiki/File:US_Navy_090213-M-4820H-035_An_array_of_solar_panels_supplies_energy_for_necessities_at_Marine_Corps_Air_Ground_Combat_Center_Twentynine_Palms,_Calif.jpg">Released</a> (public domain)</p>
							</div>
						</div>
				
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in solar section; this is shared across solar pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="energy-and-the-environment">Energy and the environment</a></li>
								<li><a href="electricity/electricity-and-the-environment.php">Electricity and the environment</a></li>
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


