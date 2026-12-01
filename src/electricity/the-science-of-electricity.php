<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'The science of electricity'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Basic principals of electricity at the atomic level.'; // Page description 
    $pageKeywords = 'electricity, basics of electricity, atoms, electrons'; // Define keywords for search engines 
    $pageSection =  'electricity-science'; // e.g. about or petroleum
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
                    <?php include('includes/the-science-of-electricity-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Everything is made of atoms</h2>

						<p>To understand electricity, it helps to know a little about <em>atoms</em>. Atoms are the tiny building blocks that make up everything in the universe—every star, every tree, every animal, and humans, too. Air and water are also made of atoms. Atoms are incredibly small; millions of them could fit on the head of a pin.</p>

						<h2>Atoms are made of even smaller particles </h2>

						<p>Each atom has a center called the <em>nucleus</em>. The nucleus contains particles called <em>protons</em> and <em>neutrons</em>. Even smaller particles called <em>electrons</em> spin around the nucleus in layers, or <em>shells</em>.</p>
						
						<p>Imagine if the nucleus of an atom was the size of a tennis ball, the entire atom would be about the size of a large sports stadium (about 1,450 feet across). Atoms are mostly empty space.</p>

						<p class="list-header"><strong>Parts of an atom</strong></p>

						<ul>
							<li><strong>Nucleus:</strong> The center of the atom, containing protons and neutrons</li>
							<li><strong>Protons:</strong> Particles with a positive (+) electrical charge</li>
							<li><strong>Neutrons:</strong> Particles with no electrical charge</li>
							<li><strong>Electrons:</strong> Particles with a negative (-) electrical charge that orbit the nucleus</li>
						</ul>

						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/carbon_atom.png" alt="Diagram of an atom"/>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/carbon_atom_2.png" alt="Diagram showing movement of electrons"/>
								</div>
							</div>
						</div>

						<p>Protons and electrons are attracted to each other because they have opposite charges (positive attracts negative). Generally, an atom has the same number of protons and electrons, so the positive charge of the protons balances out the negative charge of the electrons, making the atom stable. The neutrons carry no charge, and their number can vary.</p>

						<p>Electrons stay in their shells because of this electrical force. They constantly move and try to stay as far apart as possible within their shell.</p>

						<h2>Protons determine the type of atom</h2>

						<p>The number of protons in an atom determines the kind of atom, or <em>element</em>, it is. An element is a substance consisting of one type of atom. The <a href="/kids/energy.php?page=periodic_table">Periodic Table of Elements</a> shows elements with their atomic numbers&mdash;the number of protons each has. For example, every atom of hydrogen (H) has one proton and every atom of carbon (C) has six protons.</p>

						<h2>Electricity is the movement of electrons between atoms </h2>
						
						<p>Electrons usually remain a constant distance from the atom's nucleus in precise shells. The shell closest to the nucleus can hold two electrons, the next shell can hold up to eight, and the outer shells can hold even more.</p>

						<p>The electrons in the shells closest to the nucleus are pulled strongly toward the protons. Sometimes, the electrons in an atom's outermost shells have a weaker pull toward the protons. These outer electrons can be pushed out of their orbits and move from one atom to another. These shifting electrons are what we call <em>electricity</em>.</p>

						<h2>Static electricity exists in nature</h2>

						<p>You’ve probably experienced static electricity. Have you ever felt a shock when you touched an object after walking across a carpet? You felt a stream of electrons jumping to you from that object, which we call <em>static electricity</em>.</p>

						<p>Have you ever made your hair stand straight up by rubbing a balloon on it? If so, you moved electrons into your hair from the balloon. The electrons all have the same electrical charge and push away from each other (like charges repel like), making your hair stand on end.</p>

						<p>Lightning is also a form of electricity. Lightning is electrons moving from one cloud to another or electrons jumping from a cloud to the ground.</p>
						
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

