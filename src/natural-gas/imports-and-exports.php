<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Natural gas imports and exports'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Sources of U.S. natural gas imports and destinations of U.S. natural gas exports, and import and export volumes by pipelines and  trucks and as LNG.'; // Page description 
    $pageKeywords = 'natural gas, natgas, imports, exports, natural gas imports, natural gas exports'; // Define keywords for search engines 
    $pageSection =  'natgas-imports-exports'; // e.g. about or petroleum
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
						<p>Imports and exports are an important part of the natural gas market in the United States. They provide additional sources of supply for U.S. consumers and additional customers for U.S. producers. Sustained growth in domestic natural gas production in the United States during the past two decades reduced demand for natural gas imports and created opportunities to export natural gas. Today, the United States is a net exporter of natural gas and one of the top exporters of <a href="natural-gas/liquefied-natural-gas.php ">liquefied natural gas (LNG)</a> in the world. Transporting natural gas imports and exports occurs primarily by <a href="natural-gas/natural-gas-pipelines.php">pipeline</a> as a gas and by ship as LNG. Small amounts of natural gas are imported and exported by trucks as LNG and as compressed natural gas (CNG).</p>
											
						
												
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">In 2022, U.S. natural gas exports reached a record high, and the United States was a net exporter of natural gas for the sixth year in a row.</p>
								</div>
							</div>
						</div>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="natgas-imports-exports-netimports"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#natgas-imports-exports-netimports"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Natural gas exports reached a record high in 2022</h2>

						<p>In 2022, total annual U.S. natural gas exports were 6.90 trillion cubic feet (Tcf)&mdash;the highest on record. The United States has been an annual net exporter of natural gas since 2016. Total U.S. <a href="/dnav/ng/ng_move_expc_s1_a.htm">annual natural gas exports</a> generally increased each year from 2000 through 2022 because increases in U.S. natural gas production contributed to lower natural gas prices, which increased the competitiveness of U.S. natural gas in international markets. Expansion of the natural gas pipeline network, notably in the Permian Basin area of Texas, allowed producers to increase the capture of <a href="/tools/glossary/index.php?id=Associated-dissolved%20natural%20gas">associated natural gas</a> from oil wells, which helped to increase total production in 2022 and contributed to increases in U.S. natural gas exports.</p>

						<p>In 2022, the United States exported natural gas to 46 countries. Previously, the United States exported relatively small volumes of natural gas, mostly by pipeline to Mexico and Canada. However, since the United States first began exporting LNG from the Lower 48 states in 2016, continued growth in <a href="/todayinenergy/detail.php?id=53719">LNG export capacity</a> resulted in increased LNG exports. LNG exports increased substantially each year from 2016 through 2022. <a href="/dnav/ng/hist/n9133us2a.htm ">LNG exports</a> exceeded pipeline natural gas exports for the second consecutive year in 2022.  About 44% of total U.S. natural gas exports in 2022 were by pipeline, and about 68% of those exports went to Mexico and 32% went to Canada. </p>

						<h2>Natural gas imports peaked in 2007</h2>

						<p>Total U.S. annual natural gas imports in 2007 reached about 4.61 Tcf (12.62 billion cubic feet per day [Bcf/d]) and have generally declined each year since then. In 2022, total annual U.S. natural gas imports were about 3.02 Tcf (8.28 Bcf/d), which was about 8% more than in 2021 and the highest volume since 2017. Some of this imported natural gas may have been exported.
						</p>
						
													
						<h2>Most of U.S. natural gas imports are from Canada</h2>

						<p>In 2022, about 99% of U.S. total <a href="/dnav/ng/ng_move_impc_s1_a.htm">annual natural gas imports</a> were from Canada and nearly all by pipeline. A small amount of CNG &mdash;0.01% of total natural gas imports&mdash;was tranported by truck from Canada. About 1% of total U.S. natural gas imports was LNG; 99% was from Trinidad and Tobago and the remainder was from Canada. U.S. natural gas imports are generally highest in <a href="/dnav/ng/hist/n9100us2M.htm">winter</a> when imports help meet increases in natural gas demand for heating.</p>
						
						<h2>Increases in U.S. natural gas production have helped to increase exports and reduce imports</h2>

						<p>U.S. natural gas production exceeded domestic consumption in 2017 through 2022. This surplus contributed to increased exports and to the United States becoming a natural gas net exporter from 2017 through 2022. Increases in production have helped to reduce the need for imports in recent years. <a href="/dnav/ng/ng_move_poe1_a_EPG0_IRP_Mmcf_m.htm">Imports by pipeline from Canada</a> and <a href="/dnav/ng/ng_move_poe1_a_EPG0_IML_Mmcf_m.htm">LNG imports</a> at the LNG terminal in Everett, Massachusetts, are important sources of U.S. natural gas supply during the winter months.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="ng-consumption-dryprod-netimports"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#ng-consumption-dryprod-netimports"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<p><em>Last updated: June 30, 2023, with the data from the <a href="/naturalgas/monthly/">Natural Gas Monthly</a>, April 2023; data for 2022 are preliminary.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/#naturalgas">Monthly Energy Review: Natural gas (historical U.S. annual and monthly data)</a></li>
								<li><a href="/naturalgas/data.php#imports">Natural Gas Imports and Exports</a></li>
								<li><a href="/totalenergy/data/flow-graphs/total-energy.php">U.S. energy flow</a></li>
								<li><a href="/totalenergy/data/flow-graphs/natural-gas.php">U.S. natural gas flow</a></li>
								<li><a href="/todayinenergy/index.php?tg=natural%20gas">Articles on natural gas</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20LNG%20%28liquefied%20natural%20gas%29">Articles on LNG</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="us-energy-facts/imports-and-exports.php">U.S. energy imports and exports</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=46&amp;t=8">Which states consume and produce the most natural gas?</a></li>
								<li><a href="/tools/faqs/index.php#naturalgas">Natural Gas FAQs</a></li>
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



