<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'How much coal is left'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and amounts of U.S. coal reserves by surface coal mining and underground coal mining, and how long recoverable coal reserves could last.'; // Page description 
    $pageKeywords = 'coal, coal reserves'; // Define keywords for search engines 
    $pageSection =  'coal-how-much'; // e.g. about or petroleum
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
                    <?php include('includes/how-much-coal-is-left-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How much coal is in the United States?</h2>

						<p>The amount of coal that exists in the United States is difficult to estimate because it is buried underground. In 1975, the U.S. Geological Survey (USGS) published the most comprehensive national assessment of U.S. coal resources, which indicated that as of January 1, 1974, coal resources in the United States totaled 4 trillion short tons. Although the USGS has conducted more recent regional assessments of U.S. coal resources, a new national-level assessment of U.S. coal resources has not been conducted.</p>
						
						<p><a href="/about">EIA</a> publishes three measures of how much coal is left in the United States. The measures are based on various degrees of geologic certainty and on the economic feasibility of mining the coal.</p>
						
						<p class="list-header">EIA's estimates for the amount of coal reserves as of January 1, 2023, by type of reserve are:<sup>1</sup></p>
						<ul>
							<li><a href="/tools/glossary/index.php?id=Demonstrated%20reserve%20base%20(coal)"><strong>Demonstrated Reserve Base</strong></a> (DRB) is the sum of coal in both measured and indicated resource categories of reliability. The DRB represents 100% of the in-place coal that could be mined commercially at a given time. EIA estimates the DRB at about 470 billion short tons, of which about 69% is underground mineable coal.</li> 
							<li><a href="/tools/glossary/index.php?id=Estimated%20Recoverable%20Reserves%20(coal)"><strong>Estimated recoverable reserves</strong></a> include only the coal that can be mined with today's mining technology after considering accessibility constraints and recovery factors. EIA estimates U.S. recoverable coal reserves at about 250 billion short tons, of which about 58% is underground mineable coal.</li>
							<li><strong>Recoverable reserves at producing mines</strong> are the amount of recoverable reserves that coal mining companies report to EIA for their U.S. coal mines that produced more than 25,000 short tons of coal in a year. EIA estimates these reserves at about 12 billion short tons of recoverable reserves, of which 53% is surface mineable coal.</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="reserves-by-type-mining-method"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#reserves-by-type-mining-method"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Based on U.S. coal production in 2022, of about 0.594 billion short tons, the recoverable coal reserves would last about 422 years, and recoverable reserves at producing mines would last about 20 years. The actual number of years that those reserves will last depends on changes in production and reserves estimates.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact list-header">Six states had 77% of the <em>demonstrated reserve base</em> (DRB) of coal as of January 1, 2023:<sup>1</sup></p>
									<ul class="fact">
										<li>Montana&mdash;25%</li>
										<li>Illinois&mdash;22%</li>
										<li>Wyoming&mdash;12%</li>
										<li>West Virginia&mdash;6%</li>
										<li>Kentucky&mdash;6%</li>
										<li>Pennsylvania&mdash;5%</li>
									</ul>

									<p class="fact">Twenty six other states had the remaining 23% of the DRB.</p>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="coal/images/coal_resource_regions.png" alt="Map showing U.S. coal resource regions"/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="coal/images/coal_resource_regions.png" alt="Map showing U.S. coal resource regions"><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>What is the amount of world coal reserves?</h2>

						<p>As of December 31, 2021, estimates of total <a href="/international/data/world/coal-and-coke/coal-reserves?pd=1&p=00000000000000000000000000000000000000000000000000001&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=1199145600000&e=1609459200000&">world proved recoverable reserves</a> of coal were about 1,161 billion short tons (or about 1.16 trillion short tons), and <a href="/international/rankings/world?pa=264&u=0&f=A&v=none&y=01%2F01%2F2017&ev=fals">five countries</a> had about 75% of the world's proved coal reserves.</p>

						<ul class="info-list alt-18">
							<li class="header">The top five countries and their percentage share of world proved coal reserves as of December 31, 2021, were:<sup>2</sup></li>
							<li>United States<span>22%</span></li>
							<li>Russia<span>15%</span></li>
							<li>Australia<span>14%</span></li>
							<li>China<span>14%</span></li>
							<li>India<span>11%</span></li>
						 </ul>


							<div class="footnotes">
							<p><sup>1</sup> Source: U.S. Energy Information Administration, <a href="/coal/reserves/"><em>Coal Reserves</em></a>, October 2023.<br>

							<sup>2</sup> Source: U.S. Energy Information Administration, <a href="/international/data/world">International Energy Statistics</a>, <a href="/international/data/world/coal-and-coke/coal-reserves?pd=1&p=00000000000000000000000000000000000000000000000000001&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=1199145600000&e=1609459200000">Coal reserves</a>, as of October 24, 2023.
							</p></div>


						
					<p><em>Last updated: October 24, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in coal section; this is shared across coal pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/coal/reserves/">U.S. Coal Reserves</a></li>
								<li><a href="/coal/annual/">Annual Coal Report</a></li>
								<li><a href="/international/data/world/coal-and-coke/coal-reserves?pd=1&p=00000000000000000000000000000000000000000000000000001&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=1199145600000&e=15463008000007">International coal reserves by country</a></li>
								<li><a href="https://www.usgs.gov/centers/cersc/science/us-coal-resources-and-reserves-assessment">U.S. Coal Resources and Reserves Assessment</a></li>
								
								<li><a href="http://pubs.usgs.gov/bul/b1450b/b1450.htm">Coal Resource Classification System</a></li>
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
