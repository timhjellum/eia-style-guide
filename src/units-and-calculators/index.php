<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy units and calculators explained'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Basic units of measure for energy, fuels, and types of energy sources.'; // Page description 
    $pageKeywords = 'energy units, energy calculators'; // Define keywords for search engines 
    $pageSection =  'units'; // e.g. about or petroleum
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
                    <?php include('includes/units-and-calculators-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Understanding energy units</h2>
						<p>Energy comes in many forms, and we use different fuels&mdash;such as natural gas, oil, coal, and electricity—for various purposes, from heating our homes to powering our vehicles. Physical units measure:
							<ul>
								<li>Distance</li>
								<li>Area</li>
								<li>Volume</li>
								<li>Height</li>
								<li>Weight</li>
								<li>Mass</li>
								<li>Force</li>
								<li>Energy</li>
							</ul>
						</p>

						<p>We use different physical units to measure different types of energy or fuels. Some examples include:</p>

						<div class="table-wrapper">
						<table class="basic-table text-only">
						<thead>
						<tr>
						<th>Unit</th>
						<th>Energy types</th>
						</tr>
						</thead>

						<tbody>
						<tr>
						<td>Barrels (b) or gallon (g)</td>
						<td>&nbsp;Gasoline, diesel fuel, jet fuel, and biofuels</td>
						</tr>

						<tr>
						<td>Cubic feet (cf)</td>
						<td>&nbsp;Natural gas</td>
						</tr>

						<tr>
						<td>Short ton (st)</td>
						<td>&nbsp;Coal</td>
						</tr>

						<tr>
						<td>Kilowatthours (kWh)</td>
						<td>&nbsp;Electricity</td>
						</tr>

						</tbody>
						</table>
						</div>
						
						
						<div class="article-image">
							<div class="article-image-slide dyk wide long">
								<div class="image-img">
									<div class="title">
										<p><span>did you</span>know</p><div>?</div>
									</div>
									<p class="fact"><strong>Barrel equivalents for different fuel types</strong></p>
									<p class="fact list-header">For example, 1 barrel of:</p>
						<div class="table-wrapper">
						<table class="basic-table text-only">
						<thead>
						<tr>
						</tr>
						</thead>
						<tbody>
						<tr>
						<td>Crude oil or petroleum products</td>
						<td>&nbsp;42 U.S. gallons</td>
						</tr>

						<tr>
						<td>Portland cement</td>
						<td>&nbsp;376 pounds</td>
						</tr>

						<tr>
						<td>Flour</td>
						<td>&nbsp;196 pounds</td>
						</tr>


						<tr>
						<td>Pork or fish</td>
						<td>&nbsp;200 pounds</td>
						</tr>


						<tr>
						<td>U.S. dry measure (grain, for example)</td>
						<td>&nbsp;3.29122 bushels or 4.2104 cubic feet</td>
						</tr>
						</tbody>
						</table>
						</div>		
					</div>
				</div>
			</div>
						  
						<h2>Units for comparing energy</h2>
						<p>To compare fuels with each other, we need to convert their measurements to the same unit. We can compare different types of energy using units such as <a href="units-and-calculators/british-thermal-units.php">British thermal units (Btu)</a>, barrels of oil equivalent, metric tons of oil equivalent, metric tons of coal equivalent, or <a href="https://www.eia.gov/tools/glossary/?id=joule">terajoules</a>.</p>
						  
						 <p>In the United States, Btu is the most common unit for comparing energy sources or fuels. A Btu measures heat energy. The Btu content of fuels varies slightly from country to country because the fuels come from different places, giving them slightly different characteristics.</p>

						<p>Using conversion factors, we can compare different fuels and fuel costs. Each year, these factors are recalculated to account for changes in the quality and composition of the fuels. 
						</p>
						  
						<h2>Sample Btu conversion factors<sup>1</sup></h2>

						<div class="table-wrapper">
						<table class="basic-table text-only">
						<thead>
						<tr>
						<th>Energy source/fuel</th>
						<th>Physical units and Btu</th>
						</tr>
						</thead>

						<tbody>
						<tr>
						<td>Electricity</td>
						<td>&nbsp;1 kilowatthour=3,412 Btu</td>
						</tr>

						<tr>
						<td>Natural gas</td>
						<td>&nbsp;1 cubic foot=1,036 Btu<br>&nbsp;1 therm=100,000 Btu</td>
						</tr>

						<tr>
						<td>Motor gasoline</td>
						<td>&nbsp;1 gallon=120,214 Btu</td>
						</tr>

						<tr>
						<td>Diesel fuel</td>
						<td>&nbsp;1 gallon=137,381 Btu</td>
						</tr>

						<tr>
						<td>Heating oil</td>
						<td>&nbsp;1 gallon=138,500 Btu</td>
						</tr>

						
						<tr>
						<td>Propane</td>
						<td>&nbsp;1 gallon=91,452 Btu</td>
						</tr>

						<tr>
						<td>Wood</td>
						<td>&nbsp;1 cord=20,000,000 Btu</td>
						</tr>
						</tbody>
						<tfoot><tr><td colspan="2"><sup>1</sup>Current conversion factors are updated annually in <a href="https://www.eia.gov/totalenergy/data/monthly/pdf/mer.pdf">Appendix A of the Monthly Energy Review</a>.  
	
	
						</table>
						</div>


						<h2><a id="Examples"></a>Examples of converting energy sources in different physical units to Btu</h2><br>

						<h3>Example 1:</h3>
						<p>You have a natural gas furnace in your home that used 67,000 cubic feet of natural gas for heating last winter. Your neighbor’s furnace burns heating oil, which used 500 gallons last winter. You can convert the natural gas and heating oil units into Btus to find out who used more energy for heating.</p>
						
						<ul class="formula"> 
							<li class="formula-header">Natural gas</li>
							<li>67,000 cubic feet (your home)</li>
							<li class="sign">x</li>
							<li>1,036 Btu per cubic foot</li>
							<li class="sign">=</li>
							<li>69,412,000 Btu</li>
						</ul>
						<ul class="formula"> 
							<li class="formula-header">Heating oil</li>
							<li>500 gallons (neighbor's home)</li>
							<li class="sign">x</li>
							<li>137,381 Btu per gallon</li>
							<li class="sign">=</li>
							<li>68,690,476 Btu</li>
						</ul>
						
						<p><strong>Result:</strong> You used more energy to heat your home.</p>

						<h3>Example 2:</h3>
						<p>You and your same neighbor want to compare the cost of heating your homes. You can compare the average fuel prices over the winter (October through March) by dividing the average <a href="/dnav/ng/NG_PRI_SUM_A_EPG0_PRS_DMCF_M.htm">natural gas</a> and <a href="/dnav/pet/PET_PRI_WFR_A_EPD2F_PRS_DPGAL_M.htm">heating oil</a> monthly prices per unit by the Btu content of the fuels in million Btu.</p>

						<ul class="formula"> 
							<li class="formula-header">Natural gas</li>
							<li>$13.66 per thousand cubic feet</li>
							<li class="sign">&divide;</li>
							<li>1.036 million Btu per thousand cubic feet</li>
							<li class="sign">=</li>
							<li>$13.18 per million Btu</li>
						</ul>
						<ul class="formula"> 
							<li class="formula-header">Heating oil</li>
							<li>$4.11 per gallon</li>
							<li class="sign">&divide;</li>
							<li>0.137381 million Btu per gallon</li>
							<li class="sign">=</li>
							<li>$29.90 per million Btu</li>
						</ul>

						<p><strong>Result:</strong> The price per million Btu for natural gas is less than half the price of heating oil per million Btu.</p>

						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in units and calculators section; this is shared across units and calculators pages -->
                        <?php include('includes/sidenav.inc');?>
	
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="what-is-energy/">What is energy?</a></li>
								<li><li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy/">Use of energy</a></li>
								</ul>
						</div>
						

						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="https://www.eia.gov/tools/faqs/index.php#conversion%20equivalents">Frequently Asked Questions: Conversion and equivalents</a></li>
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

