<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Nuclear explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Introduction to nuclear energy, nuclear fission, nuclear fusion, and uranium as a source of nuclear fuel.'; // Page description 
    $pageKeywords = 'nuclear energy, nuclear fission, nuclear fusion, uranium, uranium 235'; // Define keywords for search engines 
    $pageSection =  'nuclear'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/nuclear-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>The core of an atom</h2>

						<p><a href="electricity/the-science-of-electricity.php">Atoms</a> are tiny particles in the molecules that make up gases, liquids, and solids. Atoms are made up of three particles:</p>
						
					<ul>
						<li>Protons</li>
						<li>Neutrons</li>
						<li>Electrons</li>	
					</ul>	

				<p>An atom has a <em>nucleus</em> (or <em>core</em>) that contains <em>protons</em> and <em>neutrons</em>, and the nucleus is surrounded by <em>electrons</em>. These particles all have different electrical charges:</p>

				<ul>
					<li><em>Protons</em> carry a positive electrical charge.</li>
					<li><em>Electrons</em> carry a negative electrical charge.</li>
					<li><em>Neutrons</em> do not have an electrical charge.</li>
				</ul>

						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/SOHO-EIT_Sun_med.jpg" alt="The sun is basically a giant ball of hydrogen gas undergoing fusion and giving off vast amounts of energy in the process."/>
								</div>
								<p>The sun is basically a giant ball of hydrogen gas undergoing fusion and giving off vast amounts of energy in the process.</p>
								<p class="image-source">Source: <a href="http://sohowww.nascom.nasa.gov/gallery/SolarCorona/eit027.html">NASA</a> (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/atom.png" alt="Drawing of how fission splits the uranium atom."/>
								</div>
							</div>
						</div>

						<p>Enormous energy is present in the bonds that hold the particles inside the nucleus together. This nuclear energy is released when those bonds are broken. The bonds can be broken through nuclear fission, and this energy can be used to produce (generate) electricity.</p>

						<h2>Nuclear fission and nuclear fusion</h2>

						<p>In nuclear <em>fission</em>, atoms are split apart, which releases energy. All nuclear power plants use nuclear fission, and most nuclear power plants use uranium atoms. During nuclear fission, a neutron collides with a uranium atom and splits it, releasing a large amount of energy in the form of heat and radiation. More neutrons are also released when a uranium atom splits. These neutrons continue to collide with other uranium atoms, and the process continues repeating itself. This process is called a <em>nuclear chain reaction</em>. This reaction is controlled in nuclear power plant reactors to produce the amount of heat needed to generate electricity.</p>

						<p>In nuclear <em>fusion</em>, atoms are combined, or <em>fused</em>, together to form a larger atom. Fusion is the source of energy in the sun and stars. Researchers are working to develop technology to harness nuclear fusion as a source of energy for heat and electricity generation. Whether fusion will be a commercially viable source of energy is not yet clear because of the difficulty in controlling a fusion reaction.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Nuclear power plants have supplied about 20% of <a href="/totalenergy/data/browser/index.php?tbl=T08.01#/?f=A&start=1957&end=2022&charted=3">annual U.S. electricity generation</a> since 1990.</p>
								</div>
							</div>
						</div>

						<h2>Nuclear fuel&mdash;uranium </h2>
						<p><a href="/tools/glossary/index.php?id=Uranium%20%28U%29">Uranium</a> is the fuel most widely used by nuclear plants for nuclear fission. Uranium is considered a nonrenewable energy source, even though it is a common metal found in rocks worldwide. Nuclear power plants use a certain kind of uranium, referred to as U-235, for fuel because its atoms are easily split apart. Although uranium is about 100 times more common than silver, U-235 is relatively rare.</p>
						
						<p>Most U.S. <a href="/tools/glossary/index.php?id=Uranium%20ore">uranium ore</a> is mined in the western United States. Once uranium is mined, the U-235 must be extracted and processed before it can be used as a fuel.</p>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="electricity/how-electricity-is-generated.php">How electricity is generated</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								<li><a href="us-energy-facts/">U.S. Energy Facts—Consumption and Production</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/total-energy.php">U.S. energy flow</a></li>
								<li><a href="/totalenergy/data/flow-graphs/electricity.php">U.S. electricity flow</a></li>
								<li><a href="/todayinenergy/index.php?tg=nuclear">Articles on nuclear energy</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/nuclear">Frequently Asked Questions: Nuclear</a></li>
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

