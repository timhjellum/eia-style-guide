<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Waste-to-energy (MSW)'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How municipal solid waste, trash, or garbage is used to generate electricity in waste-to-energy power plants.'; // Page description 
    $pageKeywords = 'biomass, garbage, trash, waste, waste-to-energy, WTE'; // Define keywords for search engines 
    $pageSection =  'biomass-msw'; // e.g. about or petroleum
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
                    <?php include('includes/waste-to-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Useable energy can be produced from municipal solid waste </h2>
						
						<p class="list-header">Municipal solid waste (MSW), often called <em>garbage</em> or <em>trash</em>, is used to produce energy at waste-to-energy plants and at landfills in the United States. MSW contains:</p>
						<ul>
						  <li>Biomass, or biogenic (plant or animal products), materials such as paper, cardboard, food waste, grass clippings, leaves, wood, and leather products</li>
						  <li>Nonbiomass combustible materials such as plastics and other synthetic materials made from petroleum</li>
						  <li>Noncombustible materials such as glass and metals</li>
						</ul>
						
						<p>In 2018, about 12% of the 292 million tons of MSW produced in the United States was processed in waste-to-energy plants.</p>

						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="total-msw-generation-by-type-of-waste"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#total-msw-generation-by-type-of-waste"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="management-of-msw-us"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#management-of-msw-us"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>Waste-to-energy plants make steam and electricity</h2>
						 
						<p>MSW is usually burned at special waste-to-energy plants that use the heat from the fire to make steam for generating electricity or heating buildings. As of May 2026, 57 <a href="https://www.eia.gov/electricity/data/eia923/">U.S. power plants</a> generated about 12.8 billion kilowatthours of electricity from burning about 26.6 million tons of combustible MSW for electricity generation. Biomass materials has accounted for about 61% of the weight of the combustible MSW and for about 45% of the electricity generated. Many large landfills also generate electricity by using the <a href="biomass/landfill-gas-and-biogas.php">methane gas</a> produced from decomposing biomass in landfills.</p>

						<h2>Waste-to-energy is a waste management option</h2>
						  
						<p>Producing electricity is only one reason to burn MSW. Burning waste also reduces what would probably be buried in landfills. <p>Waste-to-energy plants can reduce 2,000 pounds of garbage to ash that weighs from 300 pounds to 600 pounds, and they reduce the volume of waste by about 87%.</p>

						<h2>Waste-to-energy plants are in many countries</h2>

                        <p>Many countries have waste-to-energy plants. Waste-to-energy plants are widely used in some European countries and in Japan, in part, because those countries have little open space for landfills.</p>
					
                        
                        <div class="article-image">
                            <div class="article-image-slide wide">
                                <div class="article-chart" id="percent-waste-burned"></div>
                                <p class="click-to-enlarge"><a class="enlarge-chart" href="#percent-waste-burned"> <span class="ico magnify"></span>Click to enlarge</a></p>
                            </div>
                        </div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in biomass section; this is shared across biomass pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://www.epa.gov/smm/advancing-sustainable-materials-management-facts-and-figures">Sustainable materials management</a></li>
								<li><a href="/totalenergy/data/monthly/pdf/historical/msw.pdf">Methodology for allocating municipal solid waste to biogenic and non-biogenic energy</a></li>
								<li><a href="http://stats.oecd.org/# ">OECD data - See Environment, Waste, Municipal waste - Generation and treatment, Incineration with energy recovery</a></li>
								<li><a href="/todayinenergy/index.php?tg=waste-to-energy">Articles on waste-to-energy</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="energy-and-the-environment/recycling-and-energy.php">Recycling and energy</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=767&amp;t=3">Does EIA have data on each power plant in the United States?</a></li>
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

