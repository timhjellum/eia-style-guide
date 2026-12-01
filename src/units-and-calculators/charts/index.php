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
                    <!--chart containers-->
					<div class="article-image">
						<div class="article-image-slide wide">
							<div class="article-chart" id="cooling-degree-days"><?php include('coolingmap-graphic.inc');?></div>
						</div>
					</div>
					<div class="article-image">
						<div class="article-image-slide wide">
							<div class="article-chart" id="heating-degree-days"><?php include('heatmap-graphic.inc');?></div>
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
