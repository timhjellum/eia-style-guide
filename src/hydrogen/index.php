<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Hydrogen explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Hydrogen is an energy source. '; // Page description 
    $pageKeywords = 'hydrogen, hydrogen production, hydrogen consumption'; // Define keywords for search engines 
    $pageSection =  'hydrogen'; // e.g. about or petroleum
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
                    <?php include('includes/hydrogen-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Hydrogen is the simplest element</h2>
						
						<p>Each atom of hydrogen has only one proton. Hydrogen is also the most abundant element in the universe. The sun, and other stars, are essentially giant balls of hydrogen and helium gases.</p>
						
						<p>On earth, hydrogen occurs naturally combined with other elements in liquids, gases, or solids. Hydrogen combined with oxygen is water  (H<sub>2</sub>O). Hydrogen combined with carbon forms different compounds&mdash;or hydrocarbons&mdash;that are found in natural gas, coal, and petroleum.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydrogen/images/SOHO-EIT_Sun_med.jpg" alt="The sun"/>
								</div>
								<p>The sun is essentially a giant ball of hydrogen gas undergoing fusion into helium gas. This process causes the sun to produce vast amounts of energy.</p>

								<p class="image-source">Source: <a href="https://sohowww.nascom.nasa.gov/gallery/SolarCorona/eit027.html">NASA</a> (public domain)</p>
							</div>
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Hydrogen is the lightest of all gases. At normal temperature and pressure, hydrogen is a gas, but it turns into a liquid at -423<sup>o</sup>F (-253<sup>o</sup>C).</p>
								</div>
							</div>
						</div>

						<h2>Hydrogen is an energy carrier</h2>

						<p><em>Energy carriers</em> transport energy in a usable form from one place to another. Elemental hydrogen is an energy carrier that generally presents as two hydrogen molecules (H<sub>2</sub>). Hydrogen can be produced, or separated, from a variety of sources&mdash;including water, fossil fuels, or biomass&mdash;and used as a source of energy or fuel. Hydrogen has the highest energy content of any common fuel by weight (about three times more than gasoline). However, it has the lowest energy content by volume as a liquid (about four times less than gasoline).</p>

						<p>Producing hydrogen (by separating it from other elements) requires more energy than hydrogen provides when converted to useful energy. Despite this deficit, hydrogen is useful as a fuel due to its high energy content per unit of weight, which is why it is used as a rocket fuel and in <a href="https://www.eia.gov/energyexplained/hydrogen/use-of-hydrogen.php">fuel cells</a> to produce electricity on some spacecraft. Although not widely used as a fuel now, it has significant potential for future use.</p>
						
						<p>The U.S. Department of Energy's (DOE) Hydrogen Program has a number of participating offices and programs for hydrogen research, development, and deployment. One of the largest programs is the Regional Clean Hydrogen Hubs, sponsored by the Office of Clean Energy Demonstrations, to accelerate hydrogen use as an energy carrier for delivering and storing energy.</p>
												
					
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
								</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/renewables">Frequently Asked Questions: Renewables</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

