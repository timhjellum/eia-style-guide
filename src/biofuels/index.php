<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Biofuels explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'What are biofuels, ethanol, and biodiesel, what biofuels made from, and how ethanol and biodiesel are used as biofuels for transportation.'; // Page description 
    $pageKeywords = 'ethanol, biofuels, E10, E15, E85, biodiesel, B20'; // Define keywords for search engines 
    $pageSection =  'biofuels'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-renewable">
                <div class="l-col">
                    <?php include('includes/biofuels-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>The term <em>biofuels</em> usually applies to liquid fuels and blending components produced from biomass materials called <em>feedstocks</em>. Biofuels may also include methane produced from <a href="/biomass/landfill-gas-and-biogas.php">landfill gas and biogas</a> and <a href="/hydrogen/production-of-hydrogen.php">hydrogen</a> produced from renewable resources. Most biofuels are used as transportation fuels, but they may also be used for heating and electricity generation. Fuels produced from biomass may meet the requirements for government programs that promote or require biofuel use.</p>

						<p>The terminology for biofuels varies in government legislation and incentive programs and in industry branding and marketing. For example, the fuel names may include the fuel type preceded by <em>bio</em> (such as <em>biodiesel</em> or <em>biojet</em>) or the fuel type preceded by <em>advanced</em>, <em>alternative</em>, <em>clean</em>, <em>green</em>, <em>low-carbon</em>, <em>renewable</em>, or <em>sustainable</em> (such as <em>sustainable aviation fuel</em>). The definitions for these biofuels may also differ. Government legislation and programs that require or promote biofuels may define them differently from industry and other organizations.</p>

						<p>Biofuel production and consumption in the United States have generally increased each year since the early 1980s. The increases are largely the result of various <a href="https://afdc.energy.gov/laws/key_legislation">government policies and programs</a> intended to reduce fossil-fuel based transportation fuels by promoting or requiring biofuels instead. The Volumetric Ethanol Excise Tax Credit (2005-2011) for blending ethanol into motor gasoline contributed to large increases in ethanol consumption while the credit was in effect. Currently, a <a href="https://afdc.energy.gov/laws/396">tax credit</a> of $1.00 per gallon for biodiesel and renewable diesel fuel blenders is contributing to rising biofuel use. Two prominent government programs that have contributed to increases in U.S. biofuels production and consumption over the past 15 years are the federal <a href="https://www.epa.gov/renewable-fuel-standard-program">Renewable Fuel Standard (RFS) Program</a> and <a href="https://ww2.arb.ca.gov/our-work/programs/low-carbon-fuel-standard">California’s Low Carbon Fuel Standard (LCFS)</a>. <a href="https://www.oregon.gov/deq/ghgp/cfp/Pages/default.aspx">Oregon</a> and <a href="https://ecology.wa.gov/Air-Climate/Climate-change/Greenhouse-gases/Reducing-greenhouse-gases/Clean-Fuel-Standard">Washington</a> have also established clean fuel programs.</p>

						<p>In 2022, about 18.7 billion gallons of biofuels were produced in the United States and about 17.6 billion gallons were consumed. The United States was a net exporter (exports minus imports) of about 1.0 billion gallons of biofuels in 2022. Fuel ethanol accounted for the largest share of gross and net exports of biofuels.</p>

						<p>Most biofuel consumption occurs as a blend with refined petroleum products such as gasoline, diesel fuel, heating oil, and kerosene-type jet fuel. However, some biofuels do not need to be blended with their petroleum counterparts and are referred to as <em>drop-in</em> biofuels.</p>

						<p>The U.S. Energy Information Administration (EIA) publishes data on four major categories of biofuels that qualify for the federal RFS Program:<sup>1</sup>
						<ul>
						<li><a href="biofuels/ethanol.php">Ethanol</a>&mdash;an alcohol fuel blended with petroleum gasoline for vehicles; accounted for the largest share of U.S. biofuel production (82%) and of consumption (75%) in 2022</li>
						<li><a href="biofuels/biodiesel-rd-other-basics.php">Biodiesel</a>&mdash;a biofuel usually blended with petroleum diesel for consumption; accounted for the second-largest share of U.S. biofuel production (9%) and of consumption (9%) in 2022</li>
						<li><a href="biofuels/biodiesel-rd-other-basics.php">Renewable diesel</a>&mdash;a fuel chemically similar to petroleum diesel fuel used as a drop-in fuel or a petroleum diesel blend; percentage share of total U.S. biofuel production was about 8% and for consumption about 9% in 2022</li>
						<li><a href="biofuels/biodiesel-rd-other-basics.php">Other biofuels</a>&mdash;include renewable heating oil, renewable jet fuel (sustainable aviation fuel, alternative jet fuel, and biojet), renewable naphtha, renewable gasoline, and other <a href="https://afdc.energy.gov/fuels/emerging.html">emerging biofuels</a> that are in various stages of development and commercialization</li>
						</ul>
						</p>
						<!---  SUPPRESS <p>Gaseous fuels that may be compressed for use as a gaseous biofuel or liquefied for use as a liquid biofuel include <a href="biomass/landfill-gas-and-biogas.php">biogas</a> (renewable natural gas) and <a href="hydrogen/production-of-hydrogen.php">hydrogen</a> produced using renewable resources.</p>
						<p>The table and graphs below provide annual data for the four types of biofuels for which EIA publishes data.</p>/!--->
						<p>
						<div class="table-wrapper">
						<table class="basic-table">
						<caption>U.S. biofuels annual supply and disposition in 2022 (billion gallons)</caption>
						<thead>
						<tr>
						<th></th>
						<th>Production</th>
						<th>Imports</th>
						<th>Exports</th>
						<th>Consumption</th>
						</tr>
						</thead>
						<tbody>
						<tr>
						<td>Fuel ethanol</td>
							<td>15.36</td>
							<td>0.07</td>
							<td>1.31</td>
							<td>14.02</td>
						</tr>
						<tr>
						<td>Biodiesel</td>
							<td>1.62</td>
							<td>0.25</td>
							<td>0.24</td>
							<td>1.66</td>
						</tr>
						<tr>
						<td>Renewable diesel</td>
							<td>1.50</td>
							<td>0.26</td>
							<td>NA</td>
							<td>1.72</td>
						</tr>
						<tr>
						<td>Other biofuels</td>
							<td>0.20</td>
							<td>0</td>
							<td>NA</td>
							<td>0.20</td>
						</tr>
						<tr>
						<td><b>Total</td>
							<td>18.69</td>
							<td>0.59</td>
							<td>1.55</td>
							<td>17.60</td></b>
						</tr>
						</tbody>
						<tfoot>
						<tr>
						<td colspan="5">Source: U.S. Energy Information Administration, <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>, <a href="/totalenergy/data/monthly/index.php">Renewable energy</a>, February 2024<br>Note: Excludes stocks. NA=not available</br></td>
						</tr>
						</tfoot>
						</table>
						</div>
						</p>

						<div class="article-image">
							<div class="article-image-slide">
								<div class="article-chart" id="biofuels-production-major-type"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#biofuels-production-major-type"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide">
								<div class="article-chart" id="biofuels-consumption-major-type"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#biofuels-consumption-major-type"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
							<div class="article-image-slide wide">
								<div class="article-chart" id="biofuels-trade-by-type"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#biofuels-trade-by-type"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						<div class="footnotes">					
							<p><sup>1</sup> Data source: U.S. Energy Information Administration, <em>Monthly Energy Review</em>, <a href="/totalenergy/data/monthly/index.php">Renewable energy</a>, September 2023</p>
						</div>
												
						<p><em>Last updated: February 28, 2024, with data from <a href="/petroleum/supply/annual/volume1/">Petroleum Supply Annual</a>, August 2023, and <a href="/totalenergy/data/monthly/">Monthly Energy Review</a>, February 2024.</em></p>


						<!--end EE page content-->
                    </div>
					<div class="l-col">
						<!--Also in biofuels section; this is shared across biofuels pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li><li><a href="/totalenergy/data/monthly/#renewable">Monthly and annual data on fuel ethanol, biodiesel, renewable diesel, and other biofuels; Tables 10.3, 10.4a. 10.4b, and 10.4c</a></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/renewable_energy_2022.pdf">U.S. renewable energy consumption by source and sector, 2022</a></li>
								<li><a href="https://afdc.energy.gov/laws">Federal and State Laws and Incentives (for biofuels)</a></li>
								<li><a href="https://www.epa.gov/renewable-fuel-standard-program">Renewable Fuels Standard Program</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20biofuels">Articles on biofuels</a></li>
								<li><a href="https://www.youtube.com/watch?v=-ck3FYVNl6s&list=SPACD8E92715335CB2&index=10&feature=plpp_video">Biofuels video</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="oil-and-petroleum-products/use-of-oil.php">Use of oil</a></li>
								<li><a href="use-of-energy/transportation.php">Energy use for transportation</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=90&amp;t=4">How much ethanol is produced, imported, exported, and consumed in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=927&amp;t=4">How much biodiesel is produced, imported, exported, and consumed in the United States? </a></li>
								<li><a href="/tools/faqs/faq.php?id=93&amp;t=4">How many alternative fuel and hybrid vehicles are there in the United States?</a></li>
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

