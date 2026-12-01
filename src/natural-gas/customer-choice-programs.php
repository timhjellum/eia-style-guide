<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Natural gas customer choice programs'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Natural gas customer choice programs availability and number of natural gas utility customers participating in natural gas customer choice programs.'; // Page description 
    $pageKeywords = 'natural gas customer choice '; // Define keywords for search engines 
    $pageSection =  'natgas-customer-choice'; // e.g. about or petroleum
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
                    <?php include('includes/customer-choice-programs-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>How customer choice programs work</h2>
						
						<p>Natural gas customer choice programs give consumers the option of purchasing natural gas from a different company (marketer) than the local natural gas utility.</p>

						<p>If a natural gas customer chooses to buy natural gas from a marketer, the marketer purchases the natural gas (from other sources) and arranges its delivery to the customer's natural gas utility, which is sometimes called a local distribution company (LDC). The LDC charges its customer to deliver the natural gas from the marketer to the customer's home or business. State utility or public service commissions do not allow an LDC to earn a profit on the delivered natural gas. Natural gas sales by marketers are unregulated, and marketers can earn a profit on natural gas sales.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Large commercial and industrial consumers have had the option to purchase natural gas separately from other natural gas services for many years.</p>
								</div>
							</div>
						</div>

						<p>Most natural gas customer choice programs began in the 1990s to promote more competition in local energy markets. Traditionally, LDCs provide natural gas to their customers as part of a bundled service that includes both the cost of the natural gas (sometimes called sales service) and the cost for distributing the natural gas. In customer choice programs, the volume and price of natural gas purchases may be listed on a customer's bill separately from distribution and other delivery-related services and costs.</p>

						<div class="article-image">
							<div class="article-image-slide wide">
								<div class="article-chart" id="customer-choice-program"></div>
								<p class="click-to-enlarge"><a class="enlarge-chart" href="#customer-choice-program"> <span class="ico magnify"></span>Click to enlarge</a></p>
							</div>
						</div>
						
						<p>The availability and characteristics of existing customer choice programs vary widely. Some states allow all natural gas customers to choose a natural gas supplier, but some states limit choice to specific service areas or to a specific category or number of customers. In addition, some states where customer choice is available, may have few, if any, participating marketers.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">As of December 2022, <a href="/naturalgas/annual/pdf/table_025.pdf">the District of Columbia and 23 states</a> had residential natural gas customer choice programs.</p>
								</div>
							</div>
						</div>

						<p>Many factors affect customer participation, such as the customer's potential to save money and the terms of service. In addition to month-to-month variable rates or long-term fixed rates, some marketers offer introductory rates, rebates, budget plans, or capped rates. The potential to earn a profit on natural gas sales is an incentive for marketer participation.</p>

						<ul class="info-list alt-18">
							<li class="header"><strong>The top five states with the highest <a href="/dnav/ng/ng_cons_acct_a_EPG0_VF9_pct_a.htm">percentage shares of residential natural gas deliveries by LDCs for other suppliers</a>: <sup>1</sup></strong></li>
							<li>Georgia<span>88%</span></li>
							<li>Ohio<span>82%</span></li>
							<li>Wyoming<span>32%</span></li>
							<li>Maryland<span>21%</span></li>
							<li>New York<span>20%</span></li>
						</ul>

						
							<div class="footnotes">
							<sup>1</sup> Data source: U.S. Energy Information Administration, <a href="/naturalgas/annual/"><em>Natural Gas Annual</em></a>, September 2023
							</p></div>

						
										
						<p><em>Last updated: January 22 2024.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in natural gas section; this is shared across natural gas pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/naturalgas/annual/">Natural Gas Annual</a></li>
								<li><a href="/dnav/ng/ng_cons_acct_dcu_nus_a.htm">Natural gas delivered for the account of others</a></li>
								<li><a href="/naturalgas/annual/pdf/table_025.pdf">Number of consumers eligible and participating in a customer choice program in the residential sector</a></li>
								<li><a href="/todayinenergy/index.php?tg=natural%20gas">Articles on natural gas</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="use-of-energy/homes.php">Energy use in homes</a></li>
								<li><a href="use-of-energy/commercial-buildings.php">Energy use in commercial buildings</a></li>
								<li><a href="use-of-energy/industry.php">Energy use in industry</a></li>
							</ul>
						</div>

						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=43&amp;t=8">What are the major factors affecting natural gas prices?</a></li>
								<li><a href="/tools/faqs/faq.php?id=867&amp;t=8">What can I expect to pay for heating this winter? </a></li>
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



