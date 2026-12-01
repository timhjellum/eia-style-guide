<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Forms of energy'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to forms of energy: kinetic energy, potential energy, and chemical energy.'; // Page description 
    $pageKeywords = 'energy, forms of energy, kinetic energy, potential energy, chemical energy'; // Define keywords for search engines 
    $pageSection =  'what-forms'; // e.g. about or petroleum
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
                    <?php include('includes/forms-of-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Forms of energy</h2>

						<p class="list-header">Many forms of energy exist, but energy is either <em>potential energy</em> or <em>kinetic energy</em>.</p>
						
						
						<div class="article-image">
							<div class="article-image-slide">
								<h2>Potential energy</h2>

								<p>Potential energy is stored energy and the energy of position.</p>
								<hr/>
								
								<p><strong><em>Chemical energy</em></strong> is energy stored in the bonds of atoms and molecules. Batteries, biomass, petroleum, natural gas, and coal are examples of chemical energy. For example, chemical energy is converted to thermal energy when people burn wood in a fireplace or burn gasoline in a car's engine. </p>
								<p><strong><em>Mechanical energy</em></strong> is energy stored in objects by tension. Compressed springs and stretched rubber bands are examples of stored mechanical energy. </p>
								<p><strong><em>Nuclear energy</em></strong> is energy stored in the nucleus of an atom&mdash;the energy that holds the nucleus together. Large amounts of energy can be released when the nuclei are combined or split apart. </p>
								<p><strong><em>Gravitational energy</em></strong> is energy stored in an object's height. The higher and heavier the object, the more gravitational energy is stored. When a person rides a bicycle down a steep hill and picks up speed, the gravitational energy is converting to motion energy. Hydropower is another example of gravitational energy, where gravity forces water down through a hydroelectric turbine to produce electricity.</p>
							</div>
							<div class="article-image-slide">
								<h2>Kinetic energy</h2>
										
								<p>Kinetic energy is the motion of waves, electrons, atoms, molecules, substances, and objects.</p>
								<hr/>
								
								<p><strong><em>Radiant energy</em></strong> is electromagnetic energy that travels in transverse waves. Radiant energy includes visible light, x-rays, gamma rays, and radio waves. Light is one type of radiant energy. Sunshine is radiant energy, which provides the fuel and warmth that make life on earth possible. </p>
								<p><strong><em>Thermal energy</em></strong>, or <em>heat</em>, is the energy that comes from atoms and molecules moving in a substance. Heat increases when these particles move faster. Geothermal energy is the thermal energy in the earth. </p>
								<p><strong><em>Motion energy</em></strong> is energy stored in moving objects. The faster an object moves, the  more energy is stored. It takes energy to get an object moving, and energy is released when an object slows down. Wind is an example of motion energy. A dramatic example of motion energy is a car crash&mdash;a car comes to a total stop and releases all of its motion energy at once in an uncontrolled instant.</p>
								<p><strong><em>Sound</em></strong> is energy moving through substances in longitudinal (compression or rarefaction) waves. Sound is produced when a force causes an object or substance to vibrate. The energy is transferred through the substance in a wave. Typically, the energy in sound is lower than in other forms of energy.</p>
								<p><strong><em>Electrical energy</em></strong> is delivered by tiny, charged particles, called <em>electrons</em>, that typically move through a wire. Lightning is an example of electrical energy in nature. </p>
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
								<li><a href="https://www.eia.gov/energyexplained/us-energy-facts/">U.S. energy facts</a></li>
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

