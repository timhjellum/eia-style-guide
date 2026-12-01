<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where our coal comes from'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'U.S. total and regional coal production, production from surface mines and underground mines, and the top five coal producing states.'; // Page description 
    $pageKeywords = 'coal, coal production, Wyoming, West Virginia, Illinois, Kentucky, Pennsylvania, Appalachia, coal mines, underground coal mines, coal strip mines'; // Define keywords for search engines 
    $pageSection =  'coal-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-our-coal-comes-from-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Where the United States gets its coal</h2>
						
						<p>In 2022, about 594 million <a href="/tools/glossary/index.php?id=Short%20ton%20(st)">short tons</a> of coal were produced in 21 U.S. states. Surface mines were the source of 63% of total U.S. coal production and accounted for 65% of the total number of producing mines. About 0.5 million short tons, or less than 0.1% of total coal production, was <a href="/tools/glossary/index.php?id=Refuse%20recovery">refuse recovery coal</a>. Five states accounted for 73% of total U.S. coal production in 2022.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart map" id="top-coal-states"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#top-coal-states"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

<ul class="info-list alt-18">
							<li class="header">The top five coal-producing states and their percentage shares of total U.S. coal production in 2022 were:<sup>1</sup></li>
							<li>Wyoming<span>41%</span></li>
							<li>West Virginia<span>14%</span></li>
							<li>Pennsylvania<span>7%</span></li> 
							<li>Illinois<span>6%</span></li>
							<li>Kentucky<span>5%</span></li></strong>
						</ul>


						<p>Coal is mainly found in three regions: the Appalachian coal region, the Interior coal region, and the Western coal region (includes the Powder River Basin).</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The two largest coal mines in the United States are the Black Thunder and North Antelope Rochelle mines in Wyoming. Together, the two mines accounted for 21% of total U.S. coal production in 2022. The largest producing mine, Black Thunder, produced nearly the same amount of coal in 2022 as the states of Illinois and Kentucky combined, the fourth- and fifth-largest coal-producing states.</p>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="coal/images/coal_production_map.jpg" alt="Map of the United States showing Coal Production by Coal Producing Region, 2021 (million short tons). Source: U.S. Energy Information Administration, Annual Coal Report, October 2022"/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="coal/images/coal_production_map.jpg" alt="Map of the United States showing Coal Production by Coal Producing Region, 2021 (million short tons). Source: U.S. Energy Information Administration, Annual Coal Report, October 2022"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h3>Facts and data for each coal-producing region for 2022<sup>1</sup></h3>
						
						<p class="list-header"><strong>Appalachian coal region</strong></p>
						<ul>
							<li>The Appalachian coal region includes Alabama, Eastern Kentucky, Maryland, Ohio, Pennsylvania, Tennessee, Virginia, and West Virginia.</li>
							<li>About 27% of the coal produced in the United States came from the Appalachian coal region.</li>
							<li>West Virginia is the top coal-producing state in the region and the second-highest coal-producing state in the United States. </li>
							<li>Underground mines supplied 80% of the coal produced in the Appalachian region.</li>
							<li>Underground mines in the Appalachian region accounted for 58% of U.S. total underground coal mine production.</li>
						</ul>
						
						<p class="list-header"><strong>Interior coal region </strong></p>
						<ul>
							<li>The Interior coal region includes Arkansas, Illinois, Indiana, Kansas, Louisiana, Mississippi, Missouri, Oklahoma, Texas, and Western Kentucky.</li>
							<li>About 17% of total U.S. coal was mined in the Interior coal region.</li>
							<li>Illinois was the top coal producer in the Interior coal region, accounting for 38% of the region's coal production and about 6% of total U.S. coal production.</li>
							<li>Underground mines supplied 68% of the region's coal production, and surface mines supplied 32%.</li>
						</ul>
						
						<p class="list-header"><strong>Western coal region</strong></p>
						  
						<ul>
							<li>The Western coal region includes Alaska, Arizona, Colorado, Montana, New Mexico, North Dakota, Utah, Washington, and Wyoming.</li>
							<li>About 56% of total U.S. coal production was mined in the Western coal region.</li>
							<li>Wyoming, the top coal-producing state in the United States, produced 41% of total U.S. coal production and 73% of the coal mined in the Western coal region. 
							<li>Seven of the top ten U.S. coal-producing mines were in Wyoming, and all of those mines are surface mines.</li>
							<li>Surface mines produced 92% of the coal in the Western coal region. </li>
						</ul>
						
							<div class="footnotes">
							<sup>1</sup> Source: U.S. Energy Information Administration, <a href="/coal/annual/"><em>Annual Coal Report</em></a>, October 2023.
							</div>

						<p><em>Last updated: December 22, 2023, with data from <a href="/coal/annual/"><em>Annual Coal Report</em></a>.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in coal section; this is shared across coal pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/coal/annual/">Annual Coal Report</a></li>
								<li><a href="/coal/production/quarterly/">Quarterly Coal Report</a></li>
								<li><a href="/totalenergy/data/monthly/#coal">Monthly Energy Review: Coal (monthly and annual data)</a></li>
								<li><a href="/totalenergy/data/flow-graphs/coal.php">U.S. coal flow</a></li>
								<li><a href="/todayinenergy/index.php?tg=coal">Articles on coal</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=70&amp;t=2">How large are U.S. coal reserves?</a></li>
								<li><a href="/tools/faqs/faq.php?id=69&amp;t=2">Which states produce the most coal?</a></li>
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



