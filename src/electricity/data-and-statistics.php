<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity explained - data and statistics'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Data and statistics related to electricity generation capacity and electricity generation.'; // Page description 
    $pageKeywords = 'electricity, electricity production, electricity generation, electricity data'; // Define keywords for search engines 
    $pageSection =  'electricity-data'; // e.g. about or petroleum
	$pageSectionTab =  'data'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-secondary">
                <div class="l-col">
                    <?php include('includes/electricity-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>Data for the United States for 2022 (except where noted).</p>
						<p>Note: MW = megawatts, MWh = megawatthours, KW = kilowatts, and kWh = kilowatthours </p>
						
						<div class="table-wrapper">
							<table class="basic-table">
								<colgroup>
									<col class="width-40">
									<col class="width-60">
								</colgroup>
								<thead>
									<tr>
									  <th colspan="2">Electricity generation from utility-scale power plants (<a 
											href="/tools/glossary/index.php?id=Net%20generation">net generation</a>) <sup>1</sup></th>
									</tr>
								</thead>
								<tbody>
									<tr>
									  <td><a 
											href="/electricity/annual/html/epa_03_01_a.html">Total net generation</a></td>
									  <td>4,230,672 thousand MWh or about 4.23 trillion kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="https://www.eia.gov/electricity/data/browser/#/topic/0?agg=0,1&fuel=vtvv&geo=vvvvvvvvvvvvo&linechart=ELEC.GEN.COW-US-99.A~ELEC.GEN.NG-US-99.A~ELEC.GEN.NUC-US-99.A~ELEC.GEN.HYC-US-99.A~ELEC.GEN.WND-US-99.A~ELEC.GEN.SUN-US-99.A~ELEC.GEN.GEO-US-99.A~ELEC.GEN.BIO-US-99.A~ELEC.GEN.OTH-US-99.A~ELEC.GEN.HPS-US-99.A~ELEC.GEN.PEL-US-99.A~ELEC.GEN.PC-US-99.A~ELEC.GEN.OOG-US-99.A&columnchart=ELEC.GEN.ALL-US-99.A&map=ELEC.GEN.ALL-US-99.A&freq=A&start=2001&end=2022&ctype=linechart&ltype=pin&rtype=s&pin=A&rse=0&maptype=0">Share of total net generation by energy source</a></td>
									  <td>&nbsp;</td>
									</tr>
									<tr>
									  <td class="level1-indent">Natural gas</td>
									  <td>38.9%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Coal</td>
									  <td>19.7%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Nuclear</td>
									  <td>18.2%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Renewables total</td>
									  <td>21.3%</td>
									</tr>
										<tr>
									  	<td class="level2-indent">Wind</td>
									  <td>10.3%</td>
										</tr>

										<tr>
									  	<td class="level2-indent">Hydroelectric (<a 
											href="/tools/glossary/index.php?id=Conventional hydroelectric plant">conventional</a>) </td>
									  <td>6.0%</td>
										</tr>

										<tr>
									  	<td class="level2-indent">Solar (total)</td>
									  <td>3.4%</td>
										</tr>
									   	<tr>

									  	<td class="level2-indent">Biomass (total)</td>
									  <td>1.2%</td>
										</tr>
										<tr>

									  	<td class="level2-indent">Geothermal</td>
									  <td>0.4%</td>
										</tr>
									  
									<tr>
									  <td class="level1-indent">Petroleum and other sources <sup>2</sup></td>
									  <td>0.8%</td>
									</tr>
								   
									<tr>
									  <td><a 
											href="/electricity/annual/html/epa_04_03.html">Number of electricity generators</a></td>
									  <td>25,378</td>
									</tr>
									<tr>

									<tr>
									  <td><a 
											href="/electricity/annual/html/epa_04_01.html">Number of power plants</a></td>
									  <td>12,538</td>
									</tr>
									<tr>

									  <td><a 
											href="electricity/electricity-in-the-us-top-10.php">Largest power plant by net generation</a></td>
									  <td>Palo Verde (nuclear)&mdash;31,942,793 MWh or about 31.9 billion kWh</td>
									</tr>
								</tbody>
							</table>

							<table class="basic-table wide">
								<colgroup>
									<col class="width-40">
									<col class="width-60">
								</colgroup>
								<thead>
									<tr>
									  <th colspan="2">Electricity generation capacity of utility-scale power plants (<a 
											href="/tools/glossary/index.php?id=Net summer%20capacity">net summer capacity</a>) <sup>1</sup></th>
									</tr>
								</thead>
								<tbody>
									<tr>
									  <td><a title="Net Summer Capacity"
											href="https://www.eia.gov/electricity/annual/html/epa_04_02_a.html">Total net capacity</a><br/></td>
									  <td>1,161,432 MW or about 1.16 billion KW</td>
									</tr>
									<tr>
									  <td>Share of capacity by energy source</td>
									  <td>&nbsp;</td>
									</tr>
									<tr>
									  <td class="level1-indent">Natural gas</td>
									  <td>43.3%</td>
									</tr>
									
									<tr>
									  <td class="level1-indent">Renewables total</td>
									  <td>26.6%</td>
									</tr>
										<tr>
									  	<td class="level2-indent">Wind</td>
									  <td>10.1%</td>
										</tr>
										<tr>
									  	<td class="level2-indent">Solar (total)</td>
									  <td>5.3%</td>
										</tr>
									   	<tr>
									  	<td class="level2-indent">Biomass (total)</td>
									  <td>0.3%</td>
										</tr>
										<tr>
									  	<td class="level2-indent">Geothermal</td>
									  <td>0.2%</td>
										</tr>
									<tr>
									  <td class="level1-indent">Hydroelectric (total)</td>
									  <td>8.9%</td>
									</tr>
									<tr>
									  <td class="level2-indent">Conventional hydro
									  </td>
									  <td>6.9%</td>
									</tr>
									<tr>
									  <td class="level2-indent"><a 
											href="https://www.eia.gov/tools/glossary/index.php?id=Pumped-storage%20hydroelectric%20plant">Pumped storage hydro</a>
									 </td>
									  <td>2.0%</td>
									</tr>
									
									<tr>
									  <td class="level1-indent">Coal</td>
									  <td>16.3%</td>
									</tr>
									
									<tr>
									  <td class="level1-indent">Nuclear</td>
									  <td>8.2%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Petroleum (total)</td>
									  <td>2.6%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Other</td>
									  <td>1.0%</td>
									</tr>
								   <tr>
									  <td>&nbsp;</td>
									  <td>Total may not equal 100% because of independent rounding.</td>
									  
									</tr>
									<tr>
									  <td><a 
											href="electricity/electricity-in-the-us-top-10.php">Largest power plant by capacity</a></td>
									  <td>Grand Coulee Dam (hydroelectric)&mdash;7,079 MW</td>
									</tr>
								</tbody>
							</table>

							<table class="basic-table">
								<colgroup>
									<col class="width-40">
									<col class="width-60">
								</colgroup>
								<thead>
									<tr>
									  <th colspan="2">Electricity consumption (end use) and price </th>
									</tr>
								</thead>
								<tbody>
									<tr>
									  <td><a href="/electricity/annual/html/epa_02_02.html">Total end use</a></td>
									  <td>4,066,894,770 MWh or about 4.07 trillion kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="/electricity/annual/html/epa_02_02.html">Share of end use by type</a></td>
									  <td>&nbsp;</td>
									</tr>
									<tr>
									  <td class="level1-indent">Electricity retail sales (total)</td>
									  <td>96.6%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Direct use of electricity</td>
									  <td>3.4%</td>
									</tr>
									<tr>
									  <td><a href="/electricity/annual/html/epa_02_02.html">Electricity retail sales (total) and percentage shares by sector</td>
								   <td>3,927,169,069 MWh or about 3.93 trillion kWh</td>   								</tr>
									<tr>
									  <td class="level1-indent">Residential sector</td>
									  <td>38.4%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Commercial sector</td>
									  <td>35.4%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Industrial sector</td>
									  <td>26.0%</td>
									</tr>
									<tr>
									  <td class="level1-indent">Transportation sector</td>
									  <td>0.2%</td>
									</tr>
									<tr>
									  <td><a href="/electricity/sales_revenue_price/xls/table_10.xlsx">Largest electric utility by retail sales</a> (within state) </td>
									  <td>Florida Power and Light Company&mdash;126,708,937 MWh or about 127 billion kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="https://www.eia.gov/electricity/data/browser/#/topic/7?agg=0,1&geo=g&endsec=vg&linechart=ELEC.PRICE.US-ALL.A~ELEC.PRICE.US-RES.A~ELEC.PRICE.US-COM.A~ELEC.PRICE.US-IND.A~ELEC.PRICE.US-TRA.A&columnchart=ELEC.PRICE.US-ALL.A~ELEC.PRICE.US-RES.A~ELEC.PRICE.US-COM.A~ELEC.PRICE.US-IND.A&map=ELEC.PRICE.US-ALL.A&freq=A&start=2001&end=2022&ctype=linechart&ltype=pin&rtype=s&pin=&rse=0&maptype=0">Retail prices by sector</a> (average annual)</td>
									  <td>&nbsp;</td>
									</tr>
									<tr>
									  <td class="level1-indent">Residential</td>
									  <td>15.04 cents per kWh</td>
									</tr>
									<tr>
									  <td class="level1-indent">Commercial</td>
									  <td>12.41 cents per kWh</td>
									</tr>
									<tr>
									  <td class="level1-indent">Industrial</td>
									  <td>&nbsp;&nbsp;8.32 cents per kWh</td>
									</tr>
									<tr>
									  <td class="level1-indent">Transportation</td>
									  <td>11.59 cents per kWh</td>
									</tr>
									<tr>
									  <td class="level1-indent">Average (all sectors)</td>
									  <td>12.36 cents per kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="https://www.eia.gov/electricity/annual/html/epa_02_10.html">State retail price rankings</a> (average annual price for all sectors)</td>
									  <td>Highest&#8212;Hawaii at 39.72 cents per kWh<br />
										Lowest&#8212;Wyoming at 8.24 cents per kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="https://www.eia.gov/electricity/sales_revenue_price/xls/table_5A.xlsx">Average residential monthly consumption</a></td>
									  <td>889 kWh</td>
									</tr>
									<tr>
									  <td><a 
											href="https://www.eia.gov/electricity/sales_revenue_price/xls/table_5A.xlsx">Average 
										residential monthly bill</a></td>
									  <td>$135.25</td>
									</tr>
									<tr>
									  <td><a href="https://www.eia.gov/electricity/sales_revenue_price/xls/table_10.xlsx">Largest electric utility by total retail sales revenues</a> (within state)</td>
									  <td>Florida Power and Light&mdash;$15.46 billion</td>
									</tr>
								</tbody>
							</table>

							<table class="basic-table">
								<colgroup>
									<col class="width-40">
									<col class="width-60">
								</colgroup>
								<thead>
									<tr>
									  <th colspan="2">Emissions</th>
									</tr>
								</thead>
								<tbody>
									<tr>
									  <td><a 
											href="/electricity/annual/html/epa_09_01.html">Emissions from electric power plants</a>
											</td> 
									  <td>&nbsp;</td>
									</tr>
									<tr>
									  <td class="level1-indent">Carbon dioxide (CO<sub>2</sub>)</td>
									  <td>1,650,367 thousand metric tons (about 1.65 billion metric tons or about 1.82 billion short tons)</td>
									</tr>
									<tr>
									  <td class="level1-indent">Sulfur dioxide (SO<sub>2</sub>)</td>
									  <td>1,079 thousand metric tons (about 1.08 million metric tons or about 1.19 million short tons)</td>
									</tr>
									<tr>
									  <td class="level1-indent">Nitrogen oxides (NO<sub>x</sub>)</td>
									  <td>1,230 thousand metric tons (about 1.23 million metric tons or about 1.36 million short tons</td>
									</tr>
								</tbody>
							</table>
						</div>

						<p><sup>1</sup> Utility-scale power plants have at least one MW of electric generation capacity.<br>
						<sup>2</sup> Includes petroleum coke, petroleum liquids, other gases, other miscellaneous sources not included above, and pumped-storage hydroelectricity.
						</p>
						<br>

						<p><em>Last updated: October 26, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/electricity/">Electricity trends, data, analysis, and projections</a></li>
								<li><a href="/totalenergy/data/flow-graphs/electricity.php">Electricity flow (diagram)</a></li>		
								<li><a href="/electricity/data/state">State-level historical data</a></li>
								<li><a href="/electricity/monthly/epm_table_grapher.php?t=epmt_c_4">Unit of Measure Equivalents for Electricity</a></li>
								<li><a href="/electricity/annual/html/epa_a_05.html">Metric Conversion Factors</a></li>
								<li><a href="/todayinenergy/index.php?tg=electricity">Articles on electricity</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="units-and-calculators/">Units and calculators</a></li>
								<li><a href="units-and-calculators/energy-conversion-calculators.php">Energy conversion calculators</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=101&t=3">What is the difference between electricity generation capacity and electricity generation?</a></li>
								<li><a href="/tools/faqs/faq.php?id=667&t=3">How much coal, natural gas, or petroleum is used to generate a kilowatthour of electricity?</a></li>
								<li><a href="/tools/faqs/faq.php?id=77&t=3">How much of U.S. carbon dioxide emissions are associated with electricity generation?</a></li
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

