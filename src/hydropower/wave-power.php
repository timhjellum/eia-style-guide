<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Wave power'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = ' Wave power potential and types of wave energy devices.'; // Page description 
    $pageKeywords = 'wave power, wave energy, hydro kinetic'; // Define keywords for search engines 
    $pageSection =  'hydropower-wave'; // e.g. about or petroleum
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
                    <?php include('includes/wave-power-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Waves have a lot of energy</h2>
						
						<p>Waves form as wind blows over the surface of open water in oceans and lakes. Ocean waves contain tremendous energy. The theoretical annual energy potential of waves off the coasts of the United States was estimated to be as much as 2.64 trillion kilowatthours, which is equal to about 63% of total U.S. utility-scale electricity generation, in 2023. (<em>Utility-scale</em> generation is from electric generators with at least one megawatt of generation capacity.) The west coasts of the United States and Europe and the coasts of Japan and New Zealand have potential sites for harnessing wave energy. Many different methods and technologies for capturing and converting wave energy to electricity are under development. These methods include placing devices on or just below the surface of the water and anchoring devices to the ocean floor.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/portugal_pipeline.jpg" alt="The Pelamis wave power device in use in Portugal"/>
								</div>
								<p>Pelamis wave power device off the coast of Portugal</p>
								<p class="image-source">Source: <a href="https://www.energy.gov/eere/water/marine-and-hydrokinetic-energy-research-development">Marine and Hydrokinetic Technologies Program</a>, U.S. Department of Energy, Energy Efficiency and Renewable Energy (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/CETOUnderwater.jpg" alt="CETO underwater wave energy device"/>
								</div>
								<p>CETO underwater wave energy device</p>
								<p class="image-source">Source:  <a href="https://commons.wikimedia.org/wiki/File:CETOUnderwater1.JPG">Tuscanit</a>, Wikimedia Commons author (GNU free documentation license) (public domain)</p>
							</div>
						</div>

						<h2>Different ways to channel the power of waves</h2>

						<p>One way to harness wave energy is to bend or focus waves into a narrow channel to increase their size and power and to spin the turbines that generate electricity.  Waves can also be channeled into a catch basin or reservoir where the water flows to a turbine at a lower elevation, similar to the way a hydropower dam operates.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="hydropower/images/waveenergy-diagram.png" alt="Diagram of wave energy site."/>
								</div>
								<p>Wave energy site</p>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (NEED) (public domain)</p>
							</div>
						</div>

						<p>The United States has no commercially operating wave energy projects, but several research projects are underway or planned. The U.S. Department of Energy's <a href="https://openei.org/wiki/Marine_and_Hydrokinetic_Technology_Database">Marine and Hydrokinetic Technology Database</a> provides information on marine and hydrokinetic renewable energy in the United States and around the world.</p> 
						
						<p><em>Last updated: May 23, 2024.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in hydropower section; this is shared across hydropower pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="http://www.youtube.com/watch?v=F0mzrbfzUpM">How wave power works</a></li>
								<li><a href="https://www.energy.gov/eere/articles/how-are-ocean-waves-converted-electricity">How are Ocean Waves Converted to Electricity?</a></li>
								<li><a href="https://www.energy.gov/eere/water/marine-energy-program">Marine Energy Program</a></li>
								<li><a href="https://www.energy.gov/eere/water/marine-and-hydrokinetic-resource-assessment-and-characterization#Wave_Resource_Assessments">Marine and Hydrokinetic Resource Assessment and Characterization</a></li>
								<li><a href="https://openei.org/wiki/PRIMRE/Databases/Projects_Database">Marine and Hydrokinetic Technology Database</a></li>
								<li><a href="https://tethys.pnnl.gov/">Tethys (information and data on marine energy technologies and the environment)</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								<li><a href="renewable-sources">Renewable energy</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/index.php#renewables">Renewable energy FAQs</a></li>
								<li><a href="/tools/faqs/index.php#generalenergy">General energy FAQs</a></li>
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

