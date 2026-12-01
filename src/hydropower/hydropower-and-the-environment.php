<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Hydropower and the environment'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Environmental issues, effects, impacts, and benefits of hydroelectricity generation.'; // Page description 
    $pageKeywords = 'hydropower, hydro, hydroelectric, hydroelectricity, hydro dams, fish ladders,'; // Define keywords for search engines 
    $pageSection =  'hydropower-environment'; // e.g. about or petroleum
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
                    <?php include('includes/hydropower-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Dams are not just for generating electricity</h2>
  
						<p>Most dams in the United States were built mainly for flood control, municipal water supply, and irrigation. Although many dams have hydroelectric generators, most dams were not built specifically for hydropower generation. Hydropower generators produce clean energy because they do not directly emit air pollutants. However, dams, reservoirs, and hydroelectric generators can affect the environment.</p>

						<h2>Dams have some environmental impact</h2>
						
						<p>A dam that creates a reservoir&mdash;diverts water to a run-of-river hydropower plant&mdash;may obstruct fish migration. A dam and reservoir can change natural water temperatures, water chemistry, river flow characteristics, and silt loads. These changes can affect the ecology and the physical characteristics of the river, which may negatively affect native plants and animals in and around the river.</p>
							
						<p>Reservoirs may also cover important natural areas, agricultural land, or archeological sites. A reservoir or a dam’s operation may also result in relocating people. The physical location of a dam or reservoir, the dam operations, or using the river’s water can change the environment over a much larger area than the reservoir.</p>

						<h2>Dams have associated emissions</h2>
  
						<p>Manufacturing the concrete and steel in hydropower dams requires equipment that may produce emissions. If fossil fuels are an energy source for making these materials, then the emissions associated with those fuels could be associated with the electricity that hydropower facilities generate. However, given the long operating lifetime of a hydropower plant (50 years to 100 years), those construction emissions are offset by the emissions-free hydroelectricity.</p>

						<p>Greenhouse gases (GHG) such as carbon dioxide and methane form in natural aquatic systems and in human-made water storage reservoirs as a result of the aerobic and anaerobic decomposition of biomass in the water. The exact amounts of GHG that form in and are emitted from hydropower reservoirs is uncertain and depend on many site-specific and regional factors.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/ist2_2043240-fish-ladder-at-the-bonneville-dam.jpg" alt="Fish ladder at the Bonneville Dam on the Columbia River separating Washington and Oregon"/>
								</div>
								<p>Fish ladder at the Bonneville Dam on the Columbia River separating Washington and Oregon</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The Safe Harbor Dam on the Susquehanna River in Pennsylvania has elevators that lift migrating shad from the base of the dam to the top of the reservoir.</p>
								</div>
							</div>
						</div>
						 
						<h2>Fish ladders help fish reach their spawning grounds</h2>
						<p>Hydropower turbines kill and injure some of the fish that pass through the turbine. The U.S. Department of Energy has sponsored research and development of turbines that could reduce fish deaths to lower than 2%, compared with fish kills of 5% to 10% for the best existing turbines.</p>
						
						<p>Many species of fish, such as salmon and shad, swim up rivers and streams from the sea to reproduce in their spawning grounds. Dams can block their way. Different approaches to fixing this problem include constructing <em>fish ladders</em> and elevators that help fish move around or over dams to the spawning grounds upstream.</p> 
						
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
								<li><a href="renewable-sources/">Renewable energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20hydroelectric">Articles on hydroelectricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#renewables">Frequently Asked Questions: Renewables</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#environment">Frequently Asked Questions: Environment</a></li>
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

