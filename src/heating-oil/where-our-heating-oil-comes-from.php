<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Where our heating oil comes from'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Sources of heating oil in the United States: petroleum refineries and imports from other countries.'; // Page description 
    $pageKeywords = 'heating oil, heating, petroleum refining'; // Define keywords for search engines 
    $pageSection =  'heating-where'; // e.g. about or petroleum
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
                    <?php include('includes/where-our-heating-oil-comes-from-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Where does heating oil come from?</h2>
						
						<p class="list-header">Heating oil is a <a href="/tools/glossary/index.php?id=Distillate%20fuel%20oil">distillate fuel</a> sold mainly for use in boilers, furnaces, and water heaters. The United States has two primary <a href="/dnav/pet/pet_sum_snd_a_epd0_mbblpd_m_cur.htm">sources of heating oil</a>:</p>
						<ul>
							<li><a href="/dnav/pet/pet_pnp_refp2_a_epd0_ypy_mbbl_m.htm">Domestic oil refineries</a></li>
							<li><a href="/dnav/pet/pet_move_impcus_a2_nus_epd0_im0_mbbl_m.htm">Imports from other countries</a></li>
						</ul>

						<p>Some heating oil suppliers offer heating oil blends of petroleum distillate and <a href="biofuels/biodiesel-rd-other-basics.php">biofuels</a> to consumers. This blended heating oil is generally 5% biofuel by volume.</p>

						<p>U.S. refineries supply most of U.S. distillate demand. <a href="/dnav/pet/pet_move_imp_a_EPD0_IM0_mbbl_m.htm">Heating oil imports</a> generally supplement domestically produced heating oil during the winter, primarily to help meet consumer demand in the Northeast. Distillate products are moved throughout the United States by pipelines, tankers (ships), barges, trains, and trucks.</p>

						<h2>Winter heating oil inventories are built up during summer and fall</h2>

						<p>Refiners have limitations on the amount of heating oil they can make to meet consumer demand during the winter heating season. Refiners can increase heating oil production in the winter, but increasing distillate production means they also have to produce greater amounts of other petroleum products. If no market exists for larger volumes of other petroleum products, this lack of demand may limit the amount of extra heating oil that they produce. Therefore, some of the heating oil that refiners produce in the summer and autumn is stored for delivery in the winter. During the winter, heating oil suppliers use these stored inventories (or <em>stocks</em>) to help meet demand.</p>
						
						<div class="article-image">
							<div class="article-image-slide dyk wide">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact">Refiners may delay producing heating oil for the winter if consumer demand is high for another product, such as gasoline. This delay may result in lower heating oil inventories at the beginning of the heating season. This scenario happened in September and October 2005 after Hurricane Katrina and Hurricane Rita shut down some Gulf Coast refineries. As gasoline prices increased to more than $3.00 per gallon, refiners had an incentive to produce more gasoline at a time when they would normally concentrate on heating oil production.</p>
								</div>
							</div>
						</div>
						
						<h2>Imports supplement domestic production</h2>

						<p>The United States imports heating oil from other countries to supplement U.S. refinery production and inventories. Most U.S. imports of distillate come from Canada and are imported into the East Coast, where most U.S. residential sector <a href="heating-oil/use-of-heating-oil.php">heating oil consumption</a> occurs. On average, <a href="/dnav/pet/hist/LeafHandler.ashx?n=PET&s=MDIIMP12&f=M">East Coast distillate imports</a> are highest during the winter to help meet heating oil demand.</p>

						<h2>How heating oil is transported to consumers</h2>

						<p>Refiners and other suppliers send heating oil to storage terminals for distribution to consumers. For example, heating oil is sent to a large central distribution area, such as New York Harbor, and then it may be transported by rail or barge to other storage facilities in the Northeast. From those facilities it is trucked to smaller storage tanks close to a retail heating oil seller’s customers or delivered directly to consumers.</p>
						
						<p><em>Last updated: October 19, 2023, with data available at the time of update.</em></p>
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in heating oil section; this is shared across heating oil pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/flow-graphs/petroleum.php">U.S. petroleum flow (diagram)</a></li>
								<li><a href="/dnav/pet/pet_sum_snd_a_epd0_mbblpd_m_cur.htm">Supply and disposition of distillate fuel oil by PADD</a></li>
								<li><a href="/dnav/pet/pet_move_impcp_a2_r10_epd0_im0_mbblpd_m.htm">Distillate fuel oil imports by country of origin for U.S. East Coast</a></li>
								<li><a href="/dnav/pet/pet_move_ptb_a_EPD0_TNR_mbbl_m.htm">Distillate fuel oil movements by pipeline, tanker, barge and rail between PAD Districts</a></li>
								 <li><a href="/dnav/pet/pet_stoc_typ_a_EPD0_SAE_mbbl_m.htm">Distillate fuel oil stocks (monthly)</a></li>
								<li><a href="/petroleum/heatingoilpropane/">Heating Oil and Propane Update</a></li>
								<li><a href="/petroleum/weekly/">This Week in Petroleum</a></li>
								<li><a href="/todayinenergy/index.php?tg=%20heating%20oil">Articles on heating oil</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="oil-and-petroleum-products/where-our-oil-comes-from.php">Where our oil comes from</a></li>
								<li><a href="use-of-energy/homes.php">Energy use in homes</a></li>
								<li><a href="oil-and-petroleum-products/use-of-oil.php">Use of oil</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Frequently asked questions</h2></li>
								<li><a href="/tools/faqs/faq.php?id=5&amp;t=5">What is the outlook for home heating fuel prices this winter?</a></li>
								<li><a href="/tools/faqs/faq.php?id=867&amp;t=5">What can I expect to pay for heating this winter?</a></li>
								<li><a href="/tools/faqs/index.php#prices">Prices FAQs</a></li>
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

