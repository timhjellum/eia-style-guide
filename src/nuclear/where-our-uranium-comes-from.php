<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where our uranium comes from'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Sources of uranium, how and where uranium is produced in the United States, and source of U.S. uranium imports.'; // Page description 
    $pageKeywords = 'nuclear energy, uranium, uranium mills, uranium production, uranium imports'; // Define keywords for search engines 
    $pageSection =  'nuclear-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-our-uranium-comes-from-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>The United States imports most of the uranium it uses as fuel</h2>
						
						<p>Uranium is the most-used fuel by nuclear power plants for nuclear fission. Uranium is a common metal found in rocks all over the world. Uranium occurs in combination with small amounts of other elements. Economically recoverable <a href="/tools/glossary/index.php?id=Uranium%20reserves">uranium reserves</a> are located in the western United States, Australia, Canada, Central Asia, Africa, and South America.</p>

						<p>Uranium production in the United States peaked in 1980, and uranium purchases by U.S. nuclear power plant operators from domestic suppliers peaked in 1981. Since 1992, the majority of uranium purchased by U.S. nuclear power plant operators was imported.</p>
												
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="sources-of-uranium"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#sources-of-uranium"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Owners and operators of U.S. civilian nuclear power reactors purchased 40.5 million pounds of U<sub>3</sub>O<sub>8</sub>e (equivalent) from U.S. and foreign suppliers during 2022.</p>

						<p><ul class="info-list alt-20">
						<li class="header">Sources and percentage shares of total U.S. purchases of uranium in 2022 were:
						<li>Canada<span>27%</span></li>
						<li>Kazakhstan<span>25%</span></li> 
						<li>Russia<span>12%</span></li>
						<li>Uzbekistan<span>11%</span></li>
						<li>Australia<span>9%</span></li>
						<li class="wide">Six other countries combined <span>16%</span></li>
						</ul>
						<div class="footnotes"> 
						Data source: <a href="/uranium/marketing/"><em>Uranium Marketing Annual Report</em></a>, Table 3, June 2023</li>
						<br>Note: The  six other countries include Germany, Malawi, Namibia, Niger, South Africa, and the United States with country data withheld to protect individual company data.
						</div>
						</p>
					

						<p><em>Last updated: August 23, 2023, with data available from source reports as indicated.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/uranium/marketing/">Uranium Marketing Annual Report</a></li>
								<li><a href="/uranium/production/quarterly/">Domestic Uranium Production Report—Quarterly</a></li>
								<li><a href="/uranium/production/annual/">Domestic Uranium Production Report—Annual</a></li>
								<li><a href="/todayinenergy/index.php?tg=uranium">Articles on uranium</a></li>
								<li><a href="/todayinenergy/index.php?tg=nuclear">Articles on nuclear energy</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=104&amp;t=21">How much electricity does a nuclear power plant generate?</a></li>
								<li><a href="/tools/faqs/index.php#nuclear">FAQs on nuclear energy</a></li>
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



