<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where hydropower is generated'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How hydroelectricity is generated, and top five states for hydropower generation capacity and hydroelectricity generation.'; // Page description 
    $pageKeywords = 'hydropower, hydro, hydroelectric, hydroelectricity, hydro dams'; // Define keywords for search engines 
    $pageSection =  'hydropower-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-hydropower-is-generated-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Most U.S. hydroelectricity generation capacity is in the West</h2>

						<p>Nearly all states have <a href="/tools/glossary/index.php?id=Conventional%20hydroelectric%20plant">conventional hydroelectric</a> facilities. Most hydroelectricity is produced at large dams built by the federal government, and many of the largest hydropower dams are in the western United States.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart map" id="hydro-generation-by-state"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#hydro-generation-by-state"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
				
						<p>About one-half of total U.S. utility-scale conventional hydroelectricity <a href="/tools/glossary/index.php?id=Generator%20capacity">generation capacity</a> is concentrated in Washington, California, and Oregon.<sup>1</sup> Washington has more conventional hydroelectricity-generation capacity than any other state and is the site of the Grand Coulee Dam, which is the largest U.S. hydropower facility and has the <a href="electricity/electricity-in-the-us-top-10.php">highest electricity-generation capacity</a> of all U.S. power plants. East of the Mississippi River, New York has the highest conventional hydroelectricity generation capacity, followed by Alabama.</p>

						<p>In 2025, total U.S. conventional hydroelectricity <a href="/tools/glossary/index.php?id=net%20summer%20capacity">net summer generation capacity</a> was about 79,892 megawatts (MW)&mdash;or about 80 million kilowatts.</p>
						
						<ul class="info-list alt-18">
							<li class="header">The top five states and their percentage shares of U.S. total conventional hydroelectricity net summer generation capacity in 2025 were:<sup>2</sup></li>
							<li>Washington<span>27%</span></li>
							<li>California<span>13%</span></li>
							<li>Oregon<span>10%</span></li>
							<li>New York<span>6%</span></li>
							<li>Alabama<span>4%</span></li>
						</ul>

						<h2>Hydroelectricity generation varies with precipitation levels</h2>

						<p>Because hydroelectricity <a href="/tools/glossary/index.php?id=Generation">generation</a> ultimately depends on precipitation, and precipitation levels vary seasonally and annually, the ranking of each state in terms of annual hydroelectricity generation may be different from its ranking in <a href="electricity/electricity-in-the-us-generation-capacity-and-sales.php ">generation capacity</a>.</p>

						<p>In 2025, total U.S. conventional hydroelectricity generation was about 6% (about 247 billion kilowatthours [kWh]) of total U.S. utility-scale electricity generation.</p>
						
						<ul class="info-list alt-18">
							<li class="header">The top five states and their percentage shares of total U.S. conventional hydroelectricity generation in 2025 were:<sup>3</sup></li>
							<li>Washington<span>26%</span></li>
							<li>Oregon<span>12%</span></li>
							<li>California<span>11%</span></li>
							<li>New York<span>10%</span></li>
							<li>Montana<span>4%</span></li>
						</ul>

						<h2>Pumped-storage hydroelectricity</h2>

						<p>In 2025, the United States had about 23,156 MW of total <a href="/tools/glossary/index.php?id=Pumped-storage%20hydroelectric%20plant">pumped-storage hydroelectricity</a> generation capacity in 18 states. The top five states combined were 61% of the national total.</p>
						
						<ul class="info-list alt-18">
							<li class="header">The top five states and their percentage shares of total U.S. pumped-storage hydroelectricity net summer generation capacity in 2025 were:<sup>4</sup></li>
							<li>California<span>17%</span></li>
							<li>Virginia<span>14%</span></li>
							<li>South Carolina<span>13%</span></li>
							<li>Michigan<span>9%</span></li>
							<li>Georgia<span>8%</span></li>
						</ul>

						<p>Most pumped-storage hydroelectricity systems use more electricity to pump water to elevated water storage reservoirs than they produce with stored water. Therefore, most pumped-storage facilities have net negative annual electricity generation balances.</p>


						<h2>Most dams were not built for electricity generation</h2>
						<p>Only a small percentage of the dams in the United States produce electricity. Most dams were constructed for irrigation and flood control and do not have hydroelectricity generators. The <a href="https://www.energy.gov/sites/prod/files/2013/12/f5/npd_report_0.pdf">U.S. Department of Energy estimated</a> that in 2012, non-powered dams in the United States had 12,000 MW of potential hydropower capacity.</p>

						<div class="footnotes">
						<p><sup>1</sup> Utility-scale power plants have at least 1 MW (or 1,000 kilowatts) of total <a href="/tools/glossary/index.php?id=Net%20generation">net electric generation capacity</a>.<br>
						<sup>2</sup> Source: U.S. Energy Information Administration, <a href="electricity/monthly/"><em>Electric Power Monthly</em></a>, February 2026, Table 6.2.B, preliminary data</a><br>
						<sup>3</sup> Source: U.S. Energy Information Administration, <a href="electricity/monthly/"><em>Electric Power Monthly</em></a>, February 2026, Table 1.10.B, preliminary data<br>
						<sup>4</sup> Source: U.S. Energy Information Administration, <a href="electricity/monthly/"><em>Electric Power Monthly</em></a>, February 2026, Table 6.2.A, preliminary data</p>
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
								<li><a href="/electricity/monthly/">Electric Power Monthly</a></li>
								<li><a href="https://energy.gov/eere/water/hydropower-basics">Hydropower Basics</a></li>
								<li><a href="/todayinenergy/detail.php?id=61883">U.S. hydropower generation expected to increase by 6% in 2024 following last year’s lows</a></li>
								<li><a href="/todayinenergy/detail.php?id=61645">Western U.S. hydropower generation fell to a 22-year low last year (2023) </a></li>
								<li><a href="/todayinenergy/detail.php?id=41833">Most pumped-storage electricity generators in the U.S. were built in the 1970s</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20hydroelectric">More articles on hydroelectricity</a></li>
								<li><a href="https://www.eia.gov/international/data/world/electricity/electricity-generation?pd=2&p=000000000000000000000080000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1640995200000&ev=false">International Energy Statistics - hydrelecrity generation and genertion capacity</a></li>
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

