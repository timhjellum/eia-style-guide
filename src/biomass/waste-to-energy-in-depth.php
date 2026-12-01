<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Waste-to-energy (MSW) in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How a municipal waste-to-energy power plant converts municipal trash or garbage into electricity with a detailed diagram of a waste-to-energy facility.'; // Page description 
    $pageKeywords = 'biomass, garbage, trash, waste, waste-to-energy, WTE '; // Define keywords for search engines 
    $pageSection =  'biomass-msw-indepth'; // e.g. about or petroleum
	$pageSectionTab =  'in-depth'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/waste-to-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How waste-to-energy plants work</h2>

						<p>Waste-to-energy plants burn municipal solid waste (MSW), often called <em>garbage</em> or <em>trash</em>, to produce steam in a boiler, and the steam is used to power an electric generator turbine.</p>
						
						<p>MSW is a mixture of energy-rich materials such as paper, plastics, yard waste, and products made from wood. For every 100 pounds of MSW in the United States, about 85 pounds can be burned as fuel to generate electricity. Waste-to-energy plants reduce 2,000 pounds of garbage to ash that weighs between 300 pounds and 600 pounds, and they reduce the volume of waste by about 87%.</p>

						<p>The most common waste-to-energy system in the United States is the mass-burn system. In this system, unprocessed MSW is burned in a large incinerator with a boiler and a generator to produce electricity. A less common type of system processes MSW to remove noncombustible materials to produce <a href="/tools/glossary/index.php?id=Refuse-derived%20fuel%20(RDF)">refuse-derived fuel (RDF)</a>.				
						</p>



						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="biomass/images/wastetoenergy.png" alt="image showing how a mass burn waste-to-energy plant work"/>
								</div>
								<p>A mass-burn waste-to-energy plant</p>
								<p class="image-source">Source: Adapted with permission from <a href="http://www.deltawayenergy.com">Deltaway Energy</a></p>
							</div>
						</div>
						
						<p>Generating electricity in a mass-burn waste-to-energy plant is a seven-step process:</p>
						<ol>
						  <li>Waste is dumped from garbage trucks into a large pit.</li>
							 <li>A giant claw on a crane grabs waste and dumps it into a combustion chamber.</li>
							 <li>The waste (fuel) is burned, releasing heat.</li>
							 <li>The heat turns water into steam in a boiler.</li>
							 <li>The high-pressure steam turns the blades of a turbine generator to produce electricity.</li>
							 <li>An air-pollution control system removes pollutants from the combustion gas before it is released through a smoke stack.</li>
							 <li>Ash is collected from the boiler and the air-pollution control system.</li>
						</ol>
						
						<!---  SUPPRESS- MOVED TO BASICS PAGE<p>Waste-to-energy plants reduce 2,000 pounds of garbage to ash weighing about 300 pounds to 600 pounds.</p>

						<h2>Waste-to-energy around the world</h2>

						<p>Many countries use waste-to-energy plants to capture the energy in MSW. The use of waste-to-energy plants in some European countries and in Japan is relatively high, in part because those countries have little open space for landfills.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="percent-waste-burned"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#percent-waste-burned"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div> /!--->
						

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in biomass section; this is shared across biomass pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="energy-and-the-environment/recycling-and-energy.php">Recycling and energy</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/annual/index.php#renewable">Annual Energy Review: Renewable energy</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review: Renewable energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=waste-to-energy">Articles on waste-to-energy</a></li>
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

