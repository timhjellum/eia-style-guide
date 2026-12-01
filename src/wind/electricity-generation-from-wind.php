<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity generation from wind'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A history of U.S. wind electricity generation since 1950.'; // Page description 
    $pageKeywords = 'wind energy, wind power'; // Define keywords for search engines 
    $pageSection =  'wind-generation'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/electricity-generation-from-wind-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How wind turbines work</h2>
						<p>Wind turbines use blades to collect the wind's kinetic energy. Wind flows over the blades creating <em>lift</em> (similar to the effect on airplane wings), which causes the blades to turn. The blades are connected to a drive shaft that turns an electric generator, which produces (generates) electricity.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="wind/images/illust_turbine_sm.gif" alt="Diagram of wind mill workings."/>
								</div>
								<p>Diagram of wind turbine components</p>
								<p class="image-source">Source: National Renewable Energy Laboratory, U.S. Department of Energy (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="generation-share-total"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-share-total"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Wind electricity generation has increased significantly</h2>

						<p>Wind electricity generation has grown significantly in the past 30 years. Advances in wind-energy technology have decreased the cost of wind electricity generation. Government requirements and financial <a href="renewable-sources/incentives.php">incentives for renewable energy</a> in the United States and in other countries have contributed to growth in wind power.</p>
												
						<p>Total annual U.S. <a href="https://www.eia.gov/totalenergy/data/browser/xls.php?tbl=T07.02A&freq=m">electricity generation</a> from wind energy increased from about 6 billion kilowatthours (kWh) in 2000 to about 464 billion kWh in 2025. In 2025, wind turbines were the source of about 10.5% of total U.S. utility-scale electricity generation. Utility scale includes facilities with at least one megawatt (1,000 kilowatts) of electricity generation capacity.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in wind section; this is shared across wind pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/#electricity">Monthly Energy Review: Electricity </a></li>
								<li><a href="/electricity/monthly/">Electric Power Monthly</a></li>
								<li><a href="https://energy.gov/eere/wind/wind-energy-technologies-office">Wind Energy Technologies Office</a></li>
								<li><a href="https://www.youtube.com/watch?v=tsZITSeQFR0&amp;list=SPACD8E92715335CB2&amp;index=6&amp;feature=plpp_video">Energy 101: Wind Turbines (video)</a></li>
								<li><a href="https://www.boem.gov/renewable-energy-program/renewable-energy-guide/offshore-wind-energy.aspx">Offshore Wind Energy</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20wind">Articles on wind energy</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
<li><a href="electricity/electricity-in-the-us-generation-capacity-and-sales.php">Electricity generation, capacity, and sales</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=527&t=4">How much of world energy consumption and production is from renewable energy?</a></li>
								<li><a href="/tools/faqs/faq.php?id=767&t=3">Does EIA have data on each power plant in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=567&t=3">Does EIA publish the location of electric power plants, transmission lines, and substations?</a></li>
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

