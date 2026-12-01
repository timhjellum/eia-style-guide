<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Hydropower explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The water cycle and its importance to understanding hydropower and how hydroelectricity is generated.'; // Page description 
    $pageKeywords = 'hydropower, hydro, hydroelectric, hydroelectricity, hydro dams, run of river hydropower'; // Define keywords for search engines 
    $pageSection =  'hydropower'; // e.g. about or petroleum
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
                    <?php include('includes/hydropower-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Hydropower is energy in moving water</h2>
						
						<p>People have a long history of using the force of water flowing in streams and rivers to produce mechanical energy. Hydropower was one of the first sources of energy used for electricity generation, and until 2019, hydropower was the leading source of total annual U.S. renewable electricity generation.</p>

						<p>In 2025, hydroelectricity accounted for about 5.6% of total U.S. utility-scale<sup>1</sup> electricity generation and 23.1% of total utility-scale renewable electricity generation. Hydroelectricity generation varies annually, and its share of total U.S. electricity generation generally decreased from the 1950s through 2020, mainly because of increases in <a href="electricity/electricity-in-the-us.php">electricity generation from other sources</a>. Hydroelectricity's percentage share of total annual U.S. electricity generation in 2001 through 2025 averaged about 6.5%.</p>

						<h2>Hydropower relies on the water cycle</h2>

						<p class="list-header">Understanding the water cycle is important to understanding hydropower. The water cycle has three steps:
						<ul>
							<li>Solar energy heats water on the surface of rivers, lakes, and oceans, which causes the water to evaporate.</li>
							<li>Water vapor condenses into clouds and falls as precipitation&mdash;rain and snow.</li>
							<li>Precipitation collects in streams and rivers, which empty into oceans and lakes, where it evaporates and begins the cycle again.</li>
						</ul>
						</p>
						
						<p>The amount of precipitation that drains into rivers and streams in a geographic area determines the amount of water available for producing hydropower. Seasonal variations in precipitation and long-term changes in precipitation patterns, such as droughts, can have significant effects on the availability of hydropower production.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/water-cycle.png" alt="Image of the water cycle. Solar energy heats water on the surface, causing it to evaporate. This water vapor condenses into clouds and falls back onto the surface as precipitation. The water flows through rivers back into the oceans, where it can evaporate and begin the cycle over again."/>
								</div>
								<p class="image-source">Source: Adapted from National Energy Education Development Project (public domain)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="hydropower/images/hydro-dam.png" alt="Image of how a hydropower plant works. The water flows from behind the dam through penstocks, turns the turbines, and causes the generators to generate electricity. The electricity is carried to users by a transmission line. Other water flows from behind the dam over spillways and into the river below."/>
								</div>
								<!---  SUPPRESS <p class="image-source">Source: Tennessee Valley Authority (public domain)</p>/!--->
							</div>
						</div>

						<h2>Hydroelectric power is produced with moving water</h2>

						<p>Because the source of hydroelectric power is water, hydroelectric power plants are usually located on or near a water source. The volume of the water flow and the change in elevation&mdash;or fall, and often referred to as <em>head</em>&mdash;from one point to another determine the amount of available energy in moving water. In general, the greater the water flow and the higher the head, the more electricity a hydropower plant can produce.</p>
						  
						<p>At hydropower plants water flows through a pipe, or <em>penstock</em>, then pushes against and turns blades in a turbine that spin to power  a generator to produce electricity.</p>  
						
						<p><a href="/tools/glossary/index.php?id=Conventional%20hydroelectric%20plant"><em>Conventional hydroelectric facilities</em></a> include:
						<ul>
						<li>
						<em>Run-of-the-river systems</em>, where the force of the river's current applies pressure on a turbine. The facilities may have a <a href="/tools/glossary/index.php?id=Weir"><em>weir</em></a> in the water course to divert water flow to hydro turbines.
						</li>
						<li>
						<em>Storage systems</em>, where water accumulates in reservoirs created by dams on streams and rivers and is released through hydro turbines as needed to generate electricity. Most U.S. hydropower facilities have dams and storage reservoirs.</li>
						</ul>
						</p>
						<p><a href="https://www.eia.gov/tools/glossary/index.php?id=Pumped"><em>Pumped-storage hydropower facilities</em></a> are a type of hydroelectric storage system where water is pumped from a water source up to a storage reservoir at a higher elevation. The water is released from the upper reservoir to power hydro turbines located below the upper reservoir. They usually pump water to storage when electricity demand and generation costs, or when wholesale electricity prices are relatively low. They release the stored water to generate electricity during peak electricity demand periods when wholesale electricity prices are relatively high. Pumped-storage hydroelectric systems generally use more electricity to pump water to the upper water storage reservoirs than they produce with the stored water. Therefore, pumped-storage facilities have net negative electricity generation balances.</p>

						
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="generation-share-generation"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-share-generation"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						  
						<h2>Hydropower has a long history</h2>

						<p>Hydropower is one of the oldest sources of energy for producing mechanical and electrical energy, and up until 2019 when wind generation surpassed hydropower, it was the largest source of total annual U.S. renewable electricity generation. Thousands of years ago, people used hydropower to turn paddle wheels on rivers to grind grain. Before steam power and electricity were available in the United States, grain and lumber mills were powered directly with hydropower. The first industrial use of hydropower to generate electricity in the United States was in 1880 to power 16 brush-arc lamps at the Wolverine Chair Factory in Grand Rapids, Michigan. The first U.S. hydroelectric power plant to sell electricity opened on the Fox River near Appleton, Wisconsin, on September 30, 1882. Most U.S. hydroelectricity is produced at large dams on major rivers, and most of these hydroelectric dams were built before the mid-1970s by federal government agencies.</p>
						
				
	
						 <div class="footnotes">
						<p><sup>1</sup> Utility-scale power plants have at least 1 MW (or 1,000 kilowatts) of total <a href=" /tools/glossary/index.php?id=Net%20generation">net electric generation capacity</a>.</p>
						</div>

						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in hydropower section; this is shared across hydropower pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/index.php#electricity">Historical data on U.S. electricity generation</a></li>
								<li><a href="https://energy.gov/eere/water/hydropower-basics">Hydropower Basics</a></li>
								<li><a href="/todayinenergy/detail.php?id=27092">Several nonpowered dams along the Ohio River to be converted to hydroelectric dams in 2016</a></li>
								<li><a href="/todayinenergy/detail.php?id=41833">Most pumped storage electricity generators in the U.S. were built in the 1970s</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20hydroelectric">More articles on hydroelectricity</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States
</a></li>
								<li><a href="electricity/electricity-in-the-us-generation-capacity-and-sales.php">Electricity generation, capacity, and sales</a></li>
								</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=101&t=3">What is the difference between electricity generation capacity and electricity generation?</a></li>
<li><a href="/tools/faqs/faq.php?id=767&t=3">Does EIA have data on each power plant in the United States?</a></li>
<li><a href="/tools/faqs/faq.php?id=567&t=3">Does EIA publish the location of electric power plants and transmission lines?</a></li>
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

