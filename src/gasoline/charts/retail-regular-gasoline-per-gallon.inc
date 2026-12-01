<?php

//EDIT THE LABELS, TITLES, AND SOURCE NOTE HERE /////////////////////////////////////////////////
$mainTitle = 'What do we pay per gallon of retail regular grade gasoline?';

$yearRange = '2016&#8211;2025';
$subtitleRange = 'average retail price';
$priceRange = '$2.89/gallon';

//variable for how many decimal places to show
$labelDecimals = 1;

//values for left pump
$refiningRange = 15.0;
$distributionRange = 15.9;
$taxesRange = 17.4;
$crudeRange = 51.7;
//total amount should equal 100. Do not add % symbol.

$yearAnnual = '2025';
$subtitleAnnual = 'average retail price';
$priceAnnual = '$3.10/gallon';

//values for right pump
$refiningAnnual = 14.3;
$distributionAnnual = 17.8;
$taxesAnnual = 16.6;
$crudeAnnual = 51.4;
//total amount should equal 100. Do not add % symbol.

$sourceNote = 'Data source: U.S. Energy Information Administration, <tspan font-style="italic">Gasoline and Diesel Fuel Update</tspan>';
//source note must include the tspan around the publication name in order to add italics in SVG
$sourceNote2 = 'Note: Prices are nominal prices: the prices paid at the time of purchase.';

//DO NOT EDIT BELOW THIS LINE///////////////////////////////////////////////////////////////////

$rectHeight = 478;
$spacing = 4;
$labelSpacing = $spacing + 6;

$stackRangeTotal = $distributionRange + $refiningRange + $taxesRange + $crudeRange;
$stackAnnualTotal = $distributionAnnual + $refiningAnnual + $taxesAnnual + $crudeAnnual;

$roundingRangeFix = 0;
$roundingAnnualFix = 0;

if ($stackRangeTotal !== 100) {
	$roundingRangeFix = 100 - $stackRangeTotal;
}
if ($stackAnnualTotal !== 100) {
	$roundingAnnualFix = 100 - $stackAnnualTotal;
}

// Graphic 1
$heightA = ($refiningRange/100)*$rectHeight;
$heightB = ($distributionRange/100)*$rectHeight;
$heightC = ($taxesRange/100)*$rectHeight;
$heightD = (($crudeRange+$roundingRangeFix)/100)*$rectHeight;

$startingA = 57;
$startingB = ($startingA + $heightA + $spacing); //puts a gap between A and B
$startingC = ($startingB + $heightB + $spacing); //puts a gap between B and C
$startingD = ($startingC + $heightC + $spacing); //puts a gap between C and D

$labelPosA= $startingA + ($heightA/2)+ $labelSpacing;
$labelPosB= $startingB + ($heightB/2)+ $labelSpacing;
$labelPosC= $startingC + ($heightC/2)+ $labelSpacing;
$labelPosD= $startingD + ($heightD/2)+ $labelSpacing;

// Graphic 2
$height2A = ($refiningAnnual/100)*$rectHeight;
$height2B = ($distributionAnnual/100)*$rectHeight;
$height2C = ($taxesAnnual/100)*$rectHeight;
$height2D = (($crudeAnnual+$roundingAnnualFix)/100)*$rectHeight;

$starting2A = 57;
$starting2B = ($starting2A + $height2A + $spacing); //puts a gap between A and B
$starting2C = ($starting2B + $height2B + $spacing); //puts a gap between B and C
$starting2D = ($starting2C + $height2C + $spacing); //puts a gap between C and D

$labelPos2A= $starting2A + ($height2A/2)+ $labelSpacing;
$labelPos2B= $starting2B + ($height2B/2)+ $labelSpacing;
$labelPos2C= $starting2C + ($height2C/2)+ $labelSpacing;
$labelPos2D= $starting2D + ($height2D/2)+ $labelSpacing;

?>
<div class="svg-container">
        <button type="button" title="Download" name="button" class="svg-image-download">
            <span>Download image</span><span class="ico download"></span>
        </button>
        <svg id="diesel-price-per-gallon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 667 480">
			<?php include('../includes/svg-styles.inc');?>
			<text x="50%" y="20" text-anchor="middle" font-size="22" fill="#333333" font-weight="bold"><?=$mainTitle?></text>

			<svg viewBox="0 0 680 320" width="100%" x="1%" y="-4%">
				<text font-size="16" fill="#333333" y="0" text-anchor="middle">
					<tspan x="16%"><?=$yearRange?></tspan>
					<tspan x="16%" dy="18"><?=$subtitleRange?></tspan>
					<tspan x="16%" dy="18"><?=$priceRange?></tspan>
				</text>
				<text font-size="16" fill="#333333" y="0" text-anchor="middle">
					<tspan x="78%"><?=$yearAnnual?></tspan>
					<tspan x="78%" dy="18"><?=$subtitleAnnual?></tspan>
					<tspan x="78%" dy="18"><?=$priceAnnual?></tspan>
				</text>

				<svg viewBox="0 0 480 575" x="-3.4%" y="11%">
					<line x1="0" y1="<?=$labelPosA?>" x2="23%" y2="<?=$labelPosA?>" stroke="#333333" stroke-width="1" />
					<line x1="77%" y1="<?=$labelPosA?>" x2="100%" y2="<?=$labelPosA?>" stroke="#333333" stroke-width="1" />
					<text font-size="32" font-weight="bold" y="<?=$labelPosA - $labelSpacing?>" text-anchor="middle">
						<tspan x="50%" fill="#ffc702">refining costs</tspan>
						<tspan x="50%" dy="30" fill="#ffc702">and profits</tspan>
					</text>
					<line x1="0" y1="<?=$labelPosB?>" x2="25%" y2="<?=$labelPosB?>" stroke="#333333" stroke-width="1" />
					<line x1="75%" y1="<?=$labelPosB?>" x2="100%" y2="<?=$labelPosB?>" stroke="#333333" stroke-width="1" />
					<text font-size="32" font-weight="bold" y="<?=$labelPosB - $labelSpacing?>" text-anchor="middle">
						<tspan x="50%" fill="#5d9732">distribution</tspan>
						<tspan  x="50%" dy="30" fill="#5d9732">and marketing</tspan>
					</text>
					<line x1="0" y1="<?=$labelPosC?>" x2="28%" y2="<?=$labelPosC?>" stroke="#333333" stroke-width="1" />
					<line x1="72%" y1="<?=$labelPosC?>" x2="100%" y2="<?=$labelPosC?>" stroke="#333333" stroke-width="1" />
					<text font-size="32" font-weight="bold" y="<?=$labelPosC - $labelSpacing?>" text-anchor="middle">
						<tspan x="50%" fill="#bd7329">federal and </tspan>
						<tspan x="50%" dy="30" fill="#bd7329">state taxes</tspan>
					</text>
					<line x1="0" y1="<?=$labelPosD - $labelSpacing?>" x2="32%" y2="<?=$labelPosD - $labelSpacing?>" stroke="#333333" stroke-width="1" />
					<line x1="68%" y1="<?=$labelPosD - $labelSpacing?>" x2="100%" y2="<?=$labelPosD - $labelSpacing?>" stroke="#333333" stroke-width="1" />
					<text font-size="32" font-weight="bold" y="<?=$labelPosD?>" text-anchor="middle">
						<tspan x="50%" fill="#189bd7">crude oil</tspan>
					</text>
				</svg>

				<svg viewBox="0 0 370 575" width="35%" x="1%" y="11%">
					<path d="M333.5,244.4s-4.7,134.9,18,188.5-26.1,103.2-30.9,62.6,11.7-167.1,1.3-247.9c0,0-17.2-109.8-26.6-114.8" fill="none" stroke="#333" stroke-miterlimit="10" stroke-width="5"/><path d="M321.9,162.6a13.4,13.4,0,0,0,1.4,3.8c1.4-1.3,8-3.8,10.2-4.1-.7-1.2-1.4-2.4-2.2-3.6h0C330.5,158.3,322.3,162,321.9,162.6Z" fill="#b3b3b3"/><path d="M321.9,162.6a13.4,13.4,0,0,0,1.4,3.8c1.4-1.3,8-3.8,10.2-4.1-.7-1.2-1.4-2.4-2.2-3.6h0C330.5,158.3,322.3,162,321.9,162.6Z" fill="none"/><path d="M323.2,168.1l-.6-.5-.9.8c.2,5.1-2.5,7.9-10.1,14.5a58.4,58.4,0,0,0-3.2,14.2c1.1,1.1,24.8,10,26.3,11s1.5,3.6,1.1,4.8-.6,7.4-6.9,26.9c.8,2,1.5,5.4-3,6.9-.5.8.3,1.3.8,1.3s8.4,2.9,9.1,2.6,2.5-.4,3-1.3,6.6-33.5,7.6-35.3,4.2-1.4,4.9-2.6,2.7-10.6,2.7-10.6.3-1.7.4-2.5l-3-24.1c-.4-3.4-10-2-11.2-4.6A45.9,45.9,0,0,0,336,163h-.6l.2.5-1.9.3a33,33,0,0,0-9.6,3.7Z" fill="#a33340"/><path d="M293.1,117.5c1.1,1.1,18.6,20.2,20.7,24.1s7.4,16.8,8.3,19.3a39,39,0,0,1,7.3-3.1c-1.4-2.6-8.3-18.1-8.7-18.8-2.3-4.5-21.5-25.8-22.3-26.5S292.1,116.5,293.1,117.5Z" fill="#b3b3b3"/><path d="M308.3,197.9a48.7,48.7,0,0,1-2.1,5.3c-.6,1.2-6.9,33.9-6.9,33.9s-1.2,2.9,1.2,3.4,24.4,7.2,24.8,7.1-1-.6.5-1.2,5.3-2.3,2.2-8c.6-.4,1.6-1.9-.6-2s-18.5.9-17.5-.3l12.8-16.3a8.9,8.9,0,0,0,2.2-4.3c.2-1.3,1.6-3.2-1.3-7.3l-2.8-3.6,2.4-.3Zm5.3,8,.8-.2a2.7,2.7,0,0,0,.8,1.9l5,4.6c.6.5,2.2,1.7.6,4.7s-12.8,17-13.6,16.9-1-2.1-.9-3.6,2.5-14.9,3.8-19.7,3.5-4.6,3.5-4.6Z" fill="#58595b"/><path d="M330.3,167.4a.7.7,0,0,0-.1.6v.4l2.9,4,1.2,1.7a6.3,6.3,0,0,0,3.1,1.9,35.8,35.8,0,0,0,6.6,1.9l.2.2,1,.3h.9c1.2.1,2.2.2,2.3,1.9l.5,4.2h.1c.8,5.5,2.2,16.9,2.2,17.6l.2.6.3.2h0c.3.1.5-.1.6-.4h.1c.2-.8-.9-8.5-2.1-17.9l-.6-4.3V180a3.1,3.1,0,0,0-3.3-2.9h-.2l-.6-.2-1.3-.3a35.7,35.7,0,0,1-6.6-1.8c-1.7-.8-1.8-.9-2.3-1.4l-.9-1.4-3.2-4.4c-.1-.2-.2-.3-.4-.3Z" fill="#fff"/><path d="M296.5,52.9a16.2,16.2,0,0,0-16.1-16.1H20.2A16.1,16.1,0,0,0,4.1,52.9h0V544c0,.7.1,1.4.1,2H296.3c.1-.7.1-1.3.2-2Z" fill="#ccc"/><polygon points="4.1 547 4.1 574.2 296.5 574.2 296.5 547 296.3 547 4.2 547 4.1 547" fill="#4f4f4f"/><rect x="19.6" y="53.4" width="261.4" height="492.6" fill="#fff"/>
					 <g id="Layer_1" data-name="Layer 1" x="0">
						<rect x="24" y="<?=$startingA?>" width="253" height="<?=$heightA?>" fill="#ffc702"/>
						<rect x="24" y="<?=$startingB?>" width="253" height="<?=$heightB?>" fill="#5d9732"/>
						<rect x="24" y="<?=$startingC?>" width="253" height="<?=$heightC?>" fill="#bd7329"/>
						<rect x="24" y="<?=$startingD?>" width="253" height="<?=$heightD?>" fill="#189bd7"/>
					</g>
					<text font-size="28" font-weight="bold" fill="#333333" text-anchor="middle">
						<tspan x="150" y="<?=$labelPosA?>"><?=number_format($refiningRange, $labelDecimals)?>%</tspan>
						<tspan x="150" y="<?=$labelPosB?>"><?=number_format($distributionRange, $labelDecimals)?>%</tspan>
						<tspan x="150" y="<?=$labelPosC?>"><?=number_format($taxesRange, $labelDecimals)?>%</tspan>
						<tspan  x="150" y="<?=$labelPosD?>"><?=number_format($crudeRange, $labelDecimals)?>%</tspan>
					</text>
				</svg>

				<svg viewBox="0 0 370 575" width="35%" x="63%" y="11%">
					<path d="M333.5,244.4s-4.7,134.9,18,188.5-26.1,103.2-30.9,62.6,11.7-167.1,1.3-247.9c0,0-17.2-109.8-26.6-114.8" fill="none" stroke="#333" stroke-miterlimit="10" stroke-width="5"/><path d="M321.9,162.6a13.4,13.4,0,0,0,1.4,3.8c1.4-1.3,8-3.8,10.2-4.1-.7-1.2-1.4-2.4-2.2-3.6h0C330.5,158.3,322.3,162,321.9,162.6Z" fill="#b3b3b3"/><path d="M321.9,162.6a13.4,13.4,0,0,0,1.4,3.8c1.4-1.3,8-3.8,10.2-4.1-.7-1.2-1.4-2.4-2.2-3.6h0C330.5,158.3,322.3,162,321.9,162.6Z" fill="none"/><path d="M323.2,168.1l-.6-.5-.9.8c.2,5.1-2.5,7.9-10.1,14.5a58.4,58.4,0,0,0-3.2,14.2c1.1,1.1,24.8,10,26.3,11s1.5,3.6,1.1,4.8-.6,7.4-6.9,26.9c.8,2,1.5,5.4-3,6.9-.5.8.3,1.3.8,1.3s8.4,2.9,9.1,2.6,2.5-.4,3-1.3,6.6-33.5,7.6-35.3,4.2-1.4,4.9-2.6,2.7-10.6,2.7-10.6.3-1.7.4-2.5l-3-24.1c-.4-3.4-10-2-11.2-4.6A45.9,45.9,0,0,0,336,163h-.6l.2.5-1.9.3a33,33,0,0,0-9.6,3.7Z" fill="#a33340"/><path d="M293.1,117.5c1.1,1.1,18.6,20.2,20.7,24.1s7.4,16.8,8.3,19.3a39,39,0,0,1,7.3-3.1c-1.4-2.6-8.3-18.1-8.7-18.8-2.3-4.5-21.5-25.8-22.3-26.5S292.1,116.5,293.1,117.5Z" fill="#b3b3b3"/><path d="M308.3,197.9a48.7,48.7,0,0,1-2.1,5.3c-.6,1.2-6.9,33.9-6.9,33.9s-1.2,2.9,1.2,3.4,24.4,7.2,24.8,7.1-1-.6.5-1.2,5.3-2.3,2.2-8c.6-.4,1.6-1.9-.6-2s-18.5.9-17.5-.3l12.8-16.3a8.9,8.9,0,0,0,2.2-4.3c.2-1.3,1.6-3.2-1.3-7.3l-2.8-3.6,2.4-.3Zm5.3,8,.8-.2a2.7,2.7,0,0,0,.8,1.9l5,4.6c.6.5,2.2,1.7.6,4.7s-12.8,17-13.6,16.9-1-2.1-.9-3.6,2.5-14.9,3.8-19.7,3.5-4.6,3.5-4.6Z" fill="#58595b"/><path d="M330.3,167.4a.7.7,0,0,0-.1.6v.4l2.9,4,1.2,1.7a6.3,6.3,0,0,0,3.1,1.9,35.8,35.8,0,0,0,6.6,1.9l.2.2,1,.3h.9c1.2.1,2.2.2,2.3,1.9l.5,4.2h.1c.8,5.5,2.2,16.9,2.2,17.6l.2.6.3.2h0c.3.1.5-.1.6-.4h.1c.2-.8-.9-8.5-2.1-17.9l-.6-4.3V180a3.1,3.1,0,0,0-3.3-2.9h-.2l-.6-.2-1.3-.3a35.7,35.7,0,0,1-6.6-1.8c-1.7-.8-1.8-.9-2.3-1.4l-.9-1.4-3.2-4.4c-.1-.2-.2-.3-.4-.3Z" fill="#fff"/><path d="M296.5,52.9a16.2,16.2,0,0,0-16.1-16.1H20.2A16.1,16.1,0,0,0,4.1,52.9h0V544c0,.7.1,1.4.1,2H296.3c.1-.7.1-1.3.2-2Z" fill="#ccc"/><polygon points="4.1 547 4.1 574.2 296.5 574.2 296.5 547 296.3 547 4.2 547 4.1 547" fill="#4f4f4f"/><rect x="19.6" y="53.4" width="261.4" height="492.6" fill="#fff"/>
					 <g id="Layer_1" data-name="Layer 1" x="0">
						<rect x="24" y="<?=$starting2A?>" width="253" height="<?=$height2A?>" fill="#ffc702"/>
						<rect x="24" y="<?=$starting2B?>" width="253" height="<?=$height2B?>" fill="#5d9732"/>
						<rect x="24" y="<?=$starting2C?>" width="253" height="<?=$height2C?>" fill="#bd7329"/>
						<rect x="24" y="<?=$starting2D?>" width="253" height="<?=$height2D?>" fill="#189bd7"/>
					</g>
					<text font-size="28" font-weight="bold" fill="#333333" text-anchor="middle">
						<tspan x="150" y="<?=$labelPos2A?>"><?=number_format($refiningAnnual, $labelDecimals)?>%</tspan>
						<tspan x="150" y="<?=$labelPos2B?>"><?=number_format($distributionAnnual, $labelDecimals)?>%</tspan>
						<tspan x="150" y="<?=$labelPos2C?>"><?=number_format($taxesAnnual, $labelDecimals)?>%</tspan>
						<tspan x="150" y="<?=$labelPos2D?>"><?=number_format($crudeAnnual, $labelDecimals)?>%</tspan>
					</text>
				</svg>
			</svg>
			<svg viewBox="0 0 93.83 75.33" width="6%" y="45%" x="6"><g id="logo-mark"><path d="M72.24,49.16c.03-9.09-4.78-10.82-8.88-11.12-6.77-.5-11.76,3.64-11.76,3.64l3.72,3.8c3.96-3.16,10.64-2.51,11.17,1.62,0,0-5.85,1.32-7.14,1.55-4.07,.86-6.74,1.21-8.87,4.22-1.85,2.92-1.36,7.36,1.36,9.77,3.76,3.35,11.57,3.35,15.48-1.17,0,0,.49,2.54,.83,3.32h5.89c-2.48-5.69-1.82-11.8-1.8-15.64Zm-5.74,4.09c-.33,2.67-2.12,5.9-7.01,6.53-3.01,.39-5.88-1.57-4.38-4.35,.47-.86,1.55-1.53,2.96-1.73,.87-.12,1.82-.22,2.83-.4,2.21-.36,4.35-.78,5.6-1.26,0,0,.04,.91,0,1.21Z" fill="#333333"/><path d="M34.19,51.67c.08-7.81-4.22-13.36-12.04-13.33-7.64-.09-12.29,5.81-12.18,13.35,0,4.03,1.14,7.27,3.42,9.7,2.87,3.29,8.32,4.32,12.72,3.22,3.17-.76,5.65-2.92,7.45-5.64l-4.97-2.74c-3.7,6.17-12.21,4.03-12.54-3.18h18.1l.03-1.38Zm-17.74-3.4c1.37-6.07,10.45-6.37,11.73,0h-11.73Z" fill="#333333"/><path d="M68.5,21.27c-10.22-5.75-26.65-5.03-57.03,11.95-1.66,.93-1.68,.41-1.28-.06,2.11-2.52,29.24-24.8,53.31-22.69,7.03,.62,19.52,4.69,21.61,18.25,2.08,13.54-4.07,21.51-5.93,21.94,2.45-9.44,.87-22.89-10.69-29.39Z" fill="#019eda"/><path d="M38.97,40.86v23.93h5.85v-23.93h-5.85Z" fill="#333333"/><circle cx="41.9" cy="33.45" r="3.78" fill="#333333"/></g></svg>
			<text x="8%" y="93.5%" text-anchor="start" font-size="14" fill="#333333"><?=$sourceNote?></text>
			<text x="8%" y="97.5%" text-anchor="start" font-size="14" fill="#333333"><?=$sourceNote2?></text>
        </svg>
</div>
