<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'The nuclear fuel cycle'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'The nuclear fuel cycle including uranium mines, uranium mills, nuclear fuel fabrication, and nuclear waste storage and disposal.'; // Page description 
    $pageKeywords = 'nuclear, nuclear energy, radiation, uranium, fuel rods, yellow cake'; // Define keywords for search engines 
    $pageSection =  'nuclear-fuel-cycle'; // e.g. about or petroleum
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
                    <?php include('includes/the-nuclear-fuel-cycle-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>The nuclear fuel cycle consists of two phases: the <em>front end</em> and the <em>back end</em>. Front-end steps prepare uranium for use in nuclear reactors. Back-end steps ensure  that used&mdash;or <em>spent</em>&mdash;but still highly radioactive, nuclear fuel is safely managed, prepared, and disposed of.</p>
						
						<p>Nuclear power plants primarily use a specific type of uranium (U-235) for nuclear fission because its atoms are easily split apart. Although uranium is about 100 times more common than silver, U-235 is relatively rare, at just over 0.7% of natural uranium. The U-235 is separated from uranium ore at uranium mills or from a slurry at <a href="/tools/glossary/index.php?id=In%20situ%20leach%20mining%20(ISL)">in-situ leaching facilities</a> to produce <a href="/tools/glossary/index.php?id=Uranium%20concentrate "><em>uranium concentrate</em></a>, which can be used as a fuel. The uranium concentrate is first processed in conversion and enrichment facilities to increase the level of U-235 in the uranium to 3%–5%, and then in reactor fuel fabrication plants, where it is made into reactor fuel pellets and fuel rods.</p>
						
						<p>Nuclear fuel is loaded into reactors and used until the fuel assemblies become highly radioactive and must be removed for temporary storage and eventual disposal. Spent fuel material could be processed to recover any remaining uranium that could undergo fission again in a new fuel assembly (spent fuel reprocessing), but it is not permitted in the United States.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="nuclear/images/nuclear_fuel_cycle.png" alt="Nuclear Fuel Cycle"/>
								</div>
								<p class="image-source">Source: Pennsylvania State University Radiation Science and Engineering Center (public domain)</p>
							</div>
						</div>
						
						<h2>The front end of the nuclear fuel cycle</h2>

						<h3>Exploration </h3>

						<p>The nuclear fuel cycle starts with exploring for uranium and developing mines to extract uranium ore. A variety of techniques are used to locate uranium, such as airborne radiometric surveys, chemical sampling of groundwater and soils, and  exploratory drilling to understand the underlying geology. Once uranium ore deposits are located, the mine developer usually follows up with more closely spaced <em>in fill,</em> or development  drilling, to determine how much uranium is available and what it might cost to recover it.</p>

						<h3>Uranium mining </h3>

						<p class="list-header">When mine developers find ore deposits that are economically feasible to recover, the next step in the fuel cycle is to mine the ore using one of the following techniques:</p>
						<ul>
							<li>Underground mining</li>
							<li>Open pit mining</li>
							<li>In-place (in-situ) solution mining</li>
							<li>Heap leaching</li>
						</ul>

						<p>Before 1980, most U.S. uranium was produced using open pit and underground mining techniques. Today,  most  U.S. uranium is produced using a solution mining technique commonly called <em>in-situ-leach</em> (ISL) or <em>in-situ-recovery</em> (ISR) mining. This process extracts the uranium that coats the sand and gravel particles of  groundwater reservoirs. The sand and gravel particles are exposed to a solution with a pH that has been elevated slightly by using oxygen, carbon  dioxide, or caustic soda. The uranium dissolves into the groundwater, which is  pumped out of the reservoir and processed at a uranium mill. Another similar process, <em>heap leaching</em>, involves spraying an acidic liquid solution onto piles of crushed uranium ore. The solution drains down through the crushed ore and leaches uranium out of the rock, which is recovered from underneath the pile. Heap leaching is no longer used in the United States.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/uranium_recovery_process.jpg" alt="Diagram of the in situ recovery process"/>
								</div>
								<p class="image-source">Source: <a href="https://www.nrc.gov/materials/uranium-recovery/extraction-methods/isl-recovery-facilities.html">United States  Nuclear Regulatory Commission</a> (public domain)</p>
							</div>
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">In 2022, about 44.4 million pounds of uranium (U<sub>3</sub>O<sub>8</sub> equivalent) were <a href="/uranium/marketing/summarytable2.php">loaded</a> into commercial U.S. nuclear power reactors.</p> 
								</div>
							</div>
						</div>
						
						<h3>Uranium milling</h3>

						<p>After the uranium ore is extracted from an open pit or underground mine, it is refined into uranium concentrate at a uranium mill. The ore is crushed, pulverized, and ground into a fine powder. Chemicals are added to the fine powder, which causes a reaction that separates the uranium from the other minerals. Groundwater from solution mining operations is circulated through a resin bed to extract and concentrate the uranium.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="nuclear/images/uraniummill-large.png" alt="Diagram of a Typical Conventional Uranium Mill"/>
								</div>
							</div>
						</div>

						<p>Despite the name, the concentrated uranium product is typically a black or brown substance called <em>yellowcake</em> (U<sub>3</sub>O<sub>8</sub>). Mined uranium ore typically yields one to four pounds of U<sub>3</sub>O<sub>8</sub> per ton of ore, or 0.05% to 0.20% yellowcake. The solid waste material from pit and underground mining operations is called <em>mill tailings</em>. The processed water from solution mining is returned to the groundwater reservoir where the mining process is repeated.</p>

						<h3>Uranium conversion</h3>

						<p>The next step in the nuclear fuel cycle is to convert yellowcake into uranium hexafluoride (UF<sub>6</sub>) gas at a converter facility. Three forms (isotopes) of uranium occur naturally: U-234, U-235, and U-238. Current U.S. nuclear reactor designs require a stronger concentration (enrichment) of the U-235 isotope to operate efficiently. The uranium hexafluoride gas produced in the converter facility is called natural UF<sub>6</sub> because the original concentrations of uranium isotopes are unchanged.</p>

						<h3>Uranium enrichment</h3>

						<p>After conversion, the UF<sub>6</sub> gas is sent to an enrichment plant where the individual uranium isotopes are separated to produce enriched UF<sub>6</sub>, which has a 3% to 5% concentration of U-235.</p>

						<p>Two types of uranium enrichment processes have been used in the United States: gaseous diffusion and gas centrifuge. The United States has one operating enrichment plant, and it uses a gas centrifuge process. Enriched UF<sub>6</sub> is sealed in canisters and allowed to cool and solidify before it is transported to a nuclear reactor fuel assembly plant by train, truck, or barge.</p>

						<p>Atomic vapor laser isotope separation (AVLIS) and molecular laser isotope separation (MLIS) are new enrichment technologies under development. These laser-based enrichment processes can achieve higher initial enrichment (isotope separation) factors than the diffusion or centrifuge processes and can produce enriched uranium more quickly than other techniques.</p>

						<h3>Uranium reconversion and nuclear fuel fabrication </h3>

						<p>Once the uranium is enriched, it is ready to be converted into nuclear fuel. At a nuclear fuel fabrication facility, the UF<sub>6</sub>, in solid form, is heated to gaseous form, and then the UF<sub>6</sub> gas is chemically processed to form uranium dioxide (UO<sub>2</sub>) powder. The powder is then compressed and formed into small ceramic fuel pellets. The pellets are stacked and sealed into long metal tubes that are about 1 centimeter in diameter to form fuel rods. The fuel rods are then  bundled together to make up a fuel assembly. Depending on the reactor type, each fuel assembly has 179 to 264 fuel rods. A typical reactor core holds 121 to 193 fuel assemblies.</p>

						<h2>At the reactor</h2>
						
						<p>Once the fuel assemblies are fabricated, trucks transport them to the reactor sites. The fuel assemblies are stored onsite in <em>fresh fuel</em> storage bins until the reactor operators need them. At this stage, the uranium is only mildly radioactive, and essentially all radiation is contained within the metal tubes. Typically, reactor operators change out about one-third of the reactor core (40 to 90 fuel assemblies) every 12 to 24 months.</p>

						<p>The reactor core is a cylindrical arrangement of the fuel bundles that is about 12 feet in diameter and 14 feet tall and encased in a steel pressure vessel with walls that are several inches thick. The reactor core has essentially no moving parts except for a small number of control rods that are inserted to regulate the nuclear fission reaction. Placing the fuel assemblies next to each other and adding water initiates the nuclear reaction.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/nuclear_fuel_assembly.jpg" alt="A nuclear fuel assembly"/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>A nuclear fuel assembly</p>
								<p class="image-source">Source: Alternative Energies and Atomic Energy Commission, France (public domain)</p>
							</div>
						</div>

						<h2>The back end of the nuclear fuel cycle</h2>

						<h3>Interim storage and final disposal in the United States</h3>

						<p>After use in the reactor, fuel assemblies become highly radioactive and must be removed and submerged in a pool of water for several years at the reactor site. Although the fission reaction has stopped, the spent fuel continues to give off heat from the decay of the radioactive elements that were created when the uranium atoms were split apart. The water in the spent fuel pool serves to both cool the fuel and block the release of radiation. From 1968 through December 31, 2017, a total of 276,879 fuel assemblies had been <a href="/nuclear/spent_fuel">discharged and stored</a> at the sites of 119 closed and operating commercial nuclear reactors in the United States.</p>

						<p>Within a few years, the spent fuel cools in the pool and may be moved to a dry cask storage container at the power plant site. Many reactor operators store their older, spent fuel in these special air-conditioned concrete or steel containers.</p>
						  
						<p>The final step in the nuclear fuel cycle is to collect the spent fuel assemblies from the interim storage sites for final disposition in a permanent underground repository. The United States currently has no permanent underground repository for high-level nuclear waste.</p>
						
						<p><em>Last updated: October 26, 2023.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
							<li class="head"><h2>Learn more</h2></li>
							<li><a href="/uranium/marketing/">Uranium Marketing Annual Report</a></li>
							<li><a href="/uranium/production/annual/">Domestic Uranium Production Report&ndash;Annual</a></li>			
							<li><a href="/uranium/production/Quarterly/">Domestic Uranium Production Report&ndash;Quarterly</a></li>	  
							<li><a href="/nuclear/spent_fuel/">Spent Nuclear Fuel</a></li>
							<li><a href="/todayinenergy/detail.php?id=47796">U.S. spent nuclear fuel inventory steadily increased from 2013 through 2017</a></li>
							<li><a href="https://www.energy.gov/science-innovation/energy-sources/nuclear">U.S. Department of Energy Office of Nuclear Energy</a></li>
								<li><a href="https://www.nrc.gov/materials/fuel-cycle-fac/stages-fuel-cycle.html">Stages of the Nuclear Fuel Cycle</a></li>
								<li><a href="https://www.nrc.gov/materials/fuel-cycle-fac/ur-enrichment.html">Uranium Enrichment</a></li>
								<li><a href="https://fas.org/sgp/crs/nuke/RS22542.pdf">Nuclear Fuel Reprocessing: U.S. Policy Development </a></li>
								<li><a href="/todayinenergy/index.php?tg=nuclear">Articles on nuclear</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>
								<li><a href="electricity/electricity-in-the-us-generation-capacity-and-sales.php">Electricity generation, capacity, and sales</a></li>

							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=207&amp;t=21">How many nuclear power plants are in the United States, and where are they located?</a></li>
								<li><a href="/tools/faqs/faq.php?id=228&amp;t=21">How old are United States nuclear power plants, and when was the last one built?</a></li>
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


