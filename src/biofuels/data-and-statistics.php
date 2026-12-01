<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Biofuels explained - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Summary data and statistics for fuel ethanol and biodiesel production, consumption, and supply.'; // Page description 
    $pageKeywords = 'ethanol, biofuels, E10, E15, E85, biodiesel, B20, ethanol production, ethanol consumption, biodiesel production, biodiesel consumption'; // Define keywords for search engines 
    $pageSection =  'biofuels-data'; // e.g. about or petroleum
	$pageSectionTab =  'data'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/biofuels-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>U.S. total biofuel statistics</h2>
						<p>Data for 2025, except where noted.</p>

			<h2><a href="biofuels/ethanol.php">Fuel ethanol</a> data</h2>
						
						<div class="table-wrapper">
							<table class="basic-table width-100">
								<tbody>
								<tr>
								<td></td>
								<td>Year</td>
								<td>Million gallons</td>
								<td>Thousand barrels</td>
								<td>Thousand barrels per day</td>
								</tr>
										<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.03#/?f=A&start=1981&end=2025&charted=7-8">U.S. production</a></td>
										<td>2025</td>
										<td>16,494</td>
										<td>392,724</td>
										<td>1,076</td>
									</tr>
									
									<tr>
										<td><a href="https://www.eia.gov/dnav/pet/hist/LeafHandler.ashx?n=PET&s=MFEIMUS1&f=A">U.S. imports</a></td>
										<td>2023</td>
										<td>27</td>
										<td>649</td>
										<td>2</td>																		</tr>
									</tr>

									<tr>
										<td><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=M_EPOOXE_EEX_NUS-Z00_MBBL&f=A">U.S. exports</a></td>
										<td>2025</td>
										<td>2,186</td>
										<td>52,050</td>
										<td>143</td>
									</tr>

									<tr>
										<td><a href="https://wwwdev.eia.gov/totalenergy/data/browser/index.php?tbl=T10.03#/?f=A&start=1981&end=2025&charted=18-19">U.S. consumption</a></td>
										<td>2025</td>
										<td>14,343</td>
										<td>341,502</td>
										<td>936</td>
									</tr>
								<!---  SUPPRESS </tbody>
								<tfoot>
									<tr>
										<td colspan="3">Source: U.S. data: <a href="/totalenergy/data/monthly/#renewable"><em>Monthly Energy Review</em></a>, June 2021, Table 10.3, preliminary data; World data: <a href="/international/data/world">International Energy Statistics</a>, as of July 12, 2021</td>/!--->
									<!--- SUPPRESS </tfoot>
							   </table>
							<table class="basic-table width-100">
								<tbody>/!--->
									<tr>
										<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000001&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1609459200000&">World production</a></td>
										<td>2021</td>
										<td>28,269 </td>
										<td>673,060</td>
										<td>1,844</td>
									</tr>
									<tr>
																				<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000000000004&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1609459200000&">World consumption</a></td>
										<td>2021</td>
										<td>27,579</td>
										<td>656,635</td>
										<td>1,799</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
									</table>
						</div>


		<h2><a href="biofuels/biodiesel-rd-other-basics.php">Biodiesel</a> data</h2>
						<div class="table-wrapper">
							<table class="basic-table width-100">
								<tbody>
									<tr>
									<td></td>
									<td>Year</td>
									<td>Million gallons</td>
									<td>Thousand barrels</td>
									<td>Thousand barrels per day</td>
									</tr>
									<tr>
									<td><a href="https://wwwd.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04A#/?f=A&start=2001&end=2025&charted=5-6">U.S. production</a>
									</td>
									<td>2025</td>
									<td>1,150</td>
									<td>27,387</td>
									<td>75</td>
									</tr>

									<tr>
									<td><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=M_EPOORDB_IM0_NUS-Z00_MBBL&f=A">U.S. imports</a>
									</td>
									<td>2025</td>
									<td>34</td>
									<td>821</td>
									<td>2</td>
									</tr>

									<td><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=M_EPOORDB_EEX_NUS-Z00_MBBL&f=A">U.S. exports</a>
									</td>
									<td>2025</td>
									<td>82</td>
									<td>1,949</td>
									<td>5</td>
									</tr>

									<tr>
									<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04A#/?f=A&start=2001&end=2025&charted=20-21">U.S. consumption</a>
									</td>
									<td>2025</td>
									<td>1,109</td>
									<td>26,395</td>
									<td>72</td>
									<td></td>
									</tr>
								<tr>
								<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=946684800000&e=1609459200000&">World production</a></td>
								<td>2021</td>
								<td>14,211</td>
								<td>338,355</td>
								<td>927</td>
								</tr>
								
								<tr>
								<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000000000002&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=946684800000&e=1609459200000&">World consumption</a></td>
								<td>2021</td>
								<td>13,996</td>
								<td>333,245</td>
								<td>913</td>
								</tr>
						
				</table>
						</div>

		<h2><a href="biofuels/biodiesel-rd-other-basics.php">Renewable diesel</a> data</h2>
						<div class="table-wrapper">
							<table class="basic-table width-100">
								<tbody>
									<tr>
									<td></td>
									<td>Year</td>
									<td>Million gallons</td>
									<td>Thousand barrels</td>
									<td>Thousand barrels per day</td>
									</tr>
									<tr>
									<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04B#/?f=A&start=2011&end=2025&charted=20-5-6">U.S. production</a>
									</td>
									<td>2025</td>
									<td>2,918</td>
									<td>69,487</td>
									<td>190</td>
									</tr>
									
									<tr>
									<td><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=M_EPOORDO_IM0_NUS-Z00_MBBL&f=A">U.S. imports</a>
									</td>
									<td>2025</td>
									<td>143</td>
									<td>3,393</td>
									<td>9</td>
									</tr>
									
									<td><a href="/dnav/pet/pet_sum_snd_a_EPOORDO_mbbl_a_cur.htm">U.S. exports</a>
									</td>
									<td>2025</td>
									<td>596</td>
									<td>14,181</td>
									<td>39</td>
									</tr>
																	
									<tr>
									<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04B#/?f=A&start=2011&end=2025&charted=20-16-17">U.S. consumption</a>
									</td>
									<td>2025</td>
									<td>2,465</td>
									<td>58,687</td>
									<td>161</td>
									<td></td>
									</tr>
								<tr>
								<!---  SUPPRESS no IES data for renwable diesel<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000000g&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1546300800000">World production</a></td>
								<td>2019</td>
								<td>12.34 </td>
								<td>293.83</td>
								<td>0.81</td>
								</tr>/
								
								<tr>
								<td><a href="/international/data/world/biofuels/biofuels-production?pd=79&p=000000000002&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=946684800000&e=1546300800000">World consumption</a></td>
								<td>2019</td>
								<td>10.73</td>
								<td>255.50</td>
								<td>0.70</td>
								</tr>!--->
								</table>
						</div>

<h2><a href="biofuels/biodiesel-rd-other-basics.php">Other biofuels</a> data</h2>
						<div class="table-wrapper">
							<table class="basic-table width-100">
								<tbody>
									<tr>
									<td></td>
									<td>Year</td>
									<td>Million gallons</td>
									<td>Thousand barrels</td>
									<td>Thousand barrels per day</td>
									</tr>
									<tr>
									<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04C#/?f=A&start=2014&end=2025&charted=20-5-6">U.S. production</a>
									</td>
									<td>2025</td>
									<td>619</td>
									<td>14,747</td>
									<td>40</td>
									</tr>
									<tr>
									<td><a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=M_EPOORO_IM0_NUS-Z00_MBBL&f=A">U.S. imports</a>
									</td>
									<td>2023</td>
									<td>4</td>
									<td>100</td>
									<td>0.3</td>
									</tr>
									
									<td><a href="/dnav/pet/pet_sum_snd_a_EPOORO_mbbl_a_cur.htm">U.S. exports</a>
									</td>
									<td>2025</td>
									<td>16</td>
									<td>392</td>
									<td>1</td>
									</tr>
																	
									<tr>
									<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T10.04C#/?f=A&start=2014&end=2025&charted=20-16-17">U.S. consumption</a>
									</td>
									<td>2025</td>
									<td>580</td>
									<td>13,805</td>
									<td>38</td>
									</tr>

								</tbody>
								</table>
						</div>

						<div class="footnotes">
						<p>Data source: <a href="/totalenergy/data/monthly/#renewable"><em>Monthly Energy Review</em></a>, September 2023, and <a href="/international/data/world">International Energy Statistics</a>, as of August 12, 2026
						</div></p>
						
					
						<!--end EE page content-->
                    </div>
					<div class="l-col">
						<!--Also in biofuels section; this is shared across biofuels pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/#renewable">Renewable and biofuels energy data</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/pdf/flow/renewable_spaghettichart.pdf">U.S. renewable energy consumption by source and sector</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20biofuels">Articles on biofuels</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
								<li><a href="us-energy-facts/data-and-statistics.php">U.S. total energy statistics</a></li>
								<li><a href="oil-and-petroleum-products/data-and-statistics.php">Crude oil and petroleum statistics</a></li>
								</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=90&amp;t=4">How much ethanol is produced, imported, exported, and consumed in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=927&amp;t=4">How much biodiesel is produced, imported, exported, and consumed in the United States? </a></li>
								<li><a href="/tools/faqs/faq.php?id=93&amp;t=4">How many alternative fuel and hybrid vehicles are there in the United States?</a></li>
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

