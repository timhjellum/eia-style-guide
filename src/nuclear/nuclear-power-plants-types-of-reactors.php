<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Nuclear power plants - types of reactors'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types of nuclear reactors: boiling-water reactors, pressurized-water nuclear reactors, modular nuclear reactors; and how they work.'; // Page description 
    $pageKeywords = 'nuclear, nuclear energy, nuclear reactors, electricity generation, boiling-water reactors, pressurized-water nuclear reactors, modular reactors'; // Define keywords for search engines 
    $pageSection =  'nuclear-power-plants-types'; // e.g. about or petroleum
	$pageSectionTab =  'types'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/nuclear-power-plants-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is a nuclear reactor?</h2>

						<p>Nuclear reactors are machines that contain and control nuclear chain reactions while releasing heat at a controlled rate. A nuclear power plant uses the heat a nuclear reactor produces to turn water into steam, which then drives turbine generators that generate electricity. Nuclear power plants in the United States have either a boiling-water reactor or a pressurized-water reactor.</p>

						<h2>Boiling-water nuclear reactors</h2>

						<p>In a boiling-water reactor, the reactor core heats water, which turns directly into steam in the reactor vessel. The steam is used to power a turbine generator.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/small_bwr.jpg" alt="Diagram of a boiling water nuclear reactor."/>
								</div>
								<p>Diagram of a boiling-water nuclear reactor</p>
								<p class="image-source">Source: U.S. Nuclear Regulatory Commission (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/small_pwr.jpg" alt="Diagram of a pressurized nuclear water reactor."/>
								</div>
								<p>Diagram of a pressurized-water nuclear reactor</p>
								<p class="image-source">Source: U.S. Nuclear Regulatory Commission (public domain)</p>
							</div>
						</div>
						  
						<h2>Pressurized-water nuclear reactors</h2> 
						  
						<p>In a pressurized-water reactor, the reactor core heats water and keeps it under pressure to prevent the water from turning into steam. This hot radioactive water flows through tubes in a steam generator.</p>    

						<p>A steam generator is a giant cylinder filled with nonradioactive water (or clean water). Inside the giant water-filled cylinder are thousands of tubes filled with the hot radioactive water from the reactor core that eventually bring the clean water to a boil and turn it into steam.</p>
							
						<p>The radioactive water flows back to the reactor core to be reheated, and once reheated, returns to the steam generator. The clean water may come from several sources, such as oceans, lakes, or rivers.</p>
						
						   
						<h2>Small modular reactors</h2>

						<p>The U.S. Department of Energy is supporting the design, certification, and commercialization of small modular reactors (SMRs). SMRs are about one-third the size of the reactors that are operating and under construction in the United States. SMRs have simple, compact designs that can be assembled in a factory and transported by train or truck to the power plant site. The size and simplicity of the SMRs could reduce the time it takes to construct a new nuclear power plant.</p>
				
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>

						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								<li><a href="energy-and-the-environment">Energy and the environment</a></li>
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


