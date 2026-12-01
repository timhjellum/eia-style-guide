<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Diesel fuel and the environment'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Environmental issues, effects, benefits, and impacts of producing and diesel fuel and diesel engines.'; // Page description 
    $pageKeywords = 'diesel, diesel fuel, air pollution, particulate emissions, ultra-low sulfur diesel, ULSD'; // Define keywords for search engines 
    $pageSection =  'diesel-environment'; // e.g. about or petroleum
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
                    <?php include('includes/diesel-and-the-environment-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Diesel fuel engines</h2>

						<p>Diesel fuel (refined from crude oil) produces emissions when it burns. As a result, diesel-fueled vehicles create emissions, such as ground-level ozone and particulate matter. The U.S. Environmental Protection Agency (EPA) established standards for the sulfur content of diesel fuel and for emissions from new diesel engines. </p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="diesel-fuel/images/freight_truck_with_diesel_engine.jpg" alt="A photograph of a large freight truck that has a diesel engine"/>
								</div>
							</div>
							<div class="article-image-slide">
								<p>Freight truck with diesel engine</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>

						<p>EPA fuel standards require a major reduction in the sulfur content of diesel fuels. To meet the EPA standards, the petroleum industry is producing ultra-low sulfur diesel (ULSD) fuel, a cleaner-burning diesel fuel that contains a maximum sulfur concentration of 15 parts-per-million (ppm). Most of the diesel fuel now sold in the United States for use in vehicles is ULSD fuel.</p>

						<p>The EPA also established emissions standards for diesel engine highway vehicles for model year 2007 and later. These engines are designed to operate only with ULSD fuel.  Using ULSD fuel and advanced exhaust emission control systems can reduce vehicle particulate emissions by up to 90% and emissions of nitrogen compounds (NOx) by 25% to 50%. ULSD fuel helps reduce emissions in older engines as well.</p>
						   

						<h2>Carbon dioxide (CO<sub>2</sub>) emissions</h2> 

						<p>In 2025, diesel (distillate) fuel consumption accounted for about 24%, or 452 million metric tons of <a href="https://www.eia.gov/totalenergy/data/browser/index.php?tbl=T11.05#/?f=A&start=1973&end=2025&charted=12-4">total U.S. transportation sector CO<sub>2</sub> emissions</a> and about 9% of <a href="/totalenergy/data/browser/index.php?tbl=T11.01#/?f=A&start=1973&end=2025&charted=13">total U.S. energy-related CO<sub>2</sub> emissions</a>.</p>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in Diesel fuel section; this is shared across Diesel fuel pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/pdf/flow/CO2-spaghettichart-2021.pdf">U.S. CO<sub>2</sub> emissions from energy consumption by source and sector (diagram)</a></li>
								 <li><a href="/totalenergy/data/monthly/index.php#environment">U.S. historical monthly and annual energy-related CO<sub>2</sub> emissions estimates by source and sector</a></li>
								<li><a href="https://www.epa.gov/dera">EPA Diesel Emissions Reduction Act (DERA) Funding</a></li>
								<li><a href="http://www.clean-diesel.org/">Clean Diesel Fuel Alliance</a></li>
								<li><a href="/todayinenergy/index.php?tg=diesel">Articles on diesel</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/oil-and-the-environment.php">Oil and the environment</a></li>
								<li><a href="gasoline/gasoline-and-the-environment.php">Gasoline and the environment</a></li>
								<li><a href="energy-and-the-environment/greenhouse-gases-and-the-climate.php">Greenhouse gases and the climate</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=307&t=9">How much carbon dioxide is produced by burning gasoline and diesel fuel?</a></li>
								<li><a href="/tools/faqs/faq.php?id=73&t=11">How much carbon dioxide is produced when different fuels are burned?</a></li>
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

