<div class="ee-tray ee-guide-renewable">
    <div class="tray-col tray-title">
        Renewable sources
    </div>
    <div class="tray-col">
        <div class="tray-item" id="item-renewable">
			<span class="ico energy-renewable"></span>
			<span>Renewable energy</span>
        </div>
        <div class="tray-item"  id="item-hydropower">
			<span class="ico energy-hydropower"></span>
			<span>Hydropower</span>
        </div>
        <div class="tray-item"  id="item-biomass">
			<span class="ico energy-biomass"></span>
			<span>Biomass</span>
        </div>
        <div class="tray-item"  id="item-biofuel">
			<span class="ico energy-biofuel"></span>
			<span>Biofuels</span>
        </div>
		<div class="tray-display" id="d-item-renewable">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
			<?php is_file('renewable-sources/includes/sidenav.inc') ? include('renewable-sources/includes/sidenav.inc') : include('../renewable-sources/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-hydropower">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('hydropower/includes/sidenav.inc') ? include('hydropower/includes/sidenav.inc') : include('../hydropower/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-biomass">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('biomass/includes/sidenav.inc') ? include('biomass/includes/sidenav.inc') : include('../biomass/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-biofuel">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('biofuels/includes/sidenav.inc') ? include('biofuels/includes/sidenav.inc') : include('../biofuels/includes/sidenav.inc');?>
		</div>
        <div class="tray-item"  id="item-wind">
			<span class="ico energy-wind"></span>
			<span>Wind</span>
        </div>
        <div class="tray-item"  id="item-geothermal">
			<span class="ico energy-geothermal"></span>
			<span>Geothermal</span>
        </div>
        <div class="tray-item"  id="item-solar">
			<span class="ico energy-solar"></span>
			<span>Solar</span>
        </div>

		<div class="tray-display" id="d-item-wind">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('wind/includes/sidenav.inc') ? include('wind/includes/sidenav.inc') : include('../wind/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-geothermal">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('geothermal/includes/sidenav.inc') ? include('geothermal/includes/sidenav.inc') : include('../geothermal/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-solar">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('solar/includes/sidenav.inc') ? include('solar/includes/sidenav.inc') : include('../solar/includes/sidenav.inc');?>
		</div>
    </div>
</div>
