<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Degree-days'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'An introduction to degree days, heating-degree days, and cooling-degree days, and sources of degree-day data.'; // Page description 
    $pageKeywords = 'cooling-degree-days, heating-degree-days, degree days'; // Define keywords for search engines 
    $pageSection =  'degree-days'; // e.g. about or petroleum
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
                    <?php include('includes/degree-days-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>What is a degree day?</h2>

						<p>Degree days are measures of how cold or warm a location is. Degree days compare the <em>mean</em> (the high temperature plus the low temperature, divided by 2) outdoor temperature to a standard temperature; we use 65&deg; Fahrenheit (F) in the United States.</p> 
						
						<h2>How do you calculate a degree day?</h2>

						<p>The base temperature we use is 65&deg;F. If the mean temperature is above 65°F, we subtract the base temperature (65&deg;F) from the mean, and the result is Cooling Degree Days (CDD). If the mean temperature is below 65&deg;F, we subtract the base temperature from the mean, and the result is Heating Degree Days (HDD).</p>

						<p>A cooling degree day indicates a hot day and measures how much air conditioning we need to keep a building cool. A heating degree day indicates a cold day and measures how much heating we need to keep a building warm.</p>


							<p><strong>Example 1:</strong> The high temperature for the day was 90°F and the low temperature was 66°F. The mean temperature for that day was:</p>

							<ul class="formula"> 
								<li class="formula-header"></li>
								<li>(90&deg;F + 66&deg;F)</li>
								<li class="sign">/</li>
								<li>2</li>
								<li class="sign">=</li>
								<li>78&deg;F</li>
							</ul>

							<p>Because the result is above 65°F:</p>

							<ul class="formula"> 
								<li class="formula-header"></li>
								<li>78&deg;</li>
								<li class="sign">-</li>
								<li>65&deg;</li>
								<li class="sign">=</li>
								<li>13 Cooling Degree Days</li>
							</ul>

							<p><strong>Example 2:</strong> The high temperature for the day was 33°F and the low temperature was 25°F. The mean temperature for that day was:</p>

							<ul class="formula"> 
								<li class="formula-header"></li>
								<li>(33&deg;F + 25&deg;F)</li>
								<li class="sign">/</li>
								<li>2</li>
								<li class="sign">=</li>
								<li>29&deg;F</li>
							</ul>

							<p>Because the result is above 65°F:</p>

							<ul class="formula"> 
								<li class="formula-header"></li>
								<li>65&deg;</li>
								<li class="sign">-</li>
								<li>29&deg;</li>
								<li class="sign">=</li>
								<li>36 Heating Degree Days</li>
							</ul>

						<h2>What do people use degree day data for?</h2>

						<p>Degree days are calculated for each day of the year, and we use the daily degree days to compare months and seasons. We often count CDDs and HDDs by census regions and divisions. Generally, people study degree-day patterns to assess the climate and the heating and cooling needs for different regions of the country. For example, the West North Central Census Division generally has the most HDDs, and the West South Central Census Division generally has the most CDDs each year.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="units-and-calculators/images/Census_Regions_and_Divisions_US.jpg" alt="Census Regions and Divisions of the United States">
								</div>
							</div>
						</div>

						<h2>What are population-weighted degree days?</h2>

						<p>Degree days can be weighted based on the population of a region. We use <a href="https://www.eia.gov/tools/glossary/index.php?id=Population-weighted%20Degree%20Days">population-weighted degree days</a> to <a href="https://www.eia.gov/outlooks/steo/special/pdf/2012_sp_04.pdf">model and forecast energy consumption</a> for the United States and for U.S. census divisions. When you combine the population data of a region with the degree day data, it helps people more closely estimate how much energy that region will consume. This information helps people like city planners to understand how much energy infrastructure they need.</p>

						<h2>Where can people find degree-day data?</h2>

						<p>Some electric and natural gas utilities publish degree-day data on their websites and some include it on customer utility bills. Several weather-data related websites publish daily high and low temperatures and degree days for specific locations. The National Weather Service Climate Prediction Center is a source for historical temperature and degree-day data for the United States.</p>

						<p>Historical monthly (from 1973) and annual (from 1949) population-weighted degree-day data for the United States and U.S. census divisions are available in Tables <a href="/totalenergy/data/browser/index.php?tbl=T01.11#/?f=A&start=1949&end=2022&charted=32-10">1.11</a> and <a href="/totalenergy/data/browser/index.php?tbl=T01.12#/?f=A">1.12</a> of the <a href="/totalenergy/data/monthly/"><em>Monthly Energy Review</em></a>.</p>

						<p>Historical monthly and annual population-weighted degree days for U.S. census divisions for 20 years and a forecast for one to one-and-a-half years are available in the <a href="/outlooks/steo/data/browser/#/?v=28&f=M&s=&start=199701&end=202412&id=&linechart=ZWCDPUS~ZWHDPUS&maptype=0&ctype=linechart&map="><em>Short-Term Energy Outlook</em> (STEO) Data Browser</a>.</p>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in units and calculators section; this is shared across units and calculators pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="electricity/use-of-electricity.php">Use of electricity</a></li>
								<li><a href="heating-oil/use-of-heating-oil.php">Use of heating oil</a></li>
								<li><a href="natural-gas/use-of-natural-gas.php">Use of natural gas</a></li>
								<li><a href="hydrocarbon-gas-liquids/uses-of-hydrocarbon-gas-liquids-in-depth.php">Use of propane</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/outlooks/steo/special/pdf/2012_sp_04.pdf">Short-Term Energy Outlook Supplement: Change in Regional and U.S. Degree Day Calculations</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#electricity">Frequently Asked Questions: Electricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#renewables">Frequently Asked Questions: Renewables</a></li>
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

