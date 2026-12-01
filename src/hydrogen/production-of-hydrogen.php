<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Hydrogen production'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How hydrogen is produced with electrolysis and natural gas reforming. '; // Page description 
    $pageKeywords = 'hydrogen, hydrogen production'; // Define keywords for search engines 
    $pageSection =  'hydrogen-production'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-secondary">
                <div class="l-col">
                    <?php include('includes/production-of-hydrogen-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Hydrogen production</h2>
						
						<p>To use hydrogen, it first must be separated from the other elements it’s combined with in molecules. Hydrogen can be produced from many different sources and in various ways for use as a fuel. The two most common methods to produce hydrogen are <em>steam-methane reforming</em> and <em>electrolysis</em> (splitting water with electricity). Researchers are exploring other hydrogen production methods, or <em>pathways</em>.</p>
						
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="hydrogen/images/hydrogen_production_DOE.png" alt="A conceptual diagram of different hydrogen production processes and uses in a hydrogen-based energy system."/>
								</div>
								
							</div>
						</div>
						

						<p class="list-header"><strong>Steam-methane reforming</strong></p>

						<p>Steam-methane reforming  is the process used for nearly all commercially produced hydrogen in the United States. Commercial hydrogen producers and oil refineries use steam-methane reforming to separate hydrogen atoms from carbon atoms in methane (CH<sub>4</sub>), the main component of natural gas. High-temperature steam (1,300°F to 1,800°F) under pressure reacts with methane  with the help of a catalyst (a substance that speeds up a chemical reaction) to produce hydrogen, carbon monoxide, and a relatively small amount of carbon dioxide (CO<sub>2</sub>).</p>
						
						<p>Industrial facilities and <a href="/dnav/pet/pet_pnp_feedng_k_a.htm">petroleum refineries</a> primarily use <a href="natural-gas">natural gas</a> as the methane source for hydrogen production. Several <a href="hydrogen/use-of-hydrogen.php">fuel cell</a> power plants in the United States treat and use <a href="biomass/landfill-gas-and-biogas.php">landfill gas (biogas)</a> as a hydrogen source. <a href="biofuels/">Biofuels</a> and <a href="oil-and-petroleum-products/">petroleum fuels</a> are also potential hydrogen sources.</p>
							
						<p class="list-header"><strong>Electrolysis</strong></p>

						<p>Electrolysis splits hydrogen from water using an electric current. Electrolysis is commonly used in high school science classes to demonstrate chemical reactions and hydrogen production. On a large, commercial scale, the process is sometimes called <em>power-to-gas</em>, where electricity is <em>power</em> and hydrogen is <em>gas</em>. Electrolysis is a clean process, producing only hydrogen and oxygen, with no other byproducts or emissions. The electricity for electrolysis comes from the electric power grid, which is supplied with a mix of renewable sources, nuclear energy, and fossil fuels.</p>

						<p class="list-header"><strong>Other methods</strong></p>

						<p>Scientists are actively researching and developing  new methods for hydrogen production, including:</p>

							<ul>
								<li><strong>Thermochemical:</strong> Converting biomass into gas or liquids and then separating the hydrogen</li>
								<li><strong>Photolytic:</strong> Using solar energy to split water into hydrogen and oxygen</li> 
								<li><strong>Biological:</strong> processes that use microbes, such as bacteria and microalgae, to produce hydrogen through biological reactions</li>
							</ul>
						</p>

						<h2>Clean hydrogen production</h2>

						<p>The U.S. Department of Energy (DOE) supports source-neutral hydrogen production pathways, which means DOE does not use the color code others use to categorize hydrogen based on its source, production method, or carbon capture.</p>

						<p>DOE's Hydrogen Program includes a number of programs for clean hydrogen production. Two of the major DOE initiatives are:</p>
						
						<ul>
							<li>The U.S. National Clean Hydrogen Strategy and Roadmap</li>
							<li>A clean hydrogen production standard</li>
						</ul>



						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in hydrogen section; this is shared across hydrogen pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usages</a></li>	
								<li><a href="energy-and-the-environment">Energy and the environment</a></li>
								</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/dnav/pet/pet_pnp_feedng_k_a.htm">Natural gas used as a feedstock for (U.S.) hydrogen production</a></li>
								<li><a href="/todayinenergy/detail.php?id=22212">Power-to-gas brings a new focus to the issue of energy storage from renewable sources</a></li>
								<li><a href="/tools/faqs/index.php#renewables">Frequently Asked Questions: Renewables</a></li>
								<li><a href="/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
								<li><a href="/tools/faqs/#environment">Frequently Asked Questions: Environment</a></li>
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

