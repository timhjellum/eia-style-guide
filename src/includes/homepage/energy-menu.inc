<?php
	//the following if statements add a wrapper around the content
	//on article pages so the menu will work there as a modal
?>

<?php if ( $pageSection != 'Home') {?><div id="eeMenu" class="ee-content eeMenu" style="display:none"><?php } ?>
	<?php include('energy-main.inc');?>
	<?php include('energy-non-renewable.inc');?>
	<?php include('energy-renewable.inc');?>
	<?php include('energy-secondary.inc');?>
<?php if ( $pageSection != 'Home') {?></div><?php } ?>
