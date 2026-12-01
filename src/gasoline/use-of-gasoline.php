<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Use of gasoline'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How much gasoline is consumed in the United State and what gasoline is used for. '; // Page description 
    $pageKeywords = 'gasoline, gasoline consumption, gasoline use'; // Define keywords for search engines 
    $pageSection =  'gasoline-use'; // e.g. about or petroleum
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
                    <?php include('includes/use-of-gasoline-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Gasoline is the primary U.S. transportation fuel</h2>

						<p>In 2025, Americans used about 136.72 billion gallons of gasoline, including 136.53 billion gallons of <a href="/tools/glossary/index.php?id=Motor gasoline (finished)">finished motor gasoline</a> (about 374.05 million gallons per day) and about 0.19 billion gallons of <a href="/tools/glossary/index.php?id=Aviation gasoline (finished)">finished aviation gasoline</a>. Motor gasoline is one of the most consumed fuels in the United States and the main product that U.S. oil refineries produce. Most of the finished motor gasoline sold for vehicles in the United States is about 10% <a href="/tools/glossary/index.php?id=Fuel%20ethanol">fuel ethanol</a> by volume.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="gasoline/images/traffic.jpg" alt="altDescription"/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>Most gasoline is used in cars and light trucks</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						<p class="list-header">U.S. consumers use gasoline in:</p>
						<ul>
							<li>Cars, sport utility vehicles, light trucks, and motorcycles</li>
							<li>Recreational vehicles and boats</li>
							<li>Small aircraft</li>
							<li>Equipment and tools used in construction, farming, forestry, and landscaping</li>
							<li>Electricity generators for portable and emergency power supply</li>
						</ul>

						<p>In 2025, total gasoline consumption, based on energy content, accounted for about 56% of total energy consumption in the transportation sector and 16% of U.S. total energy consumption, and based on volume, 46% of total petroleum consumption.<sup>1</sup></p>

						<p>Light-duty vehicles (cars, sport utility vehicles, and small trucks) account for about 91% of all gasoline consumption in the United States.<sup>2</sup></p>
					

						<h2>Texas and California consume the most gasoline</h2>

                        <p>Gasoline use various among the states, but Texas and California have historically accounted for the largest shares of total U.S. <a href="/dnav/pet/pet_cons_prim_a_EPM0_P00_Mgalpd_a.htm">motor gasoline consumption</a>.</p>

                        <div class="table-wrapper">
                            <table class="basic-table wide">
                                <caption>Top five total gasoline-consuming states, 2021</caption>
                                <thead>
                                    <tr>
                                        <th>State</th>
                                        <th>Million barrels/day</th>
                                        <th>Million gallons/day</th>
                                        <th>Percentage share of total U.S. gasoline consumption</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Texas</td>
                                        <td>0.92</td>
                                        <td>38.55</td>
                                        <td>11%</td>
                                    </tr>
                                    <tr>
                                        <td>California</td>
                                        <td>0.79</td>
                                        <td>33.31</td>
                                        <td>9%</td>
                                    </tr>
                                    <tr>
                                        <td>Florida</td>
                                        <td>0.49</td>
                                        <td>20.62</td>
                                        <td>6%</td>
                                    </tr>
                                    <tr>
                                        <td>New York</td>
                                        <td>0.33</td>
                                        <td>14.01</td>
                                        <td>4%</td>
                                    </tr>
                                    <tr>
                                        <td>Georgia</td>
                                        <td>0.32</td>
                                        <td>13.65</td>
                                        <td>4%</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"><p>Data source: U.S. Energy Information Administration, <a href="/dnav/pet/pet_cons_prim_a_EPM0_P00_Mgalpd_a.htm">Petroleum and Other Liquids&mdash;Prime Supplier Sales Volumes</a>, as of June 8, 2022. Note: The <a href="/petroleum/marketing/prime/"><em>Prime Supplier Report</em> has been suspended</a>.</p></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

							<div class="footnotes">
							<p><sup>1</sup> Total gasoline includes finished aviation gasoline and finished motor gasoline including fuel ethanol. Data source: <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, March 2026.</p>
							<p><sup>2</sup> Estimates are from the <a href="/outlooks/aeo/"><em>Annual Energy Outlook 2026</em></a>, <a href="/outlooks/aeo/tables_ref.php">Counterfactual Baseline case, Table 36</a>, April 2026.</p>
						</div>
						
						

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/petroleum_2022.pdf">U.S. petroleum products consumption by source and sector</a></li>
								<li><a href="/totalenergy/data/flow-graphs/petroleum.php">U.S. petroleum flow</a></li>
                                <li><a href="/totalenergy/data/monthly/index.php#petroleum">Historical monthly and annual U.S. petroleum consumption (product supplied) data</a></li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>	
								<li><a href="oil-and-petroleum-products/use-of-oil.php">Use of oil</a></li>
								<li><a href="biofuels/ethanol-use.php">Use and supply of ethanol</a></li>
								<li><a href="gasoline/prices-and-outlook.php">Gasoline prices and outlook</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=23&amp;t=10">How much gasoline does the United States consume?</a></li>
								<li><a href="/tools/faqs/faq.php?id=32&amp;t=6">How much oil consumed in the United States comes from foreign countries?</a></li>
								<li><a href="/tools/faqs/index.php#gasoline">More gasoline FAQs</a></li>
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





