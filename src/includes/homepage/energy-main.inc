<div class="ee-tray ee-guide-top">
    <div class="tray-col">
        <div class="tray-item" id="item-what">
			<span class="ico energy-bubble"></span>
			<span>What is energy?</span>
        </div>
        <div class="tray-item" id="item-units">
			<span class="ico energy-calc"></span>
			<span>Units and conversions</span>
        </div>
        <div class="tray-item" id="item-facts">
			<span class="ico energy-map"></span>
			<span>U.S. energy facts</span>
        </div>
        <div class="tray-item" id="item-use">
			<span class="ico energy-use"></span>
			<span>Use of energy</span>
        </div>
        <div class="tray-item" id="item-environment">
			<span class="ico energy-environment"></span>
			<span>Energy and the environment</span>
        </div>
		<div class="tray-display" id="d-item-what">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('what-is-energy/includes/sidenav.inc') ? include('what-is-energy/includes/sidenav.inc') : include('../what-is-energy/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-units">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('units-and-calculators/includes/sidenav.inc') ? include('units-and-calculators/includes/sidenav.inc') : include('../units-and-calculators/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-facts">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('us-energy-facts/includes/sidenav.inc') ? include('us-energy-facts/includes/sidenav.inc') : include('../us-energy-facts/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-use">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('use-of-energy/includes/sidenav.inc') ? include('use-of-energy/includes/sidenav.inc') : include('../use-of-energy/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-environment">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('energy-and-the-environment/includes/sidenav.inc') ? include('energy-and-the-environment/includes/sidenav.inc') : include('../energy-and-the-environment/includes/sidenav.inc');?>
		</div>
    </div>
</div>
