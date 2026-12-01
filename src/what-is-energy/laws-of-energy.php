<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Laws of energy'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to the law of conservation of energy and an introduction to energy transformations.'; // Page description 
    $pageKeywords = 'energy, laws of energy'; // Define keywords for search engines 
    $pageSection =  'what-laws'; // e.g. about or petroleum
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
                    <?php include('includes/laws-of-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy is neither created nor destroyed</h2>
						
						<p>To scientists, <em>energy conservation</em> does not mean saving energy. Instead, the law of conservation of energy says that energy is neither created nor destroyed. When people use energy, it doesn't disappear, but instead, it changes from one form of energy into another form.</p>

						<p>A car engine burns gasoline, converting the chemical energy in gasoline into mechanical energy. Solar photovoltaic cells change radiant energy from the sun into electrical energy. Energy changes form, but the total amount of energy in the universe stays the same. </p>
						
						<h2>Converting one form of energy into another</h2>
						<p><a href="use-of-energy/efficiency-and-conservation.php"><em>Energy efficiency</em></a> is the amount of useful energy obtained from a system. A perfectly energy-efficient machine would convert all the energy it uses into useful work. Converting one form of energy into another form of energy always involves a conversion into useable and unusable energy.</p>

						<p>Many energy transformations are relatively inefficient. The human body is a good example. The human body is like a machine, and the fuel it requires is food. Food gives a person energy to move, breathe, and think. However, the human body isn't very efficient at converting food into useful work. The human body is less than 5% efficient most of the time. The remaining energy is converted to heat, which may or may not be useful, depending on how cool or warm a person wants to be.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="what-is-energy/images/EnergyTransformations.png" alt="image of energy transformation from one form to another"/>
								</div>
								<p class="image-source">Data source: National Energy Education Development Project (public domain)</p>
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
								<li><a href="units-and-calculators/energy-conversion-calculators.php">Energy conversion calculators</a></li>
								<li><a href="units-and-calculators/british-thermal-units.php">British thermal units (Btu)</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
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

