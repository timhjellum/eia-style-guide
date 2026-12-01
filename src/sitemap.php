<!doctype html>
<html>
<?php
$globalTitle 		= 'U.S. Energy Information Administration (EIA)';
$pageTitle = "Sitemap"
?>

<head>
	<title>
		<?=$pageTitle?> -
		<?=$globalTitle?>
	</title>
	<link href="./style-guide/styles/style-guide.css" type="text/css" media="screen, projection" rel="stylesheet">
	<link href="./global/styles/global.css" type="text/css" media="screen, projection" rel="stylesheet">
	<script src="./vendor/jquery/jquery.min.js"></script>
	<script src="./vendor/jquery/jquery.migrate.min.js"></script>
	<script src="./vendor/jquery-ui/jquery-ui.min.js"></script>
	<script src="./vendor/jquery-ui/jquery.ui.touch-punch.min.js"></script>
	<link href="./includes/favicon.ico" rel="shortcut icon">
	<link href="./includes/favicon.ico" rel="icon" type="image/x-icon">
	<link href="./includes/favicon.ico" rel="shortcut icon" type="image/vnd.microsoft.icon">

</head>

<body>
	<?php include('./includes/header.inc') ?>

	<div class="l-row l-full-width-col">
		<div class="l-col">
			<h1 class="h1">Sitemap</h1>
			<div class="primary">
				<span class="expand-collapse-container">
					<span class="ico expand">
						<span>Expand all</span>
					</span>
					<span class="ico collapse">
						<span>Collapse all</span>
					</span>
				</span>
				<div class="accordion first-open">
					<h3>Click Test</h3>
					<div class="accordion-content">
						<h2>Click Test</h2>
						<p>After every CSS or JS build these pages or functions should be tested</p>
						<div class="basic-table full-width">
							<table class="basic-table full-width align-left-col-1 align-left-col-2 align-left-col-3 sitemap">
								<thead>
									<tr>
										<th scope="col">Adaptive</th>
										<th scope="col">Development</th>
										<th scope="col">Production</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<a href="https://wwwdev.eia.gov/petroleum/weekly/" target="_blank">Print Version</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/petroleum/weekly/" target="_blank">Print Version</a>
										</td>
										<td>
											<a href="https://www.eia.gov/petroleum/weekly/" target="_blank">Print Version</a>
										</td>
									</tr>
									<tr>
										<td><a href="https://wwwdev.eia.gov/electricity/monthly/" target="_blank">Electricity Monthly right-column maps</a></td>
										<td><a href="https://wwwdev.eia.gov/electricity/monthly/" target="_blank">Electricity Monthly right-column maps</a></td>
										<td><a href="https://www.eia.gov/electricity/monthly/" target="_blank">Electricity Monthly right-column maps</a></td>
									</tr>
									<tr>
										<td><a href="" target="_blank"></a></td>
										<td><a href="" target="_blank"></a></td>
										<td><a href="" target="_blank"></a></td>
									</tr>
									<!--
<tr>
<td><a href="" target="_blank"></a></td>
<td><a href="" target="_blank"></a></td>
<td><a href="" target="_blank"></a></td>
</tr>
-->
								</tbody>
							</table>
						</div>
					</div>

					<?php include('./includes/site-map-all-reports.inc') ?>
					<?php include('./includes/site-map-analysis.inc') ?>
					<?php include('./includes/site-map-coal.inc') ?>
					<?php include('./includes/site-map-consumption.inc') ?>
					<?php include('./includes/site-map-electricity.inc') ?>
					<?php include('./includes/site-map-environment.inc') ?>
					<?php include('./includes/site-map-finance.inc') ?>
					<?php include('./includes/site-map-forecasts.inc') ?>
					<?php include('./includes/site-map-natural-gas.inc') ?>
					<?php include('./includes/site-map-nuclear.inc') ?>
					<?php include('./includes/site-map-opendata.inc') ?>
					<?php include('./includes/site-map-outlooks.inc') ?>
					<?php include('./includes/site-map-petroleum.inc') ?>
					<?php include('./includes/site-map-renewable.inc') ?>
					<?php include('./includes/site-map-reports.inc') ?>
					<?php include('./includes/site-map-special.inc') ?>
					<?php include('./includes/site-map-survey.inc') ?>
					<?php include('./includes/site-map-today-in-energy.inc') ?>
					<?php include('./includes/site-map-tools.inc') ?>
					<?php include('./includes/site-map-total-energy.inc') ?>
					<?php include('./includes/site-map-uranium.inc') ?>

					<h3>Uncatagorized</h3>
					<div class="accordion-content">
						<div class="basic-table full-width">
							<table class="basic-table full-width align-left-col-1 align-left-col-2 align-left-col-3 sitemap">
								<thead>
									<tr>
										<th scope="col">Live &rsaquo; Production</th>
										<th scope="col">Ready for Review</th>
										<th scope="col">Development</th>
										<td class="in-development"></td>
									</tr>
								</thead>
								<tbody>
									<tr class="_head _section">
										<td colSpan="3">
											<h2>In Progress</h2>
										</td>
									</tr>
									<tr class="_head _section">
										<td colSpan="3">
											<h2>Daily</h2>
										</td>
									</tr>
									<tr class="complete">
										<td>
											<a href="https://www.eia.gov/dashboard/newengland/overview" target="_blank">
												New England Dashboard
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/dashboard/newengland/overview" target="_blank">
												New England Dashboard
											</a>
										</td>
										<td>New England Dashboard</td>
									</tr>
									<tr class="complete">
										<td>
											<a href="https://www.eia.gov/realtime_grid/#/status?end=20190205T12" target="_blank">
												U.S. Electric System Operating Data
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/realtime_grid/#/status?end=20190205T12" target="_blank">
												U.S. Electric System Operating Data
											</a>
										</td>
										<td>U.S. Electric System Operating Data</td>
									</tr>
									<tr></tr>
									<td>
										<a href="https://www.eia.gov/oil_gas/natural_gas/ngs/schedule.html" target="_blank">
											Schedule
										</a>
									</td>
									<td>
										<a href="https://wwwdev.eia.gov/oil_gas/natural_gas/ngs/schedule.html" target="_blank">
											Schedule
										</a>
									</td>
									<td>
										<a href="https://wwwdev.eia.gov/oil_gas/natural_gas/ngs/schedule.html" target="_blank">
											Schedule
										</a>
									</td>
									</tr>






									<tr>
										<td>
											<a href="https://www.eia.gov/biofuels/biodiesel/production/" target="_blank">
												Monthly Biodiesel Production Report
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/biofuels/biodiesel/production/" target="_blank">
												Monthly Biodiesel Production Report
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/biofuels/biodiesel/production/" target="_blank">
												Monthly Biodiesel Production Report
											</a>
										</td>
									</tr>
									<tr>
										<td>
											<a href="https://www.eia.gov/biofuels/biomass/" target="_blank">
												Monthly Densified Biomass Fuel Report
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/biofuels/biomass/" target="_blank">
												Monthly Densified Biomass Fuel Report
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/biofuels/biomass/" target="_blank">
												Monthly Densified Biomass Fuel Report
											</a>
										</td>
									</tr>




									<tr>
										<td>
											<a href="https://www.eia.gov/state/" target="_blank">
												State Energy Profiles
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/state/" target="_blank">
												State Energy Profiles
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/state/" target="_blank">
												State Energy Profiles
											</a>
										</td>
									</tr>










									<tr class="_head _section">
										<td colSpan="3">
											<h2>Announcements &amp; News</h2>
										</td>
									</tr>
									<tr>
										<td>
											<a href="https://www.eia.gov/about/new/" target="_blank">
												What's New
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/about/new/" target="_blank">
												What's New
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/about/new/" target="_blank">
												What's New
											</a>
										</td>
									</tr>

									<tr class="_head _section">
										<td colSpan="3">
											<h2>References</h2>
										</td>
									</tr>
									<tr>
										<td>
											<a href="https://www.eia.gov/calendar/inventsched.html" target="_blank">
												Publishing Priorities
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/calendar/inventsched.html" target="_blank">
												Publishing Priorities
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/calendar/inventsched.html" target="_blank">
												Publishing Priorities
											</a>
										</td>
									</tr>

									<tr>
										<td>
											<a href="https://www.eia.gov/kids/" target="_blank">
												Energy Kids Page
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/kids/" target="_blank">
												Energy Kids Page
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/kids/" target="_blank">
												Energy Kids Page
											</a>
										</td>
									</tr>


									<tr class="_head _section">
										<td colSpan="3">
											<h2>Home</h2>
										</td>
									</tr>
									<tr class="complete">
										<td>
											<a href="https://www.eia.gov" target="_blank">
												Home
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov" target="_blank">
												Home
											</a>
										</td>
										<td class="in-development"></td>
									</tr>

									<tr class="_head _section">
										<td colSpan="3">
											<h2>BETA</h2>
										</td>
									</tr>
									<tr class="complete">
										<td>
											<a href="https://www.eia.gov/beta" target="_blank">
												Beta
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/beta/" target="_blank">
												Beta
											</a>
										</td>
										<td class="in-development"></td>
									</tr>
									<tr class="complete">
										<td>
											<a href="https://www.eia.gov/beta/about.php" target="_blank">
												Beta &rsaquo; About
											</a>
										</td>
										<td>
											<a href="https://wwwdev.eia.gov/beta/about.php" target="_blank">
												Beta &rsaquo; About
											</a>
										</td>
										<td class="in-development"></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>







					<!-- 					
<h3>Color Mixins</h3>
<div class="accordion-content">
<h2 class="uk-h3 tm-heading-fragment">Greyscales</h2>
$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$ -->
					<!-- $$$$$$$$$$   greyscale   $$$$$$$$$$ -->
					<!-- $$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$ 
<div class="uk-grid-small uk-child-width-expand@s uk-text-center" uk-grid>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-90 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-80 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-70 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-60 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-50 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-40 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-30 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-20 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-black-10 swatch"></div>
	</div>
	<div>
		<div class="uk-card uk-card-default uk-card-body eia-white swatch"></div>
	</div>
</div>
</div>
					-->












































				</div>
			</div>
		</div>
	</div>
	<?php include('./includes/footer.inc') ?>
</body>

</html>

<!-- 


<tr class="complete redirect">
<td class="complete">gas_methodology</td>
<td class="complete">gas_methodology</td>
<td class="in-development"></td>
</tr>
<tr class="complete redirect">
<td class="complete">gas_nyc_counties</td>
<td class="complete">gas_nyc_counties</td>
<td class="in-development"></td>
</tr>
<tr class="complete redirect">
<td class="complete">gas_procedure</td>
<td class="complete">gas_procedure</td>
<td class="in-development"></td>
</tr>
<tr class="complete redirect">
<td class="complete">reformulated_map</td>
<td class="complete">reformulated_map</td>
<td class="in-development"></td>
</tr>
<tr class="complete redirect">
<td class="complete">sampling_error</td>
<td class="complete">sampling_error</td>
<td class="in-development"></td>
</tr>
<tr class="complete redirect">
<td class="complete">sampling_error_report</td>
<td class="complete">sampling_error_report</td>
<td class="in-development"></td>
</tr>





<tr class="_head _section">
<td class="in-development" colSpan="3">About</td>
</tr>

<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/accomplishments.php" target="_blank">"accomplishments</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/accomplishments.php" target="_blank">"accomplishments</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/accomplishments.php" target="_blank">"accomplishments</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/announcement.php" target="_blank">"announcement</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/announcement.php" target="_blank">"announcement</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/announcement.php" target="_blank">"announcement</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/budget_performance.php" target="_blank">"budget_performance</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/budget_performance.php" target="_blank">"budget_performance</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/budget_performance.php" target="_blank">"budget_performance</a></td>
</tr>
<tr class="_head">
<td class="in-development" colSpan="3">
<h3>careers</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/a_day_at_eia.php" target="_blank">"a_day_at_eia</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/a_day_at_eia.php" target="_blank">"a_day_at_eia</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/a_day_at_eia.php" target="_blank">"a_day_at_eia</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/benefits.php" target="_blank">"benefits</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/benefits.php" target="_blank">"benefits</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/benefits.php" target="_blank">"benefits</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/index.php" target="_blank">"index</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/internships.php" target="_blank">"internships</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/internships.php" target="_blank">"internships</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/internships.php" target="_blank">"internships</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/tips.php" target="_blank">"tips</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/tips.php" target="_blank">"tips</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/tips.php" target="_blank">"tips</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/careers/whyichose.php" target="_blank">"whyichose</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/whyichose.php" target="_blank">"whyichose</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/careers/whyichose.php" target="_blank">"whyichose</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/cipsea_reporting.php" target="_blank">"cipsea_reporting</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/cipsea_reporting.php" target="_blank">"cipsea_reporting</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/cipsea_reporting.php" target="_blank">"cipsea_reporting</a></td>
</tr>
<tr class="_head">
<td class="in-development" colSpan="3">
<h3>Home</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/coal.php" target="_blank">"coal</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/coal.php" target="_blank">"coal</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/coal.php" target="_blank">"coal</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/Home-template.php" target="_blank">"Home-template</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/Home-template.php" target="_blank">"Home-template</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/Home-template.php" target="_blank">"Home-template</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/economic.php" target="_blank">"economic</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/economic.php" target="_blank">"economic</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/economic.php" target="_blank">"economic</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/electric.php" target="_blank">"electric</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/electric.php" target="_blank">"electric</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/electric.php" target="_blank">"electric</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/electrictw.php" target="_blank">"electrictw</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/electrictw.php" target="_blank">"electrictw</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/electrictw.php" target="_blank">"electrictw</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/environmental.php" target="_blank">"environmental</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/environmental.php" target="_blank">"environmental</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/environmental.php" target="_blank">"environmental</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/forecasting.php" target="_blank">"forecasting</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/forecasting.php" target="_blank">"forecasting</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/forecasting.php" target="_blank">"forecasting</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/iea.php" target="_blank">"iea</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/iea.php" target="_blank">"iea</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/iea.php" target="_blank">"iea</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/index.php" target="_blank">"index</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/methods.php" target="_blank">"methods</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/methods.php" target="_blank">"methods</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/methods.php" target="_blank">"methods</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/multifc.php" target="_blank">"multifc</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/multifc.php" target="_blank">"multifc</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/multifc.php" target="_blank">"multifc</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/natgas.php" target="_blank">"natgas</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/natgas.php" target="_blank">"natgas</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/natgas.php" target="_blank">"natgas</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/ngl_virtualmeeting.php" target="_blank">"ngl_virtualmeeting</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/ngl_virtualmeeting.php" target="_blank">"ngl_virtualmeeting</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/ngl_virtualmeeting.php" target="_blank">"ngl_virtualmeeting</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/nuclear.php" target="_blank">"nuclear</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/nuclear.php" target="_blank">"nuclear</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/nuclear.php" target="_blank">"nuclear</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/petrol.php" target="_blank">"petrol</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/petrol.php" target="_blank">"petrol</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/petrol.php" target="_blank">"petrol</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/renew.php" target="_blank">"renew</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/renew.php" target="_blank">"renew</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/renew.php" target="_blank">"renew</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/state.php" target="_blank">"state</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/state.php" target="_blank">"state</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/state.php" target="_blank">"state</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/Home/totalenergy.php" target="_blank">"totalenergy</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/totalenergy.php" target="_blank">"totalenergy</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/Home/totalenergy.php" target="_blank">"totalenergy</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/copyrights_reuse.php" target="_blank">"copyrights_reuse</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/copyrights_reuse.php" target="_blank">"copyrights_reuse</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/copyrights_reuse.php" target="_blank">"copyrights_reuse</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/eia_explained.php" target="_blank">"eia_explained</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_explained.php" target="_blank">"eia_explained</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_explained.php" target="_blank">"eia_explained</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/eia_offices.php" target="_blank">"eia_offices</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_offices.php" target="_blank">"eia_offices</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_offices.php" target="_blank">"eia_offices</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/eia_standards.php" target="_blank">"eia_standards</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_standards.php" target="_blank">"eia_standards</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/eia_standards.php" target="_blank">"eia_standards</a></td>
</tr>
<tr class="_head">
<td class="in-development" colSpan="3">
<h3>especiallyfor</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/especiallyfor/analysts.php" target="_blank">"analysts</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/analysts.php" target="_blank">"analysts</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/analysts.php" target="_blank">"analysts</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/especiallyfor/employees.php" target="_blank">"employees</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/employees.php" target="_blank">"employees</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/employees.php" target="_blank">"employees</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/especiallyfor/researchers.php" target="_blank">"researchers</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/researchers.php" target="_blank">"researchers</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/especiallyfor/researchers.php" target="_blank">"researchers</a></td>
</tr>
<tr class="_head">
<td class="in-development" colSpan="3">
<h3>feedback</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/feedback/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/feedback/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/feedback/index.php" target="_blank">"index</a></td>
</tr>
<tr>
<td>
<a target="_blank" href="https://www.eia.gov/about/foia.php" target="_blank">"foia
</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/foia.php" target="_blank">"foia</td< /a>>
<td>
<a class="in-development" target="_blank" href="https://wwwdev.eia.gov/about/foia.php" target="_blank">"foia</a>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/ian_mead.php" target="_blank">"ian_mead</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/ian_mead.php" target="_blank">"ian_mead</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/ian_mead.php" target="_blank">"ian_mead</a></td>
</tr>
<tr>
<td>
<a target="_blank" href="https://www.eia.gov/about/index.php" target="_blank">"index
</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/index.php" target="_blank">"index</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/information_quality_guidelines.php" target="_blank">"information_quality_guidelines</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/information_quality_guidelines.php" target="_blank">"information_quality_guidelines</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/information_quality_guidelines.php" target="_blank">"information_quality_guidelines</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/legislative_timeline.php" target="_blank">"legislative_timeline</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/legislative_timeline.php" target="_blank">"legislative_timeline</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/legislative_timeline.php" target="_blank">"legislative_timeline</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/linda_capuano.php" target="_blank">"linda_capuano</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/linda_capuano.php" target="_blank">"linda_capuano</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/linda_capuano.php" target="_blank">"linda_capuano</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/michael_corriere.php" target="_blank">"michael_corriere</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/michael_corriere.php" target="_blank">"michael_corriere</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/michael_corriere.php" target="_blank">"michael_corriere</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/mission_overview.php" target="_blank">"mission_overview</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/mission_overview.php" target="_blank">"mission_overview</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/mission_overview.php" target="_blank">"mission_overview</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/organization_chart.php" target="_blank">"organization_chart</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/organization_chart.php" target="_blank">"organization_chart</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/organization_chart.php" target="_blank">"organization_chart</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/previous_administrators.php" target="_blank">"previous_administrators</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/previous_administrators.php" target="_blank">"previous_administrators</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/previous_administrators.php" target="_blank">"previous_administrators</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/printer_friendly_org_chart.pdf.png" target="_blank">"printer_friendly_org_chart.pdf.png</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/printer_friendly_org_chart.pdf.png" target="_blank">"printer_friendly_org_chart.pdf.png</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/printer_friendly_org_chart.pdf.png" target="_blank">"printer_friendly_org_chart.pdf.png</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/privacy_security_policy.php" target="_blank">"privacy_security_policy</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/privacy_security_policy.php" target="_blank">"privacy_security_policy</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/privacy_security_policy.php" target="_blank">"privacy_security_policy</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/products_services.php" target="_blank">"products_services</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/products_services.php" target="_blank">"products_services</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/products_services.php" target="_blank">"products_services</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/publishing_priorities_schedule.php" target="_blank">"publishing_priorities_schedule</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/publishing_priorities_schedule.php" target="_blank">"publishing_priorities_schedule</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/publishing_priorities_schedule.php" target="_blank">"publishing_priorities_schedule</a></td>
</tr>
<tr>
<td>
<a target="_blank" href="https://www.eia.gov/about/recruit.php" target="_blank">"recruit
</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/recruit.php" target="_blank">"recruit</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/recruit.php" target="_blank">"recruit</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/scientific_integrity.php" target="_blank">"scientific_integrity</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/scientific_integrity.php" target="_blank">"scientific_integrity</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/scientific_integrity.php" target="_blank">"scientific_integrity</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/senior_executive_bios.php" target="_blank">"senior_executive_bios</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/senior_executive_bios.php" target="_blank">"senior_executive_bios</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/senior_executive_bios.php" target="_blank">"senior_executive_bios</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/stakeholders.php" target="_blank">"stakeholders</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/stakeholders.php" target="_blank">"stakeholders</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/stakeholders.php" target="_blank">"stakeholders</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/stephen_nalley.php" target="_blank">"stephen_nalley</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/stephen_nalley.php" target="_blank">"stephen_nalley</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/stephen_nalley.php" target="_blank">"stephen_nalley</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/strategic_plan.php" target="_blank">"strategic_plan</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/strategic_plan.php" target="_blank">"strategic_plan</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/strategic_plan.php" target="_blank">"strategic_plan</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/thomas_leckey.php" target="_blank">"thomas_leckey</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/thomas_leckey.php" target="_blank">"thomas_leckey</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/thomas_leckey.php" target="_blank">"thomas_leckey</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/about/writing-styleguide.php" target="_blank">"writing-styleguide</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/about/writing-styleguide.php" target="_blank">"writing-styleguide</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/about/writing-styleguide.php" target="_blank">"writing-styleguide</a></td>
</tr>
<tr class="_head _section">
<td class="in-development" colSpan="3">
<h3>About</h3>
</td>
</tr>
<tr class="_head _section">
<td class="in-development" colSpan="3">
<h3>Conference</h3>
</td>
</tr>
<tr class="_head">
<td class="in-development" colSpan="3">
<h3>conference &rsaquo; 2018</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/conference/2018/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/conference/2018/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/conference/2018/index.php" target="_blank">"index</a></td>
</tr>

<tr class="_head">
<td class="in-development" colSpan="3">
<h3>conference &rsaquo; EIA survey</h3>
</td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/conference/eia_survey/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/conference/eia_survey/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/conference/eia_survey/index.php" target="_blank">"index</a></td>
</tr>
<tr>
<td onClick={()=> window.open("https://www.eia.gov/conference/survey/index.php" target="_blank">"index</td>
<td onClick={()=> window.open("https://wwwdev.eia.gov/conference/survey/index.php" target="_blank">"index</td>
<td class="in-development" onClick={()=> window.open("https://wwwdev.eia.gov/conference/survey/index.php" target="_blank">"index</a></td>
</tr>
-->