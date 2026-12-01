<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity generation, capacity, and sales in the United States - top 10'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The top 10 largest U.S. electric power plants by generation capacity and by total annual electricity generation.'; // Page description 
    $pageKeywords = 'electricity, largest power plants'; // Define keywords for search engines 
    $pageSection =  'electricity-capacity-top-10'; // e.g. about or petroleum
	$pageSectionTab =  'top-10'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-secondary">
                <div class="l-col">
                    <?php include('includes/generation-capacity-sales-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<div class="table-wrapper">
							<table class="basic-table last-col-right">
								<caption>Largest U.S. electricity generation facilities (power plants) by annual net electricity generation (2022)</caption>
								<thead>
									<tr>
										<th>Rank</td>
										<th>Facility name</td>
										<th>Primary fuel/energy source</td>
										<th>State</td>
										<th>Net generation<br />
										(megawatthours)</td>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>1</td>
										<td>Palo Verde</td>
										<td>Nuclear</td>
										<td>Arizona</td>
										<td>31,942,793</td>
									</tr>
									<tr>
										<td>2</td>
										<td>Browns Ferry</td>
										<td>Nuclear</td>
										<td>Alabama</td>
										<td>29,325,461
</td>
									</tr>
									<tr>
										<td>3</td>
										<td>Peach Bottom</td>
										<td>Nuclear</td>
										<td>Pennsylvania</td>
										<td>22,183,803
</td>
									</tr>
									<tr>
										<td>4</td>
										<td>South Texas Project</td>
										<td>Nuclear</td>
										<td>Texas</td>
										<td>21,919,885
</td>
									</tr>

									<tr>
										<td>5</td>  
										<td>Grand Coulee</td>
										<td>Hydro</td>
										<td>Washington</td>
										<td>21,176,202</td>
									</tr>

									<tr>
										<td>6</td>  
										<td>Oconee</td>
										<td>Nuclear</td>
										<td>South Carolina</td>
										<td>21,125,129
</td>
									</tr>
									<tr>
										<td>7</td>
										<td>James H. Miller Jr.</td>
										<td>Coal, natural gas</td>
										<td>Alabama</td>
										<td>21,067,413
</td>
									</tr>
									<tr>
										<td>8</td>
										<td>Turkey Point</td>
										<td>Nuclear, natural gas, petroleum</td>
										<td>Florida</td>
										<td>20,793,348
</td>
									</tr>
									
									<tr>
										<td>9</td>
										<td>Braidwood Generation Station</td>
										<td>Nuclear</td>
										<td>Illinois</td>
										<td>20,155,630
</td>
									</tr>
									<tr>
										<td>10</td>
										<td>Talen Energy Susquehanna</td>
										<td>Nuclear</td>
										<td>Pennsylvania</td>
										<td>20,065,031</td>
									</tr>
									
																		
								</tbody>
								<tfoot>
									<tr>
										<td colspan="5">Source: <a href="/electricity/data/eia923/">Form EIA-923 database; final data for 2022.</a></td>
									</tr>
								</tfoot>
							</table>
						</div>
						<div class="table-wrapper">
							<table class="basic-table last-col-right">
								<caption>Largest U.S. electricity generation facilities (power plants) by electricity generating capacity (2022)</caption>
								<thead>
									<tr>
										<th>Rank</td>
										<th>Facility name</td>
										<th>Primary fuel/energy source</td>
										<th>State</td>
										<th>Summer capacity<br /> 
										(megawatts)</td>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>1</td>
										<td>Grand Coulee</td>
										<td>Hydroelectric</td>
										<td>Washington</td>
										<td>7,079</td>
									</tr>
									<tr>
										<td>2</td>
										<td>Palo Verde</td>
										<td>Nuclear</td>
										<td>Arizona</td>
										<td>3,937</td>
									</tr>
									
																
									<tr>
										<td>3</td>
										<td>West County Energy Center</td>
										<td>Natural gas</td>
										<td>Florida</td>
										<td>3,777</td>
									</tr>
									
									<tr>
										<td>4</td>
										<td>W.A. Parish</td>
										<td>Natural gas, coal</td>
										<td>Texas</td>
										<td>3,690</td>
									</tr>
									
									<tr>
										<td>5</td>
										<td>Browns Ferry</td>
										<td>Nuclear</td>
										<td>Alabama</td>
										<td>3,662</td>
									</tr>

									<tr>
										<td>6</td>
										<td>Bowen</td>
										<td>Coal</td>
										<td>Georgia</td>
										<td>3,200</td>
									<tr>
										<td>7</td>
										<td>Gibson</td>
										<td>Coal</td>
										<td>Indiana</td>
										<td>3,132</td>
									</tr>
									<tr>
										<td>8</td>
										<td>Monroe</td>
										<td>Coal, petroleum</td>
										<td>Michigan</td>
										<td>3,080</td>
									</tr>
									<tr>
										<td>9</td>
										<td>Crystal River</td>
										<td>Coal, natural gas</td>
										<td>Florida</td>
										<td>3,020</td>
									</tr>

									<tr>
										<td>10</td>
										<td>Bath County</td>
										<td>Hydro</td>
										<td>Virginia</td>
										<td>3,003</td>
									</tr>


								</tbody>
								<tfoot>
									<tr>
										<td colspan="5">Source: <a href="/electricity/data/eia860/">Form EIA-860 database, final data for 2022.</a></td>
									</tr>
								</tfoot>
							</table>
						</div>
						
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
								<li><a href="/electricity/monthly/">Electric Power Monthly</a></li>
								<li><a href="/electricity/monthly/update/">Electricity Monthly Update</a></li>
								<li><a href="/electricity/sales_revenue_price/">Electric Sales, Revenue, and Average Price</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#electricity">Monthly Energy Review: Electricity</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=electricity">Articles on electricity</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="nuclear/nuclear-power-plants.php">Nuclear power plants</a></li>
								<li><a href="coal/use-of-coal.php">Use of coal</a></li>
								<li><a href="natural-gas/use-of-natural-gas.php">Use of natural gas</a></li>
								</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=101&t=3">What is the difference between electricity generation capacity and electricity generation?</a></li>
								<li><a href="/tools/faqs/faq.php?id=427&t=3">What is U.S. electricity generation by energy source?</a></li>
								<li><a href="/tools/faqs/faq.php?id=767&t=3">Does EIA have data on each power plant in the United States?</a></li>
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

