<?php
  //Chart title
	$chartTitle = 'U.S. primary energy consumption by energy source, 2023';

	//Pie and bar totals
	$pieTotal = 'total = 93.59 quadrillion'; //British thermal units (Btu) line added automatically
	$barTotal = 'total = 8.24 quadrillion British thermal units';

	// Data Source Notation
	
	$sourceNote1 = 'Data source: U.S. Energy Information Administration, <tspan font-style="italic">Monthly Energy Review</tspan>,  Table 1.3 and 10.1,'; //split into two lines because it's too long for one line
	$sourceNote2 = 'April 2024, preliminary data';
	$footnote = 'Note: Sum of components may not equal 100% because of independent rounding.';
	//source note must include the tspan around the publication name in order to add italics in SVG

	// 5 Part Pie Chart Calculations
	$renewableSlice = 9; //value with the breakdown
	$nuclearSlice = 9;
	$coalSlice = 9;
	$naturalGasSlice = 36;
	$petroleumSlice = 38;

	//Bar chart values
	$geothermal = 1;
	$solar = 11;
	$hydroelectric = 10;
	$wind = 18;
	$biomassWaste = 5;
	$biofuels = 32;
	$wood = 23;
	$biomassTotal = 60;


	//DO NOT EDIT BELOW THIS POINT///////////////////////////////////////////////////////////////////

	$sliceTotal = $renewableSlice + $nuclearSlice + $coalSlice + $naturalGasSlice + $petroleumSlice;
	$roundingFix = 0;

	if ($sliceTotal < 100) {
		$roundingFix = 100 - $sliceTotal;
	}

	$renewableSlicePosition = ($renewableSlice / 2); //slice positioning for rotation
	$naturalGasSlicePosition = (($renewableSlicePosition) -($renewableSlice));
	$petroleumSlicePosition = (($renewableSlicePosition) -($renewableSlice) - ($naturalGasSlice) - ($roundingFix));
	$nuclearSlicePosition = (($renewableSlicePosition) - ($renewableSlice) - ($naturalGasSlice) - ($roundingFix) - ($petroleumSlice));
	$coalSlicePosition = (($renewableSlicePosition) -($renewableSlice) - ($naturalGasSlice)  - ($roundingFix)- ($petroleumSlice) - ($nuclearSlice));


	$geothermalBar = 0;
	$solarBar = $geothermal;
	$hydroelectricBar = $solarBar + $solar;
	$windBar = $hydroelectricBar + $hydroelectric;
	$biomassWasteBar = $windBar + $wind;
	$biofuelsBar = $biomassWasteBar + $biomassWaste;
	$woodBar = $biofuelsBar + $biofuels;

	$spacing = 2;

	$geothermalLabel = $spacing;
	$solarLabel = $solarBar + ($solar / 2) + $spacing;
	$hydroelectricLabel = $hydroelectricBar + ($hydroelectric / 2) + $spacing;
	$windLabel = $windBar + ($wind / 2) + $spacing;
	$biomassWasteLabel = $biomassWasteBar + ($biomassWaste / 2) + $spacing;
	$biofuelsLabel = $biofuelsBar + ($biofuels / 2) + $spacing;
	$woodLabel = $woodBar + ($wood / 2) + $spacing;

?>

<div class="svg-container">
    <button type="button" title="Download" name="button" class="svg-image-download">
		<span>Download image</span><span class="ico download"></span>
	</button>
	<svg id="energy-consumption-by-source" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 667 480">
		<?php include('../includes/svg-styles.inc');?>
		<text x="0" y="20" font-size="24" fill="#333333" font-weight="bold"><?=$chartTitle ?></text>

		<text font-size="16" fill="#333333" x="0" y="50">
			<tspan x="0" dy="0"><?=$pieTotal ?></tspan>
			<tspan x="0" dy="18">British thermal units</tspan>
		</text>

		<text font-size="16" fill="#333333" x="50%" y="50"><?=$barTotal ?></text>

		<svg width="75%" height="75%" x="42%" y="80" viewBox="0 0 160 100">
			<g>
				<line x1="0" y1="<?=($woodBar + $wood)/2 ?>" x2="30" y2="0" stroke="#ccc" stroke-width=".5" />
				<line x1="0" y1="<?=($woodBar + $wood)/2 ?>" x2="30" y2="<?=$woodBar + $wood ?>" stroke="#ccc" stroke-width=".5" />
			</g>
			<g>
				<rect x="30" y="<?=$geothermalBar ?>%" width="20" height="<?=$geothermal ?>%" fill="#cc8f96" />
				<rect x="30" y="<?=$solarBar ?>%" width="20" height="<?=$solar ?>%" fill="#ffe381" />
				<rect x="30" y="<?=$windBar ?>%" width="20" height="<?=$wind ?>%" fill="#a6c68e" />
				<rect x="30" y="<?=$biomassWasteBar ?>%" width="20" height="<?=$biomassWaste ?>%" fill="#e5e2eb" />
				<rect x="30" y="<?=$biofuelsBar ?>%" width="20" height="<?=$biofuels ?>%" fill="#c2bbd0" />
				<rect x="30" y="<?=$woodBar ?>%" width="20" height="<?=$wood ?>%" fill="#7d6d9b" />
				<rect x="30" y="<?=$hydroelectricBar ?>%" width="20" height="<?=$hydroelectric ?>%" fill="#73c5e9" />

				<text text-anchor="start" font-size="4" fill="#333333">
					<tspan x="54" y="<?=$geothermalLabel ?>%" fill="#333" ><?=$geothermal ?>% - geothermal</tspan>
					<tspan x="54" y="<?=$solarLabel ?>%"  ><?=$solar ?>% - solar</tspan>
					<tspan x="54" y="<?=$windLabel ?>%"  ><?=$wind ?>% - wind</tspan>
					<tspan x="54" y="<?=$biomassWasteLabel ?>%"  ><?=$biomassWaste ?>% - biomass waste</tspan>
					<tspan x="54" y="<?=$biofuelsLabel ?>%"  ><?=$biofuels ?>% - biofuels</tspan>
					<tspan x="54" y="<?=$woodLabel ?>%"  ><?=$wood ?>% - wood</tspan>
					<tspan x="54" y="<?=$hydroelectricLabel ?>%"  ><?=$hydroelectric ?>% - hydroelectric</tspan>
				</text>
				<line x1="91" y1="<?=$biomassWasteBar ?>%" x2="93" y2="<?=$biomassWasteBar ?>%" stroke="#333" stroke-width=".25" />
				<line x1="93" y1="<?=$biomassWasteBar ?>%" x2="93" y2="<?=$woodBar + $wood ?>%" stroke="#333" stroke-width=".25" />
				<line x1="91" y1="<?=$woodBar + $wood ?>%" x2="93" y2="<?=$woodBar + $wood ?>%" stroke="#333" stroke-width=".25" />
				<text y="<?=$biofuelsLabel ?>%" text-anchor="start" font-size="4" fill="#333333">
					<tspan x="95" dy="0"  >biomass</tspan>
					<tspan x="95" dy="4"  ><?=$biomassTotal ?>%</tspan>
				</text>
			</g>
		</svg>

		<svg width="50%" height="100%" x="0" y="100" viewBox="0 0 70 100">
			<circle cx="32" cy="32" r="15.91549430918954" fill="transparent" stroke="#0096d7" stroke-width="31.5" stroke-dasharray="<?=$naturalGasSlice + $roundingFix; ?> <?=100-$naturalGasSlice; ?>" stroke-dashoffset="<?=$naturalGasSlicePosition; ?>"></circle>
			<circle cx="32" cy="32" r="15.91549430918954" fill="transparent" stroke="#a33340" stroke-width="31.5" stroke-dasharray="<?=$petroleumSlice; ?> <?=100-$petroleumSlice + $roundingFix; ?>" stroke-dashoffset="<?=$petroleumSlicePosition; ?>"></circle>
			<circle cx="32" cy="32" r="15.91549430918954" fill="transparent" stroke="#bd732a" stroke-width="31.5" stroke-dasharray="<?=$nuclearSlice; ?> <?=100-$nuclearSlice; ?>" stroke-dashoffset="<?=$nuclearSlicePosition; ?>"></circle>
			<circle cx="32" cy="32" r="15.91549430918954" fill="transparent" stroke="#707070" stroke-width="31.5" stroke-dasharray="<?=$coalSlice; ?> <?=100-$coalSlice; ?>" stroke-dashoffset="<?=$coalSlicePosition; ?>"></circle>
			<circle cx="32" cy="32" r="15.91549430918954" fill="transparent" stroke="#ffffff" stroke-width="31.5" stroke-dasharray="<?=$renewableSlice; ?> <?=100-$renewableSlice; ?>" stroke-dashoffset="<?=$renewableSlicePosition; ?>"></circle>
			<circle cx="36" cy="32" r="15.91549430918954" fill="transparent" stroke="#5d9732" stroke-width="31.5" stroke-dasharray="<?=$renewableSlice; ?> <?=100-$renewableSlice; ?>" stroke-dashoffset="<?=$renewableSlicePosition; ?>"></circle>

			<text font-size="3" fill="#ffffff" font-weight="bold" y="<?=32 + (16 * sin(deg2rad(((-$renewableSlicePosition/2)/100)*360))); ?>" dominant-baseline="hanging" text-anchor="middle">
				<tspan x="<?=32 + (21 * cos(deg2rad(((-$renewableSlicePosition/2)/100)*360))) + 4; ?>">renewable</tspan>
				<tspan x="<?=32 + (21 * cos(deg2rad(((-$renewableSlicePosition/2)/100)*360))) + 4; ?>" dy="3">energy <?=$renewableSlice; ?>%</tspan>
			</text>
			<text font-size="3" fill="#ffffff" font-weight="bold" y="<?=34 + (16 * sin(deg2rad(((($naturalGasSlice/2)+$renewableSlicePosition)/100)*360))); ?>" dominant-baseline="hanging" text-anchor="middle">
				<tspan x="<?=32 + (21 * cos(deg2rad(((($naturalGasSlice/2)+$renewableSlicePosition)/100)*360))); ?>">natural</tspan>
				<tspan x="<?=32 + (21 * cos(deg2rad(((($naturalGasSlice/2)+$renewableSlicePosition)/100)*360))); ?>" dy="3">gas</tspan>
				<tspan x="<?=32 + (21 * cos(deg2rad(((($naturalGasSlice/2)+$renewableSlicePosition)/100)*360))); ?>" dy="4"><?=$naturalGasSlice; ?>%</tspan>
			</text>
			<text font-size="3" fill="#ffffff" font-weight="bold" y="<?=32 + (16 * sin(deg2rad(((($petroleumSlice/2)+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dominant-baseline="hanging" text-anchor="middle">
				<tspan x="<?=32 + (21 * cos(deg2rad(((($petroleumSlice/2)+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="-5">petroleum</tspan>
				<tspan x="<?=32 + (21 * cos(deg2rad(((($petroleumSlice/2)+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="4"><?=$petroleumSlice; ?>%</tspan>
			</text>
			<text font-size="3" fill="#ffffff" font-weight="bold" y="<?=23 + (16 * sin(deg2rad(((($nuclearSlice/2)+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dominant-baseline="baseline" text-anchor="middle">
				<tspan x="<?=33 + (21 * cos(deg2rad(((($nuclearSlice/2)+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="0">nuclear</tspan>
				<tspan x="<?=33 + (21 * cos(deg2rad(((($nuclearSlice/2)+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="3">electric</tspan>
				<tspan x="<?=33 + (21 * cos(deg2rad(((($nuclearSlice/2)+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="3">power</tspan>
				<tspan x="<?=33 + (21 * cos(deg2rad(((($nuclearSlice/2)+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="3"><?=$nuclearSlice; ?>%</tspan>
			</text>
			<text font-size="3" fill="#ffffff" font-weight="bold" y="<?=27 + (16 * sin(deg2rad(((($coalSlice/2)+$nuclearSlice+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dominant-baseline="baseline" text-anchor="middle">
				<tspan x="<?=34 + (21 * cos(deg2rad(((($coalSlice/2)+$nuclearSlice+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>">coal</tspan>
				<tspan x="<?=34 + (21 * cos(deg2rad(((($coalSlice/2)+$nuclearSlice+$petroleumSlice+$naturalGasSlice+$renewableSlicePosition)/100)*360))); ?>" dy="4"><?=$coalSlice; ?>%</tspan>
			</text>
		</svg>

		<svg viewBox="0 0 93.83 75.33" width="6%" y="47%" x="6"><g id="logo-mark"><path d="M72.24,49.16c.03-9.09-4.78-10.82-8.88-11.12-6.77-.5-11.76,3.64-11.76,3.64l3.72,3.8c3.96-3.16,10.64-2.51,11.17,1.62,0,0-5.85,1.32-7.14,1.55-4.07,.86-6.74,1.21-8.87,4.22-1.85,2.92-1.36,7.36,1.36,9.77,3.76,3.35,11.57,3.35,15.48-1.17,0,0,.49,2.54,.83,3.32h5.89c-2.48-5.69-1.82-11.8-1.8-15.64Zm-5.74,4.09c-.33,2.67-2.12,5.9-7.01,6.53-3.01,.39-5.88-1.57-4.38-4.35,.47-.86,1.55-1.53,2.96-1.73,.87-.12,1.82-.22,2.83-.4,2.21-.36,4.35-.78,5.6-1.26,0,0,.04,.91,0,1.21Z" fill="#333333"/><path d="M34.19,51.67c.08-7.81-4.22-13.36-12.04-13.33-7.64-.09-12.29,5.81-12.18,13.35,0,4.03,1.14,7.27,3.42,9.7,2.87,3.29,8.32,4.32,12.72,3.22,3.17-.76,5.65-2.92,7.45-5.64l-4.97-2.74c-3.7,6.17-12.21,4.03-12.54-3.18h18.1l.03-1.38Zm-17.74-3.4c1.37-6.07,10.45-6.37,11.73,0h-11.73Z" fill="#333333"/><path d="M68.5,21.27c-10.22-5.75-26.65-5.03-57.03,11.95-1.66,.93-1.68,.41-1.28-.06,2.11-2.52,29.24-24.8,53.31-22.69,7.03,.62,19.52,4.69,21.61,18.25,2.08,13.54-4.07,21.51-5.93,21.94,2.45-9.44,.87-22.89-10.69-29.39Z" fill="#019eda"/><path d="M38.97,40.86v23.93h5.85v-23.93h-5.85Z" fill="#333333"/><circle cx="41.9" cy="33.45" r="3.78" fill="#333333"/></g></svg>
		<text  y="92.8%" text-anchor="start" font-size="14" fill="#333333">
			<tspan x="8%" dy="0"><?=$sourceNote1?></tspan>
			<tspan x="8%" dy="3.25%"><?=$sourceNote2?></tspan>
			<tspan x="8%" dy="3.25%"><?=$footnote?></tspan>
		</text>
	</svg>
</div>
