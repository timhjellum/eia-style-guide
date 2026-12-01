<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'What is energy? explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and categories of energy.'; // Page description 
    $pageKeywords = 'energy, types of energy, renewable energy, nonrenewable energy'; // Define keywords for search engines 
    $pageSection =  'what'; // e.g. about or petroleum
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
                    <?php include('includes/what-is-energy-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Energy is the ability to do work</h2> 

						<p>Scientists define energy as the ability to do work. Modern civilization is possible because people have learned how to change energy from one form to another and then use it to do work. We use energy for a variety of things, such as walking and bicycling, moving cars along roads and boats through water, cooking and refrigerating food, lighting our homes and offices, manufacturing products, and even sending astronauts into space.</p>
						
						<p class="list-header">There are many forms of energy:</p>
						<ul>
								<li>Heat</li>
								<li>Light</li>
								<li>Motion</li>
								<li>Electrical</li>
								<li>Chemical</li>
								<li>Gravitational</li>
						</ul></p>
				

						<p class="list-header"> <a href="what-is-energy/forms-of-energy.php">Energy</a> is grouped into two general categories for doing work:
						<ul>
						  <li>Potential, or <em>stored</em>, energy</li>
						  <li>Kinetic, or <em>working</em>, energy</li>
						</ul></p>

						<p><a href="what-is-energy/laws-of-energy.php">Energy can be converted</a> from one form to another. For example, the food you eat contains chemical energy, and your body stores this energy until you use it as kinetic energy during work or play. The stored chemical energy in coal or natural gas and the kinetic energy of water flowing in rivers can be converted to electrical energy, which can be converted to light and heat.</p>

<h2>Energy sources are renewable or nonrenewable</h2>

						<p>The many different <a href="what-is-energy/sources-of-energy.php">sources of energy</a> can all be divided into two categories:
						
						<ul>
						  <li><a href="renewable-sources/">Renewable</a></li>
						  <li>Nonrenewable</li>
						</ul></p>

						<p>Renewable and nonrenewable energy sources can be used as <a href="/tools/glossary/index.php?id=Primary%20energy">primary energy</a> sources to produce useful energy such as heat, or they can be used to produce secondary energy sources such as <a href="electricity/">electricity</a> and <a href="hydrogen/">hydrogen</a>.</p>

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

