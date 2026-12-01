<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Factors affecting natural gas prices'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Factors that affect natural gas prices in general and seasonally.'; // Page description 
    $pageKeywords = 'natural gas, natgas, natural gas prices'; // Define keywords for search engines 
    $pageSection =  'natgas-factors-prices'; // e.g. about or petroleum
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
                    <?php include('includes/factors-affecting-natural-gas-prices-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Natural gas prices are affected by market supply and demand</h2>

						<p>Increases in natural gas supply generally result in lower natural gas prices, and decreases in supply tend to lead to higher prices.<sup>1</sup> Increases in demand generally lead to higher prices, and decreases in demand tend to lead to lower prices. In turn, higher prices tend to moderate or reduce demand and encourage production, and lower prices tend to have the opposite effect.</p>
						
						<p class="list-header">Three major supply-side factors affect prices:</p>
						<ul>
							<li>Amount of natural gas production</li>
							<li>Volume of natural gas in storage</li>
							<li>Volumes of natural gas imports and exports</li>
						</ul>

						<p class="list-header">Three major demand-side factors affect prices:</p>
						<ul>
							<li>Variations in winter and summer weather</li>
							<li>Economic growth</li>
							<li>Availability and prices of other fuels</li>
						</ul>

						<p>Increased natural gas demand or reduced supply in the short term may cause large changes in natural gas prices, especially during the wintertime, because of infrastructure constraints or because many natural gas consumers can’t switch fuels quickly.</p>

						<h2>U.S. natural gas production increased in recent years</h2>

						<p>From 1986 through 2016, annual natural gas consumption was higher than dry natural gas production in the United States. However, dry natural gas production began increasing substantially in 2006. The <a href="/totalenergy/data/browser/index.php?tbl=T04.01#/?f=A&start=1949&end=2022&charted=11-3">gap</a> closed in 2017 when production exceeded consumption. Annual dry natural gas production remained higher than annual consumption through 2022. The average annual U.S. <a href="/dnav/ng/hist/rngwhhda.htm">natural gas spot prices</a> and <a href="/dnav/ng/hist/n3010us3a.htm">residential prices</a> decreased in 2009 and in most years through 2018 before increasing in 2019 and each year through 2022. The price increases were partly due to increased <a href="natural-gas/use-of-natural-gas.php">demand</a> by most consuming sectors and to increased <a href="natural-gas/imports-and-exports.php">natural gas exports</a>, especially liquefied natural gas (LNG).</p>
						
						<!---  SUPPRESS OLD:</em>The United States produces most of the natural gas that it consumes. <a href="/dnav/ng/hist/n9070us2A.htm">Annual U.S. dry natural gas production</a> generally increased from 2005 through 2019, and U.S. natural gas prices generally decreased during the same period and have been less volatile since 2010.</p>/!--->
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="monthly-dry-citygate"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#monthly-dry-citygate"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<h2>Economic growth can affect natural gas demand and prices</h2>

						<p>The strength of the economy influences natural gas markets. During periods of economic growth, increased demand for goods and services from the commercial and industrial sectors may increase natural gas consumption. Economic-related increases in consumption can be particularly strong in the industrial sector, which uses natural gas as a fuel and a feedstock for making many products, such as fertilizer and pharmaceuticals.</p>

						<h2>Severe weather can disrupt supply</h2>

						<p>Hurricanes and other severe weather can affect natural gas supply. For example, <a href="/naturalgas/weekly/archivenew_ngwu/2005/09_22/">Hurricanes Katrina and Rita</a> disrupted natural gas production in the Gulf of America in 2005, which caused large increases in prices. In recent years, disruptions in Gulf of America production tend to affect prices less than in the past because the Gulf of America's percentage share of total U.S. <a href="/dnav/ng/ng_prod_sum_a_EPG0_FPD_mmcf_a.htm">dry natural gas production</a> has declined from about 25% in 2001 to 2% in 2022. <a href="/todayinenergy/detail.php?id=3390">Very cold weather can also disrupt natural gas production</a>. If supply disruptions occur when demand is high, prices may increase more than expected.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="natural-gas/images/hurricane_katrina.gif" alt="Tropical Storm Katrina over the Bahamas and east of Florida, August 24, 2005"/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>Tropical Storm Katrina over the Bahamas and east of Florida, August 24, 2005</p>
								<p class="image-source">Source: NASA image courtesy Jeff Schmaltz, MODIS Land Rapid Response Team (public domain)</p>
							</div>
						</div>

						<h2>Winter weather strongly influences residential and commercial demand</h2>

						<p>During cold months, natural gas demand for heating by residential and commercial consumers generally increases the overall natural gas demand and can put upward pressure on prices. If unexpected and <a href="/todayinenergy/detail.php?id=47016">cold or severe weather occurs</a>, the effect on prices can intensify because supply is often unable to react quickly to short-term increases in demand. The effect of weather on natural gas prices may be greater if the natural gas transmission (pipeline) system is already operating at or near full capacity. Natural gas supplies in storage can help to cushion the impact of high demand during cold weather.</p>

						<h2>Hot weather can increase electric power demand for natural gas</h2>

						<p><a href="https://www.eia.gov/naturalgas/weekly/archivenew_ngwu/2008/06_05/">Unusually high</a> temperatures can have direct and indirect effects on natural gas prices. Hot weather tends to increase demand for air conditioning in homes and buildings, which generally increases the <a href="/tools/glossary/index.php?id=Electric%20power%20sector">electric power sector's</a> demand for natural gas. During high-demand periods, natural gas prices on the <a href="/tools/glossary/index.php?id=Spot%20market%20(natural%20gas)">spot market</a> may increase sharply if natural gas supply sources are relatively low or constrained. In addition, increases in electric power sector natural gas consumption during the summer may lead to lower-than-normal injections of natural gas into storage, resulting in lower available storage volumes in the winter, which could affect prices.</p>

						<h2>Natural gas supplies held in storage play a key role in meeting peak demand</h2>

						<p>The volume of natural gas in underground storage fields has a large influence on overall supply. Storage helps to meet seasonal as well as sudden increases in demand, which domestic production and imports might not otherwise meet. When demand is low, storage may absorb excess domestic supply. Storage also supports pipeline operations and trading hub services. The amount of natural gas in storage typically increases in <a href="/dnav/ng/hist/n5030us2m.htm">April through October</a>, when overall demand for natural gas is lower. However, in recent years, injections into storage have often continued into the first half of November. <a href="/totalenergy/data/browser/index.php?tbl=T04.04#/?f=M&start=200001&end=202306&charted=2-8">Working natural gas in storage</a> typically decreases in November through March, when withdrawals from storage increase, mostly to meet increases in natural gas demand for heating.</p>
						

						<h2>Competition with other fuels can influence natural gas prices</h2>

						<p>Some large-volume fuel consumers&mdash;such as power plants and iron, steel, and paper mills&mdash;can switch between natural gas, coal, and petroleum, depending on the cost of each fuel. When costs of other fuels fall, demand for natural gas may decrease, which may reduce natural gas prices. When the prices of competing fuels rise relative to the price of natural gas, switching from those fuels to natural gas may increase natural gas demand and prices. However, the capability of the U.S. manufacturing sector to switch fuels has <a href="/todayinenergy/detail.php?id=37292">declined in recent decades</a>. Favorable natural gas prices in recent years have contributed to increased <a href="/dnav/ng/hist/n3045us2a.htm">natural gas use by the electric power sector</a>.</p>

						<div class="footnotes"><p><sup>1</sup> Unless otherwise indicated, prices are <a href="/tools/glossary/index.php?id=Nominal price">nominal prices</a>&mdash;prices that have not been adjusted to remove the effect of changes in the purchasing power of the U.S. dollar. Prices that are adjusted for changes in the purchasing power of the U.S. dollar are identified as <a href=" /tools/glossary/index.php?id=Real price">real prices</a>.</p></div>
						
						<p><em>Last updated: October 25, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/naturalgas/data.php#prices">Natural gas prices</a></li>
								<li><a href="/totalenergy/data/monthly/index.php#prices">Historical U.S. natural gas prices (Table 9.10)</a></li>
								<li><a href="/naturalgas/weekly/">Natural Gas Weekly Update</a></li>
								<li><a href="/outlooks/steo/report/natgas.php">Short-Term Energy Outlook: Natural Gas</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=natural gas">Articles on natural gas</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/electricity-in-the-us.php">Electricity in the United States</a></li>

							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=43&amp;t=8">What are the major factors affecting natural gas prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=51&amp;t=8">What is the average price of natural gas for U.S. electric power producers?</a></li>
								<li><a href="/tools/faqs/index.php#naturalgas">Natural Gas FAQs</a></li>
								<li><a href="/tools/faqs/faq.php?id=13&t=5">Are prices published by EIA adjusted for inflation?</a></li>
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



