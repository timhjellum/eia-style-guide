<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Sources of energy'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to renewable and nonrenewable energy sources and the major types of each.'; // Page description 
    $pageKeywords = 'energy, sources of energy, nonrenewable energy, renewable energy'; // Define keywords for search engines 
    $pageSection =  'what-sources'; // e.g. about or petroleum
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
                    <?php include('includes/sources-of-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy sources</h2>

						<p>Energy comes in many forms, but all sources are either <em><a href="https://wwwdev.eia.gov/energyexplained/renewable-sources/">renewable</a></em> or <em>nonrenewable</em>. Both types of  energy can be used as <em><a href="/tools/glossary/index.php?id=Primary%20energy">primary energy</a></em> sources (an energy source in its original form) to produce useful energy such as heat, or they can be used to produce <em>secondary energy</em> sources such as <a href="https://www.eia.gov/energyexplained/electricity/">electricity</a> and <a href="https://www.eia.gov/energyexplained/hydrogen/">hydrogen</a>.</p>
						
						
						<h2>Nonrenewable energy</h2> 
						
						<p><a href="https://www.eia.gov/states/overview">In the United States</a>, nonrenewable energy is the primary source of the energy we use, which includes:
						<div class="image-img">
									<img src="what-is-energy/images/nonrenewable_sources.jpg" alt="image of nonrenewable energy"/>
								</div>
						<ul>
						  <li><a href="oil-and-petroleum-products/">Petroleum</a> 
						  <li><a href="hydrocarbon-gas-liquids/">Hydrocarbon gas liquids</a>
						  <li><a href="natural-gas/">Natural gas</a>
						  <li><a href="coal/">Coal</a>
						  <li><a href="nuclear/">Nuclear energy</a></li>
						</ul></p>
												
						<p>These energy sources are called <em>nonrenewable</em> because their supplies are limited to what we can mine or extract from the earth, and they take a very long time to form. Coal, natural gas, and petroleum took thousands of years to form from the buried remains of ancient sea plants and animals that lived millions of years ago, which is why we also call those energy sources <em>fossil fuels</em>.</p>

						<p>Most of the petroleum products consumed in the United States are made from crude oil, but petroleum liquids can also be made from natural gas and coal.</p>

						<p>Nuclear energy is produced by splitting <a href="https://wwwdev.eia.gov/energyexplained/nuclear/where-our-uranium-comes-from.php">uranium</a> atoms&mdash;a common metal found in rocks all over the world&mdash;through <em><a href="https://wwwdev.eia.gov/energyexplained/nuclear/nuclear-power-plants.php">nuclear fission</a></em> to create heat and, eventually, electricity. Uranium is found throughout the earth’s crust, but most of it is too difficult or too expensive to mine and process into fuel for nuclear power plants.</p>
		
					
						<h2>Renewable energy</h2>

						<p><a href="https://wwwdev.eia.gov/energyexplained/renewable-sources/">Renewable energy</a> sources are constantly replenished by nature, which means they will always be there when we need them. Day after day, the sun shines, the wind blows, and rivers flow, offering a continuous supply of energy. These sources are virtually inexhaustible, but they are limited by availability. For example, solar energy is only available during the day when the sun is shining.</p>


						<p><strong>The five major renewable energy sources include:</strong>
						<div class="image-img">
									<img src="what-is-energy/images/renewable_sources.jpg" alt="image of renewable energy"/>
								</div>
						<ul>
						  <li><a href="solar/">Solar energy</a> from the sun</li>
						  <li><a href="geothermal/">Geothermal energy</a> from heat inside the earth</li>
						  <li><a href="wind/">Wind energy</a> from uneven heating from the sun </li>
						  <li><a href="biomass/">Biomass</a> from plants</li>
						  <li><a href="hydropower/">Hydropower</a> from flowing water </li>
						</ul>
					</p>
						

						<p>Throughout most of human history, <a href="https://wwwdev.eia.gov/energyexplained/biomass/">biomass</a> from plants was the primary source of energy. Biomass, such as wood from trees, was burned to provide heat and light, to cook food, and to feed the animals people used for transportation and plowing.</p>



						<p>Nonrenewable energy, particularly fossil fuels, began replacing renewable energy in the United States in the early 1800s and became the primary fuel source by the early 1900s. In rural areas, biomass continues to be used to heat homes, and to a lesser extent, in urban areas to provide supplemental heat. In the mid-1980s, biomass and other forms of renewable energy began increasing, largely because of <a href="https://www.eia.gov/energyexplained/renewable-sources/incentives.php">incentives</a> to use them, especially for electricity generation.</p>

							<div class="article-image">
							<div class="article-image-slide-wide">
								<div class="image-img">
									<img src="what-is-energy/images/consumption_by_source.jpg" alt="image of U.S. energy consumption by source"/>
								</div>
								
							</div>
						</div>

						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in what is energy section; this is shared across what is energy pages -->
                        <?php include('includes/sidenav.inc');?>
						

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

