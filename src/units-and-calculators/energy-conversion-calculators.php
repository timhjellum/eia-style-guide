<html>
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy conversion calculators'; // e.g. Contact Us or Petroleum Data 
    $pageDescription = 'Online calculators for converting physical amounts of energy sources in English units to British thermal units and metric units.'; // Page description 
    $pageKeywords = 'energy, energy calculators, energy conversion calculators'; // Define keywords for search engines 
    $pageSection =  'calculators'; // e.g. about or petroleum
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
                    <?php include('includes/energy-conversion-calculators-header.inc');?> <!-- required -->
                </div>
            
                <div class="l-row l-two-col-right-narrow">
                    <div class="l-col article-content">
						<!--EE page content-->
						
						<h2>Calculators for energy used in the United States</h2>
						<ul>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#coalcalc">Coal</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#eleccalc">Electricity</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#natgascalc">Natural gas</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#oilcalc">Crude oil</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#mogascalc">Gasoline</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#dieselcalc">Diesel fuel and heating oil</a></li>
							<li><a href="units-and-calculators/energy-conversion-calculators.php#foodenergy">Food calories</a></li>
						</ul>

						<p>Note: Btu is <a href="units-and-calculators/british-thermal-units.php">British thermal units</a>.</p>
						
						<a id="coalcalc"></a>						
						<form method="post" id="coalCalculator" class="calculator">
							<div class="form-title">
								<h3>Coal conversion calculator</h3>
							</div>
							<label>short tons
								<input type="text" name="val1" id="coalShortTons" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="coalBtu" />
								<input type="hidden" value="18820000">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="coalMegajoules"/>
								<input type="hidden" value="19856.1511">
							</label>
							
							<label>metric tons
								<input type="text" name="val4" id="coalMetricTons"/>
								<input type="hidden" value="0.9072">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p>1 short ton=<span id="coalBtuVal">18,792,000</span> Btu (<a href="/totalenergy/data/monthly/pdf/sec12_6.pdf">based on U.S. electric power sector consumption in 2026; estimate</a>) </p>
						</form>
						
						
						
						
						<a id="eleccalc"></a>
						<form method="post" id="electricityCalculator" class="calculator">
							<div class="form-title">
								<h3>Electricity conversion calculator</h3>
							</div>
							<label>kilowatthours
								<input type="text" name="val1" id="electricityKilowatthours" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="electricityBtu" />
								<input type="hidden" value="3412">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="electricityMegajoules"/>
								<input type="hidden" value="3.5999">
							</label>
							
							<label>million calories
								<input type="text" name="val4" id="electricityMillionCalories"/>
								<input type="hidden" value="0.8598">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p>1 kilowatthour=<span id="electricityBtuVal">3,412</span> Btu (<a href="/totalenergy/data/monthly/pdf/sec12_7.pdf">standard conversion factor</a>)</p>
						</form>
   
						<a id="natgascalc"></a>
						<form method="post" id="naturalGasCalculator" class="calculator">
							<div class="form-title">
								<h3>Natural gas conversion calculator </h3>
							</div>
							<label>cubic feet
								<input type="text" name="val1" id="naturalGasCubicFeet" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="naturalGasBtu" />
								<input type="hidden" value="1036">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="naturalGasMegajoules"/>
								<input type="hidden" value="1.0930">
							</label>
							
							<label>cubic meters
								<input type="text" name="val4" id="naturalGasCubicMeters"/>
								<input type="hidden" value="0.0283">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p>1 cubic foot=<span id="naturalGasBtuVal">1,036</span> Btu (<a href="/dnav/ng/ng_cons_heat_a_EPG0_VGTH_btucf_a.htm">based on U.S. average for natural gas delivered to consumers in 2026; estimate</a>)</p>
						</form>
						
						<a id="oilcalc"></a>
						<form method="post" id="oilCalculator" class="calculator">
							<div class="form-title">
								<h3>Crude oil conversion calculator</h3>
							</div>
							<label>barrels
								<input type="text" name="val1" id="oilBarrels" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="oilBtu" />
								<input type="hidden" value="5684000">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="oilMegajoules"/>
								<input type="hidden" value="5996.9375">
							</label>
							
							<label>liters
								<input type="text" name="val4" id="oilLiters"/>
								<input type="hidden" value="158.9873">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p> 1 barrel=42 U.S. gallons=<span id="oilBtuVal">5,689,000</span> Btu (<a href="/totalenergy/data/monthly/pdf/sec12_3.pdf">based on U.S. production in 2026; estimate</a>)</p>
						</form>
						
						<a id="mogascalc"></a>
						<form method="post" id="gasolineCalculator" class="calculator">
							<div class="form-title">
								<h3>Gasoline conversion calculator </h3>
							</div>
							<label>gallons
								<input type="text" name="val1" id="gasolineGallons" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="gasolineBtu" />
								<input type="hidden" value="120214.2857">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="gasolineMegajoules"/>
								<input type="hidden" value="126.8328">
							</label>
							
							<label>liters
								<input type="text" name="val4" id="gasolineLiters"/>
								<input type="hidden" value="3.7854">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p> 1 gallon=<span id="gasolineBtuVal">120,166</span> Btu (<a href="/totalenergy/data/monthly/pdf/sec12_4.pdf">based on U.S. finished motor gasoline [includes fuel ethanol content] consumption at 5,047,000 Btu per barrel in 2026; estimate</a>)</p>
						</form>
						
						<a name="dieselcalc" id="dieselcalc"></a>
						<form method="post" id="dieselCalculator" class="calculator">
							<div class="form-title long">
								<h3>Diesel fuel and heating oil conversion calculator </h3>
							</div>
							<label>gallons
								<input type="text" name="val1" id="dieselGallons" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="dieselBtu" />
								<input type="hidden" value="137380.9524">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="dieselMegajoules"/>
								<input type="hidden" value="144.9446">
							</label>
							
							<label>liters
								<input type="text" name="val4" id="dieselLiters"/>
								<input type="hidden" value="3.7854">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p>1 gallon=<span id="dieselBtuVal">137,381</span> Btu (<a href="/totalenergy/data/monthly/pdf/sec12_2.pdf">for distillate fuel with 15 ppm or less sulfur content at 5,770,000 Btu per barrel in 2026; estimate</a>)</p>
						</form>
						
						<a id="foodenergy"></a>
						<h2>Measuring energy in food</h2>
						<p><em>Food calories</em> are a measure of energy in food. One food calorie is equal to 1,000 calories, or 1 kilocalorie. For example, the energy in a 300 food-calorie ice cream cone is about the same as the amount of electricity required to light a 100-watt incandescent light bulb for 3.5 hours.</p>
						
						<form method="post" id="foodCalculator" class="calculator">
							<div class="form-title">
								<h3>Food energy conversion calculator </h3>
							</div>
							<label>food calories
								<input type="text" name="val1" id="foodCalories" />
							</label>
							
							<label>Btu
								<input type="text" name="val2" id="foodBtu" />
								<input type="hidden" value="3.9683">
							</label>
							
							<label>megajoules
								<input type="text" name="val3" id="foodMegajoules"/>
								<input type="hidden" value="0.0042">
							</label>
							
							<label>kilowatthours
								<input type="text" name="val4" id="foodKilowatthours"/>
								<input type="hidden" value="0.0012">
							</label>
							
							<div class="form-buttons">
								<button name="reset" type="reset" value="Clear" >Clear</button>
								<button name="submit" type="submit" value="Calculate" >Calculate</button>
							</div>
							
							<p>1 food calorie=1,000 calories, or 1 kilocalorie, or <span id="foodBtuVal">3.9683</span> Btu</p>
						</form>
						
						<a id="scientificnotation"></a>
						<h2>Scientific notation explained</h2>
						<p>Scientific notation is a shorthand way of writing a number that has a lot of digits. For example, the number 525,000,000 could be written as 5.25E+08. The <em>+08</em> indicates the decimal should be moved eight places to the right. A negative number after the <em>E</em> means the decimal should be moved that number of places to the left. For example, 5.25E-03 is the same as 0.00525.</p>
						
						<div class="table-wrapper">
							<a id="commonunits"></a>
							<table class="basic-table text-only">
								<thead>
									<tr>
										<th>Common energy units</th>
										<th>Scientific notation</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>British thermal unit <a href="/glossary/glossary_b.htm#Btu">(Btu)</a></td>
										<td>1.0</td>
									</tr>
									<tr>
										<td>millions of Btu </td>
										<td>1.0E+06 Btu</td>
									</tr>
									<tr>
										<td>therm</td>
										<td>1.0E+05 Btu</td>
									</tr>
									<tr>
										<td>billions 
										of Btu</td>
										<td>1.0E+09 Btu</td>
									</tr>
									<tr>
										<td>quad</td>
										<td>1.0E+15 Btu</td>
									</tr>
								</tbody>
								<tbody>
									<tr>
										<td>calorie</td>
										<td>1.0 calorie</td>
									</tr>
									<tr>
										<td>kilocalorie</td>
										<td>1.0E+03 calories</td>
									</tr>
									<tr>
										<td>food calorie</td>
										<td>1.0E+03 calories</td>
									</tr>
									<tr>
										<td>thermie </td>
										<td>1.0E+05 calories</td>
									</tr>
										<tr>
										<td>teracalorie</td>
										<td>1.0E+12 calories</td>
									</tr>
								</tbody>
								<tbody>
									<tr>
										<td>joule</td>
										<td>1.0 joule</td>
									</tr>
																		<tr>
										<td>megajoule</td>
										<td>1.0E+06 joule</td>
									</tr>
																		<tr>
										<td>gigajoule</td>
										<td>1.0E+09 joule</td>
									</tr>
									<tr>
										<td><a name="terajoule" id="terajoule"></a>terajoule</td>
										<td>1.0E+12 joule</td>
									</tr>
								</tbody>
								<tbody>
									<tr>
										<td>Watthour</td>
										<td>1.0</td>
									</tr><tr>
										<td>kilowatthour (kWh) </td>
										<td>1.0E+03 Watthour</td>
									</tr>
									<tr>
										<td>megawatthour (mWh)</td>
										<td>1.0E+06 Watthour</td>
									</tr>
									<tr>
										<td>gigawatthour (gWh)</td>
										<td>1.0E+09 Watthour</td>
									</tr>
									<tr>
										<td>terawatthour (tWh)</td>
										<td>1.0E+12 Watthour</td>
									</tr>
								</tbody>
							</table>
						</div>
						
						<!--end EE page content-->
                    </div>
                    <div class="l-col">
						<!--Also in units and calculators section; this is shared across units and calculators pages -->
                        <?php include('includes/sidenav.inc');?>
						
						<!--Learn more section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Learn more</h2></li>
								<li><a href="/totalenergy/data/monthly/index.php#appendices">Heat contents for fuels and electricity</a></li>
								<li><a href="/dnav/ng/ng_cons_heat_a_EPG0_VGTH_btucf_a.htm">Natural gas heat content by state</a></li>
							</ul>
						</div>
						
						<!--Also on Energy Explained section-->
                        <div class="secondary">
							<ul>
								<li class="head"><h2>Also on Energy Explained</h2></li>
								<li><a href="what-is-energy">What is energy?</a></li>
								<li><a href="us-energy-facts/">U.S. energy facts</a></li>
								<li><a href="use-of-energy">Use of energy</a></li>
							</ul>
						</div>
						
						<!--Frequently asked questions section-->
						<div class="secondary">
							<ul>
								<li class="head"><h2>Also on EIA.gov</h2></li>
								<li><a href="/tools/faqs/index.php#conversion%20equivalents">Conversion and equivalents FAQs</a></li>
								<li><a href="/tools/faqs/faq.php?id=72&amp;t=2">What is the heat content of U.S. coal?</a></li>
								<li><a href="/tools/faqs/index.php#generalenergy">General energy FAQs</a></li>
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

