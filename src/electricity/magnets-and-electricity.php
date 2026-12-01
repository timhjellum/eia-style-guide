<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Magnets and electricity'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The basic principles of electricity and electrical magnets'; // Page description 
    $pageKeywords = 'electricity, magnets, how electricity works'; // Define keywords for search engines 
    $pageSection =  'electricity-magnets'; // e.g. about or petroleum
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
                    <?php include('includes/magnets-and-electricity-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<p>Electrons spinning around an <a href="electricity/the-science-of-electricity.php">atom</a>'s center (the nucleus) create a tiny magnetic field. In most objects, the electrons spin in random directions, and their magnetic forces cancel each other out, which is why most things aren’t magnetic.</p>

						<h2>Magnet structure</h2>

						<p>Magnets are different because their electrons all spin in the same direction. This organized movement creates a larger magnetic force that flows out from one end, the north-seeking pole, and returns through the other end, the south-seeking pole. This force creates a <em>magnetic field</em> around the magnet.</p>

						<h2>Magnetic fields</h3>

						<p>Have you ever played with two magnets? They don't act like most objects. If you push two north poles or two south poles together, they push each other away (repel). But, if you put a north pole and a south pole together, they will snap together (attract). Just like protons and electrons&mdash;opposites attract in magnets.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/bar_magnet.gif" alt="magnetic field around a bar magnet"/>
								</div>
								<p>Magnetic field around a bar magnet</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/magnet1_small.jpg" alt="diagram showing magnetic repulsion"/>
								</div>
								<div class="image-img">
									<img src="electricity/images/magnet2_small.jpg" alt="diagram showing magnetic attraction"/>
								</div>
								<p class="image-source">Source: National Energy Education Development Project (public domain)</p>
							</div>
						</div>

						<h2>Magnets and electricity</h2>

						<p>The special properties of magnets are the key to making electricity. Magnetic fields pull and push electrons. Metals such as copper and aluminum have electrons that are loosely held. Moving a magnet around a coil of wire, or moving a coil of wire around a magnet, pushes out the electrons in the wire and creates an electrical current. <a href="electricity/how-electricity-is-generated.php">Electricity generators</a> essentially convert kinetic energy (the energy of motion) into electrical energy</a>.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/">Renewable energy</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/todayinenergy/index.php?tg=electricity">Articles on electricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/electricity">Frequently Asked Questions: Electricity</a></li>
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

