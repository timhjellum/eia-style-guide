<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = "Introduction to electricity, a brief history of electricity, and a review of electricity's importance to people."; // Page description 
    $pageKeywords = 'electricity, history of electricity'; // Define keywords for search engines 
    $pageSection =  'electricity'; // e.g. about or petroleum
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
                    <?php include('includes/electricity-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Electricity is a secondary energy source </h2>
						<p>Electricity is the flow of electrical power or charge. Electricity is both a basic part of nature and one of the most widely used forms of energy.</p>
						<p>The electricity we use is a <em>secondary</em> energy source because it is produced by converting <a href="/tools/glossary/index.php?id=Primary%20energy"><em>primary</em></a> sources of energy such as coal, natural gas, nuclear energy, solar energy, and wind energy into electrical power. Electricity is also referred to as an <em>energy carrier</em>, which means it can be converted to other forms of energy such as mechanical energy or heat. Primary energy sources are <a href="renewable-sources">renewable</a> or nonrenewable energy, but the electricity we use is neither renewable nor nonrenewable.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/ist2_3580807-unplug-it.jpg" alt="A hand unplugging an electrical appliance from an outlet"/>
								</div>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/outlet-graph-large.jpg" alt="A graphic of an electrical outlet showing the percentage shares of U.S. electricity generation in 2025 from renewables at 24%, petroleum and other at less than 1%, nuclear at 18%, coal at 17%, and natural gas at 41%; data are preliminary"/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="electricity/images/outlet-graph-large.jpg" alt="A graphic of an electrical outlet showing the percentage shares of U.S. electricity generation in 2025 from renewables at 24%, petroleum and other at less than 1%, nuclear at 18%, coal at 17%, and natural gas at 41%; data are preliminary"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>Electricity use has dramatically changed daily life</h2>

						<p>Despite its great importance in daily life, few people probably stop to think about what life would be like without electricity. Like air and water, people tend to take electricity for granted. However, people use electricity to do many jobs every day&mdash;from lighting, heating, and cooling homes to powering televisions and computers.</p>

						<p>Before electricity became widely available, about 100 years ago, candles, whale oil lamps, and kerosene lamps provided light; iceboxes kept food cold; and wood-burning or coal-burning stoves provided heat.</p>

						<p>Scientists and inventors have worked to decipher the principles of electricity since the 1600s. Benjamin Franklin, Thomas Edison, and Nikola Tesla made notable contributions to our understanding and use of electricity.</p>

						<p>
						<a href="/kids/energy.php?page=fp_franklin">Benjamin Franklin</a> demonstrated that lightning is electricity. <a href="/kids/energy.php?page=fp_edison">Thomas Edison</a> invented the first long-lasting incandescent light bulb.</p>

						<p>Before 1879, direct current (DC) electricity was used in arc lights for outdoor lighting. In the late 1800s, <a href="/kids/energy.php?page=fp_tesla">Nikola Tesla</a> pioneered the generation, transmission, and use of alternating current (AC) electricity, which reduced the cost of transmitting electricity over long distances. Tesla's inventions brought electricity into homes to power indoor lighting and into factories to power industrial machines.</p>

					

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://science.howstuffworks.com/electricity.htm">How Electricity Works</a></li>
								<li><a href="https://www.youtube.com/watch?v=gixkpsrxk4Y">Electricity: Bill Nye the Science Guy (video)</a></li>
								<li><a href="https://www.tvakids.com/electricity/history.htm">Before There Were Lights: A History of Electricity in the U.S.</a></li>
								<li><a href="/electricity/monthly/">Electric Power Monthly</a></li>
								<li><a href="/electricity/">Electricity data and reports</a></li>
								<li><a href="/renewable/">Renewable energy data and reports</a></li>
								<li><a href="/todayinenergy/index.php?tg=electricity">Articles on electricity</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usages</a></li>
						</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=96&t=3">How is electricity used in U.S. homes?</a></li>
								<li><a href="/tools/faqs/index.php#electricity">More electricity FAQs</a></li>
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

