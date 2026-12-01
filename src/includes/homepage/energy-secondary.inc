<div class="ee-tray ee-guide-secondary">
    <div class="tray-col tray-title">
        Secondary sources
    </div>
    <div class="tray-col">
        <div class="tray-item" id="item-electricity">
			<span class="ico energy-electricity"></span>
			<span>Electricity</span>
        </div>
        <div class="tray-item" id="item-hydrogen">
			<span class="ico energy-hydrogen"></span>
			<span>Hydrogen</span>
        </div>
		<div class="tray-display" id="d-item-electricity">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('electricity/includes/sidenav.inc') ? include('electricity/includes/sidenav.inc') : include('../electricity/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-hydrogen">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('hydrogen/includes/sidenav.inc') ? include('hydrogen/includes/sidenav.inc') : include('../hydrogen/includes/sidenav.inc');?>
		</div>
    </div>
</div>
