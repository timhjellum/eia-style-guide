<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Use of heating oil'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How heating oil is used and where in the United States, with a map showing the top five heating oil consuming states.'; // Page description 
    $pageKeywords = 'heating oil, heating'; // Define keywords for search engines 
    $pageSection =  'heating-use'; // e.g. about or petroleum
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
                    <?php include('includes/use-of-heating-oil-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<p>Heating oil is mainly used for space heating. Some homes and commercial buildings also use heating oil to heat water but in much smaller amounts than what they use for space heating. Because cold weather affects heating demand, most heating oil use occurs during the heating season&mdash;October through March.</p>

						<p><a href="/totalenergy/data/browser/index.php?tbl=T03.07A#/?f=A&start=1949&end=2023&charted=1">Annual residential heating oil (distillate fuel) consumption</a> peaked in the 1970s and has declined nearly every year since. Most new and replacement heating systems in homes use natural gas or electricity. Distillate fuel consumption by the <a href="/totalenergy/data/browser/index.php?tbl=T03.07A#/?f=A&start=1949&end=2023&charted=7">commercial sector</a> peaked in 1984 and has generally declined each year since then.</p>
						
						<h2>Who uses heating oil?</h2>
						
						<p>In the winter of 2024&ndash;2025, about <a href="https://www.eia.gov/outlooks/steo/report/perspectives/2024/10-winterfuels/article.php#hhtab4">4.59 million households</a> in the United States used heating oil (distillate fuel oil) as the primary heating fuel, and about 82% of those households were in the U.S. <a href="/consumption/commercial/maps.php#census">Northeast Census Region.</a><sup>1</sup></p>
						
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="heating-oil-sales-by-census"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#heating-oil-sales-by-census"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<p>Detailed data on residential distillate fuel oil use for selected years are available in the <a href="/consumption/residential/"><em>Residential Energy Consumption Survey</em></a> (RECS). The RECS 2024 has data in the <a href="https://www.eia.gov/consumption/residential/data/2024/index.php?view=characteristics">Housing Characteristics</a> and the <a href="https://www.eia.gov/consumption/residential/data/2024/index.php?view=consumption">Consumption and Expenditures</a> data files. </p>
												
						<p>The commercial sector uses distillate fuel oil directly in space and water heating equipment and in <a href="https://www.eia.gov/tools/glossary/index.php?id=Combined-heat-and-power">combined heat and power plants</a>. Detailed data on distillate fuel oil use in commercial buildings for selected years are available in the <a href="/consumption/commercial/"><em>Commercial Buildings Energy Consumption Survey</em></a> (CBECS). The CBECS 2018 has data in the <a href="https://www.eia.gov/consumption/commercial/data/2018/index.php?view=characteristics">Buildings Characteristics</a> and the <a href="https://www.eia.gov/consumption/commercial/data/2018/index.php?view=consumption">Consumption and Expenditures</a> data files.</p> 


							<div class="footnotes">
						<p><sup>1</sup> U.S. Energy Information Administration, <a href="/outlooks/steo/"><em>Short-Term Energy Outlook</em></a>, <a href="https://www.eia.gov/outlooks/steo/report/perspectives/2023/10-winterfuels/article.php">Winter Fuels Oulook</a>, April 2024.
							</div></p>
						

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in heating oil section; this is shared across heating oil pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/homes.php">Energy use in homes</a></li>
								<li><a href="use-of-energy/commercial-buildings.php">Energy use in commercial buildings</a></li>
								<li><a href="use-of-energy/industry.php">Energy use in industry</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/consumption/residential/index.php">Residential Energy Consumption Survey</a></li>
								<li><a href="https://www.eia.gov/totalenergy/data/monthly/#petroleum">Monthly Energy Review: Petroleum</a></li>
								<li><a href="https://www.eia.gov/state/seds/seds-data-complete.php?sid=US#Consumption">Historical state-level consumption data</a></li>
								<li><a href="https://www.eia.gov/outlooks/steo/report/perspectives/2025/10-winterfuels/article.php">Winter Fuels Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20heating%20oil">Articles on heating oil</a></li>
								<li><a href="https://wwwdev.eia.gov/tools/faqs/index.php#oil/petroleum">Frequently Asked Questions: Petroleum</a></li>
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

