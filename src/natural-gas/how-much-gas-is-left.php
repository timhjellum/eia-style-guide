
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'How much natural gas is left'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Natural gas reserves estimates for technically recoverable reserves and proved reserves and for dry natural gas reserves and wet natural gas reserves.'; // Page description 
    $pageKeywords = 'natural gas, natgas, natural gas reserves'; // Define keywords for search engines 
    $pageSection =  'natgas-how-much'; // e.g. about or petroleum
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
                    <?php include('includes/how-much-gas-is-left-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Where is natural gas found?</h2>
						
						<P>A natural gas <em>reservoir</em> is a location where natural gas is trapped in the subsurface of the earth. These reservoirs are made up of porous and permeable rocks that can hold significant amounts of natural gas that is confined by impermeable rock or water barriers.</p>

						<h2>What are proved reserves?</h2>
						<P><em>Proved reserves</em> are estimated volumes of natural gas resources that analysis of geological and engineering data demonstrates with reasonable certainty are recoverable under existing economic and operating conditions. Proved reserves estimates could increase each year when successful exploratory wells are drilled and as more information is obtained about fields where current wells are producing natural gas. New and improved production techniques or technologies and rising natural gas prices can change previously uneconomic natural gas resources into proved reserves. Because they depend on economic factors, proved reserves shrink or grow with changes in wholesale <a href="https://www.eia.gov/dnav/ng/ng_pri_fut_s1_a.htm">(spot) natural gas prices</a> and production costs. We base our estimates of proved reserves on analysis of data collected annually from domestic oil and natural gas well operators.</P>
 
						<h2>How large are U.S. proved natural gas reserves?</h2>
						<p>U.S. natural gas proved reserves have increased nearly every year since 2000. Major advances in natural gas exploration and production technologies, such as horizontal drilling and hydraulic fracturing in shale, sandstone, carbonate, and other tight geologic formations, contributed to increases in natural gas production and reserves.</p>

						<p>According to <a href="/naturalgas/crudeoilreserves/"><em>U.S. Crude Oil and Natural Gas Proved Reserves, Year-end 2023</em></a>, as of December 31, 2023, U.S. total natural gas proved reserves&mdash;estimated as <a href="/tools/glossary/index.php?id=Wet natural gas"><em>wet gas</em></a>&mdash;was about 604 trillion cubic feet (Tcf), a 13% decline from their 2022 record of 691 Tcf.</p>
						
						
						<p>Wet gas is the volume of natural gas remaining after <a href="/tools/glossary/index.php?id=Lease">lease condensate</a>, if any, is removed at lease and field separation facilities and after nonhydrocarbon gases are excluded when they occur in sufficient quantity to render the gas unmarketable. The <a href="/tools/glossary/index.php?id=Dry%20natural%20gas">dry natural gas</a> portion of these reserves was about 566 Tcf, a 13% decrease from the 653 Tcf in 2022.</p>
					
						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart"><img src="natural-gas/images/natural_gas_proved_reserves.jpg"></div>
								<span class="caption"><a class="data-link" href="https://www.eia.gov/naturalgas/crudeoilreserves/excel/fig1_data.xlsx" title="Figure 1. U.S. proved reserves, 1983–2023">
								<span class="ico xls"></span>figure data</a></span>
							
							</div>

							<div class="article-image-slide wide">
								<div class="article-chart map" id="natgas-proved-reserves-by-statearea"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#natgas-proved-reserves-by-statearea"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
								  
						<h2>What are technically recoverable resources?</h2>

						<p>A common measure of the long-term viability of U.S. domestic natural gas and crude oil as energy sources are the remaining <em>technically recoverable resources</em> (TRR), which consist of proved reserves and <em>unproved resources</em>.<sup>1</sup> Estimates of TRR are highly uncertain, particularly in emerging <a href="/tools/glossary/index.php?id=Play">plays</a> where relatively few wells have been drilled. 
						</p>

						<p>We publish TRR estimates in the <a href="/outlooks/aeo/"><em>Annual Energy Outlook</em></a> within the <a href="/outlooks/aeo/assumptions/pdf/OGSM_Assumptions.pdf"><em>Assumptions to Annual Energy Outlook Oil and Gas Supply Module</em></a> based on the latest available well production data and information from other federal and state governmental agencies, industries, and academia.</p>


						<div class="footnotes"> 
						<p><sup>1</sup> Unproved resources include resources that have been confirmed by exploratory drilling. They include undiscovered resources that are located outside oil and natural gas fields where exploratory drilling has confirmed the presence of resources. Unproved resources also include resources from undiscovered pools within confirmed fields when they occur as unrelated accumulations controlled by distinctly separate structural features or stratigraphic conditions.</p>
						</div>
						
					
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/naturalgas/crudeoilreserves/">U.S. Crude Oil and Natural Gas Proved Reserves</a></li>
								<li><a href="/dnav/ng/ng_enr_sum_dcu_NUS_a.htm">Natural Gas Reserves Summary</a></li>
								<li><a href="/outlooks/aeo/assumptions/pdf/OGSM_Assumptions.pdf">Assumptions to the Annual Energy Outlook 2023: Oil and Gas Supply Module, Table 2 Technically recoverable U.S. dry natural gas resources as of January 1, 2021</a></li>
								<li><a href="/todayinenergy/index.php?tg=reserves">Articles on reserves</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="oil-and-petroleum-products/offshore-oil-and-gas.php">Offshore oil and gas</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/faq.php?id=52&amp;t=8">What is the volume of world natural gas reserves?</a></li>
								<li><a href="/tools/faqs/faq.php?id=58&amp;t=8">How much natural gas does the United States have, and how long will it last?</a></li>
								<li><a href="/tools/faqs/faq.php?id=59&amp;t=8">Does EIA publish shale gas and coal bed methane production and reserves data?</a></li>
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


