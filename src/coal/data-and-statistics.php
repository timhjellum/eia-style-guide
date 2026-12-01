<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Coal explained - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A compilation of annual data and statistics for U.S. coal production and consumption.'; // Page description 
    $pageKeywords = 'coal production, coal consumption, coal imports, coal exports, coal mines'; // Define keywords for search engines 
    $pageSection =  'coal-data'; // e.g. about or petroleum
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
                    <?php include('includes/coal-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Coal statistics</h2>

						<p>Data for the United States and for 2021, except where noted. </p>
						
						<div class="table-wrapper">
							<table class="basic-table">
								<tbody> 
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T06.01#/?f=A&start=1949&end=2021&charted=0">Production</a></td>
										<td>577,431 thousand short tons</td>
									</tr>

									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T06.01#/?f=A&start=1949&end=2021&charted=3">Imports</a></td>
										<td>5,388 thousand short tons</td>
									</tr>
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T06.01#/?f=A&start=1949&end=2021&charted=4">Exports</a></td>
										<td>85,115 thousand short tons</td>
									</tr>

									<tr> 
										<td><a href="/totalenergy/data/browser/?tbl=T06.01#/?f=A&start=1949&end=2021&charted=8">Consumption</a></td>
										<td>545,685 thousand short tons</td>
									</tr>
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T06.02#/?f=A&start=1949&end=2021&charted=1-5-14-7-11">Coal consumption by end-use sector</a></td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td class="level1-indent">Electric power sector</td>
										<td>501,427 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Industrial (other than coke plants)</td>
										<td>25,859 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Coke plants</td>
										<td>17,589 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Commercial</td>
										<td>811 thousand short tons</td>
									</tr>

									<tr> 
										<td><a href="/electricity/monthly/epm_table_grapher.php?t=epmt_2_01_a">Consumption for electricity generation by all sectors</a></td>
										<td>500,592 thousand short tons (92% of total U.S. coal consumption)</td>
									</tr
									<tr> 
										<td><a href="/electricity/annual/html/epa_04_02_a.html">Coal share of utility-scale electricity generating capacity</a></td>
										<td>18%</td>
									</tr>

									<tr> 
										<td><a href="/electricity/monthly/epm_table_grapher.php?t=table_1_01">Coal share of utility-scale electricity generation</a></td>
										<td>22%</td>
									</tr>
									<tr> 
										<td><a href="/coal/annual/xls/table26.xls">Top five coal-consuming states by electric power sector</a></td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td class="level1-indent">Texas</td>
										<td>61,762 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Missouri</td>
										<td>33,810 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Indiana</td>
										<td>27,728 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">Illinois</td>
										<td>25,661 thousand short tons</td>
									</tr>
									<tr>
										<td class="level1-indent">West Virginia</td>
										<td>24,250 thousand short tons</td>
									</tr>

									 <tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T06.03#/?f=A&start=1949&end=2021&charted=8-9">Year-end coal stocks (total) </a></td> 
										<td>118,126 thousand short tons</td>
									</tr>

									<tr> 
										<td><a href="/coal/annual/xls/table28.xls">Average sales price</a> (<a href="/tools/glossary/index.php?id=Nominal price">nominal</a>)</td>
										<td>$36.45 per short ton</td>
									</tr>
									
									<tr> 
										<td><a href="/coal/annual/xls/table34.xls">Average delivered price (<a href="/tools/glossary/index.php?id=Nominal price">nominal</a>)</a></td>
										<td> </td>
									</tr>
									<tr> 
										<td class="level1-indent">Electric power</td>
										<td>$37.32 per short ton
									</td>

									</tr>
									<tr> 
										<td class="level1-indent">Coke plants</td>
										<td>$122.37 per short ton</td>
									</tr>

									<tr> 
										<td class="level1-indent">Other industrial plants</td>
										<td>$57.89 per short ton</td>
									</tr>
									<tr> 
										<td><a href="/coal/annual/xls/table1.xls">Largest producing state</a></td>

										<td>Wyoming&mdash;238,773 thousand short tons</td>
									</tr>

									<tr>
										<td><a href="/coal/annual/xls/table1.xls">Share of U.S. total produced in Western region</a></td>
										<td>57%</td>
									</tr>
									<tr>
										<td><a href="/coal/annual/xls/table2.xls">Share of U.S. total produced from surface mining</a></td>
										<td>62%</td>
									</tr>

									<tr>
										<td><a href="/coal/reserves/">Demonstrated reserve base</a>  </td>
										<td>471 billion short tons (as of January 1, 2022)</td>
									</tr>
									
									<tr> 
										<td><a href="/coal/annual/xls/table9.xls">Largest producing coal mine</a>  </td>
										<td>North Antelope Rochelle Mine/Peabody Powder River Mining LLC<br />
											62,799,005 short tons, 11% of total U.S. production
										</td>
									</tr>

									<tr> 
										<td><a href="/coal/annual/xls/table10.xls">Top producing company</a></td>
										<td>Peabody Energy Corporation<br/>
											105,383,000 short tons, 18% of total U.S. production
										</td>
									</tr>


									<tr> 
										<td><a href="/coal/annual/xls/table18.xls ">Average number of coal mining industry employees during the year</a></td>
										<td>39,518</td>
									</tr>


									<tr> 
										<td>Productivity</td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td class="level1-indent"><a href="/coal/annual/xls/table21.xls">2021</a></td>
										<td>6.71 tons/miner-hour</td>
									</tr>
									<tr>
										<td class="level1-indent">1978</td>
										<td>1.77 tons/miner-hour</td>
									</tr>

									<tr> 
										<td><a href="/international/data/world/coal-and-coke/coal-and-coke-production?0=&pd=1&p=3i00000000000000000000000000000000000180000000000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1609459200000&">World coal production</a></td>
										<td>8,907,744,000 (8.91 billion) short tons</td>
									</tr>
									<tr> 
										<td><a href="/international/data/world/coal-and-coke/coal-and-coke-consumption?pd=1&p=00000000000000000000000000000000000000jg0880000000008&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=15778368000000">World coal consumption</a></td>
										<td>8,575,128,000 (8.58 billion) short tons</td>
									</tr>

								</tbody> 
							</table>
						</div>
						
						<p><em>Last updated: November 22, 2022 with most recent data available at the time of update.</em></p>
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
								<li><a href="/coal/distribution/annual/">Annual Coal Distribution Report</a></li>
								<li><a href="/totalenergy/data/flow-graphs/coal.php">U.S. coal flow (diagram)</a></li>
								<li><a href="/international/data/world">International Coal Data</a></li>
								<li><a href="/todayinenergy/index.php?tg=coal">Articles on coal</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								<li><a href="use-of-energy/industry.php">Energy use in industry</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=70&amp;t=2">How large are U.S. coal reserves?</a></li>
								<li><a href="/tools/faqs/faq.php?id=72&amp;t=2">What is the heat content of U.S. coal?</a></li>
								<li><a href="/tools/faqs/faq.php?id=7&amp;t=2">How do I convert between short tons and metric tons?</a></li>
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


