<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Batteries, circuits, and transformers'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Basic principles of electricity, batteries, electrical circuits, and electrical transformers.'; // Page description 
    $pageKeywords = 'electricity, batteries, circuits, transformers'; // Define keywords for search engines 
    $pageSection =  'electricity-batteries'; // e.g. about or petroleum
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
                    <?php include('includes/batteries-circuits-and-transformers-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Batteries produce electricity</h2>
						<p>Batteries generate electricity using two different metals submerged in a chemical solution called an <em>electrolyte</em>. One end of the battery is attached to one of the metals, and the other end is attached to the other metal. A chemical reaction occurs between the metals and the electrolyte. This reaction causes one metal to release more electrons than the other. </p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/battery2_small.png" alt="A diagram showing a D-cell battery connected to light bulb."/>
								</div>
							</div>
							<div class="article-image-slide">
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
						</div>

						<p>The metal that releases more electrons develops a positive (+) charge, and the other metal develops a negative (-) charge. When a wire or an electrical <em>conductor</em>, connects one end of the battery to the other, electrons flow through the wire to balance the electrical charge.</p>

						<p>An <em>electrical load</em> is any device that uses electricity to do perform work, such as a light bulb. If a light bulb is placed along the wire, the flowing electricity will power it on. Electrons flow from the negative end of the battery, through the wire and the light bulb, and back through the positive end, creating a continuous flow.</p>

						<h2>Electricity travels in circuits</h2>

						<p>For electricity to flow, it needs a complete path, or <em>electrical circuit</em>. The on-off switch on electrical devices either closes (turns on) or opens (turns off) this circuit:</p>

						<ul>
							<li>Turning off a light or device opens the circuit and stops electrons from flowing.</li>
							<li>Turning on a light closes the circuit, allowing electricity to flow from one wire, through the light bulb, and then through the other wire to complete the circuit.</li>

						</ul>

					
						<div class="article-image">
						
								<div class="image-img">
									<img src="electricity/images/LightBulbs_small.png" alt="A diasgram of a simple electricity circuit with two light bulbs and swithces to show closed and open circuits."/>
								</div>
							
							
						</div>
						
						<h2>Transformers help move electricity efficiently</h2>

						<p>To overcome the challenge of sending electricity over long distances, <a href="/kids/energy.php?page=fp_stanley">William Stanley</a> invented the <em>transformer</em>. A transformer adjusts the voltage (electrical pressure) of electricity in power lines.</p>
						
						<p>High-voltage transmission lines (the ones you see hanging between tall metal towers) carry electricity over long distances. Higher voltage electricity is more efficient and less expensive for long distance travel. Lower voltage electricity is safer to use in homes and businesses. Transformers play a crucial role by either increasing (stepping up) or reducing (stepping down) voltages as <a href="electricity/delivery-to-consumers.php">electricity travels from power plants</a> to homes and businesses.</p>
						
					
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

