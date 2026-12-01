<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy storage for electricity generation'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Energy storage technologies for electricity generation: types, applications, and data.'; // Page description 
    $pageKeywords = 'electricity, electricity generation, energy storage, batteries, pumped-storage hydro, hydroelectric pumped storage, flywheels, capacitors, electricity storage'; // Define keywords for search engines 
    $pageSection =  'electricity-energy-storage'; // e.g. about or petroleum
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
                    <?php include('includes/energy-storage-for-electricity-generation.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Energy storage for electricity generation</h2>

						<p>An energy storage system (ESS) for electricity generation uses electricity (or some other energy source, such as solar-thermal energy) to charge an energy storage system or device, which is discharged to supply (generate) electricity when needed at desired levels and quality. ESSs provide a variety of services to support <a href=" /tools/glossary/index.php?id=Electric%20power%20grid"> electric power grids</a>. In some cases, ESSs may be paired or co-located with other generation resources to improve the economic efficiency of one or both systems.</p>
						
						<h3>Types of energy storage systems for electricity generation</h3>
						
						<p>The five types of ESSs in commercial use in the United States, in order of total power generation capacity as of the end of 2022 are:
						<ul>
							<li>Pumped-storage hydroelectric</li>
							<li>Batteries (electro-chemical)</li>
							<li>Solar electric with thermal energy storage</li>
							<li>Compressed-air storage</li>
							<li>Flywheels</li>
						</ul>
						</p>
						
						<p>Other types of ESSs that are in various stages of research, development, and commercialization include <a href="https://www.energy.gov/science/bes/articles/future-batteries-hybrid-supercapacitors-are-super-charged">capacitors</a> and <a href="https://arpa-e.energy.gov/technologies/projects/magnetic-energy-storage-system">super-conducting magnetic storage</a>. </p>
						<p><a href="hydrogen/">Hydrogen</a>, when produced by electrolysis and used to generate electricity, could be considered a form of energy storage for electricity generation.  <a href="https://www.nrel.gov/docs/legosti/old/20176.pdf">Thermal ice-storage systems</a> use electricity during the night to make ice in a large vessel, which is used for cooling buildings during the day to avoid or reduce purchasing electricity when electricity is usually more expensive.</p>

										
						<h3>Electricity generation capacity of energy storage systems</h3>

						<p>Two basic ratings for ESS electricity generation capacity<sup>1</sup> are:
						<ul>
							<li><em>Power capacity</em>&mdash;the maximum instantaneous amount of electric power that can be generated on a continuous basis and is measured in units of watts (kilowatts [kW], megawatts [MW], or gigawatts [GW])</li>
							<li><em>Energy capacity</em>&mdash;the total amount of energy that can be stored in or discharged from the storage system and is measured in units of watthours (kilowatthours [kWh], megawatthours [MWh], or gigawatthours [GWh])</li>
						</ul>
						</p>

						<p>The U.S. Energy Information Administration (EIA) collects and publishes data on two general categories of ESSs based on the size of power generation capacity: 
						<ul>
							<li><em>Utility scale or large scale</em> have at least 1 MW of net generation capacity and are mostly owned by electric utilities or independent power producers to provide grid support services. </li>
							<li><em>Small scale</em> have less than 1 MW of net generation capacity, and many are owned by electricity end users that use <a href="solar/photovoltaics-and-electricity.php">solar photovoltaic</a> systems to charge a battery. EIA publishes data only for small-scale battery ESS.</li>
						</ul>
						</p>

						<p>ESSs are not <a href="/tools/glossary/index.php?id=Primary%20energy"><em>primary</em></a> electricity generation sources. They must use electricity supplied by separate electricity generators or from an electric power grid to charge the storage system, which makes ESSs <em>secondary</em> generation sources. ESSs use more electricity for charging than they can provide when <a href="/todayinenergy/detail.php?id=46756">discharging and supplying electricity</a>. Because of this difference, EIA publishes data on both <a href="/electricity/annual/html/epa_03_27.html"><em>gross generation</em> and <em>net generation</em></a> by ESSs. Gross generation reflects the actual amount of electricity supplied by the storage system. Net generation is gross generation minus electricity used to recharge the storage system and the electricity consumed to operate the energy storage system itself. Net generation from ESSs is reported as negative in EIA data reports to avoid double counting the generation from charging sources for ESSs and the generation from ESSs. The difference between gross and net generation varies widely by type of ESS.</p>

						<div class="table-wrapper">
							<table class="basic-table">
								<caption>U.S. utility-scale energy storage systems for electricity generation, 2022</caption>
								<thead>
									<tr>
										<th>Storage system</th>
										<th>Number of plants<br>and of generators</th>
										<th>Power capacity<br>MW</th>
										<th>Energy capacity<br>MWh</th>
										<th>Gross generation<br>MWh</th>
										<th>Net generation<br>MWh</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>pumped-storage hydro</td>
										<td>40&ndash;152</td>
										<td>22,008</td>
										<td>NA</td>
										<td>22,459,700</td>
										<td>-6,033,905</td>
									</tr>
									<tr>
										<td>batteries</td>
										<td>403&ndash;429</td>
										<td>8,842</td>
										<td>11,105</td>
										<td>2,913,805</td>
										<td>-539,294</td>
									</tr>
									<tr>
										<td>solar-thermal</td>
										<td>2&ndash;3</td>
										<td>405</td>
										<td>NA</td>
										<td>NA</td>
										<td>NA</td>
									</tr>
									<tr>
										<td>compressed-air</td>
										<td>1&ndash;2</td>
										<td>110</td>
										<td>110h</td>
										<td>NA</td>
										<td>57</td>
									</tr>
									<tr>
										<td>flywheels</td>
										<td>4&ndash;5</td>
										<td>47</td>
										<td>17</td>
										<td>NA</td>
										<td>0</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="6">Data source: U.S. Energy Information Administration, <a href="/electricity/data/eia860m/"><em>Preliminary Monthly Electric Generator Inventory</em> (Form EIA-860m)</a> and <a href="/electricity/data/eia923/"><em>Power Plant Operations Report</em> (Form EIA-923)</a>, February 2023<br>Note: Includes facilities with at least 1 megawatt (MW) of total <a href="/tools/glossary/index.php?id=Generator%20nameplate%20capacity%20(installed)">nameplate capacity</a> operational at end of 2022; MWh is megawatthours; NA is not available.</td>
									</tr>
								</tfoot>
							</table>
						</div>
						
						<p>Most of the largest ESSs in the United States use the electric power grid as their charging source. An increasing number of battery ESSs are paired or co-located with a renewable energy facility, which in some cases may be used directly as a charging source. As of December 2022, about 3,612 MW of battery power capacity were located next to or close to solar photovoltaic and wind energy projects.</p>

							
							<div class="article-image">
								<div class="article-image-slide">
									<div class="image-img">
										<a class="enlarge-image" href="electricity/images/energystoragetechnologies.jpg" title="Diagram showing the general locations of energy storage technologies for electricity generation on an electric power grid."><img src="electricity/images/energystoragetechnologies.jpg" alt="A diagram showing the general locations of energy storage technologies for electricity generation on an electric power grid."></a>
									</div>
									<p class="click-to-enlarge"><a class="enlarge-image" href="electricity/images/energystoragetechnologies.jpg" title="Diagram showing the general locations of energy storage technologies for electricity generation on an electric power grid."> <span class="ico magnify"></span>Click to enlarge</a></p>
								</div>
							</div>


						<h3>Uses and benefits of energy storage systems for electricity generation</h3>
						
						<p>ESSs are used for many purposes and provide a number of benefits to the electric power industry and electricity consumers. The major uses and benefits of ESSs are:
							<ul>
								<li><em>Balancing grid supply and demand and improving quality and reliability</em>&mdash;Energy storage can help <a href="/todayinenergy/detail.php?id=6370">balance</a> electricity supply and demand on <a href="/todayinenergy/detail.php?id=4310">many time scales</a> (by the second, minute, or hour). Fast response (ramping) ESSs are well suited to provide <a href="/tools/glossary/index.php?id=Ancillary%20services">ancillary services</a> for electric power grids to help maintain electric grid frequency on a second-to-second basis. Power quality is an important attribute of grid electricity because momentary spikes, surges, sags, or outages can harm electric equipment, appliances, and other devices powered by electricity.</li>

								<li><em>Peak electricity demand shaving and <a href="tools/glossary/index.php?id=Arbitrage">price arbitrage</a> opportunities</em>&mdash;Charging an ESS during periods of lower electricity demand and discharging an ESS and using or selling the electricity during higher demand periods can help to flatten daily <a href="/todayinenergy/detail.php?id=46756">load</a> or <a href="/todayinenergy/detail.php?id=19111">net load</a> shapes. Shifting some or all of electricity use from peak demand periods to other times of a day can reduce the amount of higher-cost or seldom-used reserve generation capacity, which can result in overall lower wholesale electricity prices. The stored and discharged electricity may be sold at a premium (arbitrage) above the price or cost of the charging electricity or it can be used to avoid using or purchasing higher-cost electricity.</li>
								
								<li><em>Storing and smoothing renewable electricity generation</em>&mdash;Energy storage can provide greater and more effective use of intermittent solar and wind energy resources. Pairing or co-locating an on-grid ESS with wind and solar energy power plants can allow those power plants to respond to supply requests (dispatch calls) from electric grid operators when direct generation from solar and wind resources is not available or limited. Alternatively, an ESS can help solar and wind power plants avoid reducing or curtailing generation when the availability of those resources exceeds electricity demand or power transmission line capacity or as required by grid operators. ESSs also allow for storing and using renewable energy where there is no access to an electric grid (an <em>off-grid</em> system).</li>
								
								<li><em>Deferring electricity infrastructure investments</em>&mdash;Localized pockets of increasing electricity demand sometimes require electric utilities to upgrade existing or build new, expensive substations, and power transmission and distribution lines. ESSs at strategic locations on the grid can help utilities to manage growing electricity demand at lower cost than upgrading or expanding electric grid infrastructure. </li>
								
								<li><em>Back-up power</em>&mdash;An ESS owned by on-grid electricity consumers can provide emergency back-up electricity during grid outages.</li>
								
								<li><em>Reducing end-user <a href="/tools/glossary/index.php?id=Demand%20charge"> demand and demand charges</a></em>&mdash;Commercial and industrial electricity consumers can deploy on-site energy storage to reduce their electricity demand and associated demand charges, which are generally based on their highest observed levels of electricity consumption during peak demand periods. An ESS can also be used by participants in utility <a href="use-of-energy/efficiency-and-conservation-in-depth.php"><em>demand-side management (DSM) programs</em></a>.</li>
								<li><em>Integration with microgrids</em>&mdash;ESSs are being integrated into <a href="https://www.nrel.gov/grid/microgrids.html">microgrids</em></a> that supply a relatively small geographic area or customer base to provide some or all of the uses and benefits of electricity storage listed above. A microgrid ESS may be isolated from a larger grid, or it may be connected to a larger grid with automatic isolation (disconnect) from the larger grid during grid supply interruptions.</li>
							</ul>
						</p>
						
						<p>ESSs are designed to supply electricity on varying timescales, which is reflected in the duration of their discharge-generation cycle length, and they can be grouped into two general categories according to their usual duration and main use:
							<ul>
							<li><em>Short duration</em>&mdash;on the scale of minutes and power oriented</li>
							<li><em> Diurnal or daily duration</em>&mdash;on the scale of hours and energy oriented</li>
							</ul>
						</p>

						<p>Simple examples of duration cycles are two systems each with 2 MWh energy capacity, where one (usually) produces 2 MW for short periods of time (seconds to minutes, a short duration system) and the other (usually) produces less than 1 MW consistently for 4 hours (a <em>diurnal</em> duration system). In general, pumped-hydro, compressed-air, and large energy-capacity battery ESSs can supply a consistent level of electricity over extended periods of time (several hours or more) and are used primarily for moderating the extremes of <a href="todayinenergy/detail.cfm?id=830">daily</a> and <a href="https://www.eia.gov/electricity/data/browser/#/topic/5?agg=0,1&geo=g&endsec=vg&linechart=ELEC.SALES.US-ALL.M~ELEC.SALES.US-RES.M~ELEC.SALES.US-COM.M~ELEC.SALES.US-IND.M~ELEC.SALES.US-TRA.M~ELEC.SALES.US-OTH.M&columnchart=ELEC.SALES.US-ALL.M~ELEC.SALES.US-RES.M~ELEC.SALES.US-COM.M~ELEC.SALES.US-IND.M&map=ELEC.SALES.US-ALL.M&freq=M&start=200101&end=202212&ctype=linechart&ltype=pin&rtype=s&pin=&rse=0&maptype=0">seasonal</a> variations in electricity demand. Many battery storage systems, and flywheels and super capacitors, provide rapid response to electricity demand fluctuations on sub-hourly timescales—from a few minutes down to fractions of a second—to keep grid voltage and frequency characteristics within a narrow range and provide an expected level of power quality.</p>

							<div class="article-image">
								<div class="article-image-slide">
									<div class="image-img">
										<a class="enlarge-image" href="electricity/images/energystoragetech-range.jpg" title="Diagram showing the general range of electric power generation capacity in megawatts and of energy generation in megawatthours of energy storage technologies for electricity generation."><img src="electricity/images/energystoragetech-range.jpg" alt="A diagram showing the general range of electric power generation capacity in megawatts and of energy generation in megawatthours of energy storage technologies for electricity generation."></a>
									</div>
									<p class="click-to-enlarge"><a class="enlarge-image" href="electricity/images/energystoragetech-range.jpg" title="A diagram showing the general range of electric power generation capacity in megawatts and of energy generation in megawatthours of energy storage technologies for electricity generation."> <span class="ico magnify"></span>Click to enlarge</a></p>
								</div>
							</div>

						<h2>Energy storage systems for electricity generation operating in the United States</h2>
						
						<h3>Pumped-storage hydroelectric systems</h3>
						
						<p>Pumped-storage hydroelectric (PSH) systems are the oldest and some of the largest (in power and energy capacity) utility-scale ESSs in the United States and most were <a href="/todayinenergy/detail.php?id=41833"> built in the 1970’s</a>. PSH systems in the United States use electricity from electric power grids to operate hydroelectric turbines that run in reverse to pump water to a storage reservoir. When needed, the water is sent back down through the turbines to generate electricity. PSH systems are generally operated most often during summer months to help meet daily peaks in electricity demand that are often the result of increases in cooling demand by utility customers.</p>

						<p>In 2022, the United States had 40 PSH systems operating in 18 states with a combined total nameplate power capacity of about 22,008 MW. (Energy capacity data are not available for these facilities.) The largest PSH is the Bath County facility in Virginia, which has six separate generators, each with 477 MW nameplate power capacity for a combined total of about 2,860 MW of nameplate power capacity that can discharge at full capacity for up to six hours or longer. The smallest and oldest PSH facility is the Rocky River plant in Connecticut, which began operation in 1928 and has two generators each with 3.5 MW of nameplate power capacity and one generator with 24 MW nameplate power capacity. The newest PSH system is the Lake Hodges Hydroelectric Facility in California, which became operational in 2012 and has 42 MW of nameplate power capacity. </p>
						
						<p>Five states&mdash;California, Georgia, Michigan, South Carolina, and Virginia&mdash;combined, had 61% of the total U.S. PSH nameplate power generation capacity in 2022, and they accounted for about 67% of total gross electricity generation from PSH facilities in 2022. </p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="electric-storage-psh-gen"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#electric-storage-psh-gen"> 
								<span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h3>Battery energy storage systems</h3>

						<p>As of the end of 2022, the total nameplate power capacity of operational utility-scale battery energy storage systems (BESSs) in the United States was 8,842 MW and the total energy capacity was 11,105 MWh. Most of the BESS power capacity that was operational in 2022 was installed after 2014, and about 4,807 MW was  installed in 2022 alone. Power capacity ratings for individual batteries of operating BESSs range from less than 1 MW to the 409 MW Manatee Solar Energy Center in Florida, which began operating in November 2021.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="electric-storage-bess-capacity"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#electric-storage-bess-capacity"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<p>Of the 39 states with utility-scale BESSs in 2022, California, Texas, and Florida had the most installed BESS power and energy capacity. Their combined percentage shares were 83% of total BESS power capacity and 80% of total BESS energy capacity.</p>

						<div class="table-wrapper">
							<table class="basic-table">
								<caption>Power and energy capacity and gross electricity generation of U.S. battery energy storage systems in selected states, 2022</caption>
								<thead>
									<tr>
										<th>State</th>
										<th>Power capacity (MW) <br>Percent of total</th>
										<th>Energy capacity (MWh)<br>Percent of total</th>
										<th>Gross generation (MWh)<br>Percent of total</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>California</td>
										<td>4,738&ndash;54%</td>
										<td>4,726&ndash;24%</td>
										<td>2,086,196&ndash;72%</td>
									</tr>
									<tr>
										<td>Texas</td>
										<td>2,087&ndash;24%</td>
										<td>2,078&ndash;19%</td>
										<td>268,209&ndash;9%</td>
									</tr>
									<tr>
										<td>Florida</td>
										<td>538&ndash;6%</td>
										<td>528&ndash;5%</td>
										<td>203,606&ndash;7%</td>
									</tr>
									<tr>
										<td>all other states</td>
										<td>1,488&ndash;17%</td>
										<td>3,773&ndash;34%</td>
										<td>355,794&ndash;12%</td>
									</tr>
									<tr>
										<td>U.S total</td>
										<td>8,842</td>
										<td>11,105</td>
										<td>2,913,805</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="4">Data source: U.S. Energy Information Administration, <a href="/electricity/data/eia860m/"><em>Preliminary Monthly Electric Generator Inventory</em> (Form EIA-860m)</a> and <a href="/electricity/data/eia923/"><em>Power Plant Operations Report</em> (Form EIA-923)</a>, February 2023.<br>Note: Capacities are <a href="/tools/glossary/index.php?id=Generator%20nameplate%20capacity%20(installed)">nameplate</a>. Includes facilities with at least 1 megawatt (MW) of total operational nameplate capacity at the end of 2022; MWh is megawatthours.</td>
									</tr>
								</tfoot>
							</table>
						</div>

						<p>Most utility-scale BESSs perform multiple roles, depending on revenue opportunities or grid support requirements. BESSs are <a href="https://www.nrel.gov/state-local-tribal/blog/posts/batteries-101-series-how-to-talk-about-batteries-and-power-to-energy-ratios.html"> usually designed to maximize either their power or energy capacity</a>. In 2021, frequency regulation of electric power supply was the largest reported application of utility-scale BESSs in terms of the share of total battery power capacity.</p>

						<div class="table-wrapper">
							<table class="basic-table">
								<caption>Applications served by U.S. utility-scale battery energy storage systems, 2021</caption>
								<thead>
									<tr>
										<th>Reported application</th>
										<th>Number of generators</th>
										<th>Percentage of total power capacity</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>frequency regulation</td>
										<td>128</td>
										<td>63%</td>
									</tr>
									<tr>
										<td>arbitrage</td>
										<td>103</td>
										<td>58%</td>
									</tr>
									<tr>
										<td>ramping/spinning reserve</td>
										<td>64</td>
										<td>42%</td>
									</tr>
									<tr>
										<td>excess solar and wind energy storage</td>
										<td>148</td>
										<td>30%</td>
									</tr>
									<tr>
										<td>voltage or reactive power support</td>
										<td>34</td>
										<td>23%</td>
									</tr>
									<tr>
										<td>load management</td>
										<td>62</td>
										<td>18%</td>
									</tr>
									<tr>
										<td>load following</td>
										<td>32</td>
										<td>10%</td>
									</tr>
									<tr>
										<td>peak shaving</td>
										<td>147</td>
										<td>10%</td>
									</tr>
									<tr>
										<td>co-located renewable firming</td>
										<td>38</td>
										<td>5%</td>
									</tr>
									<tr>
										<td>T&D deferral</td>
										<td>14</td>
										<td>2%</td>
									</tr>
									<tr>
										<td>backup power</td>
										<td>33</td>
										<td>2%</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
									<td colspan="3">Data Source: U.S. Energy Information Administration, <a href="/electricity/data/eia860/"><em> Annual Electric Generator Report</em> (Form EIA-860)</a>, September 2022<br>Note: T&D is transmission and distribution; percentages sum to more than 100% because many battery installations serve multiple uses.</td>
									</tr>
								</tfoot>
							</table>
						</div>

						<p>Pairing or co-locating batteries with renewable energy generators is increasingly common and is expected to continue. In 2011, two BESSs were co-located with renewable energy power plants&mdash;one with a solar photovoltaic plant and one with a wind power plant. In 2022, 207 BESS plants were co-located with renewable-energy generators, nearly all of which were co-located with solar photovoltaic plants. Fourteen BESSs were co-located with wind energy projects.</p>
						<!---  SUPPRESS Monthly usage factors—the ratio of actual gross electricity generation to the theoretical gross generation if the system were to operate continuously during a specified period of time (expressed as a percentage)—for BESS in recent years have varied by relatively small amounts compared to PSH usage factors. This generally indicates that use of utility-scale battery storage is less oriented to seasonal load following and peak shaving compared to PSH systems./!--->
						
						<h3>Types of energy storage batteries</h3>

						<p>BESSs use <a href="https://energystorage.pnnl.gov/batterytypes.asp">different types of batteries</a> with unique design and optimal charging and discharging specifications. The majority of U.S. utility-scale BESSs use <a href="/todayinenergy/detail.php?id=41813">lithium-ion batteries</a>, which have performance characteristics such as high-cycle efficiency and fast response times favorable for grid-support applications.</p>

						<h3>Small-scale battery energy storage</h3>

						<p>EIA’s data collection defines small-scale batteries as having less than 1 MW of power capacity. In 2021, U.S. utilities in 42 states reported 1,094 MW of small-scale battery capacity associated with their customer’s <a href="renewable-sources/incentives.php">net-metered solar photovoltaic (PV)</a> and non-net metered PV systems. The capacity associated with net-metered systems accounted for about 71% of total small-scale battery capacity.</p>

						<div class="table-wrapper">
							<table class="basic-table">
								<caption>Power capacity of small-scale energy storage batteries by U.S. electricity end-use sector and directly connected systems, 2021</caption>
								<thead>
									<tr>
										<th></th>
										<th>Residential</th>
										<th>Commercial</th>
										<th>Industrial</th>
										<th>Directly connected</th>
										<th>Total</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Total</td>
										<td>740 MW</td>
										<td>254 MW</td>
										<td>79 MW</td>
										<td>21 MW</td>
										<td>1,094 MW</td>
									</tr>
									<tr>
										<td>Net-metered</td>
										<td>631 MW</td>
										<td>88 MW</td>
										<td>62 MW</td>
										<td></td>
										<td>781 MW</td>
									</tr>
									<tr>
										<td>Non net-metered</td>
										<td>109 MW</td>
										<td>166 MW</td>
										<td>17 MW</td>
										<td>21 MW</td>
										<td>312 MW</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="6">Data source: U.S. Energy Information Administration, <a href="/electricity/data/eia861"><em>Annual Electric Power Industry Report </em>(Form EIA-861)</a>, October 2022<br>Note: The net-metered capacity is associated with solar photovoltaic systems. Directly connected systems are not located at ultimate utility customers’ sites; they are in front of an electric meter and are connected directly to an electricity distribution system. MW = megawatts.</td>
									</tr>
								</tfoot>
							</table>
						</div>

						<h3>Solar thermal-electric power systems with energy storage</h3>

						<p>In 2022, the United States had two concentrating <a href="solar/solar-thermal-power-plants.php">solar thermal-electric</a> power plants, with thermal energy storage components with a combined thermal storage-power capacity of 450 MW. The largest is the <a href=" https://solarpaces.nrel.gov/project/solana-generating-station ">Solana Generating Station</a> in Arizona, which has 280 MW of storage power capacity. The <a href=" https://solarpaces.nrel.gov/project/crescent-dunes-solar-energy-project ">Crescent Dunes Solar Energy</a> power plant in Nevada has 125 MW of storage power capacity. Energy capacity data are not available for these facilities.</p>
						<h3>Compressed-air storage systems</h3>

						<p>The United States has one operating compressed-air energy storage (CAES) system: the PowerSouth Energy Cooperative facility in Alabama, which has 100 MW power capacity and 100 MWh of energy capacity. The system’s total gross generation was 23,234 MWh in 2021. The facility uses grid power to compress air in a salt cavern. When needed, the pressurized air is released, heated with natural gas, and then expanded through a gas turbine to generate electricity. </p>
						
						<h3>Flywheel energy storage systems</h3>
						
						<p>In 2022, the United States had four operational flywheel energy storage systems, with a combined total nameplate power capacity of 47 MW and 17 MWh of energy capacity. Two of the systems, one in<a href="https://www.smartgrid.gov/project/hazle_spindle_20mws_flywheel_frequency_regulation_plant"> New York </a> and one in <a href=" https://www.smartgrid.gov/project/hazle_spindle_20mws_flywheel_frequency_regulation_plant "> Pennsylvania</a>, each have 20 MW nameplate power capacity and 5 MWh of energy capacity. They report frequency regulation as the primary use for the systems. A flywheel system in <a href=" https://www.utilityproducts.com/home/article/16014376/vycon-flywheel-energy-storage-to-protect-austin-energy-control-center">Texas</a> has two flywheels, each with 2.5 MW of power capacity and 2.5 MWh of energy capacity that provide emergency backup power to Austin Energy’s operations control center. A flywheel system in <a href=" https://acep.uaf.edu/acep-news/2018/23-july-acep-this-week/kodiak%E2%80%99s-advanced-microgrid-system-includes-flywheel-energy-storage.aspx">Kodiak, Alaska</a>, is part of a microgrid that supplies multiple grid support services and has 2 MW power capacity and 2 MWh of energy capacity.</p>
						
						<h2>Outlook for energy storage for electricity generation</h2>
						
						<p>As of the end of December 2022, one natural gas CAES project, located in Texas, with about 317 MW nameplate capacity is planned for completion in 2025. All other planned energy storage projects reported to EIA in various stages of development are BESS projects and have a combined total nameplate power capacity additions of 22,255 MW planned for installation in 2023 through 2026. About 13,881 MW of that planned capacity is co-located with solar photovoltaic generators.</p>
						<p>The major factors contributing to the growth of BESS capacity additions include:
							<ul>
								<li>Wind and solar electric project capacity additions where BESS can partner with or be located near renewable energy projects</li>
								<li>State policies that encourage renewable electricity generation and BESS </li>
								<li>Local, real-time, capacity-constrained markets that may present economic opportunities for BESSs</li>
							</ul>
						</p>
						<p>Several states have established <a href="https://ncsolarcen-prod.s3.amazonaws.com/wp-content/uploads/2021/08/DSIRE_Storage_Targets_August2021.pdf">targets</a> and provide <a href="https://ncsolarcen-prod.s3.amazonaws.com/wp-content/uploads/2020/04/DSIRE_Storage_Incentives_April-2020.pdf">financial incentives</a> for new BESS capacity.</p>
						<p>As of December 2022, EIA had not received formal notices for planned new PSH or flywheel energy storage projects. However, as of February 2023, the <a href="www.ferc.gov">Federal Energy Regulatory Commission (FERC)</a>, which permits and licenses non-federal PSH projects in the United States, reports <a href="https://cms.ferc.gov/media/pending-licenses-and-relicenses-pumped-storage-projects-map-0">pending licenses</a> for 2,672 MW of new PSH capacity in California, Massachusetts, and Wyoming. In addition, FERC has issued <a href="https://www.ferc.gov/media/issued-preliminary-permits-pumped-storage-projects-map">preliminary permits</a> for 47,960 MW of PSH capacity in 21 states. It could take many years for most of these proposed projects to receive operating licenses from FERC and many may not receive licenses.  A FERC license allows (but doesn’t require) construction and operation of a hydroelectric power plant. A preliminary permit simply holds the place in the licensing queue for projects undergoing technical and economic evaluation.</p> 

						<div class="footnotes">
							<p><sup>1</sup> There are <a href="https://www.eia.gov/energyexplained/electricity/electricity-in-the-us-generation-capacity-and-sales.php">three categories of electric power generation capacity</a>. Pumped-storage hydroelectric facilities have the largest differences in nameplate, summer, and winter capacities because they have larger seasonal variations in operating conditions.</p>
						</div>

						<p><em>Last updated: August 28, 2023, with data available as of March 2023; data for 2022 are preliminary.</em></p>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/analysis/studies/electricity/batterystorage/">Battery Storage in the United States: An Update on Market Trends</a></li>
								
								<li><a href="/electricity/monthly/">Electric Power Monthly</a></li>
								<li><a href="/electricity/monthly/update/">Electricity Monthly Update</a></li>
								<li><a href="/electricity/sales_revenue_price/">Electric Sales, Revenue, and Average Price</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#electricity">Monthly Energy Review: Electricity</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li> Articles on <a href="/todayinenergy/index.php?tg=storage"> storage</a> and <a href=" /todayinenergy/index.php?tg=storage%20capacity ">storage capacity</a></li>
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
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=101&t=3">What is the difference between electricity generation capacity and electricity generation?</a></li>
								<li><a href="/tools/faqs/faq.php?id=767&t=3">Does EIA have data on each power plant in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=567&t=3">Does EIA publish the location of electric power plants and transmission lines?</a></li>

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

