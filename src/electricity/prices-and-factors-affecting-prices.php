<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Prices and factors affecting prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Factors that affect electricity prices; costs for electricity generation, transmission, and distribution; and electricity prices for different types of customers.'; // Page description 
    $pageKeywords = 'electricity prices'; // Define keywords for search engines 
    $pageSection =  'electricity-factors-prices'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-secondary">
                <div class="l-col">
                    <?php include('includes/prices-and-factors-affecting-prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Many factors influence electricity prices</h2>
						<p>Electricity prices generally reflect the cost to build, finance, maintain, and operate power plants and the electricity grid (the complex system of power <a href="electricity/delivery-to-consumers.php">transmission and distribution lines</a>). Some for-profit utilities also include a financial return for owners and shareholders in their electricity prices.</p>

						<p class="list-header">Several key factors influence the price of electricity:</p>
						<ul>
							<li><strong>Fuels</strong>: Fuel prices, especially for natural gas and petroleum fuels (mainly in Hawaii and villages in Alaska), may increase during periods of high electricity demand and when fuel supply constraints or disruptions occur because of extreme weather events and accidental damage to transportation and delivery infrastructure. Higher fuel prices, in turn, may result in higher costs to generate electricity.</li>
							<li><strong>Power plant costs</strong>: Each power plant has financing, construction, maintenance, and operating costs.</li>
							<li><strong>Transmission and distribution system</strong>: The electricity transmission and distribution systems that connect power plants with consumers have construction, operation, and maintenance costs, which include repairing damage to the systems from accidents or extreme weather events and improving cybersecurity.</li>
							<li><strong>Weather conditions</strong>: Extreme temperatures can increase demand for heating and cooling, and the resulting increases in electricity demand can increase fuel and electricity prices. Rain and snow provide water for low-cost hydropower generation, and wind can provide low-cost electricity generation when wind speeds are favorable. However, when droughts or competing demand for water resources occur or when wind speeds drop, the loss of electricity generation from those sources can put upward pressure on other energy or fuel sources and prices.</li>
							<li><strong>Regulations</strong>: In some states, public service (utility) commissions fully regulate prices, and other states have a combination of unregulated prices (for generators) and regulated prices (for transmission and distribution).</li>
						</ul>

						<div class="article-image">
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The cost of generating electricity is the largest component of the price of electricity.</p>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="major-components-average-price-of-electricity"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#major-components-average-price-of-electricity"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>Electricity prices are usually highest in the summer</h2>

						<p>The cost to supply electricity changes minute by minute. However, most consumers pay rates based on the seasonal cost of electricity. Changes in prices generally reflect:
						<ul>
						<li>Variations in electricity demand</li>
						<li>Availability of energy sources and fuels</li>
						<li>Fuel costs</li>
						<li>Power plant availability</li>
						</ul> 
						
						<p>Prices are usually highest in the summer when total demand is high because more expensive generation sources are added to meet the increased demand.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide long">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The cost to supply electricity varies minute by minute.</p>
									<p class="fact">The wholesale price of electricity on the electric power grid reflects the real-time cost for supplying electricity. Demand for electricity contributes to the cost of supplying electricity. Electricity demand is usually highest in the afternoon and early evening (peak hours), so costs to provide electricity are usually higher at these times.</p>
									<p class="fact">Most consumers pay prices based on the seasonal average cost of providing electricity, so they do not experience these daily price fluctuations. Some utilities offer their customers <em><a href="/tools/glossary/index.php?id=Time-of-day%20pricing">time-of-day pricing</a></em> to encourage electricity conservation and to reduce peak demand for electricity.</p>
								</div>
							</div>
						</div>
						<h2>Electricity prices vary by type of customer</h2>

						<p>Retail electricity prices are usually highest for residential and commercial  consumers because it costs more to distribute electricity to them. Industrial  consumers use more electricity and can receive it at higher voltages, so supplying electricity to these customers is more efficient and less expensive. The retail price of electricity to industrial customers is generally close to the wholesale price of electricity.</p>

						<p>In 2025, the U.S. annual average retail price of electricity was about 13.63&cent; per kilowatthour (kWh).<sup>1</sup></p>
						<ul class="info-list reverse alt-20">
							<li class="header">The annual average retail electricity prices by major types of utility customers in 2025 were:</li>
							<li>residential<span>17.30&cent;</span><span class="value-mid">per kWh</span></li>
							<li>commercial<span>13.41&cent;</span><span class="value-mid">per kWh</span></li>
							<li>industrial<span>8.62&cent;</span><span class="value-mid">per kWh</span></li>
							<li>transportation<span>13.83&cent;</span><span class="value-mid">per kWh</span></li>
							</ul>

						<h2>Electricity prices vary by locality</h2>

						<p>Electricity prices vary by locality based on the availability of power plants and fuels, local fuel costs, and pricing regulations. In 2025, the annual average retail electricity price for all types of electric utility customers ranged from 35.72&cent; per kWh in Hawaii to 8.20&cent; per kWh in North Dakota.<sup>2</sup> Prices in Hawaii are high relative to other states mainly because most of its electricity is generated with petroleum fuels that must be imported into the state.</p>

						<div class="footnotes">
						<p><sup>1</sup> U.S. Energy Information Administration, <em>Electric Power Monthly</em>, Table 5.3, February 2026, preliminary data.<br>
						<sup>2</sup> U.S. Energy Information Administration, <em>Electric Power Monthly</em>, Table 5.6.B, February 2026, preliminary data.
						</p>
						</div>
						
						

</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/electricity/monthly">Electric Power Monthly</a></li>
								<li><a href="/electricity/annual">Electric Power Annual</a></li>
								<li><a href="/electricity/data/browser/#/topic/0?agg=2,0,1&fuel=vtvv&geo=g&sec=g&linechart=ELEC.GEN.ALL-US-99.M~ELEC.GEN.COW-US-99.M~ELEC.GEN.NG-US-99.M~ELEC.GEN.NUC-US-99.M~ELEC.GEN.HYC-US-99.M~ELEC.GEN.WND-US-99.M~ELEC.GEN.TSN-US-99.M&columnchart=ELEC.GEN.ALL-US-99.M~ELEC.GEN.COW-US-99.M~ELEC.GEN.NG-US-99.M~ELEC.GEN.NUC-US-99.M~ELEC.GEN.HYC-US-99.M~ELEC.GEN.WND-US-99.M&map=ELEC.GEN.ALL-US-99.M&freq=M&start=200101&end=202404&ctype=linechart&ltype=pin&rtype=s&maptype=0&rse=0&pin=">Electricity Data Browser</a></li>
								<li><a href="/electricity/state/">State Electricity Profiles</a></li>
								<li><a href="/electricity/wholesalemarkets/">Wholesale Electricity Market Portal</a></li>
								<li><a href="/electricity/wholesale/">Wholesale Electricity Price Data</a></li>
								<li><a href="/electricity/gridmonitor/dashboard/electric_overview/US48/US48/">Hourly Electric Grid Monitor</a></li>
								<li><a href="/outlooks/steo/">Short-Term Energy Outlook</a>, <a href="/outlooks/steo/report/elec_coal_renew.php">Electricity, coal, and renewables</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=electricity">Articles on electricity</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="natural-gas/factors-affecting-natural-gas-prices.php">Factors affecting natural gas prices </a></li>
								<li><a href="diesel-fuel/factors-affecting-diesel-prices.php">Factors affecting diesel prices</a></li>
								<li><a href="coal/prices-and-outlook.php">Coal prices and outlook</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
	
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=507&t=3">Does EIA publish electricity consumption and price data by state?</a></li>
								<li><a href="/tools/faqs/faq.php?id=448&t=3">Does EIA publish energy consumption and price data for cities, counties, or by zip code?</a></li>
								<li><a href="/tools/faqs/faq.php?id=20&t=3">Does EIA publish electric utility rate, tariff, and demand charge data?</a></li>
								<li><a href="/tools/faqs/faq.php?id=100&t=3">Does EIA publish data on peak or hourly electricity generation, demand, and prices?</a></li>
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

