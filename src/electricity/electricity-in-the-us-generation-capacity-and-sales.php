<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity generation, capacity, and sales in the United States'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'U.S. annual electricity generation and generation capacity by fuel/energy sources and definitions of important electricity terms.'; // Page description 
    $pageKeywords = 'electricity, electricity generation, coal, natural gas, nuclear, wind, solar, hydropower, hydro, hydroelectric, wind power, wind energy, solar energy, photovoltaic, geothermal, biomass, waste-to-energy, electricity generation capacity, electricity sales, utilities, cooperatives, independent power producers'; // Define keywords for search engines 
    $pageSection =  'electricity-capacity'; // e.g. about or petroleum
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
                    <?php include('includes/generation-capacity-sales-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<p class="list-header">Terms that are important to understand when learning about electricity production and consumption include:</p>
						<ul>
						  <li><em>Generation</em>: a measure of electricity produced over time. Most electric power plants use some of the electricity they produce to operate the power plant. <em>Net generation</em> excludes the electricity used to operate the power plant. <a href="electricity/energy-storage-for-electricity-generation.php">Energy storage systems for electricity generation</a> have negative-net generation because they use more energy to charge the storage system than the storage system generates.</li>
						  <li><em>Capacity</em>: the maximum amount of electric power (electricity) that a power plant can supply at a specific point in time under specific conditions.</li>
						  <li><em>Sales</em>: the amount of electricity sold to consumers accounts for most U.S. electricity consumption.</li>
						</ul>
						
						<p>More electricity is generated than sold because some energy is lost (as heat) in electricity transmission and distribution. In addition, some electricity consumers generate electricity and use most or all of it; the amount they use is called <em>direct use</em>. These consumers include industrial, commercial, and institutional facilities, as well as homeowners who have their own electricity generators. The United States also <a href="/electricity/monthly/epm_table_grapher.php?t=table_7_01">exports and imports some electricity</a> to and from Canada and Mexico. Total U.S. electricity consumption by end-use consumers is equal to U.S. retail sales of electricity plus direct use of electricity.</p>

						<p class="list-header">We publish data on two general types of electricity generation and electricity generation-capacity:</p>
						<ul>
						<li><em>Utility scale</em> includes electricity generation and capacity of electric power plants with at least 1,000 kilowatts, or 1 megawatt (MW), of electricity-generation capacity.
						<li><em>Small scale</em> includes generators with less than 1 MW of generating capacity and are usually located at or near where the electricity is consumed. Solar <a href="solar/photovoltaics-and-electricity.php">photovoltaic</a> systems installed on building rooftops account for the majority of small-scale systems.</ul>
						</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<div class="fact">
										<p class="list-header">A standard unit for measuring electricity is the kilowatt (kW), which is equal to 1,000 Watts. A Watt is a measure of energy named after the Scottish engineer James Watt. One kW of electricity generated or used for one hour is a kilowatthour (kWh). Other units for measuring electricity capacity and electricity generation and consumption are:</p>
										<ul>
											<li>Megawatt (MW)=1,000 kW; megawatthour (MWh)=1,000 kWh
											<li>Gigawatt (GW)=1,000 MW; gigawatthour (GWH)=1,000 MWh</li>
										</ul>
									</div>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/outlet-graph-large.jpg" alt="A graphic of an electrical outlet showing the percentage shares of U.S. electricity generation in 2025 from renewable energy sources at 24%, petroleum at less than 1%, nuclear at 18%, coal at 17%, and natural gas at 41%. The data are preliminary."/>
								</div>
								<p class="click-to-enlarge"><a class="enlarge-image" href="electricity/images/outlet-graph-large.jpg" alt="A graphic of an electrical outlet showing the percentage shares of U.S. electricity generation in 2025 from renewable energy sources at 24%, petroleum at less than 1%, nuclear at 18%, coal at 17%, and natural gas at 41%. The data are preliminary."><span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Electricity generation</h2>

						<p>In 2025, <a href="/tools/glossary/index.php?id=Net%20generation">net generation</a> of electricity from utility-scale generators in the United States was about 4,429 billion kilowatthours (kWh) (or about 4.43 trillion kWh). EIA estimates that an additional 93.15 billion kWh (or about 0.09 trillion kWh) were generated with small-scale solar photovoltaic (PV) systems.</p>

						<p>In 2025, about 58% of U.S. utility-scale electricity generation was produced from fossil fuels (coal, natural gas, and petroleum), about 18% was from nuclear energy, about 19% was from nonhydroelectric renewables, and about 24% was from renewable energy sources. </p>
					

						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="generation-major-source"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-major-source"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="generation-renewable-sources"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-renewable-sources"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Electricity generation capacity</h2>

						<p>To ensure a steady supply of electricity to consumers, operators of the electric power system, or <a href="https://www.eia.gov/energyexplained/electricity/delivery-to-consumers.php"><em>grid</em></a>, call on electric power plants to produce and supply the right amount of electricity to the grid at every moment to instantaneously meet and balance electricity demand.</p>
						
						<p>In general, power plants do not generate electricity at their full capacities at every hour of the day and most generating units vary their output. Operating strategies for generators can be grouped into three major types:					
						<ul>
							<li><em>Base-load service</em> normally supplies all or part of the minimum, or base, demand (load) on a system. Base-load generating units tend to run nearly continuously. Nuclear power plants generally operate as base-load service because of their low fuel costs and technical restrictions on load responsive operation. Geothermal, biomass-fired units, and many large hydro generators are also often operated as base-load resources because of their low fuel costs. In industrial applications that require process heat, generators that provide <a href="/tools/glossary/index.php?id=Combined-heat">combined-heat-and-power</a> service often operate as base-load resources for facility support.</li>
							<li><em>Intermediate-load service</em> makes up the largest generating sector and provides load responsive operation. The demand profile for intermediate generators tends to vary over time and intermediate sources are, in general, technically and economically suited for following the changes in demand. Many natural gas-fired <a href="/tools/glossary/index.php?id=Combined%20cycle">combined-cycle</a> applications operate as intermediate resources because of their low operating costs and ability to ramp up and down quickly, which allows them to follow changes in demand.</li>
							<li><em>Peak-load service</em> helps to meet electricity demand when demand is at its highest, or <em>peak</em>, such as in the late afternoon when electricity use for air conditioning increases during hot weather. Peaking units can serve relatively short demand periods, often a few hours a day, to support air-conditioning loads. Daily peaking units are mostly natural gas- or petroleum-fueled internal combustion engine or combustion turbine generators. In general, these generators are relatively inefficient and are costly to operate but provide high-value service during peak demand periods. Other peaking units may operate in a seasonal capacity and operate for extended time periods, perhaps for several days or weeks, to support the grid during extreme hot or cold weather conditions. In some cases, <a href="/tools/glossary/index.php?id=Pumped-storage%20hydroelectric%20plant">pumped storage hydropower</a> and <a href="/tools/glossary/index.php?id=Conventional%20hydroelectric%20plant">conventional hydropower</a> units also support grid operations by providing power during peak demand. </li>
							</ul></p>

							<p>Additional categories of electricity generators include:
							<ul>
							<li><em>Intermittent renewable resource generators</em> include wind and solar energy power plants, which generate electricity only when wind and solar energy resources are available. When these generators are operating, they tend to reduce the amount of electricity required from other generators to supply the electric power grid.</li>
							<li><a href="electricity/energy-storage-for-electricity-generation.php"><em>Energy storage systems for electricity generation</em></a> use electricity (or some other energy source, such as solar-thermal energy) to charge an energy storage system or device that is discharged to supply (generate) electricity when needed. Energy storage provides a variety of services to support electric power grids. In some cases, energy storage may be paired or co-located with other generation resources to improve the economic efficiency of one or both systems.</li>
							<li><em>Distributed generators</em> are connected to the electricity grid, but they primarily supply some or all electricity demand of individual buildings or facilities. Sometimes, these systems may generate more electricity than the facility consumes, and the surplus electricity is sent to the grid. Most small-scale solar photovoltaic systems are distributed generators.</li>
							</ul></p>
							<p>Over the last decade, the industry generating portfolio has significantly changed as intermittent generators emerged from a relatively small share of the industry to a relatively large share. In 2010, wind and solar generators were only 4% of total utility-scale generating capacity. Now, these intermittent resources collectively represent 17% of that capacity. As a result, generator operating strategies have shifted across the industry. Units that used to operate in base load might now follow an intermediate strategy. Other units in both the base-load and intermediate categories that have operational flexibility might vary their output over a wide range to minimize the costs of startups and shutdowns.</p>
							<p>The metric commonly used to classify an operating strategy is <em>capacity factor</em>. Capacity factor is the ratio of actual output to the total potential output over time. Because so many variables and considerations affect capacity factor, no strict definitions separate base load, intermediate, and peaking operating strategies. However, for general purposes, capacity factors of 70% or higher indicate base-load operation is occurring. Units that operate in peaking service tend to run at less than 15% capacity factor. Intermediate service falls between peaking and base load.</p>
							<p>Some types of power plants may use more electricity to operate than they generate, and therefore, may have negative net generation monthly or annually. For example, peak-load generating units may be idle for relatively long time periods. However, they require electricity&mdash;either from the power plant they are part of or from the electric power grid&mdash;to be ready to operate when they are needed to supply power to the grid. Over an entire month or year, their electric generation may be less than the power they used while they were waiting to be <a href="/tools/glossary/index.php?id=Dispatching"><em>dispatched</em></a>. Power plant maintenance and repair activities may also take generators offline for extended time periods, which may result in negative net generation for the facility. Energy storage facilities generally use more electricity than they generate and have negative net generation.</p>

							<p>At the end of 2025, the United States had 1,280,799 MW&mdash;or about 1.28 billion kW&mdash;of total utility-scale electricity-generation capacity. Generating units fueled primarily with natural gas accounted for the largest share of U.S. utility-scale electricity-generation capacity in 2025.</p>
	
							<p><ul class="info-list alt-18">
							<li class="header">The percentage shares of total U.S. utility-scale electricity-generation capacity by primary energy source in 2025 were:<sup>1</sup></li>
							<li>Natural gas<span>40.0%</span></li>
							<li class="sub-list">
								<ul>
									<li>Renewables (total)<span>31.5</span></li>
								</ul>
								<ul>
									<li>Nonhydroelectric<span>25.3%</span></li>
									<li>Hydroelectric<span>6.2</span></li>
								</ul>
							</li>
							<li>Coal<span>13.3%</span></li>
							<li>Nuclear<span>7.7%</span></li>
							<li>Petroleum<span>5.8%</span></li>
							<li>Other sources<span>5.4%</span></li>
						</ul>
						</p>

						
						<div class="article-image print-page-break">
							<div class="article-image-slide">
								<div class="article-chart" id="generating-capacity-major-source"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generating-capacity-major-source"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">EIA publishes data for three categories of electricity-generation capacity: <a href="/tools/glossary/index.php?id=Generator%20nameplate%20capacity%20(installed)"><em>nameplate capacity</em></a>,<a href="/tools/glossary/index.php?id=Net%20summer%20capacity"><em> net summer capacity</em></a>, and <a href="/tools/glossary/index.php?id=Net%20winter%20capacity"><em>net winter capacity</em></a>. These values may differ because of seasonal variations in the temperature of generator cooling fluid (water or ambient air). We report electricity generation capacity as net summer capacity in most of its electricity data reports.</p>
								</div>
							</div>
						
							<div class="article-image-slide">
								<div class="article-chart" id="generation-capacity-major"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-capacity-major"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="generation-capacity-by-type"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#generation-capacity-by-type"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Changes in energy sources for U.S. electricity generation</h2>

						<p>The mix of energy sources for U.S. electricity generation in the United States has changed over time, especially in recent years. Natural gas and renewable energy sources account for an increasing share of U.S. electricity generation, and coal-fired electricity generation has declined. In 1990, coal-fired power plants accounted for about 42% of total U.S. utility-scale electricity-generation capacity and about 52% of total electricity generation. By the end of 2025, coal's share of electricity-generation capacity was 14% and coal accounted for about 17% of total utility-scale electricity generation. The share of natural gas-fired electricity-generation capacity increased from 17% in 1990 to 40% in 2025, and its share of electricity generation more than tripled from 12% in 1990 to 40% in 2025.</p>

						<p>Most U.S. nuclear and hydropower plants were built before 1990. Nuclear energy's share of total annual U.S. electricity generation has held steady at around 20% since 1990. Electricity generation from hydropower, historically the leading source of total annual utility-scale renewable electricity generation (until 2014), fluctuates from year to year because of precipitation patterns.</p>

						<h2>Electricity generation from nonhydro renewables</h2>

						<p>Renewable electricity generation from sources other than hydropower has steadily increased in recent years, mainly because of additions to wind and solar generation capacity. Since 2013, total annual electricity generation from utility-scale nonhydropower renewable sources has been greater than from total annual hydropower.</p> 

						<p>Wind energy's share of total utility-scale electricity-generation capacity in the United States grew from 0.2% in 1990 to about 12% in 2025, and its share of total annual utility-scale electricity generation grew from less than 1% in 1990 to about 11% in 2025.</p>

						<p>Although relatively small in terms of its share of total U.S. electricity-generation capacity and generation, solar electricity-generation capacity and generation have grown significantly in recent years. Utility-scale solar electricity-generation capacity rose from about 314 MW (314,000 kW) in 1990 to about 151 MW (about 151 million kW) at the end of 2025. About 99% was solar photovoltaic systems and 1% was solar thermal-electric systems. Solar energy's share of total U.S. utility-scale electricity generation in 2025 was about 6.7%. In addition, EIA estimates that at the end of 2025, the United States had 59,506
						MW of small-scale solar PV generation capacity, and that about 93 billion kWh were generated by small-scale PV systems.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The number of small-scale solar photovoltaic (PV) systems, such as those on rooftops, has grown significantly in the United States over the past several years. Estimates of small-scale solar PV capacity and generation by state and sector are included in the <em><a href="/electricity/monthly/">Electric Power Monthly</a></em>. As of the end of 2025, California had about 34% of total U.S. small-scale solar PV electricity-generation capacity.</p>
								</div>
							</div>
						</div>

						<h2>Factors that affect the mix of energy sources for electricity generation</h2>

						<p class="list-header">The major factors that have contributed to changes in the U.S. electricity generation mix in recent years include:</p>
						<ul>
							<li>The combined effect of several years of low natural gas prices and the performance advantages of new natural gas technologies, particularly highly efficient combined cycle generators</li>
							<li>Generally decreasing costs for deploying wind and solar generators</li>
							<li>State requirements to use more renewable energy sources</li>
							<li>Availability of government and other financial incentives for building new renewable capacity</li>
							<li>Federal air pollution emission regulations for power plants</li>
							<li>Changes in electricity demand</li>
						</ul>

						<p>A general decline in the <a href="/dnav/ng/hist/n3045us3m.htm">price of natural gas for electric power producers</a> has been a major factor in increased natural gas-fired electricity generation and the decrease of coal-fired electricity generation since 2008. When natural gas prices are relatively low, high-efficiency, natural gas-fired combined-cycle generators can supply electricity at a lower cost than coal-fired generators. Coal-fired power plants then operate less often and earn less revenue, which decreases their profitability and reduces the incentive to invest in new coal-fired generation capacity. Sustained low natural gas prices encourage development of new natural-gas fired generation capacity. Unlike coal-fired generators, natural gas-fired-generators:</p>
						<ul>
							<li>Can be added in smaller increments to meet grid generating capacity requirements</li>
							<li>Can respond more quickly to changes in hourly electricity demand</li>
							<li>Can have lower compliance costs for environmental regulations</li>
						</ul></p>

						<h2>Retail electricity sales</h2>

						<p>U.S. retail electricity sales to end-use customers was about 4,058 billion kWh (about 4.1 trillion kWh) in 2025, about a 83 billion increase from 2024. Retail sales include net imports (imports minus exports) of electricity from Canada and Mexico.</p>
						
						<ul class="info-list alt-20">
						<li class="header">Electricity sales to U.S. retail-electricity customers and percentage shares of total sales in 2025 were:<sup>2</sup></li>
							<li>Residential<span class="value-normal">1,515 billion kWh</span><span>37%</span></li>
							<li>Commercial<span class="value-normal">1,493 billion kWh</span><span>37%</span></li>
							<li>Industrial<span class="value-normal">1,042 billion kWh</span><span>26%</span></li>
							<li>Transportation<span class="value-normal">7 billion kWh</span><span><1%</span></li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="retail-sales-major"> </div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#retail-sales-major"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h3>Electricity providers</h3>

						<p>Electricity providers can be grouped into <em>full-service providers</em>, which sell bundled electricity services&mdash;energy (electricity) and delivery&mdash;to end users and <em>other providers</em>.</p>
					<p>Full-service providers generate electricity from power plants that they own and sell the electricity to their customers or other types of providers. They may also, in turn, purchase electricity from other full-service providers or from <a href="/tools/glossary/index.php?id=Independent%20power%20producer">independent power producers</a>. Full-service providers include:
						<ul><li><em>Investor-owned utilities</em>: electric utilities whose stock is publicly traded</li>
						<li><em>Public entities</em>: municipalities, state power agencies, and municipal marketing authorities</li>
						<li><em>Federal entities</em>: power producers and marketers either owned or financed by the federal government</li>
						<li><em>Cooperatives</em>: electric utilities owned by and operated for the benefit of the members of the cooperative</li>
						</ul></p>
					
					<p><em>Other providers</em> market and sell electricity to the customers of full-service providers or provide only electricity delivery services to consumers. Other providers mostly include electricity marketers that operate in states that have <a href="/tools/faqs/faq.php?id=627&t=3">customer choice</a> for selecting electricity providers. Full-service providers deliver the electricity for the electricity marketers to consumers. Direct electricity transactions also happen between independent power producers and (usually large) electricity consumers.</p>
						
						<p><ul class="info-list alt-20">
							<li class="header">The percentage shares of electricity sales by type of provider in 2024 were:<sup>3</sup></li>
							<li>Investor-owned utilities<span>56%</span></li>
							<li>Public and federal entities<span>15%</span></li>
							<li>Cooperatives<span>13%</span>
							<li>Other providers<span>16%</span></li>
							</ul>
						</p>
						
						<p>In addition to sales to end-use customers, electricity is also often traded on wholesale markets or through bilateral contracts.</p>

						<div class="footnotes">
						<p><sup>1</sup> Source: U.S. Energy Information Administration, <a href="/electricity/monthly"><em>Electric Power Monthly</em></a>, February 2026, preliminary data<br>
						Note: <em>Petroleum and other</em> includes petroleum liquids, petroleum coke, other gases (blast furnace gas and other manufactured and waste gases derived from fossil fuels), hydroelectric pumped storage, and other sources (non-biogenic municipal solid waste, batteries, hydrogen, purchased steam, sulfur, tire-derived fuel, and other miscellaneous energy sources). Sum of percentages may not equal 100% because of independent rounding.
						<br><sup>2</sup> Source: U.S. Energy Information Administration, <a href="/electricity/monthly"><em>Electric Power Monthly</em></a>, February 2026, preliminary data.
						<br><sup>3</sup> Source: U.S. Energy Information Administration, <a href="/electricity/state/unitedstates/state_tables.php"><em>United States Electricity Profile</em></a>, Table 9, December 2025
					</p></div>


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
								<li><a href="/electricity/data/browser/">Electricity Data Browser</a></li>
								<li><a href="/electricity/gridmonitor/dashboard/electric_overview/US48/US48">Hourly Electric Grid Monitor</a></li>
								<li><a href="/electricity/wholesalemarkets/">Wholesale Electricity Market Portal</a></li>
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
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/types-and-usage.php">Renewable energy types and usages</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=101&t=3">What is the difference between electricity generation capacity and electricity generation?</a></li>
								<li><a href="/tools/faqs/faq.php?id=767&t=3">Does EIA have data on each power plant in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=567&t=3">Does EIA publish the location of electric power plants and transmission lines?</a></li>
								<li><a href="/tools/faqs/faq.php?id=105&t=3">How much electricity is lost in electricity transmission and distribution in the United States?</a></li>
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

