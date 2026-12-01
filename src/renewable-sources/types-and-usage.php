<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Renewable energy explained - types and usage'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types of renewable energy: biomass, geothermal energy, hydropower, solar energy, and wind energy.'; // Page description 
    $pageKeywords = 'renewable energy, hydro, hydroelectric, hydropower, geothermal, geothermal energy, biomass, bioenergy, solar, solar energy, wind, wind energy, wind power'; // Define keywords for search engines 
    $pageSection =  'renewable-types'; // e.g. about or petroleum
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
                    <?php include('includes/types-and-usage-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>There are five main types of renewable energy</h2>

						<p class="list-header"><strong><a href="biomass/">Biomass energy</a></strong>&mdash;Biomass energy is produced from nonfossilized plant materials. There are three main types of biomass energy:</p>
						<ul>
							

							 <li><strong><a href="biofuels/">Biofuels</a></strong>&mdash;Biofuels include ethanol, biodiesel. renewable diesel, and other biofuels. Biofuels are mostly used as transportation fuels in the United States, and ethanol accounts for the largest share of total U.S. biofuel consumption.</li>
							 
							 <li><strong><a href="biomass/waste-to-energy.php">Municipal solid waste</a></strong> and <strong><a href="biomass/landfill-gas-and-biogas.php">biogas</a></strong>&mdash;Municipal solid waste (MSW), or garbage, contains biomass (or biogenic) materials and nonbiomass combustible materials (mainly plastics and other synthetic materials made from petroleum). MSW is burned in waste-to-energy plants to generate electricity. Many <a href="biomass/landfill-gas-and-biogas.php"> landfills in the United States</a> collect and burn biogas to produce electricity. </li>

							<li><strong><a href="biomass/wood-and-wood-waste.php">Wood</a></strong>&mdash;Wood biomass includes:
								<ul>
								<li>Residues from forestry operations and lumber, paper, and furniture mills for use as industrial process heat and to generate electricity</li>
								<li>Fuel wood and wood pellets for space heating and cooking in homes and businesses</li>
								</ul>
							<!---  SUPPRESS The largest single source of wood energy in the United States is <em>black liquor</em>, a residue of pulp, paper, and paperboard production. Wood pellets are mostly used for heating homes in the United States. The United States also <a href="/biofuels/biomass/#dashboard">exports wood pellets (densified biomass) to Europe</a>./!--->
						</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="renewable-sources/images/logs.jpg" alt="logs"/>
								</div>
								<p>Wood is the second-largest source of renewable energy in the United States</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="renewable-sources/images/modern_wind_turbines.jpg" alt="wind farm"/>
								</div>
								<p>A wind farm</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>

							<p><strong><a href="geothermal/">Geothermal energy</a></strong>&mdash;Geothermal energy is heat from the hot interior of the earth or near the earth's surface. Geothermal energy from deep underground is used to generate electricity. The near-constant temperature of the earth near the earth's surface is used in geothermal heat pumps for heating and cooling buildings.</p>

						<p class="list-header"><strong><a href="hydropower/">Hydropower</a></strong>&mdash;Hydropower is electricity produced from flowing water. Most hydropower produced in the United States is from large facilities built by the federal government. There are two general types of hydropower:</p>
						<ul>
							<li><strong><a href="/tools/glossary/index.php?id=Conventional%20hydroelectric%20plant">Conventional hydropower</strong></a> uses water in dams or flowing in streams and rivers to spin a turbine and generate electricity.</li>
							<li><strong><a href="/tools/glossary/index.php?id=Pumped-storage%20hydroelectric%20plant">Pumped-storage systems</strong></a> use and generate electricity by moving water between two reservoirs at different elevations.</li>
						</ul>

						<p class="list-header"><strong><a href="solar/">Solar energy</a></strong>&mdash;Solar energy systems use radiation from the sun to produce heat and electricity. There are three basic categories of solar energy systems:</p>
							<ul>
							<li><strong><a href="solar/photovoltaics-and-electricity.php">Photovoltaic (PV) systems</a></strong> use solar-electric cells that convert solar radiation directly into electricity for powering small devices or generating electricity in solar power plants.</li>
							<li><strong><a href="solar/solar-thermal-collectors.php">Solar thermal heating systems</a></strong> use solar collectors to absorb solar radiation to heat water or air for space heating and water heating.</li>
							
							<li><strong><a href="solar/solar-thermal-power-plants.php">Solar thermal power plants</a></strong> use concentrating solar collectors to focus the sun's rays to heat a fluid to a high temperature for generating electricity.</li>
							</ul>

							<p><strong><a href="wind/">Wind energy</a></strong>&mdash;Wind energy is converted to electricity with wind turbines that are usually grouped together in wind farms. Most U.S. windfarms are in the Central region of the country. There are plans to develop wind energy projects in offshore areas of the United States.</p>
						
							<div class="article-image">
							<div class="article-image-slide wide">
							<div class="image-img">
							<img src="renewable-sources/images/renewable_energy_2025.png" alt="U.S. renewable energy consumption by source and sector, 2025">
							</div>
							<p class="click-to-enlarge"><a href="/totalenergy/data/monthly/pdf/flow/renewable_spaghettichart.pdf" alt="U.S. renewable energy consumption by source and sector, 2025"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							</div>
	
						<br>					
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in renewable sources section; this is shared across renewable sources pages -->
                        <?php include('includes/sidenav.inc');?>
					
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/pdf/flow/renewable_spaghettichart.pdf">U.S. renewable energy consumption by source and sector</a> diagram</li>
								<li><a href="/electricity/data/state/">Historical annual and monthly state-level electricity generation data by source</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#renewable">Monthly Energy Review-Renewable energy</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#electricity">Monthly Energy Review-Electricity</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20renewable">Articles on renewable energy</a></li>
								<li><a href="https://www.energy.gov/eere/renewable-energy">Renewable Energy</a></li>
								<li><a href="http://www.dsireusa.org">Database of State Incentives for Renewables &amp; Efficiency</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=92&amp;t=4">How much U.S. energy consumption and electricity generation comes from renewable sources?</a></li>
								<li><a href="/tools/faqs/faq.php?id=527&amp;t=4">How much of world energy consumption and production is from renewable energy?</a></li>
								<li><a href="/tools/faqs/index.php#renewables">Renewable energy FAQs</a></li>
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



