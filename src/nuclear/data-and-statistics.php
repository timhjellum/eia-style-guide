<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Nuclear explained - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A compilation of major data and statistics related to nuclear energy production, supply, and use.'; // Page description 
    $pageKeywords = 'nuclear energy, nuclear reactors'; // Define keywords for search engines 
    $pageSection =  'nuclear-data'; // e.g. about or petroleum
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
                    <?php include('includes/nuclear-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>U.S. nuclear  statistics</h2>

						<p>Data as of the end of 2021, except where noted. <!---  SUPPRESS /and preliminary where noted.!---></p>
						
						<div class="table-wrapper">
							<table class="basic-table text-only wide">
								<tbody>
									<tr>
										<td><a href="/totalenergy/data/monthly/pdf/sec8_3.pdf">Total operable nuclear reactors</a></td>
										<td>93</td>
									</tr>
									<tr>
										<td> Nuclear <a href="/totalenergy/data/monthly/pdf/sec8_3.pdf"> total annual net electricity generation</a></td>
										<td> 778,188 million kilowatthours <!---  SUPPRESS (preliminary)/!---></td>
									</tr>
									<tr>
										<td> Nuclear <a href="/totalenergy/data/monthly/pdf/sec8_3.pdf"> percentage of total annual electricity generation</a></td>
										<td>18.9% <!---  SUPPRESS (preliminary)/!---></td>
									</tr>
									<tr>
										<td>Nuclear <a href="/electricity/annual/html/epa_04_02_a.html"> net summer electricity generation capacity</a></td>
										<td>95.55 million kilowatts <!---  SUPPRESS (preliminary)/!---></td>
									</tr>
									<tr>
										<td>Nuclear share of total U.S. utility-scale electricity net summer generation capacity</a></td>
										<td>8.3% (net summer capacity)</td>
									</tr>
									<tr>
										<td> Nuclear <a href="/electricity/annual/html/epa_04_08_b.html">average annual capacity factor</a></td>
										<td>92.7% <!---  SUPPRESS (preliminary)/!---></td>
									</tr>
									<tr>
										<td> <a href="/tools/faqs/faq.php?id=207&t=21">Largest nuclear power plant</a> Palo Verde (has three nuclear reactors)</td>
										<td>3,937 megawatts</td>
									</tr>
									<tr>
										<td><a href="/tools/faqs/faq.php?id=207&t=21">Number of states with operating commercial nuclear power plants</a></td>
										<td>28</td>
									</tr>
									<tr>
										<td><a href="/uranium/production/annual/uexpenditures.php">Uranium expenditures</a></td>
										<td>$72.5 million</td>
									</tr>
									<tr>
										<td><a href="/uranium/production/annual/uprodship.php">Uranium concentrate (U<sub>3</sub>O<sub>8</sub>) production</a></td>
										<td>21,000 pounds</td>
									</tr>
									<tr>
										<td><a href="/uranium/marketing/table1.php">Average price for purchased uranium concentrate U<sub>3</sub>O<sub>8</sub></a></td>
										<td>$33.91 per pound U<sub>3</sub>O<sub>8</sub></td>
									</tr>
									<tr>
										<td><a href="/electricity/annual/html/epa_08_04.html">Fuel cost: nuclear vs. fossil steam</a></td>
										<td>0.61 cents/kilowatthour vs. 2.46 cents/kilowatthour</td>
									</tr>
								</tbody>
							</table>
						</div>
						
						<h2>World nuclear statistics</H2>
						<p>Data for 2020.</p>

						<div class="table-wrapper">
							<table class="basic-table text-only wide">
								<tbody>
									<tr>
										<td><a href="/international/data/world/electricity/electricity-generation?pd=2&p=000000000000000000000200000004&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvvvvvs&s=315532800000&e=1577836800000&">Total world nuclear electricity generation</a></td>
										<td>2,591 billion kWh</td>
									</tr>
									<tr>
										<td>Nuclear percentage share of total world electricity generation</td>
										<td>10.1%</td>
									</tr>
									<tr>
										<td>Number of countries with nuclear power reactors</td>
										<td>33</td></tbody>
							</table>
						</div>
						
						<div class="table-wrapper">
							<table class="basic-table wide">
								<thead>
									<tr>
										<th class="width-30">Top five nuclear electricity generating countries</a></th>
										<th class="width-40">Total annual nuclear electricity generation in billion kilowatthours (BkWh)</th>
										<th>Nuclear share of total national annual electricity generation</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>United States</td>
										<td>789.88 BkWh</td>
										<td>19.5%</td>
									</tr>
									<tr>
										<td>France</td>
										<td>379.50 BkWh</td>
										<td>68.5%</td>
									</tr>
									<tr>
										<td>China</td>
										<td>366.30 BkWh</td>
										<td>4.8%</td>
									</tr>
									<tr>
										<td>Russia</td>
										<td>215.75 BkWh</td>
										<td>21.0%</td>
									</tr>
									<tr>
										<td>South Korea</td>
										<td>152.33 BkWh</td>
										<td>27.7%</td>
									</tr>

									<tr class="sub-section"> 
										<td colspan="2">&nbsp;</td>
										<td><strong>Share of total world nuclear electricity generation</strong></td>
									</tr>
									<tr>
										<td colspan="2">United States</td>
										<td>29.9%</td>
									</tr>
									<tr>
										<td colspan="2">France</td>
										<td>14.4%</td>
									</tr>
									<tr>
										<td colspan="2">China</td>
										<td>13.9%</td>
									</tr>
									<tr>
										<td colspan="2">Russia</td>
										<td>8.2%</td>
									</tr>
									<tr>
										<td colspan="2">South Korea</td>
										<td>5.9%</td>
									</tr>
								</tbody> 
							</table>
						</div>
							
						<p><em>Last updated: November 18, 2022, with most recent data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/electricity.php">U.S. electricity flow (diagram)</a></li>
								
								<li><a href="/totalenergy/data/monthly/#nuclear">Nuclear energy—Overview</a></li>
								<li><a href="/nuclear">Nuclear and Uranium (reports, data, and analysis)</a></li>
								<li><a href="/international/data/world/electricity/electricity-generation?pd=2&p=000000000000000000000200000004&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvvvvvs&s=315532800000&e=1577836800000&">International nuclear electricity statistics</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=207&amp;t=21">How many nuclear power plants are in the United States, and where are they located?</a></li>
								<li><a href="/tools/faqs/faq.php?id=104&amp;t=21">How much electricity does a nuclear power plant generate?</a></li>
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

