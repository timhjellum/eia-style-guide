<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'U.S. energy facts - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Annual data and statistics for U.S. energy production and consumption.'; // Page description 
    $pageKeywords = 'energy, U.S. energy consumption, U.S. energy production'; // Define keywords for search engines 
    $pageSection =  'facts-data'; // e.g. about or petroleum
	$pageSectionTab =  'data'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/us-energy-facts-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>U.S. total energy statistics</h2>
						<p>Data for 2025, except where noted.</p>

												 
						<div class="table-wrapper">
							<table class="basic-table wide">
								<thead>
									<tr>
										<th><a href="/totalenergy/data/monthly/#summary">Total primary energy production</a></th>
										<th>106.96 quadrillion British thermal units (quad)</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.02#/?f=A&start=1949&end=2025&charted=1-2-3-4-6-13-14">By fuel/energy source</a></td>
										<td>share of total</td>
									</tr>
									<tr>   
										<td class="level1-indent">Natural gas</td>
										<td>38%</td>
									</tr>
										<td class="level1-indent">Petroleum (crude oil and natural gas plant liquids)</td>
										<td>35%</td>
									<tr>
										<td class="level1-indent">Coal</td>
										<td>10%</td>
									</tr>
										<td class="level1-indent">Renewable energy</td>
										<td>9%</td>
									</tr>
										<td class="level1-indent">Nuclear electric power</td>
										<td>8%</td>
									</tr>
								</tbody>
							</table>
							
							<table class="basic-table wide"> 
								<thead>
									<tr>
										<th><a href="/totalenergy/data/monthly/#consumption">Total primary energy consumption</a></th>
										<th>96.26 quads</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.03#/?f=A&start=1949&end=2025&charted=1-2-3-5-12-13">By fuel/energy source</a></td>
										<td>share of total</td>
									</tr>
									<tr>
										<td class="level1-indent">Petroleum</td>
										<td>37%</td>
									</tr>
									<tr>
										<td class="level1-indent">Natural gas</td>
										<td>36%</td>
									</tr>
									<tr>
										<td class="level1-indent">Renewable energy</td>
										<td>9%</td>
									</tr>
									<tr>
										<td class="level1-indent">Coal</td>
										<td>9%</td>
									</tr>
									<tr>
										<td class="level1-indent">Nuclear electric power</td>
										<td>9%</td> 
									</tr>
									<tr class="sub-section">
										<td><a href="https://www.eia.gov/totalenergy/data/monthly/#consumption">By sector and share of total U.S. primary energy consumption</a></td>
										<td>share of total</td>
									</tr>
									<tr>
										<td class="level1-indent">Electric power</td>
										<td>35%</td>
									</tr>
									<tr>
										<td class="level1-indent">Transportation</td>
										<td>29%</td>
									</tr>
									<tr>
										<td class="level1-indent">Industrial</td>
										<td>24%</td>
									</tr>
									<tr>
										<td class="level1-indent">Residential</td>
										<td>7%</td>
									</tr>
									<tr>
										<td class="level1-indent">Commercial</td>
										<td>5%</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide"> 
								<thead>
									<tr>
										<th colspan="2"><a href="/totalenergy/data/monthly/#summary">Energy trade</a></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04A#/?f=A&start=1949&end=2025&charted=3-7-1-2-5-6-8-9-10">Imports</a></td>
										<td>20.54 quads</td>
									</tr>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04B#/?f=A&start=1949&end=2025&charted=12-1-2-3-5-6-7-8-9-10">Exports</a></td>
										<td>31.50 quads</td>
									</tr>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04C#/?f=A&start=1949&end=2025&charted=0-10-1-2-3-5-6-7-8-9">Net imports</a></td>
										<td>-10.96 quads</td>
									</tr>
									<tr>
										<td>Net exports</td>
										<td>10.26 quads</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide"> 
								<thead>
									<tr>
										<th><a href="/totalenergy/data/monthly/#electricity">Electricity generation</a></th>
										<th>4.43 trillion kilowatthours</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T07.02A#/?f=A&start=1949&end=2025&charted=5-15-10-11-12-13-14-8-1-2-3-4">By major fuel/energy source</a></td>
										<td>share of total</td>
									</tr>
									<tr>
										<td class="level1-indent">Natural gas</td>
										<td>41%</td>
									</tr>
									<tr>
										<td class="level1-indent">Renewables<sup>1</sup></td>
										<td>24%</td>
									</tr>
									<tr>
										<td class="level1-indent">Nuclear</td>
										<td>18%</td>
									</tr>
									<tr>
										<td class="level1-indent">Coal</td>
										<td>17%</td>
									</tr>	
									<tr>
										<td class="level1-indent">Petroleum</td>
										<td>0.4%</td>
									</tr>
									<tr>
										<td class="level1-indent">Other gases and sources<sup>2</sup></td>
										<td>0.2%</td>
									</tr>
									
								</tbody>
							</table>
							<table class="basic-table wide"> 
								<thead>
									<tr>
										<th><a href="/totalenergy/data/monthly/#environment">Energy-related carbon dioxide (CO<sub>2</sub>) emissions</a></th>
										<th>4,904 million metric tons CO<sub>2</sub></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T11.01#/?f=A&start=1973&end=2025&charted=0-1-13-14">By energy source</a></td>
										<td>share of total</td>
									</tr>
									<tr>
										<td class="level1-indent">Petroleum</td>
										<td>46%</td>
									</tr>
									<tr>
										<td class="level1-indent">Natural gas</td>
										<td>37%</td>
									</tr>
									<tr>
										<td class="level1-indent">Coal</td>
										<td>17%</td>
									</tr>
								</tbody>
							</table>
							<table class="basic-table wide"> 
								<thead>
									<tr>
										<th><a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.07#/?f=A&start=1949&end=2025&charted=2-3-11">Energy consumption and carbon dioxide emissions indicators</a></th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Primary energy consumption per capita</td>
										<td>282 million Btu per person</td>
									</tr>
									<tr>
										<td>Primary energy consumption per <a href="/tools/glossary/index.php?id=Real%20dollars">real dollar</a> of <a href="/tools/glossary/index.php?id=Gross%20domestic%20product%20(GDP)">GDP</a> </td>
										<td>4.04 thousand Btu per chained (2017) dollar</td>
									</tr>
										<td>Energy-related CO<sub>2</sub> emissions per capita</td>
										<td>14.3 metric tons (31,526 pounds) per person</td>
									</tr>
									<tr>
										<td>Energy-related CO<sub>2</sub> emissions per real dollar</a> of GDP</a></td>
										<td>206 metric tons (227 <a href="/tools/glossary/index.php?id=Short%20ton%20(st)">short tons</a>) per million chained (2017) dollars</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="footnotes no-border">
							<p>
							Data source: <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, August 26, 2026; preliminary data for 2025</a><br>
							Note: Sum of share of totals below may not equal 100% because of independent rounding.<br>
							<sup>1</sup> Excludes <a href="/tools/glossary/index.php?id=Pumped-storage%20hydroelectric%20plant">pumped-storage hydro electricity</a> generation.</a><br>
							<sup>2</sup> Includes blast furnace  gas and other manufactured and  waste gases derived from fossil fuels, batteries, chemicals, hydrogen, pitch, purchased steam, sulfur, municipal solid waste from nonrenewable/non-biogenic sources, tire-derived fuels, and other miscellaneous sources.</a></p>
							</div>

						<h2>More data and statistics for:</h2>
						<ul>
							<li><a href="oil-and-petroleum-products/data-and-statistics.php">Crude oil and petroleum</a>
							<li><a href="natural-gas/data-and-statistics.php">Natural gas </a>
							<li><a href="coal/data-and-statistics.php">Coal</a>
							<li><a href="nuclear/data-and-statistics.php">Nuclear</a>
							<li><a href="electricity/data-and-statistics.php">Electricity </a>
							<li><a href="biofuels/data-and-statistics.php">Biofuels</a>
							<li><a href="/totalenergy/data/monthly/index.php#renewable">Renewable energy</a>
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
								<li><a href="oil-and-petroleum-products/data-and-statistics.php">Crude oil and petroleum statistics</a></li>
								<li><a href="natural-gas/data-and-statistics.php">Natural gas statistics</a></li>
								<li><a href="coal/data-and-statistics.php">Coal statistics</a></li>
								<li><a href="nuclear/data-and-statistics.php">Nuclear statistics</a></li>
								<li><a href="electricity/data-and-statistics.php">Electricity statistics</a></li>
							</ul>
						</div>


						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/totalenergy/data/monthly/">Monthly Energy Review</a></li>
								
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								
								<li><a href="/international/data/world">International Energy Statistics</a></li>
								<li><a href="/totalenergy/data/annual/perspectives.php">Energy Perspectives, 1949&ndash;2011</a></li>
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

