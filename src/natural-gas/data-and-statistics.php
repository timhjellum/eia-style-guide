<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Natural gas data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A compilation of major data and statistics related to natural gas production, supply, and consumption.'; // Page description 
    $pageKeywords = 'natural gas, natgas, natural gas production, natural gas consumption'; // Define keywords for search engines 
    $pageSection =  'natural-gas-data'; // e.g. about or petroleum
	$pageSectionTab =  'data'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/natural-gas-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p><h2>U.S. Natural gas statistics</h2></p>
						
						<div class="table-wrapper">
							<h3>Total natural gas production and consumption</h3>
						    <table class="basic-table wide">
								
								<thead>  
									<tr>
										<th>Total U.S. dry natural gas</th>
										<th colspan="2">Volume (MMcf)</th>
									</tr>
							
								</thead>
								<tbody>
								
									<tr>
										<td><a href="/dnav/ng/ng_prod_sum_dcu_NUS_a.htm" title="Dry Natural Gas Production: Marketed production less extraction loss.">U.S. natural gas production</a></td>

										<td colspan="2">37,803,268</td>
									</tr>
									<tr>
									<td class="level1-indent"><a href="/dnav/ng/ng_prod_wells_s1_a.htm">Number of producing natural gas wells (2020)</td>
										<td colspan="2">483,326 wells</td>
									</tr>

									<tr> 
									<td class="level1-indent"><a href="/dnav/ng/ng_prod_sum_a_EPG0_FPD_mmcf_a.htm">Top dry natural gas-producing state</a></td>
										<td colspan="2">Texas</td>
									</tr>


									<tr> 
									<td><a href="/dnav/ng/ng_cons_sum_dcu_nus_a.htm">U.S. natural gas consumption</a></td>
										<td colspan="2">32,619,417</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead> 
									<tr>
										<th>Total world dry natural gas</th>
										<th colspan="2">Volume (Bcf)</th>
									
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="level1-indent">Natural gas <a href="/international/data/world/natural-gas/dry-natural-gas-production?pd=3002&p=00g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1609459200000&">production</a> (2021)</td>
										<td colspan="2">144,184</td>
									</tr>
									<tr> 
										<td class="level1-indent">Natural gas <a href="/international/data/world/natural-gas/dry-natural-gas-consumption?pd=3002&p=0000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=15463008000007">consumption</a> (2022)</td>
										<td colspan="2">143,099</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead> 
									<tr>
										<th><a href="/dnav/ng/ng_cons_sum_dcu_nus_a.htm"><b>Natural gas consumption by end use</b></a></th>
										<th>Volume (MMcf)</th>
										<th>Percentage share of total</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3045us2a.htm">Electric power</a></td>
										<td>12,930,278</td>
										<td>40%</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3035us2a.htm">Industrial</a></td>
										<td>8,536,966</td>
										<td>26%</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3010us2a.htm">Residential</a></td>
										<td>4,483,095</td>
										<td>14%</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3020us2a.htm">Commercial</a></td>
										<td>3,310,085</td>
										<td>10%</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n9160us2a.htm">Lease and processing plant fuel</a></td>
										<td>1,971,992</td>
										<td>6%</td>
									</tr>
									<tr>
										<td class="level1-indent">Transportation (<a href="/dnav/ng/hist/n9170us2a.htm">pipeline</a> and <a href="/dnav/ng/hist/n3025us2a.htm">vehicle fuel)</a></td>
										<td>1,243,855</td>
										<td>4%</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead> 
									<tr>
										<th>U.S. natural gas imports and exports</th>
										<th colspan="2"> Volume (MMcf)</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="/dnav/ng/ng_move_impc_s1_a.htm">U.S. imports</a></td>
										<td colspan="2">2,928,175</td>
									</tr>
									<tr> 
										<td><a href="/dnav/ng/ng_move_expc_s1_a.htm">U.S. exports</a></td>
										<td colspan="2">7,609,597</td>
									</tr>
									<tr> 
										<td><a href="/dnav/ng/ng_move_expc_s1_a.htm">Liquefied natural gas (LNG) exports</a></td>
										<td colspan="2">4,343,027 </td>
									</tr>

								</tbody>
							</table>
							<table class="basic-table wide">
								<thead> 
									<tr>
										<th><a href="/dnav/ng/ng_pri_sum_dcu_nus_a.htm">U.S. natural gas prices</a></th>
										<th colspan="2">$/Mcf</th>
									</tr>
								</thead>
								<tbody>
								<tr> 
										<td><a href="/dnav/ng/ng_pri_sum_dcu_nus_a.htm">Average citygate price</a></td>
										<td colspan="2">$5.29</td>
									</tr>
									<tr>
										<td><a href="/dnav/ng/ng_pri_sum_dcu_nus_a.htm">Average natural gas price delivered to consumer by sector</a></td>
										<td colspan="2"></td>
									
									</tr>
							
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3010us3a.htm">Residential</a></td>
										<td colspan="2">$15.23</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3020us3a.htm">Commercial</a></td>
										<td colspan="2">$10.92</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3035us3a.htm">Industrial</a></td>
										<td colspan="2">$4.59</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/hist/n3045us3a.htm">Electric power</a></td>
										<td colspan="2">$3.49</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/dnav/ng/ng_pri_sum_a_EPG0_PRS_DMcf_a.htm">Ranking of state residential prices</a></td>
										<td colspan="2">$/Mcf</td>
									</tr>
									<tr>
										<td class="level1-indent">Highest&mdash;Hawaii</td>
										<td colspan="2">$53.10 per Mcf</td>
										
									</tr>
									<tr>
										<td class="level1-indent">Lowest&mdash;Idaho</td>
										<td colspan="2">$9.74 per Mcf</td>
									</tr>


									
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead> 
									<tr>
										<th>Consumption for electricity generation</th>
										<th colspan="2">Percentage share of total</th>
									</tr>
								</thead>
								<tbody>
									
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T07.02A#/?f=A&start=1949&end=2022&charted=3-15">Natural gas percentage of utility-scale electricity generation</a> </td>
										<td colspan="2">43%</td>
									</tr>
									<tr> 
										<td><a href="/electricity/annual/html/epa_04_02_a.html">Natural gas percentage of utility-scale electricity generation capacity</a> (2022)</td>
										<td colspan="2">44%</td>
									</tr>
									
								</tbody> 
							</table>
						</div>
						<div class="footnotes">
							<p>Data source: <em>Natural Gas Monthly</em> and <em>Natural Gas Annual,</em> with most recent data available.</p>
					
							<p> Note: Data are for the United States for 2023, except where noted. EIA reports U.S. natural gas in volumes of cubic feet at a pressure base of 14.73 pounds per square inch at 60 degrees Fahrenheit.  Prices are <a href="/tools/glossary/index.php?id=Nominal price ">nominal prices</a> in dollars per thousand cubic feet ($/Mcf). Billion cubic feet=Bcf</p>
						</div>
						
						<p><em>Last updated: January 7, 2025</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/natural-gas.php">U.S. natural gas flow (diagram)</a></li>
								<li><a href="/naturalgas/data.php">U.S. natural gas data</a></li>
								<li><a href="/dnav/ng/ng_prod_sum_dc_NUS_mmcf_a.htm">Data on U.S. natural gas production by type of natural gas</a></li>
								<li><a href="/dnav/ng/ng_prod_sum_a_EPG0_FPD_mmcf_a.htm">State-level dry natural gas production</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20natural%20gas">Articles on natural gas</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=907&t=8">How much shale gas is produced in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=59&amp;t=8">Does EIA publish shale gas and coalbed methane production and reserves data?</a></li>
								<li><a href="/tools/faqs/faq.php?id=52&amp;t=8">What is the volume of world natural gas reserves?</a></li>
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


