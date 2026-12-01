<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Nuclear power plants'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to nuclear power plants (nuclear reactors) and nuclear fuel, and a list of the top 5 largest nuclear energy producing countries.'; // Page description 
    $pageKeywords = 'nuclear energy, nuclear reactors, nuclear power plants, nuclear fission'; // Define keywords for search engines 
    $pageSection =  'nuclear-power-plants'; // e.g. about or petroleum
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
                    <?php include('includes/nuclear-power-plants-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Nuclear power comes from nuclear fission</h2>

						<p>Nuclear power reactors use heat produced during atomic fission to boil water and produce pressurized steam. The steam is routed through the reactor steam system to spin large turbines blades that drive magnetic generators to produce electricity.</p>

						<p>Nuclear fission occurs when a neutron slams into a larger atom, forcing it to excite and split into two smaller atoms&mdash;also known as fission products. Additional neutrons are also released that can initiate a chain reaction. When each atom splits, a tremendous amount of energy is released.</p>

						<p>At the center of a nuclear reactor is the core, which contains fuel fabricated from uranium ore. Uranium ore is mined and processed to be eventually formed into ceramic pellets. Each ceramic pellet produces about the same amount of energy as 150 gallons of oil. These energy-rich pellets are stacked end-to-end in 12-foot fuel rods that are loaded into the reactor fuel assembly for plant operation.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Nuclear reactors in the United States may have large concrete domes covering the reactors, which are required to contain accidental releases of radiation. Not all nuclear power plants have cooling towers. Some nuclear power plants use water from lakes, rivers, or the ocean for cooling.</p>
								</div>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="nuclear/images/iStock_000003727490Small.jpg" alt="Photo of a containment dome on a U.S. nuclear power reactor"/>
								</div>
								<p>Containment dome of a nuclear reactor</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>

						<h2>Nuclear power plants have generated about 20% of U.S. electricity since 1990</h2>

						<p>As of August 1, 2023, 93 nuclear reactors were operating at 54 nuclear power plants in 28 states. Of the 54 operating nuclear power plants, 19 have one reactor, 31 have two reactors, and 4 have three reactors. The <a href="nuclear/us-nuclear-industry.php">U.S. nuclear energy industry</a> has supplied about <a href="/totalenergy/data/browser/index.php?tbl=T08.01#/?f=A&start=1957&end=2022&charted=3">20% of total annual U.S. electricity</a> since 1990.</p>
							
						<h2>The United States generates more nuclear power than any other country</h2>    

						<p>In 2021, 33 countries had commercial nuclear power plants, and in 15 of those countries, nuclear energy supplied at least 20% of their total annual electricity generation. The United States had the most nuclear electricity generation capacity and generated more nuclear electricity than any other country. France had the second-largest nuclear electricity generation capacity and third-highest nuclear electricity generation. In addition, France had the world's highest nuclear share&mdash;about 68%&mdash;of total national annual electricity generation.</p>

						<h3>Top five nuclear electric generation capacity countries, 2021</h3>
						<div class="table-wrapper">
							<table class="basic-table">
								<thead>
									<tr>
										<th>Country</th>
										<th>Nuclear electricity generation capacity (million kilowatts)</th>
										<th>Nuclear electricity generation (billion kilowatthours)</th>
										<th>Nuclear share of country's total electricity generation</th>
									</tr>
								</thead>
								<tbody>
									<tr>
									  <td>United States</td>
									  <td>95.49</td>
									  <td>778.15</td>
									  <td>19%</td>
									</tr>
									<tr>
									  <td>France</td>
									  <td>61.37</td>
									  <td>360.70</td>
									  <td>68%</td>
									</tr>
									<tr>
									  <td>China</td>
									  <td>53.26</td>
									  <td>407.52</td>
									  <td>5%</td>
									</tr>
									<tr>
									  <td>Russia</td>
									  <td>27.73</td>
									  <td>222.44</td>
									  <td>20%</td>
									</tr>
									<tr>
									  <td>South Korea</td>
									  <td>24.43</td>
									  <td>150.52</td>
									  <td>26%</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="4">Source: U.S. Energy Information Administration, <a href="/international/data/world/electricity/electricity-capacity?pd=2&p=0000000000000000000002&u=0&f=A&v=mapbubble&a=-&i=none&vo=value&t=C&g=00000000000000000000000000000000000000000000000001&l=249-ruvvvvvfvtvnvv1vrvvvvfvvvvvvfvvvou20evvvvvvvvvvnvvvs0008&s=315532800000&e=1609459200000&">International Energy Statistics</a>, as of August 7, 2023</td>
									</tr>
								</tfoot>
							</table>
						</div>
						
						<p><em>Last updated: August 21, 2023, with data available as of August 7, 2023.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in nuclear section; this is shared across nuclear pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="https://www.energy.gov/science-innovation/energy-sources/nuclear">U.S. Department of Energy Office of Nuclear Energy</a></li>
								<li><a href="/nuclear/generation/index.html">U.S. nuclear generation and generation capacity</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#nuclear">Monthly Energy Review—Nuclear energy</a></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/total_energy_2022.pdf">U.S. energy consumption by source and sector</a></li>
                                <li><a href="/totalenergy/data/flow-graphs/total-energy.php">U.S. energy flow</a></li>
                                <li><a href="/totalenergy/data/flow-graphs/electricity.php">U.S. electricity flow</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/outlooks/ieo/">International Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=nuclear">Articles on nuclear energy</a></li>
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
								<li><a href="/tools/faqs/faq.php?id=228&t=21">How old are U.S. nuclear power plants, and when was the newest one built?</a></li>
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


