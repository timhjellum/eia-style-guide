<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'State and U.S. territory data'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = "EIA's state-level data on energy consumption and expenditures."; // Page description 
    $pageKeywords = 'energy data, state energy data'; // Define keywords for search engines 
    $pageSection =  'state-territory'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/state-and-us-territory-data-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>State- and national-level data at EIA</h2>
						
						<p class="list-header">We collect and publish data at different geographic levels (depending on the data series):</p>
						<ul>
							<li>National</li>
							<li>Census region or division</li>
							<li>State or U.S. territory</li>
						</ul>

						<p>Most of our state and U.S. territory data are available on the <a href="/state/">State Energy Portal</a>. The State Energy Portal is home to our State Energy Profiles and State Energy Data System. The portal also:
						
						<ul>
							<li>Features <a href="/states/rankings">state rankings</a> for 10 key energy statistics</li>
							<li>Has a <a href="/state/search/?sid=US">search function</a> to help users find our state data easily</li>
							<li>Allows users to <a href="/state/compare/?sid=AL#?selected=AL-AK-AR">compare</a> state energy data along a variety of data points and energy indicators</li>
</ul>

						<p>One of the most popular features on our website is the State Energy Portal's multilayer mapping tool, which provides user-selected views of:</p>
						<ul>
						<li>Fossil fuel and renewable energy resources</li>
						<li>Oil refineries</li>
						<li>Pipelines</li>
						<li>Power plants</li>
						<li>Transmission lines</li>
						<li>Other energy infrastructure in the United States</li>
						</ul>
						<p>Each state page also contains a map.</p>
		

						<h2>State Energy Profiles</h2>
						
						<p class="list-header"><a href="/beta/states/">State Energy Profiles</a> summarize all of our state-level and fuel-specific energy data by state. Each profile, which can be printed as an integrated report, is updated monthly and includes several features: 
						</p>
						<ul> 
						  <li>Data tables with about 90 key state-level data items</li>
						  <li>Quick facts that highlight noteworthy state energy facts</li>
						  <li>Narratives that explain how fossil fuels, nuclear energy, renewable energy, energy infrastructure, and  energy-related activities interact in each state's energy markets</li>
						  <li>Downloadable charts that provide an overview of state energy production, consumption, as well as context to state energy prices </li>
						  <li>Related links that give users quick access to additional state energy resources </li>
						  <li>Notes and sources that offer reference material on state energy data and facts</li>
						</ul>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide wide">
								<div class="article-chart" id="state-energy-profile-map"></div>
							</div>
						</div>

						<p class="list-header">State Energy Profiles also include data and information for five U.S. territories:</p>
						<ul>
							<li> <a href="/states/AQ/overview">American Samoa</a> </li>
							<li><a href="/states/GQ/overview">Guam</a> </li>
							<li><a href="/states/CQ/overview">Northern Mariana Islands</a></li>
							<li><a href="/states/RQ/overview">Puerto Rico</a></li>
							<li><a href="/states/VQ/overview">U.S. Virgin Islands</a></li> 
						</ul>

						<h2>State Energy Data System</h2>
						
						<p>The <a href="/state/seds/">State Energy Data System</a> provides annual time-series estimates of state-level energy consumption, prices, expenditures, production, and indicators. The full set of tables and data files are updated annually.</p>

						<p class="list-header">The estimates provide multi-dimensional information:</p>
					
							<li><strong>Concepts</strong></li>
							<ul>
							<div class="indent1"><li>Consumption in physical units and British  thermal units (Btu)</li></div>
							<div class="indent2"><li>Prices in dollars per million Btu</li></div>
							<div class="indent3"><li>Expenditures in million current dollars</li></div>
							<div class="indent4"><li>Production in physical units and Btu</li></div>
						</ul>
						

							<li><strong>Energy sources</strong></li>
							<ul>
						<div class="indent1"><li>Coal</li></div>
						<div class="indent2"><li>Natural gas</li></div>
						<div class="indent3"><li>Petroleum products</li></div>
						<div class="indent4"><li>Nuclear fuel</li></div>
						<div class="indent5"><li>Renewable energy including biofuels, hydroelectric power, geothermal energy, solar energy, wind energy, and wood and waste</li></div>
						<div class="indent6"><li>Total energy</li></div>
						</ul>
						
							<li><strong>Energy indicators</strong></li> 
						<ul>
						<div class="indent1"><li>Population</li></div>
						<div class="indent2"><li>GDP (gross domestic product)</li></div>
						<div class="indent3"><li>Degree days</li></div>
						<div class="indent4"><li>Electricity net summer capacity</li></div>
						<div class="indent5"><li>Capacity factors</li></div>
						<div class="indent6"><li>Usage factors</li></div>
						<div class="indent7"><li>EV data on stocks, charging infrastructure, and electricity consumption</li></div>
						</ul>
			
							<li><strong>Consumption sectors</strong></li>
						<ul>
						<div class="indent1"><li>Residential</li></div>
						<div class="indent2"><li>Commercial</li></div>
						<div class="indent3"><li>Industrial</li></div> 
						<div class="indent4"><li>Transportation</li></div>
						<div class="indent5"><li>Electric power</li></div>
						<div class="indent6"><li>Total consumption across sectors</li></div>
						</ul>

							<li><strong>Geography </strong></li>
						<ul>
						<div class="indent1"><li>50 individual states</li></div>
						<div class="indent2"><li>District of  Columbia</li></div>
						<div class="indent3"><li>Entire United States</li></div>
						</ul>
					
							<li><strong>Time periods</strong></li>
						<ul>
						<div class="indent1"><li>Consumption (beginning in 1960)</li></div>
						<div class="indent2"><li>Prices (beginning in 1970)</li></div>
						<div class="indent3"><li>Expenditures (beginning in 1970)</li></div>
						<div class="indent4"><li>Production (beginning in 1960)</li></div>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="state-energy-data-system-map"></div>
							</div>
						</div>
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in U.S. energy facts section; this is shared across U.S. energy facts pages -->
                        <?php include('includes/sidenav.inc');?>
						
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="coal/where-our-coal-comes-from.php">Where our coal comes from</a></li>
								<li><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Where our oil comes from</a></li>
								<li><a href="hydropower/where-hydropower-is-generated.php">Where hydropower is generated</a></li>
								<li><a href="wind/where-wind-power-is-harnessed.php">Where wind power is harnessed</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/state/">State Energy Profiles</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

