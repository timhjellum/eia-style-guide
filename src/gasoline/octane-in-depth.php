<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Gasoline explained - octane in depth'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to gasoline octane, why octane is important, and how it is measured.'; // Page description 
    $pageKeywords = 'gasoline, gasoline octane, octane, gasoline grades, octane ratings'; // Define keywords for search engines 
    $pageSection =  'gasoline-octane'; // e.g. about or petroleum
	$pageSectionTab =  'octane-in-depth'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/gasoline-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is octane?</h2>
						
						<p>In recent years, <a href="/petroleum/weekly/archive/2016/160330/includes/analysis_print.php">car manufacturers have been requiring or recommending premium gasoline</a> (a high-octane fuel) for more of their vehicle models. The price <a href="/totalenergy/data/browser/index.php?tbl=T09.04#/?f=A&start=1989&end=2021&charted=3-4">difference between premium and lower octane grades</a> has also increased.</p>

						<p class="list-header">The octane rating is the measure of fuel stability. The rating is based on the pressure at which a fuel spontaneously combusts (auto-ignite) in a testing engine. The octane number is the simple average of two different octane rating methods&mdash;<em>motor octane rating</em> (MOR) and <em>research octane rating</em> (RON)&mdash;that differ primarily in the specifics of the operating conditions. The higher an octane number, the more stable the fuel. Retail gasoline stations in the United States sell three grades of gasoline based on the octane level:</p>

						<ul>
						  <li>Regular (the lowest octane fuel&mdash;generally 87)</li>
						  <li>Midgrade (the middle range octane fuel&mdash;generally 89&ndash;90)</li>
						  <li>Premium (the highest octane fuel&mdash;generally 91&ndash;94)</li>
						</ul>

						<p>Some companies have different names for these grades, such as unleaded, super, or super premium, but they all refer to the octane rating.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="gasoline/images/gas_pump_2014.jpg" alt="A gasoline pump showing different grades of gasoline"/>
								</div>
								<p>A gasoline pump showing different grades of gasoline and octane ratings on the yellow labels</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The large number on the yellow gasoline pump octane label is the minimum octane rating. (R+M)/2 Method on the label refers to the octane testing method used, where <em>R</em> is Research Octane Number and <em>M</em> is Motor Octane Number.</p>
								</div>
							</div>
						</div>

						<p>Of the 18 <a href="/tools/glossary/index.php?id=isomerization">isomers</a> of normal octane (C<sub>8</sub>H<sub>18</sub>), octane gets its name from the 2,2,4-Trimethylpentane compound, which is highly resistant to auto-ignition. This iso-octane has been assigned the reference value of 100 for testing purposes. The extremely unstable normal heptane (C<sub>7</sub>H<sub>16</sub>) molecule is the 0 octane reference fuel. </p>

						<h2>How does the octane level affect my vehicle?</h2>

						<p>Engines are designed to burn fuel in a <em>controlled combustion</em>. A flame starts at the spark plug and burns throughout the cylinder until all fuel in the cylinder is burned. In comparison, <em>spontaneous combustion</em>, also called <em>auto-ignition</em>, <em>detonation</em>, or <em>knock</em>, happens when rising temperature and pressure from the primary combustion causes unburned fuel to ignite. This uncontrolled secondary combustion causes pressure in the cylinder to spike and causes the knock to occur.</p>

						<p>The competition between the intended (controlled) and unintended (spontaneous) combustion causes the energy from the burning fuel to disperse unevenly, which can damage and place high pressure on the engine's piston before it enters the power stroke (the part of the cycle when the piston's motion is generating power).</p>
						
						<div class="article-image">
							<div class="article-image-slide trio">
								<div class="image-img">
									<img src="gasoline/images/ee_gasoline_in depth_normal_combustion.png" alt="Image of engine cylinder when normal combustion occurs."/>
								</div>
								<p>Normal combustion in a gasoline engine cylinder</p>
								<p class="image-source">Source: <em>General Chemistry: Principles, Patterns, and Applications</em></a>, 2011 (copyrighted)</p>
							</div>
							<div class="article-image-slide trio">
								<div class="image-img">
									<img src="gasoline/images/ee_gasoline_in depth_spontaneous_combustion.png" alt="Image of engine cylinder when spontaneous combustion occurs, causing engine knock."/>
								</div>
								<p>Spontaneous combustion in a gasoline engine cylinder causing engine knock</p>
								<p class="image-source">Source: <em>General Chemistry: Principles, Patterns, and Applications</em></a>, 2011 (copyrighted)</p>
							</div>
							<div class="article-image-slide trio">
								<div class="image-img">
									<img src="gasoline/images/ee_gasoline_in depth_preignition.png" alt="Image of engine cylinder when preignition occurs."/>
								</div>
								<p>Preignition in an engine cylinder</p>
								<p class="image-source">Source: <em>General Chemistry: Principles, Patterns, and Applications</em></a>, 2011 (copyrighted)</p>
							</div>
						</div>

						<p>Before electric computerized ignition was widely used, this knocking commonly occurred and could cause significant engine damage. Most modern engines have sensors to detect knocking. When detected, the computer delays the initial spark, which causes the controlled combustion to take place at a point when compression is not at its highest point. Although this eliminates the knock, it can cause the engine to run less efficiently.</p>

						<p>A similar undesirable condition is called pre-ignition, when the fuel ignites on its own before the spark ignites it. Modern engine computers minimize this condition by controlling the timing of valves and fuel injection; however, this control mechanism can also come with a fuel-efficiency or emissions penalty.</p>

						<h2>How is octane measured?</h2>

						<p>The <a href="https://www.astm.org/Standards/D2699.htm">standard</a> means of testing octane is with an octane testing engine. This test is similar to the way an object's mass can be determined by comparing it to objects (references) of known mass on a balance scale. Primary Reference Fuels (PRF) of precisely known octane are formed by combining iso-octane, heptane, and other well-known standards such as toluene. These PRFs are used to bracket a given fuel sample to determine the pressure at which similar knock intensities are observed. This measurement is taken by adjusting the octane engine's cylinder height, which changes the compression ratio/pressure in the engine until the knocking reaches a specific intensity level.</p>

						<p>The (R+M)/2 you see on the label refers to the average of the research octane number (<strong>R</strong>ON) and the motor octane number (<strong>M</strong>ON) ratings. To determine the RON, the fuel is tested under engine idle conditions with a low air temperature and slow engine speed. To determine the MON, the fuel is tested under the more stressful conditions of higher air temperature and engine speed.</p>

						<p>Historically, RON and MON were determined on separate testing machines specifically configured for each test. Current designs (see image below) allow the same engine to perform both tests. Despite this flexibility, many testers still prefer to use more than one machine with each specifically set up and calibrated to perform either RON or MON tests.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="gasoline/images/ee_gasoline_in depth_octane_testing_engine.fw.png" alt="Image of an octane testing engine"/>
								</div>
								<p>An octane testing engine</p>
							</div>
						</div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="oil-and-petroleum-products/use-of-oil.php">Use of oil</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/analysis/octanestudy/">Analysis of Octane Costs: November 28, 2018</a></li>
								<li><a href="/petroleum/weekly/">This Week In Petroleum</a></li>
								<li><a href="/petroleum/gasdiesel/">Gasoline and Diesel Fuel Update</a></li>
								<li><a href="/dnav/pet/pet_pri_gnd_dcus_nus_w.htm">Weekly Retail Gasoline and Diesel Prices</a></li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#gasoline">Frequently Asked Questions: Gasoline</a></li>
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



