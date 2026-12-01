<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Refining crude oil - refinery rankings'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The 10 largest U.S. oil / petroleum refineries and their locations.'; // Page description 
    $pageKeywords = 'crude oil refining, oil refining, refineries, petroleum refineries, oil refineries'; // Define keywords for search engines 
    $pageSection =  'oil-refining-rankings'; // e.g. about or petroleum
	$pageSectionTab =  'rankings'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/refining-crude-oil-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Top 10 U.S. refineries operable capacity<sup>1</sup></h2>

						<p>As of January 1, 2026</p>
						<div class="table-wrapper">
							<table class="basic-table wide text-only last-col-right">
								<thead>
									<tr>
										<th>Rank</th>
										<th>Corporation</th>
										<th>Company</th>
										<th>State</th>
										<th>Site</th>
										<th>Barrels per calendar day</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>1</td>
										<td>Saudi Aramco</td>
										<td>Motiva Enterprises LLC</td>
										<td>Texas</td>
										<td>Port Arthur</td>
										<td>656,400</td>
									</tr>
									<tr>
										<td>2</td>
										<td>Marathon Petroleum Corp</td>
										<td>Marathon Petroleum Co LP</td>
										<td>Texas</td>
										<td>Galveston Bay</td>
										<td>631,000</td>
									</tr>
									<tr>
										<td>3</td>
										<td>Marathon Petroleum Corp</td>
										<td>Marathon Petroleum Co LP</td>
										<td>Louisiana</td>
										<td>Garyville</td>
										<td>617,000</td>
									</tr>
									<tr>
										<td>4</td>
										<td>ExxonMobil Corp</td>
										<td>ExxonMobil Refining and Supply Co</td>
										<td>Texas</td>
										<td>Beaumont</td>
										<td>612,000</td>
									</tr>
								
									<tr>
										<td>5</td>
										<td>ExxonMobil Corp</td>
										<td>ExxonMobil Refining and Supply Co</td>
										<td>Texas</td>
										<td>Baytown</td>
										<td>564,500</td>
									</tr>
									<tr>
										<td>6</td>
										<td>ExxonMobil Corp</td>
										<td>ExxonMobil Refining and Supply Co</td>
										<td>Louisiana</td>
										<td>Baton Rouge</td>
										<td>523,500</td>
									</tr>
									<tr>
										<td>7</td>
										<td>PDV America Inc</td>
										<td>Citgo Petroleum Corp</td>
										<td>Louisiana</td>
										<td>Lake Charles</td>
										<td>471,200</td>
										</tr>
									<tr>
										<td>8</td>
										<td>BP PLC</td>
										<td>BP Products North America Inc</td>
										<td>Indiana</td>
										<td>Whiting</td>
										<td>435,000</td>
									</tr>

									<tr>
										<td>9</td>
										<td>Valero Energy Corp</td>
										<td>Premcor Refining Group. Inc</td>
										<td>Texas</td>
										<td>Port Arthur</td>
										<td>385,000</td>
									</tr>   

									<tr>
										<td>10</td>
										<td>Marathon Petroleum Corp</td>
										<td>Tesoro Refining and Marketing Co</td>
										<td>California</td>
										<td>Carson</td>
										<td>365,000</td>
									</tr>

									
								</tbody>
								<tfoot>
									<tr>
										<td colspan="6">
											<p><sup>1</sup> Includes only refineries with atmospheric crude oil distillation capacity.<br />
												Data source: <a href="/petroleum/refinerycapacity/"><em>Refinery Capacity Report</em></a></p>
										</td>
									</tr>
								</tfoot>
							</table>
							
							
						</div>

						
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/refinerycapacity/">Refinery Capacity Report</a></li>
								<li><a href="/dnav/pet/pet_pnp_pct_dc_nus_pct_m.htm">Refinery yield</a></li>
								<li><a href="/petroleum/data.php#refining">Oil refining and processing data</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20refining">Articles on refining</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/refining-crude-oil-the-refining-process.php">The refining process</a></li>
								<li><a href="oil-and-petroleum-products/refining-crude-oil-inputs-and-outputs.php">Refining inputs and outputs</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=29&amp;t=6">When was the last refinery built in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=41&amp;t=6">What are petroleum products, and what is petroleum used for?</a></li>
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

