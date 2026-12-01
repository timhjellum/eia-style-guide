<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Oil and petroleum products explained - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A compilation of major data and statistics related to oil and petroleum products production, supply, and consumption.'; // Page description 
    $pageKeywords = 'oil, petroleum, crude oil, petroleum production, petroleum consumption'; // Define keywords for search engines 
    $pageSection =  'oil-data'; // e.g. about or petroleum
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
                    <?php include('includes/oil-and-petroleum-products-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Crude oil and petroleum statistics</h2>
						<p>Data for the United States for 2022, unless otherwise indicated.<!---  SUPPRESS <sup>1</sup>/!---> Units are in barrels per day (b/d), except where noted. Prices are <a href="/tools/glossary/index.php?id=Nominal price">nominal prices</a>.</p>
						
						<div class="table-wrapper">
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">Supply</th>
									</tr>
								</thead>
								<tbody>
									<tr>
									<td><a href="/totalenergy/data/browser/index.php?tbl=T03.01#/?f=A&start=1949&end=2022&charted=7-8-5-4eia.gov/totalenergy/data/monthly/-4">Petroleum production (crude oil, natural gas liquids, renewable fuels, and processing gain)</a></td>
										<td>20,078,900 b/d</td>
									</tr>
									
									<tr > 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T03.01#/?f=A&start=1949&end=2022&charted=4">Crude oil production</a> </td>
										<td>11,910,622 b/d</td>
									</tr>
									
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T03.03B#/?f=A&start=1949&end=2022&charted=16-14-2">U.S. crude oil imports</a></td>
										<td>6,281,296 b/d</td>
									</tr>

									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T03.03B#/?f=A&start=1949&end=2022&charted=16-3-9-10-11-12-13">Petroleum product imports</a></td>
										<td>2,047,526 b/d</td>
									</tr>
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T03.01#/?f=A&start=1949&end=2022&charted=12">Net crude oil and petroleum product imports</a></td>
										<td>-1,191,009 b/d</td>
									</tr>
									<tr> 
										<td><a href="/totalenergy/data/browser/index.php?tbl=T03.03A#/?f=A">Dependence on net petroleum imports (net imports as share of products supplied)</a></td>
										<td>-6.0%</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_move_impcus_a2_nus_epc0_im0_mbblpd_a.htm">Top crude oil import source</a></td>
										<td>Canada&mdash;3,798,000 b/d</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_move_impcus_a2_nus_ep00_im0_mbblpd_a.htm">Top total petroleum import source</a></td>
										<td>Canada&mdash;4,365,000 b/d</td>
									</tr>

									<tr>
										<td><a href="/dnav/pet/pet_move_impcus_a2_nus_epc0_im0_mbblpd_a.htm">Crude oil imports from OPEC</a></td>
										<td>979,000, b/d</td>
									</tr>

									<tr> 
										<td><a href="/dnav/pet/pet_move_impcus_a2_nus_EPP0_im0_mbblpd_a.htm">Petroleum product imports from OPEC</a></td>
										<td>275,000 b/d</td>
									</tr>
									<tr>
										<td><a href="/dnav/pet/pet_crd_crpdn_adc_mbblpd_a.htm">Top crude oil producing state</a></td>

										<td>Texas&mdash;5,060,000 b/d</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">Consumption and disposition</th>
									</tr>
								</thead>
								<tbody>
									<tr> 
										<td><a href="/dnav/pet/pet_cons_psup_dc_nus_mbblpd_a.htm">Petroleum consumption</a> (<a href="/tools/glossary/index.php?id=Product supplied">product supplied</a>)</td>
										<td>20,010,000 b/d</td>
									</tr>

									<tr> 
										<td><a href="/dnav/pet/pet_cons_psup_a_EPM0F_VPP_mbblpd_a.htm">Motor gasoline consumption</a></td>
										<td>8,810,000 b/d (370.020 million gallons/day)</td>
									</tr>
									<tr> 
										<td><a href="/totalenergy/data/monthly/pdf/flow/petroleum_2022.pdf">Transportation sector share of total petroleum consumption</a></td>
										<td>68%</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_move_exp_dc_NUS-Z00_mbblpd_a.htm">Total petroleum exports </a> </td>
										<td>9,520,000 b/d</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">Prices (<a href="/tools/glossary/index.php?id=Nominal price">nominal</a>)</th> 
									</tr>
								</thead>
								<tbody>
									<tr> 
										<td><a href="/dnav/pet/pet_pri_dfp1_k_a.htm">Domestic crude oil first purchase price</a> (wellhead price)</td>
										<td>$93.97/barrel</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_pri_rac2_dcu_nus_a.htm">Refiner acquisition cost of crude oil</a> (composite)</td>
										<td>$95.29/barrel</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_pri_gnd_dcus_nus_a.htm">Motor gasoline retail price</a> (all grades average)</td>
										<td>$4.059/gallon</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_pri_gnd_a_epmr_pte_dpgal_a.htm">Regular grade motor gasoline retail price</a></td>
										<td>$3.951/gallon</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_pri_gnd_a_epmp_pte_dpgal_a.htm">Premium grade motor gasoline retail price</a></td>
										<td>$4.744/gallon</td>
									</tr>
									<tr> 
										<td><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Federal tax on motor gasoline</a></td>
										<td>18.4 cents/gallon</td>
									</tr>

									<tr> 
										<td><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Average state taxes and fees on motor gasoline</a></td>
										<td>32.26 cents/gallon (as of July 1, 2023)</td>
									</tr>

									<tr> 
										<td><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Federal tax for on-highway diesel fuel</a></td>
										<td>24.40 cents/gallon</td>
									</tr>

									<tr> 
										<td><a href="/petroleum/marketing/monthly/xls/fueltaxes.xls">Average state fuel taxes and fees for on-highway diesel fuel</a></td>
										<td>34.20 cents/gallon (as of July 1, 2023)</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">Refining and reserves</th>
									</tr>
								</thead>
								<tbody>
									<tr> 
										<td><a 
									href="/dnav/pet/pet_pnp_cap1_dcu_nus_a.htm">Number of operable petroleum refineries</a> (as of January 1, 2023)</td>
										<td>129</td>
									</tr>
									<tr> 
										<td><a href="oil-and-petroleum-products/refining-crude-oil-refinery-rankings.php">Largest refinery in distillation capacity</a> (as of January 1, 2023)</td>
										<td>Port Arthur, Texas&mdash;Motiva Enterprises LLC<br/>626,000 b/d</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_pnp_cap1_a_(na)_8D0_BpCD_a.htm">Top petroleum refining state</a> (as of January 1, 2023)</td>
										<td>Texas&mdash;5,975,969 b/d</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_crd_pres_dcu_NUS_a.htm">Proved reserves of crude oil</a> (as of December 31, 2021)</td>
										<td>41,151,000,000 (41.15 billion) barrels</td>
									</tr>
									<tr> 
										<td><a href="/dnav/pet/pet_stoc_typ_c_nus_EPC0_mbbl_a.htm">Total crude oil stocks</a> (as of December 31, 2022)</td>
										<td>802,132,000 barrels</td></tr>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">International</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="/international/data/world/petroleum-and-other-liquids/annual-petroleum-and-other-liquids-production?pd=5&p=0000000000000000000000000000000000vg&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=94694400000&e=1640995200000&">World total petroleum production</a> (2022)</td>
										<td>97,698,105 b/d</td>
									</tr>
									<tr>
										<td><a href="/international/data/world/petroleum-and-other-liquids/annual-refined-petroleum-products-consumption?pd=5&p=0000001001vg0000000000000000000000000000000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=94694400000&e=1609459200000&">World total petroleum consumption</a> (2021)</td>
										<td>97,264,198 b/d</td>
									</tr>
									
								</tbody>
							</table>
							<table class="basic-table wide">
								<thead>
									<tr>
										<th colspan="2">Measures</th>
									</tr>
								</thead>
								<tbody>
									<tr> 
										<td><a href="/tools/glossary/index.php?id=B#barrel">Gallons (U.S.) of oil per barrel</a></td>
										<td>42</td>
									</tr>
								</tbody> 
							</table>
						</div>
						<!---  SUPPRESS 
							<p class="footnotes">
							<sup>1</sup> Data for 2022 are preliminary.
							</p>
						/!--->

						<p><em>Last updated: October 2, 2023, with most recent data available.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/supply/annual/volume1/">Petroleum Supply Annual</a></li>
								<li><a href="/petroleum/supply/monthly/">Petroleum Supply Monthly</a></li>
								<li><a href="/totalenergy/data/monthly/#petroleum">Monthly Energy Review-Petroleum</a></li>
								<li><a href="/todayinenergy/index.php?tg=crude%20oil">Articles on crude oil</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="gasoline/">Gasoline</a></li>
								<li><a href="diesel-fuel/">Diesel fuel</a></li>
								<li><a href="heating-oil/">Heating oil</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=38&amp;t=6">Does the world have enough oil to meet our future needs?</a></li>
								<li><a href="/tools/faqs/faq.php?id=41&amp;t=6">What are petroleum products, and what is petroleum used for?</a></li>
								<li><a href="/tools/faqs/index.php#oil/petroleum">More oil/petroleum FAQs</a></li>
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

