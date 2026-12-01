
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Gasoline and the environment - leaded gasoline'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'A brief history of leaded gasoline and why it was phased out of the U.S. gasoline supply. '; // Page description 
    $pageKeywords = 'gasoline, leaded gasoline, unleaded gasoline'; // Define keywords for search engines 
    $pageSection =  'gasoline-environment-leaded-gasoline'; // e.g. about or petroleum
	$pageSectionTab =  'leaded-gasoline'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-non-renewable">
                <div class="l-col">
                    <?php include('includes/gasoline-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2>Leaded gasoline was gradually taken off the U.S. market</h2>
						<p> A combination of health and environmental concerns led to a ban on most uses of leaded gasoline in the United States.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Mid-grade gasoline was introduced in 1986 as the United States began phasing out leaded gasoline. Most gasoline stations had pumps for three grades of gasoline: leaded, unleaded, and unleaded premium (also called <em>high-test</em>) gasoline.</p>
									<p class="fact">Because leaded gasoline sales were declining, gasoline stations began offering mid-grade (unleaded) gasoline as an option for motorists who wanted a higher-octane gasoline than regular unleaded. Offering mid-grade gasoline was also a way to continue using all three pumps to sell different grades of gasoline.</p>
								</div>
							</div>
						</div>
						
						<p>Health hazards associated with lead have been documented since the early 1920s. In 1927, the U.S. Surgeon General set a voluntary standard for lead content in leaded gasoline. In 1970, the U.S. Congress adopted the Clean Air Act and created the U.S. Environmental Protection Agency (EPA). Under the authority of the Clean Air Act, the EPA established standards for the lead allowed in motor gasoline (which changed over time) and standards for automobile emissions of carbon monoxide (CO), nitrogen oxides (Nox), and hydrocarbons. The automobile industry responded to the emissions standards by developing catalytic converters, which convert CO, NOx, and hydrocarbon emissions into water, carbon dioxide, and nitrogen gas. Because leaded gasoline damages catalytic converters, leaded gasoline was banned for vehicles beginning with model-year 1975. Leaded gasoline is still allowed for aircraft, racing cars, farm equipment, and marine engines.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in gasoline section; this is shared across gasoline pages -->
                        <?php include('includes/sidenav.inc');?>

							
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/oil-and-the-environment.php">Oil and the environment</a></li>
								<li><a href="diesel-fuel/diesel-and-the-environment.php">Diesel and the environment</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/petroleum/weekly/archive/2009/090819/twipprint.html">Not Your Parent's Gasoline</a></li>
								<li><a href="/todayinenergy/index.php?tg=gasoline">Articles on gasoline</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#gasoline">Frequently Asked Questions: Gasoline</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#environment">Frequently Asked Questions: Environment</a></li>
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



