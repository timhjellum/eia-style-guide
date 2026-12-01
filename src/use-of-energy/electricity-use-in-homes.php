<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Electricity use in homes'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Types and amounts of electricity use in U.S. homes.'; // Page description 
    $pageKeywords = 'energy, home energy consumption, residential energy consumption survey, RECS, residential electricity, electricity use in homes'; // Define keywords for search engines 
    $pageSection =  'use-homes'; // e.g. about or petroleum
	$pageSectionTab =  'electricity-use'; // e.g. basics or in-depth
?>
<html>
    <head>
	<meta http-equiv="refresh" content="0; url= https://www.eia.gov/energyexplained/use-of-energy/">
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/homes-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Electricity consumption in U.S. homes varies by region and type of home</h2>

						<p>The average U.S. household consumes about 10,500 kilowatthours (kWh) of electricity per year.<sup>1</sup> However, electricity use in homes varies widely across regions of the United States and among housing types. On average, apartments in the Northeast consume the least electricity annually, and single-family detached homes in the South consume the most. Homes in the South are more likely to have electric heating and use more air conditioning.<sup>2</sup></p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="consumption-home-census-region"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#consumption-home-census-region"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Unlike natural gas, petroleum fuels, and wood, which are used mostly for heating and cooking in U.S.homes, electricity can power well over 100 energy end uses for households.</p>
						
						
						<p><ul class="info-list alt-18">
							<li class="header">The three largest categories and their shares of residential <a href="/tools/glossary/index.php?id=Site%20energy">site</a> electricity consumption in 2020 were:<sup>2</sup></li>
							<li>air conditioning<span>19%</span></li>	
							<li>space heating<span>12%</span></li>
							<li>water heating<span>12%</span></li>	
						</ul>
						</p>

						<p>Lighting and refrigerators are used in nearly every home, and they are the next two largest electricity end uses. The shares of annual electricity end uses can change from year to year based on the weather.</p>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="residential-site-electricity-consumption-by-enduse"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#residential-site-electricity-consumption-by-enduse"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Air conditioning use is now common in most homes</h2>

						<p>Because of U.S. population shifts to warmer climates and the availability of air conditioning in almost all new homes, air conditioning has been one of the fastest-growing energy uses in U.S. homes. In 2020, about 89% of homes used air conditioning compared with 57% of homes in 1980. The share of U.S. homes with central air conditioning increased from 27% of homes in 1980 to 67% in 2020.</p>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">The share of U.S. homes with central air-conditioning systems inceased from 27% of homes in 1980 to 67% in 2020.</p>
								</div>
							</div>
							<div class="article-image-slide wide">
								<div class="article-chart" id="air-conditioning-year-constructed"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#air-conditioning-year-constructed"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Most homes have refrigerators and many homes have more than one</h2>

						<p>Nearly all homes&mdash;99%&mdash;have a refrigerator, and in 2020, 34% of U.S. homes had two or more. Second refrigerators and separate freezers are most common in Midwest homes. In 2020, 38% of Midwest homes had a second refrigerator and 44% had a separate freezer compared with 34% and 33%, respectively, for all U.S. homes. The most-used refrigerator in a home cost about $87 on average to operate in 2020, and the second refrigerator cost about $66. Second refrigerators are often smaller than the home's most-used refrigerator. Separate freezers cost $74 per year to operate on average.</p>
						
						<div class="article-image print-page-break">
							<div class="article-image-slide wide">
								<div class="article-chart" id="percentage-of-homes-with-refrigerators-freezers"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#percentage-of-homes-with-refrigerators-freezers"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<div class="footnotes no-border">
							<p><sup>1</sup> Excludes losses in electricity generation and delivery.<br>
							<sup>2</sup> U.S. Energy Information Administration, <a href="/consumption/residential/">Residential Energy Consumption Survey</a>.
							</p>
						</div>
						
						<p><em>Last updated: December 18, 2023, with data from source reports as indicated.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in use of energy section; this is shared across use of energy pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								
								<li><a href="/consumption/residential/">Residential Energy Consumption Survey (RECS)</a></li>
								<li><a href="/consumption/residential/data/2020/">Residential Energy Consumption Survey data, most recent and historical</a></li>
								<li><a href="/consumption/residential/data/2020/index.php?view=state">State-level Residential Energy Consumption Survey 2020 data</a></li>
								<li><a href="/totalenergy/data/browser/index.php?tbl=T02.02#/?f=A&amp;start=1949&amp;end=2023&amp;charted=2-3-4-10-12">U.S. Residential Sector Energy Consumption</a></li>
								<li><a href="/todayinenergy/index.php?tg=recs%20(residential%20energy%20consumption%20survey)">Articles on the Residential Energy Consumption Survey (RECS)</a></li>
								<li><a href="/todayinenergy/index.php?tg=residential">Articles on residential energy</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="electricity/use-of-electricity.php">Use of electricity</a></li>
								<li><a href="natural-gas/use-of-natural-gas.php">Use of natural gas</a></li>
								<li><a href="heating-oil/use-of-heating-oil.php">Use of heating oil</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=99&amp;t=3">How much electricity is used for lighting in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=1174&amp;t=3">How much electricity is used for cooling in the United States?</a></li>
								<li><a href="/tools/faqs/faq.php?id=85&amp;t=1">How much energy does a person use in a year?</a></li>
								<li><a href="/tools/faqs/faq.php?id=448&amp;t=1">Does EIA have energy consumption and price data for cities, counties, or by zip code?</a></li>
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


