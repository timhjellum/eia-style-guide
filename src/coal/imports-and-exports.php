
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Coal imports and exports'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Amounts of annual U.S. coal imports and exports, top five destination countries of U.S. coal exports, and top five source countries of U.S. coal imports.'; // Page description 
    $pageKeywords = 'coal, coal imports, coal exports'; // Define keywords for search engines 
    $pageSection =  'coal-imports-exports'; // e.g. about or petroleum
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
                    <?php include('includes/imports-and-exports-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
												
						<h2>The United States is a net exporter of coal</h2>
						
						<p>The United States exports more coal to other countries than it imports from other countries (net exporter). The United States imports and exports steam coal and metallurgical coal. Steam coal is primarily used for electricity generation, and metallurgical coal is primarily used for steel production. In 2022, steam coal accounted for 75% of total U.S. coal imports, and metallurgical coal accounted for about 54% of total U.S. coal exports.</p>

						<p><div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="coal-production-consumption-net-exports"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#coal-production-consumption-net-exports"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div></p>
											
						<h2>The United States exports coal to many countries</h2>

						<p>U.S. coal exports reached a record high of 125.7 MMst in 2012, equal to about 12% of U.S. coal production. In 2022, the United States exported about 85.9 MMst of coal&mdash;equal to about 14% of U.S. coal production&mdash;to 71 countries. Exports to five countries accounted for about 56% of total U.S. coal exports.</p>
							<p><ul class="info-list alt-18">
							<li class="header">The top five destinations of U.S. coal exports, the amount exported&mdash;in million short tons (MMst)&mdash;and their percentage share of total coal exports in 2022 were:<sup>1</sup></li>
							<li>India
								<span class="value-normal">16.25 MMst</span>
								<span>19%</span>
							</li>
							<li>The Netherlands
								<span class="value-normal">12.17 MMst</span>
								<span>14%</span>
							</li>
							<li>Japan
								<span class="value-normal">8.07 MMst</span>
								<span>9%</span>
							</li>
							<li>Brazil
								<span class="value-normal">6.43 MMst</span>
								<span>7%</span>
							</li>
							<li>South Korea
								<span class="value-normal">5.23 MMst</span>
								<span>6%</span>
							</li>
						</ul></p>
							
						<p><div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="coal-imports-exports"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#coal-imports-exports"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div></p>

						<h2>The United States imports some coal</h2>

						<p>Although the United States produces most of the coal that it consumes, it imports coal to meet some domestic demand. For example, coal-burning power plants along the Gulf Coast and the Atlantic Ocean sometimes find it cheaper to import coal from other countries than to obtain coal from U.S. coal-producing regions.</p>
							
						<p>U.S. total annual coal imports reached a record high of about 36.4 million short tons (MMst) in 2007. In 2022, the United States imported about 6.3 MMst of coal&mdash;equal to about 1% of U.S. coal consumption in 2022&mdash;from 11 countries, and 98% of U.S. coal imports in 2022 were from five countries.</p>

						<p><ul class="info-list alt-18">
							<li class="header">The top five source countries for U.S. coal imports, the amount imported&mdash;in million short tons (MMst)&mdash;and their percentage share of total U.S. coal imports in 2022 were:<sup>2</sup></li>

							<li>Colombia
								<span class="value-normal">4.04 MMst</span>
								<span>64%</span>
							</li>
							<li>Canada
								<span class="value-normal">1.77 MMst</span>
								<span>28%</span>
							</li>
							<li>China
								<span class="value-normal">0.22 MMst</span>
								<span>3%</span>
							</li>
							<li>Indonesia
								<span class="value-normal">0.14 MMst</span>
								<span>2%</span>
							</li>
							<li>Belgium
								<span class="value-normal">0.04 MMst</span>
								<span>1%</span>
							</li>
						</ul></p>

						<p>
						<div class="footnotes">
						<sup>1</sup> Source: U.S. Energy Information Administration, <a href="/coal/production/quarterly/"><em>Quarterly Coal Report</em></a>, Table 7, April 2023.<br>
						<sup>2</sup> Source: U.S. Energy Information Administration, <a href="/coal/production/quarterly/"><em>Quarterly Coal Report</em></a>, Table 18, April 2023.
						</div></p>



						<p><em>Last updated: September 14, 2023, with data from the <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, June 2023, and <a href="/coal/production/quarterly/"><em>Quarterly Coal Report</em></a>, 4th quarter 2022, April 2023; data for 2022 are preliminary.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in coal section; this is shared across coal pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/coal.php">U.S. coal flow</a></li>
								<li>Data on U.S. coal imports and exports by origin and destination countries: <a href="/coal/production/quarterly/">Quarterly Coal Report</a>; Historical annual data files: <a href="/coal/archive/coal_historical_imports.xlsx">Imports (xls)</a>, <a href="/coal/archive/coal_historical_exports.xlsx">Exports (xls)</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#coal">Historical national-level monthly and annual coal data</a></li>
								<li><a href="/todayinenergy/index.php?tg=coal">Articles on coal</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
							<li class="head"><h2>Also on Energy Explained</h2></li>
							<li><a href="us-energy-facts/">U.S. energy facts</a></li>
							<li><a href="us-energy-facts/imports-and-exports.php/">U.S. energy imports and exports</a></li>
							<li><a href="use-of-energy/">Use of energy</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=67&amp;t=2">What countries are the largest sources of U.S coal imports?</a></li>
								<li><a href="/tools/faqs/faq.php?id=66&amp;t=2">Where does the United States export the most coal?</a></li>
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


