<div class="ee-tray ee-guide-non-renewable">
    <div class="tray-col tray-title">
        Nonrenewable sources
    </div>
    <div class="tray-col">
        <div class="tray-item" id="item-oil">
			<span class="ico energy-oilpetro"></span>
			<span>Oil and petroleum products</span>
        </div>
        <div class="tray-item" id="item-gasoline">
			<span class="ico energy-gasoline"></span>
			<span>Gasoline</span>
        </div>
        <div class="tray-item" id="item-diesel">
			<span class="ico energy-diesel"></span>
			<span>Diesel fuel</span>
        </div>
        <div class="tray-item" id="item-heatingoil">
			<span class="ico energy-heatingoil"></span>
			<span>Heating oil</span>
        </div>

<!-- Tray 1 -->

		<div class="tray-display" id="d-item-oil">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('oil-and-petroleum-products/includes/sidenav.inc') ? include('oil-and-petroleum-products/includes/sidenav.inc') : include('../oil-and-petroleum-products/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-gasoline">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('gasoline/includes/sidenav.inc') ? include('gasoline/includes/sidenav.inc') : include('../gasoline/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-diesel">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('diesel-fuel/includes/sidenav.inc') ? include('diesel-fuel/includes/sidenav.inc') : include('../diesel-fuel/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-heatingoil">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('heating-oil/includes/sidenav.inc') ? include('heating-oil/includes/sidenav.inc') : include('../heating-oil/includes/sidenav.inc');?>
		</div>

<!-- End Tray 1 -->

        <div class="tray-item" id="item-hgl">
			<span class="ico energy-hgl"></span>
			<span>Hydrocarbon Gas Liquids</span>
        </div>
        <div class="tray-item" id="item-natgas">
			<span class="ico energy-natural-gas"></span>
			<span>Natural gas</span>
        </div>
        <div class="tray-item" id="item-coal">
			<span class="ico energy-coal"></span>
			<span>Coal</span>
        </div>
        <div class="tray-item" id="item-nuclear">
			<span class="ico energy-nuclear"></span>
			<span>Nuclear</span>
        </div>

<!-- Tray 2 -->
		<div class="tray-display" id="d-item-hgl">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
			<?php is_file('hydrocarbon-gas-liquids/includes/sidenav.inc') ? include('hydrocarbon-gas-liquids/includes/sidenav.inc') : include('../hydrocarbon-gas-liquids/includes/sidenav.inc');
            ?>
		</div>
		<div class="tray-display" id="d-item-natgas">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
			<?php is_file('natural-gas/includes/sidenav.inc') ? include('natural-gas/includes/sidenav.inc') : include('../natural-gas/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-coal">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('coal/includes/sidenav.inc') ? include('coal/includes/sidenav.inc') : include('../coal/includes/sidenav.inc');?>
		</div>
		<div class="tray-display" id="d-item-nuclear">
			<div class="menu-controls"><button><span class="ico close">Close</span></button></div>
            <?php is_file('nuclear/includes/sidenav.inc') ? include('nuclear/includes/sidenav.inc') : include('../nuclear/includes/sidenav.inc');?>
		</div>
<!-- End Tray 2 -->

    </div>
</div>
