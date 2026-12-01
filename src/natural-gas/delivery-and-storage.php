<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Delivery and storage of natural gas'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How natural gas is transported by pipelines from producing regions to consumers and how, why, and where natural gas is stored underground.'; // Page description 
    $pageKeywords = 'natural gas, natgas, natural gas storage, natural gas processing'; // Define keywords for search engines 
    $pageSection =  'natgas-delivery'; // e.g. about or petroleum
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
                    <?php include('includes/delivery-and-storage-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Processing wellhead natural gas</h2>
  
						<p>After natural gas is collected at the well site (<em>wellhead natural gas</em>), it must be processed before it can travel in pipelines to customers or to storage.</p>
						 
						<p class="list-header">Natural gas delivery infrastructure has three categories:</p>
						<ul>
							<li>Processing</li>
							<li>Transportation</li>
							<li>Storage</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="natural-gas/images/natgasproduction.png" alt="A generalized flow diagram of the natural gas industry from the well to the consumer."/>
								</div>
							</div>
						</div>
						

						<p>Wellhead natural gas is transported from wells through <em>gathering pipelines</em> to natural gas processing plants where contaminants and <a href="https://www.eia.gov/energyexplained/hydrocarbon-gas-liquids/where-do-hydrocarbon-gas-liquids-come-from.php">hydrocarbon gas liquids</a> (HGLs) are removed. The resulting <em>dry natural gas</em> can be safely transported in high-pressure, long-distance pipelines (<em>the grid</em>) to consumers.</p>

						<p>Natural gas processing can be complex and usually involves several steps to remove oil; water; HGLs; and other impurities such as sulfur, helium, nitrogen, hydrogen sulfide, and carbon dioxide. The impurities in wellhead natural gas determine the number of stages and the processes required to produce pipeline-quality <a href="/tools/glossary/index.php?id=Dry%20natural%20gas%20production">dry natural gas</a>. These steps and processes may all happen at the same time, may be performed in a different order or at different locations (such as a <a href="/tools/glossary/index.php?id=Lease%20separator">lease separator</a>, <a href="/tools/glossary/index.php?id=Natural%20gas%20field%20facility">field facilities</a>, or <a href="/tools/glossary/index.php?id=Natural%20gas%20processing%20plant">natural gas processing plants</a>), or not be required at all.</p>

						<p class="list-header"><strong>Basic stages of natural gas processing and treatment</strong>

						<ul>
							<li><em>Gas-oil-water separators</em>: Pressure relief in a single-stage separator causes the liquids and gases to naturally separate in the natural gas. In some cases, a multi-stage separation process is required to separate the different fluid streams.</li>

							<li><em>Condensate separator</em>: <a href="/tools/glossary/index.php?id=Condensate%20(lease%20condensate)">Condensates</a> are most often removed from the natural gas stream with separators at the wellhead, much like gas-oil-water separators. The natural gas flows into the separator directly from the wellhead. The extracted condensate is sent to storage tanks.</li>

							<li><em>Dehydration</em>: This process removes water that may condense in pipelines and cause undesirable hydrates to form.</li>

							<li><em>Contaminant removal</em>: Nonhydrocarbon gases&mdash;such as hydrogen sulfide, carbon dioxide, water vapor, helium, nitrogen, and oxygen&mdash;must also be removed from the natural gas stream. The most common removal technique is to direct the natural gas through a vessel containing an amine solution. <em>Amines</em> absorb hydrogen sulfide and carbon dioxide from natural gas and can be recycled and regenerated for repeated use.</li>

							<li><em>Nitrogen extraction</em>: Once the hydrogen sulfide and carbon dioxide are reduced to acceptable levels, the natural gas stream is routed to a Nitrogen Rejection Unit (NRU), where it is further dehydrated using molecular sieve beds.</li>

							<li><em>Methane separation</em>: This process can be a separate operation in a natural gas processing plant or part of the NRU operation. Cryogenic processing and absorption methods are two of the ways to separate methane from HGLs.</li>

							<li><em>Fractionation</em>: HGLs are separated into component liquids using the varying boiling points of the individual HGL. HGLs from the processing plant may be sent to petrochemical plants, oil refineries, or other HGL consumers.</li>
						</ul></p>

						<h2>Transporting natural gas from production fields to markets</h2>

						<p>Natural gas transmission pipelines are wide-diameter pipes and are often the long-distance portion of natural gas pipeline systems that connect gathering systems in producing areas, natural gas processing plants, and other receipt points to the main consumer service areas.</p> 
						
						<p class="list-header"><strong>Three types of transmission pipelines</strong>
						<ul>
							<li><em>Interstate</em> natural gas pipelines operate and transport natural gas across state lines.</li>
							<li><em>Intrastate</em> natural gas pipelines operate and transport natural gas within a state.</li>
							<li><em>Hinshaw</em> natural gas pipelines receive natural gas from interstate pipelines and deliver it to consumers within a state.</li>
						</ul></p>

						<p>When natural gas arrives where it will be used (usually through large pipelines), it flows into smaller-diameter pipelines called <em>mains</em> and then into smaller <em>service lines</em> that go directly into homes or buildings.</p>

						<h2>Storing natural gas for times of peak demand</h2>

						<p>Demand for natural gas fluctuates daily and seasonally, but production and pipeline imports are relatively constant in the short term. Natural gas storage during low demand helps to ensure that enough natural gas is available during high demand. Large volumes of natural gas are stored in underground facilities and smaller volumes are stored in tanks above or below ground.</p>

						<p class="list-header"><strong>The United States uses <a href="/naturalgas/storage/basics/">three main types</a> of underground natural gas storage facilities</strong></p>
						<ul>
							<li><em>Depleted natural gas or oil fields</em>&mdash;Most natural gas storage is in depleted natural gas or oil fields that are close to areas where the natural gas will be used.</li>
							<li><em>Salt caverns</em>&mdash;Most of the salt cavern storage facilities are in salt dome formations in the states bordering the Gulf of America. Salt caverns have also been leached from bedded salt formations in states in the Midwest, Northeast, and Southwest.</li>
							<li><em>Aquifers</em>&mdash;Water aquifers that have water-bearing sedimentary rock formations overlaid with impermeable cap rock are used as natural gas storage reservoirs, especially in the Midwest.</li>
						</ul>
						
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="image-img">
									<img src="natural-gas/images/underground-natural_gas_storage_facilities.png" alt="A cross-sectional image of the earth showing different types of underground natural gas storage."/>
								</div>
							</div>
						</div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="biomass/landfill-gas-and-biogas.php">Landfill gas and biogas</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://ir.eia.gov/ngs/ngs.html">Weekly Natural Gas Storage Report </a></li>
								<li><a href="/dnav/ng/ng_stor_type_s1_m.htm">U.S. Underground Natural Gas Storage by Storage Type</a></li>
								<li><a href="/naturalgas/storage/basics/">The Basics of Underground Natural Gas Storage</a></li>
								<li><a href="/naturalgas/articles/ngprocessindex.php">Natural Gas Processing: The Crucial Link Between Natural Gas Production and Its Transportation to Market</a></li>
								<li><a href="/naturalgas/archive/feature_articles/2008/ldc2008/ldc2008.pdf">Distribution of Natural Gas</a></li>
								<li><a href="/todayinenergy/index.php?tg=natural%20gas">Articles on natural gas</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#naturalgas">Frequently Asked Questions: Natural gas</a></li>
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



