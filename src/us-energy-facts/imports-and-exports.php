<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'U.S. energy facts - imports and exports'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'U.S. energy imports and exports since 1950.'; // Page description 
    $pageKeywords = 'energy imports, energy exports, net energy imports, net energy exports, energy trade'; // Define keywords for search engines 
    $pageSection =  'facts-imports-exports'; // e.g. about or petroleum
	$pageSectionTab =  'imports-exports'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-main">
                <div class="l-col">
                    <?php include('includes/us-energy-facts-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->

						<h2>The United States has been an annual net total energy exporter since 2019</h2>

						<p>Up to the early 1950s, the United States produced most of the energy it consumed.<sup>1</sup> Energy consumption was higher than energy production in every year from 1958–2018. When domestic energy production can’t meet the demand, the U.S. imports energy, particularly crude oil and petroleum products such as motor gasoline and distillate fuel oil. Total energy imports (based on heat content) peaked in 2007 and have declined nearly every year since then. Increased U.S. crude oil and natural gas production reduced the need for crude oil and natural gas imports and also contributed to increased crude oil and natural gas exports. The United States has been a <em>net total energy exporter</em>&mdash;total energy exports have been higher than total energy imports&mdash;since 2019.</p>
						
						<h2>Total U.S. energy exports have been at record highs</h2>
						
						<p>On an <a href="https://www.eia.gov/todayinenergy/detail.php?id=40833">energy content basis</a>, although U.S. total energy imports decreased slightly in 2025, U.S. total energy exports were the highest on record&mdash;at about 31.50 <a href="https://www.eia.gov/tools/glossary/index.php?id=Quadrillion">quadrillion</a> British thermal units (quads)&mdash;and increased by about 2% from 2024. Total energy exports exceeded total energy imports by about 10.96 quads, the largest annual margin on record.</p>
									
											
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="import-exports-primary-energy-overview"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#import-exports-primary-energy-overview"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<h2>Fossil fuel imports and exports vary by fuel type</h2><br>
						
						<p class="list-header"><strong>Crude oil and petroleum products</strong></p>


						<p>U.S. crude oil <a href="/totalenergy/data/browser/index.php?tbl=T01.04A#/?f=A&start=1949&end=2025&charted=5-10">imports</a> and <a href="/totalenergy/data/browser/index.php?tbl=T01.04B#/?f=A&start=1949&end=2025&charted=12-5-10">exports</a> both decreased in 2025, and the United States remained a <a href="/totalenergy/data/browser/index.php?tbl=T01.04C#/?f=A&start=1949&end=2025&charted=0-5">net crude oil importer</a>. Crude oil accounted for the largest percentage share of U.S. total energy imports&mdash;66%&mdash;and for about 26% of total energy exports. Some imported crude oil is refined into petroleum products that are exported.</p>

						<p>In 2025, <a href="/totalenergy/data/browser/index.php?tbl=T01.04A#/?f=A&start=1949&end=2025&charted=6-10">imports of petroleum products</a> (such as gasoline and distillates) accounted for about 17% of total annual U.S. energy imports and for about 36% of <a href="/totalenergy/data/browser/index.php?tbl=T01.04B#/?f=A&start=1949&end=2025&charted=12-5-10">total energy exports</a>. Total petroleum product imports were 4% lower, exports were 1% lower than in 2023, and <a href="/totalenergy/data/browser/index.php?tbl=T01.04C#/?f=A&start=1949&end=2025&charted=0-6">net imports</a> were the lowest on record in 2025.</p>


						<p class="list-header"><strong>Natural gas</strong></p>
						
						<p>U.S. <a href="natural-gas/imports-and-exports.php">natural gas exports</a> reached a record high in 2025 and were equal to about 29% of total <a href="/totalenergy/data/browser/index.php?tbl=T01.04B#/?f=A&start=1949&end=2025&charted=12-10-3">U.S. energy exports</a> on <a href="https://www.eia.gov/todayinenergy/detail.php?id=40833">an energy content basis</a>. Natural gas exports have increased in nearly every year since 2014. As a result, the United States became a net exporter of natural gas in 2017 for the first time since the late 1950s and had the third-lowest <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04C#/?f=A&start=1949&end=2025&charted=0-3">natural gas net imports</a> on record in 2025. Increased <a href="natural-gas/liquefied-natural-gas.php">liquefied natural gas (LNG) exports</a>, especially to Europe, contributed to about a 16% increase in total U.S. natural gas exports in 2025. Natural gas imports increased by about 0.6% from 2024 to 2025 and equaled about 16% of <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04A#/?f=A&start=1949&end=2025&charted=3-10">total U.S. energy imports</a>.</p>

						<p class="list-header"><strong>Coal</strong></p>
						
						<p> The United States has been a net coal exporter since at least 1949. In 2025, annual U.S. coal exports decreased by about 14% and equaled about 7% of <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04B#/?f=A&start=1949&end=2025&charted=12-10-1">total energy exports</a>. U.S. coal imports increased by about 43% and accounted for less than 1% of <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T01.04A#/?f=A&start=1949&end=2025&charted=1-10">total U.S. energy imports</a>. </p>
																							
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="energy-net-imports-by-major-sources-totals"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#energy-net-imports-by-major-sources-totals"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>

						<div class="footnotes no-border">
							<p><sup>1</sup> <a href="/tools/glossary/index.php?id=Primary%20energy">Primary energy</a>, and based on the energy content of energy sources.</p>
						</div>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in U.S. energy facts section; this is shared across U.S. energy facts pages -->
                        <?php include('includes/sidenav.inc');?>

						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/imports-and-exports.php">Oil imports and exports</a></li>
								<li><a href="natural-gas/imports-and-exports.php">Natural gas imports and exports</a></li>
								<li><a href="coal/imports-and-exports.php">Coal imports and exports</a></li>
								<li><a href="nuclear/where-our-uranium-comes-from.php">Where our uranium comes from</a></li>
							</ul>
						</div>
						
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/totalenergy/data/monthly/">Monthly Energy Review</a></li>
								<li><a href="/totalenergy/data/annual/">Annual Energy Review</a></li>
								<li><a href="/outlooks/aeo/">Annual Energy Outlook</a></li>
								<li><a href="/todayinenergy/index.php?tg=exports/imports">Articles on exports and imports</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#generalenergy">Frequently Asked Questions: General energy</a></li>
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

