<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Measuring electricity'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'How electricity is measured, the units used, and different types of electricity meters: electromechanical meters and digital or smart meters.'; // Page description 
    $pageKeywords = 'electricity, electricity meters, smart meters, smart grid'; // Define keywords for search engines 
    $pageSection =  'electricity-measuring'; // e.g. about or petroleum
	$pageSectionTab =  'basics'; // e.g. basics or in-depth
?>
<html>
    <head>
        <?php include('../includes/project-level.inc');?> <!-- required -->
    </head>
    <body>
        
            <?php include('global/header/includes/header.inc');?> <!-- required -->
        
            <div class="l-row l-full-width-col ee-content article-secondary">
                <div class="l-col">
                    <?php include('includes/measuring-electricity-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						<h2> Electricity is measured in Watts and kilowatts</h2>

						<p>Electricity is measured in units of power called Watts, named after James Watt, the inventor of the steam engine. One Watt is a very small amount of power. Some devices need only a few Watts to operate, but other devices require larger amounts, and their consumption is measured in kilowatts (kW). One kilowatt is equal to 1,000 Watts.</p>

						<p>For very large amounts of electricity, like what power plants generate, we use even larger units:</p>
						<ul>
							<li>Megawatts (MW): One MW is 1,000 kW, or 1,000,000 Watts.</li>
							<li>Gigawatts (GW): One GW is 1,000 MW, or 1,000,000,000 Watts.</li>
						</ul>

						<h2>Electricity use over time is measured in Watthours</h2>

						<p>Watts measure power at a specific moment, but we use Watthours (Wh) to measure how much electricity is used over a period of time. One Watthour is the energy of one Watt used for one hour.</p>

						<p>Electric utilities and power plants generally measure electricity in kilowatthours (kWh). One kWh is one kilowatt generated for one hour. For example, if you use a 40-Watt (0.04 kW) light bulb for five hours, you have used 200 Wh, or 0.2 kWh, of electrical energy.</p>
						  
						<h2>Utility companies measure and monitor electricity use with meters</h2> 

						<p>Electric utility companies use meters to measure how much electricity their customers use. These meters are usually located on the outside of the building or home where the power line connects. In the past, electricity meters were mechanical devices that a utility employee had to read manually. Eventually, automated meters could periodically report electricity use to the utility. Today, many utilities use <em>electronic smart meters</em>. These meters wirelessly send power usage data in real time. Some advanced smart meters can even track the electricity use of individual devices and allow the utility or customer to control electricity use remotely.</p>
						
						<div class="article-image">
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/mechanical_meter.jpg" alt="Picture of a residential electricity meter."/>
								</div>
								<p>A mechanical electricity meter</p>
								<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
							<div class="article-image-slide">
								<div class="image-img">
									<img src="electricity/images/smart_meter.jpg" alt="Picture of a smart meter."/>
							</div>
							<p>A smart electricity meter</p>
							<p class="image-source">Source: Stock photography (copyrighted)</p>
							</div>
						</div>
						
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in electricity section; this is shared across electricity pages -->
                        <?php include('includes/sidenav.inc');?>

						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								<li><a href="renewable-sources/">Renewable energy</a></li>
							</ul>
						</div>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/electricity/sales_revenue_price/">Residential average monthly bill by Census Division, and State (Table 5.a)</a></li>
								<li><a href="/todayinenergy/index.php?tg=smart%20grid">Articles on Smart Grid</a></li>
								<li><a href="https://www.eia.gov/todayinenergy/index.php?tg=electricity">Articles on Electricity</a></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#oil/electricity">Frequently Asked Questions: Electricity</a></li>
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

