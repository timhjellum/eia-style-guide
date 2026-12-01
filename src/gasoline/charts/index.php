<!-- Base PHP Example -->
<!doctype html>
<?php
    $Title = 'U.S. Energy Information Administration (EIA)';
    $pageTitle = 'Energy Explained'; // e.g. Contact Us or Petroleum Data
    $pageDescription = ''; // Page description
    $pageKeywords = ''; // Define keywords for search engines
    $pageSection =  'Chart Index'; // e.g. about or petroleum
?>
<html>
    <head>
        <?php include('../../includes/project-level.inc');?>
    </head>
    <body>

            <?php include('global/header/includes/header.inc');?> <!-- required -->
            <div class="l-row l-full-width-col ee-content">
                <div class="l-col chart-index">

                    <div id="annual-regular-grade-gasoline-prices"></div>
                    <div id="average-monthly-prices"></div>
                    <div id="regular-grade-gasoline-demand-retail-price"></div>
                    <div id="us-gasoline-stocks"></div>
					<div class="article-image">
						<div class="article-image-slide wide">
							<?php include('retail-regular-gasoline-per-gallon.inc');?>
						</div>
					</div>

				</div>
			</div>

            <div class="push"></div>
            <!-- see the layouts section -->
            <?php include('global/footer/includes/footer.inc') ?> <!-- required -->
    </body>
	<?php include('../../includes/energy-dependencies.inc');?>
</html>
