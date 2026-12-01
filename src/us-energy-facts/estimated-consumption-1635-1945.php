<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'U.S. energy facts explained - Estimated primary energy consumption, selected years, 1635-1945'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'U.S. energy supply by types of energy sources and energy consumption by transportation, industrial, commercial, residential, and electric power sectors.'; // Page description 
    $pageKeywords = 'energy, U.S. energy consumption, U.S. energy production'; // Define keywords for search engines 
    $pageSection =  'estimated-production'; // e.g. about or petroleum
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
                    <?php include('includes/estimated-production.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>Geographic coverage of statistics for 1635&#8211;1945</h2>
<p>The <a href="https://www.eia.gov/energyexplained/us-energy-facts/images/U.S._Primary_Energy_Consumption_1635-1945.pdf">Estimated primary energy consumption in the United States, selected years, 1635&#8211;1945</a> table presents estimates of U.S. energy consumption by energy source for a period that begins a century and a half before the original 13 colonies formed a political union and continues through the decades when the United States was still expanding territorially.</p>
<p>So, what exactly do we mean by <em>U.S. consumption</em> of an energy source for those years when the United States did not formally exist or consisted of less territory than now? We carefully reviewed the documents used to assemble the estimates, and (as far as possible) the sources of those documents, for clues to geographic coverage. For most energy sources, coverage expanded more rapidly than the nation, defined as all official states and the District of Columbia. Estimates or measurements of consumption of each energy source generally appear to follow settlement patterns. Populations made energy sources in areas of the continent settled enough to have economically significant consumption even though those areas were not to become states for years.</p>
<p>The wood data series, for example, begins in 1635 and includes 12 of the original colonies (except Georgia) as well as Maine, Vermont, and the area that would become the District of Columbia. By the time the series reaches 1810, the rest of the Lower 48 states are all included, although the last of these did not achieve statehood until 1912. Likewise, the coal data series begins in 1850 but includes consumption in areas, such as Utah and Washington (state), that were significant coal-producing regions but had not yet attained statehood. However, no data were available on state-level historical coal consumption. The coal data in this table through 1945 describe apparent consumption, that is, production plus imports minus exports. The geographic coverage for coal was based on a tally of coal-producing states listed in various historical issues of <em>Minerals Yearbook</em>. Coal was likely to have been consumed in states where it was not mined in significant quantities.</p>
						<p>By energy source, the extent of coverage summary includes:</p>

						<ul>
							<li>Coal&#8212;35 coal-producing states by 1885</li>
							<li>Natural Gas&#8212;All Lower 48 states, the District of Columbia, and Alaska by 1885</li>
							<li>Petroleum&#8212;All Lower 48 states, the District of Columbia, and Alaska by 1885</li>
							<li>Conventional Hydroelectric Power&#8212;Coverage for 1890 and 1895 is uncertain, but probably the Lower 48 states and the District of Columbia; coverage for 1900&#8211;1945 was the Lower 48 states and the District of Columbia</li>
							<li>Wood&#8212;All Lower 48 states and the District of Columbia by 1810</li>
						</ul>
					

					

					


											
												
						


						
						

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in U.S. energy facts section; this is shared across U.S. energy facts pages -->
                        <?php include('includes/sidenav.inc');?>


						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/">Use of energy in the United States</a></li>
								
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/totalenergy/">Total U.S. energy data</a></li>
								<li><a href="https://www.eia.gov/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=production/supply">Articles on energy production and supply</a></li>
								<li><a href="/todayinenergy/index.php?tg=consumption/demand">Articles on energy consumption and demand</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

