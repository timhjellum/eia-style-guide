<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Refining crude oil - inputs and outputs'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An overview of and data on inputs of crude oil and other liquids in oil refineries and resulting products of oil refining.'; // Page description 
    $pageKeywords = 'oil, petroleum, crude oil, oil refining, oil refineries, petroleum refineries, petroleum products, gasoline, diesel, distillate, jet fuel, heating oil, asphalt, residual fuel oil, hydrocarbon gas liquids'; // Define keywords for search engines 
    $pageSection =  'oil-refining-inputs-outputs'; // e.g. about or petroleum
	$pageSectionTab =  'inputs-outputs'; // e.g. basics or in-depth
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
						
						<p>Petroleum refineries process crude oil into many different petroleum products. The physical characteristics of crude oil determine how the refineries turn it into the highest-value products.</p>

						<h2>Not all crude oil is the same</h2>

						<p>The physical characteristics of crude oil determine how refineries process it. In simple terms, crude oils are classified by density (<a href="/dnav/pet/TblDefs/pet_pnp_crq_tbldef2.asp">API gravity</a>) and sulfur content. Less dense (lighter) crude oils (with higher API gravity) generally have more light hydrocarbons. Refineries can produce high-value products such as gasoline, diesel fuel, and jet fuel from light crude oil with simple distillation. When refineries use simple distillation on denser (heavier) crude oils (with lower API gravity), they produce low-value products. Heavy crude oils require additional, more expensive processing to produce high-value products. Some crude oils also have a high sulfur content, which is an undesirable characteristic in both processing and product quality.</p>

						<h2>Refineries use more than just crude oil</h2>
						
						<p>In addition to crude oil, refineries and <a href="/tools/glossary/index.php?id=Blending%20plant">blending facilities </a> add other oils and liquids during processing to produce the finished products that are sold to consumers. These other oils and liquids include:
						<ul>
						 <li>Liquids that condense in natural gas wells (called <a href="/tools/glossary/index.php?id=Lease%20condensate"><em>lease condensates</em></a>)</li>
						 <li>Natural gas plant liquids from natural gas processing</li>
						 <li>Liquefied gases from the refinery</li>
						 <li>Unfinished oils that are produced by partially refining crude oil, such as <a href="/tools/glossary/index.php?id=Naphtha">naphthas</a> and lighter oils, kerosene and light gas oils, heavy gas oils, and <a href="/tools/glossary/index.php?id=Residuum:">residuum</a></li>
						 </ul>

						 						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Gasoline accounts for the largest share of total petroleum products produced each year in U.S. petroleum refineries.</p>
								</div>
							</div>
						</div>

						<p>Refineries and blending facilities combine various gasoline blending components and <a href="biofuels/ethanol.php">fuel ethanol</a> to produce the finished motor gasoline sold in the United States. They may also add other <em><a href="biofuels/">biofuels</a></em> to petroleum fuels to make blends of biomass-based diesel, jet fuel, and heating oil.</p>
						
						<h2>Refining output is larger than input</h2>
						
						<p>The total volume of products that refineries produce (output) is greater than the volume of crude oil that refineries process (input) because most of the products they make have a lower density than the crude oil they process. This increase in volume is called <a href="/tools/glossary/index.php?id=Processing gain"><em>processing gain</em></a>. The average processing gain at U.S. refineries was about 6.3% in 2023. In 2023, U.S. refineries produced an average of about 45 gallons of refined products for every 42-gallon barrel of crude oil they refined.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="refiner-blender-netinput-by-type-share-total"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#refiner-blender-netinput-by-type-share-total"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="refiner-blender-net-production"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#refiner-blender-net-production"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<div class="table-wrapper">
							<table class="basic-table wide">
								<caption>Petroleum products produced from one 42-gallon barrel of oil input at U.S. refineries, 2023</caption>
								<thead>
									<tr>
										<th>Product</th>
										<th>Gallons</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Finished motor gasoline</td>
										<td>19.57</td>
									</tr>
									<tr>
										<td>Distillate fuel oil</td>
										<td>12.47</td>
									</tr>
									<tr>
										<td>Kerosene-type jet fuel</td>
										<td>4.41</td>
									</tr>
									<tr>
										<td>Petroleum coke</td>
										<td>2.06</td>
									</tr>
									<tr>
										<td>Still gas </td>
										<td>1.68</td>
									</tr>
									<tr>
										<td>Hydrocarbon gas liquids</td>
										<td>1.55</td>
									</tr>
									<tr>
										<td>Asphalt and road oil</td>
										<td>0.84</td>
									</tr>
									<tr>
										<td>Residual fuel oil</td>
										<td>0.71</td>
									</tr>
									<tr>
										<td>Lubricants</td>
										<td>0.38</td>
									</tr>
									<tr>
										<td>Naptha for feedstocks</td>
										<td>0.34</td>
									</tr>
									<tr>
										<td>Other oils for feedstocks</td>
										<td>0.21</td>
									</tr>
									<tr>
										<td>Miscellaneous products</td>
										<td>0.21</td>
									</tr>
									<tr>
										<td>Special napthas</td>
										<td>0.08</td>
									</tr>
									<tr>
										<td>Finished aviation gasoline</td>
										<td>0.04</td>
									</tr>
									<tr>
										<td>Kerosene</td>
										<td>0.04</td>
									</tr>
									<tr>
										<td>Waxes</td>
										<td>< 0.01</td>
									</tr>
									<tr>
										<td><strong>Total</strong></td>
										<td><strong>44.65</strong></td>
									</tr>
									<tr>
										<td><strong>Processing gain</strong></td>
										<td><strong>2.65</strong></td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="2">Data source: U.S. Energy Information Administration, <a href="/petroleum/supply/monthly"><em>Petroleum Supply Monthly</em></a>, March 2024; preliminary data</td>
									</tr>
								</tfoot>
							</table>
						</div>
						
						
						<p><em>Last updated: June 20, 2024, with data from the <a href="/petroleum/supply/monthly/"><em>Petroleum Supply Monthly</em></a>, March 2024; preliminary data.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in oil and petroleum products section; this is shared across oil and petroleum products pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/petroleum/data.php#refining">Oil refining and processing data</a></li>
								<li><a href="/dnav/pet/pet_pnp_inpt_dc_nus_mbbl_a.htm">Refinery and Blender Net Input</a></li>
								<li><a href="/dnav/pet/pet_pnp_crq_dcu_nus_m.htm">Crude Oil Input Qualities </a></li>
								<li><a href="/dnav/pet/pet_pnp_refp_dc_nus_mbbl_a.htm">Refinery and Blender Net Production</a></li>
								<li><a href="/dnav/pet/pet_pnp_pct_dc_nus_pct_m.htm">Refinery yield</a></li>
								<li><a href="/dnav/pet/pet_crd_api_adc_mbblpd_m.htm">Crude Oil and Lease Condensate Production by API Gravity</a></li>
								<li><a href="/todayinenergy/detail.php?id=45056">Article on crude oil quality</a></li>
								</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=547&amp;t=6">Does EIA have data on the type or quality of crude oil?</a></li>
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

