require('es6-shim');
require('es7-shim');
//Used for IE to export svg to png
require('blueimp-canvas-to-blob');

window.proj4 = require('proj4');
const Highcharts = require('highcharts');
window.Highcharts = Highcharts;
require('highcharts/modules/data')(Highcharts);
require('highcharts/modules/exporting')(Highcharts);
require('highcharts/modules/map')(Highcharts);
require('highcharts/modules/accessibility')(Highcharts);
require('eia-highcharts-modules/eia-theme')(Highcharts);
require('highcharts/highcharts-more')(Highcharts);


const usAllTopo = require('@highcharts/map-collection/countries/us/us-all.topo.json');
const usSmallTopo = require('@highcharts/map-collection/countries/us/custom/us-small.topo.json');
const usSmallWithOffshoreGeo = require("eia-highcharts-modules/maps/us-small-with-offshore.geo.json");

const ENERGY_CALCULATOR = require('./energy_calculator');
// #coalCalculator is unique to the calculator page, so the ENERGY_CACLULATOR functionality will only work there
if (document.getElementById('coalCalculator') !== null) ENERGY_CALCULATOR();

// Use UTC Dates with highcharts to avoid locality issues with dates
Highcharts.setOptions({
    global: {
        useUTC: true
    },
    time: {
        useUTC: true
    },
    lang: {
        thousandsSep: ','
    }
});

// Make this case insensitive by lower casing everything
const href = window.location.href.toLowerCase();
const baseHref = $('base').attr('href').toLowerCase();

const appPath = window.location.href.substring(0, href.lastIndexOf(baseHref) + baseHref.length);

const exportSVG = require('./svgExport');

//Engery and the environment
const greenhouse_gas_emissions_by_gas = require('../energy-and-the-environment/charts/greenhouse-gas-emissions-by-gas');
greenhouse_gas_emissions_by_gas(Highcharts, appPath);

const carbon_dioxide_emissions_by_major_fuel_type = require('../energy-and-the-environment/charts/carbon-dioxide-emissions-by-major-fuel-type');
carbon_dioxide_emissions_by_major_fuel_type(Highcharts, appPath);

const major_fuel_energy_sources = require('../energy-and-the-environment/charts/major-fuel-energy-sources');
major_fuel_energy_sources(Highcharts, appPath);

const ENERGY_END_USE_SECTOR = require('../energy-and-the-environment/charts/energy-end-use-sector');
ENERGY_END_USE_SECTOR(Highcharts, appPath);

const CARBON_DIOXIDE_END_USE = require('../energy-and-the-environment/charts/carbon-dioxide-end-use');
CARBON_DIOXIDE_END_USE(Highcharts, appPath);

const WORLD_CARBON_DIOXIDE_EMISSIONS = require('../energy-and-the-environment/charts/world-carbon-dioxide-emissions');
WORLD_CARBON_DIOXIDE_EMISSIONS(Highcharts, appPath);


//Biomass
const total_msw_generation_by_type_of_waste = require('../biomass/charts/total-msw-generation-by-type-of-waste');
total_msw_generation_by_type_of_waste(Highcharts, appPath);

const management_of_msw_us = require('../biomass/charts/management-of-msw-us');
management_of_msw_us(Highcharts, appPath);

const PERCENT_WASTE_BURNED = require('../biomass/charts/percent-waste-burned');
PERCENT_WASTE_BURNED(Highcharts, appPath);

//Biofuels: Ethanol and Biodiesel
const biofuels_trade_by_type = require('../biofuels/charts/biofuels-trade-by-type');
biofuels_trade_by_type(Highcharts, appPath);

const biofuels_consumption_major_type = require('../biofuels/charts/biofuels-consumption-major-type');
biofuels_consumption_major_type(Highcharts, appPath);

const biofuels_production_major_type = require('../biofuels/charts/biofuels-production-major-type');
biofuels_production_major_type(Highcharts, appPath);

const biodiesel_renewdiesel_other_consumption = require('../biofuels/charts/biodiesel-renewdiesel-other-consumption');
biodiesel_renewdiesel_other_consumption(Highcharts, appPath);

const biodiesel_renewdiesel_other_production = require('../biofuels/charts/biodiesel-renewdiesel-other-production');
biodiesel_renewdiesel_other_production(Highcharts, appPath);

const us_biodiesel_consumption = require('../biofuels/charts/us-biodiesel-consumption');
us_biodiesel_consumption(Highcharts, appPath);

const feedstock_inputs_biodiesel_production = require('../biofuels/charts/feedstock-inputs-biodiesel-production');
feedstock_inputs_biodiesel_production(Highcharts, appPath);

const feedstocks_for_biofuels_production = require('../biofuels/charts/feedstocks-for-biofuels-production');
feedstocks_for_biofuels_production(Highcharts, appPath);

const FUEL_ETHANOL_MOTOR_GASOLINE = require('../biofuels/charts/fuel-ethanol-motor-gasoline');
FUEL_ETHANOL_MOTOR_GASOLINE(Highcharts, appPath);

const ethanol_supply_production_states = require('../biofuels/charts/ethanol-supply-production-states');
ethanol_supply_production_states(Highcharts, appPath);


//Diesel-fuels
const CRUDE_RETAIL_PRICES = require('../diesel-fuel/charts/crude-retail-prices');
CRUDE_RETAIL_PRICES(Highcharts, appPath);


// HGL
const PRODUCTION_BY_SOURCE = require('../hydrocarbon-gas-liquids/charts/production-by-source');
PRODUCTION_BY_SOURCE(Highcharts, appPath);

const CONSUMPTION_BY_TYPE = require('../hydrocarbon-gas-liquids/charts/consumption-by-type');
CONSUMPTION_BY_TYPE(Highcharts, appPath);

const productionByType = require('../hydrocarbon-gas-liquids/charts/production-by-type');
productionByType(Highcharts, appPath);

const supplyDisposition = require('../hydrocarbon-gas-liquids/charts/supply-disposition');
supplyDisposition(Highcharts, appPath);

const spotPrices = require('../hydrocarbon-gas-liquids/charts/spot-prices.js');
spotPrices(Highcharts, appPath);

const CONSUMPTION_BY_END_USE_SECTOR = require('../hydrocarbon-gas-liquids/charts/consumption-by-end-use-sector');
CONSUMPTION_BY_END_USE_SECTOR(Highcharts, appPath);

const PRODUCTION_NATURAL_GAS_PROCESSING = require('../hydrocarbon-gas-liquids/charts/production-natural-gas-processing');
PRODUCTION_NATURAL_GAS_PROCESSING(Highcharts, appPath);

const EXPORTS_BY_TYPE = require('../hydrocarbon-gas-liquids/charts/exports-by-type');
EXPORTS_BY_TYPE(Highcharts, appPath);

const PRODUCTION_FROM_PETROLEUM_REFINING = require('../hydrocarbon-gas-liquids/charts/production-from-petroleum-refining');
PRODUCTION_FROM_PETROLEUM_REFINING(Highcharts, appPath);

const propane_production_by_source = require('../hydrocarbon-gas-liquids/charts/propane-production-by-source');
propane_production_by_source(Highcharts, appPath);

const propane_by_regionofentry = require('../hydrocarbon-gas-liquids/charts/propane-by-regionofentry');
propane_by_regionofentry(Highcharts, appPath);

const propane_consumption_by_end_use_sector = require('../hydrocarbon-gas-liquids/charts/propane-consumption-by-end-use-sector');
propane_consumption_by_end_use_sector(Highcharts, appPath);

const residential_propane_consumption_by_census_region = require('../hydrocarbon-gas-liquids/charts/residential-propane-consumption-by-census-region');
residential_propane_consumption_by_census_region(Highcharts, appPath);

const PROPANE_PRICES_BY_REGION = require('../hydrocarbon-gas-liquids/charts/propane-prices-by-region');
PROPANE_PRICES_BY_REGION(Highcharts, appPath);

const residential_propane_consumption_by_end_use = require('../hydrocarbon-gas-liquids/charts/residential-propane-consumption-by-end-use');
residential_propane_consumption_by_end_use(Highcharts, appPath);

const propane_prices = require('../hydrocarbon-gas-liquids/charts/propane-prices');
propane_prices(Highcharts, appPath);

//Oil and Petroleum Products
const TOP_OIL_COUNTRIES = require('../oil-and-petroleum-products/charts/top-oil-countries');
TOP_OIL_COUNTRIES(Highcharts, appPath);

const PETROLEUM_IMPORTS = require('../oil-and-petroleum-products/charts/petroleum-imports');
PETROLEUM_IMPORTS(Highcharts, appPath);

const PETROLEUM_CONSUMPTION = require('../oil-and-petroleum-products/charts/petroleum-consumption');
PETROLEUM_CONSUMPTION(Highcharts, appPath);

const REFINER_AQUISITION_COST = require('../oil-and-petroleum-products/charts/refiner-acquisition-cost');
REFINER_AQUISITION_COST(Highcharts, appPath);

const top_crude_oil_producing_states = require('../oil-and-petroleum-products/charts/top-crude-oil-producing-states');
top_crude_oil_producing_states(Highcharts, usAllTopo, appPath);

const REFINER_BLENDER_NET_PRODUCTION = require('../oil-and-petroleum-products/charts/refiner-blender-net-production');
REFINER_BLENDER_NET_PRODUCTION(Highcharts, appPath);

const net_imports_petroleum_shares_consumption = require('../oil-and-petroleum-products/charts/net-imports-petroleum-shares-consumption');
net_imports_petroleum_shares_consumption(Highcharts, appPath);

const refiner_blender_netinput_by_type_share_total = require('../oil-and-petroleum-products/charts/refiner-blender-netinput-by-type-share-total');
refiner_blender_netinput_by_type_share_total(Highcharts, appPath);

const crude_oil_production = require("../oil-and-petroleum-products/charts/crude-oil-production");
crude_oil_production(Highcharts, usSmallWithOffshoreGeo, appPath);

const net_petroleum_imports_by_type = require("../oil-and-petroleum-products/charts/net-petroleum-imports-by-type");
net_petroleum_imports_by_type(Highcharts, appPath);

//Gasoline
const annual_regular_grade_gasoline_prices = require("../gasoline/charts/annual-regular-grade-gasoline-prices");
annual_regular_grade_gasoline_prices(Highcharts, appPath);

const AVERAGE_MONTHLY_PRICES = require("../gasoline/charts/average-monthly-prices");
AVERAGE_MONTHLY_PRICES(Highcharts, appPath);

const regular_grade_gasoline_demand_retail_price = require("../gasoline/charts/regular-grade-gasoline-demand-retail-price");
regular_grade_gasoline_demand_retail_price(Highcharts, appPath);

const us_gasoline_stocks = require("../gasoline/charts/us-gasoline-stocks");
us_gasoline_stocks(Highcharts, appPath);

//Heating oil
const heating_oil_sales_by_census = require("../heating-oil/charts/heating-oil-sales-by-census");
heating_oil_sales_by_census(Highcharts, appPath);

const MAJOR_PRICE_COMPONENTS = require('../heating-oil/charts/major-price-components');
MAJOR_PRICE_COMPONENTS(Highcharts, appPath);

const AVERAGE_MONTHLY_HEATING_CRUDE = require('../heating-oil/charts/average-monthly-heating-crude');
AVERAGE_MONTHLY_HEATING_CRUDE(Highcharts, appPath);

const use_of_heating_oil = require('../heating-oil/charts/use-of-heating-oil');
use_of_heating_oil(Highcharts, usSmallTopo, appPath);

//coal
const annual_prices_delivered_end_use_sectors = require("../coal/charts/annual-prices-delivered-end-use-sectors");
annual_prices_delivered_end_use_sectors(Highcharts, appPath);

const reserves_by_type_mining_method = require("../coal/charts/reserves-by-type-mining-method");
reserves_by_type_mining_method(Highcharts, appPath);

const coal_consumption_by_major_end_users = require("../coal/charts/coal-consumption-by-major-end-users");
coal_consumption_by_major_end_users(Highcharts, appPath);

const coal_imports_exports = require("../coal/charts/coal-imports-exports");
coal_imports_exports(Highcharts, appPath);

const coal_production_consumption_net_exports = require("../coal/charts/coal-production-consumption-net-exports");
coal_production_consumption_net_exports(Highcharts, appPath);

const TOP_COAL_STATES = require("../coal/charts/top-coal-states");
TOP_COAL_STATES(Highcharts, usAllTopo, appPath);

//Natural Gas
const average_wellhead_citygate_residential_prices = require("../natural-gas/charts/average-wellhead-citygate-residential-prices");
average_wellhead_citygate_residential_prices(Highcharts, appPath);

const customer_choice_program = require("../natural-gas/charts/customer-choice-program");
customer_choice_program(Highcharts, appPath);

const nat_gas_consumption_by_sector = require("../natural-gas/charts/nat-gas-consumption-by-sector");
nat_gas_consumption_by_sector(Highcharts, appPath);

const total_natgas_proved_reserves = require("../natural-gas/charts/total-natgas-proved-reserves");
total_natgas_proved_reserves(Highcharts, appPath);

const lng_imports_exports = require("../natural-gas/charts/lng-imports-exports");
lng_imports_exports(Highcharts, appPath);

const ng_consumption_dryprod_netimports = require("../natural-gas/charts/ng-consumption-dryprod-netimports");
ng_consumption_dryprod_netimports(Highcharts, appPath);

const natgas_imports_exports_netimports = require("../natural-gas/charts/natgas-imports-exports-netimports");
natgas_imports_exports_netimports(Highcharts, appPath);

const MONTHLY_SHALE_PRODUCTION = require("../natural-gas/charts/monthly-shale-production");
MONTHLY_SHALE_PRODUCTION(Highcharts, appPath);

const comsumption_by_sector_area_chart = require("../natural-gas/charts/comsumption-by-sector-area-chart");
comsumption_by_sector_area_chart(Highcharts, appPath);

const MONTHLY_DRY_CITYGATE = require("../natural-gas/charts/monthly-dry-citygate");
MONTHLY_DRY_CITYGATE(Highcharts, appPath);

const top_nat_gas_producing_states = require("../natural-gas/charts/top-nat-gas-producing-states");
top_nat_gas_producing_states(Highcharts, usSmallWithOffshoreGeo, appPath);

const average_annual_residential_natgas_prices_by_state = require("../natural-gas/charts/average-annual-residential-natgas-prices-by-state");
average_annual_residential_natgas_prices_by_state(Highcharts, usSmallTopo, appPath);

const natgas_proved_reserves_by_statearea = require("../natural-gas/charts/natgas-proved-reserves-by-statearea");
natgas_proved_reserves_by_statearea(Highcharts, usSmallWithOffshoreGeo, appPath);

const dry_natgas_production_by_source_refcase = require('../natural-gas/charts/dry-natgas-production-by-source-refcase');
dry_natgas_production_by_source_refcase(Highcharts, appPath);

//solar
const utility_scale_generation = require("../solar/charts/utility-scale-generation");
utility_scale_generation(Highcharts, usSmallTopo, appPath);

const small_scale_photovoltaic_generation = require("../solar/charts/small-scale-photovoltaic-generation");
small_scale_photovoltaic_generation(Highcharts, usSmallTopo, appPath);

//Renewable Resource renewable-energy-consumption-major-sources
const renewable_energy_consumption_major_sources = require("../renewable-sources/charts/renewable-energy-consumption-major-sources");
renewable_energy_consumption_major_sources(Highcharts, appPath);

const PORTFOLIO_STANDARDS_AND_GOALS = require("../renewable-sources/charts/portfolio-standards-and-goals");
PORTFOLIO_STANDARDS_AND_GOALS(Highcharts, usSmallTopo, appPath);

//Use of energy
const motor_gasoline_consumption_trans_light_fuel = require("../use-of-energy/charts/motor-gasoline-consumption-trans-light-fuel");
motor_gasoline_consumption_trans_light_fuel(Highcharts, appPath);

const transportation_energy_source_fuels = require("../use-of-energy/charts/transportation-energy-source-fuels");
transportation_energy_source_fuels(Highcharts, appPath);

const us_energy_used_for_transportation = require("../use-of-energy/charts/us-energy-used-for-transportation");
us_energy_used_for_transportation(Highcharts, appPath);

const total_energy_consumption_by_end_use_sector = require("../use-of-energy/charts/total-energy-consumption-by-end-use-sector");
total_energy_consumption_by_end_use_sector(Highcharts, appPath);

const industrial_sector_energy_use_by_source = require("../use-of-energy/charts/industrial-sector-energy-use-by-source");
industrial_sector_energy_use_by_source(Highcharts, appPath);

const industrial_sector_energy_consumption_by_type_industry = require("../use-of-energy/charts/industrial-sector-energy-consumption-by-type-industry");
industrial_sector_energy_consumption_by_type_industry(Highcharts, appPath);

const CONSUMPTION_BY_SOURCE = require("../use-of-energy/charts/residential-energy-consumption-by-source");
CONSUMPTION_BY_SOURCE(Highcharts, appPath);

const TRANSPORTATION_BY_TYPE = require("../use-of-energy/charts/transportation-by-type");
TRANSPORTATION_BY_TYPE(Highcharts, appPath);

const AIR_CONDITIONING_YEAR_CONSTRUCTED = require("../use-of-energy/charts/air-conditioning-year-constructed");
AIR_CONDITIONING_YEAR_CONSTRUCTED(Highcharts, appPath);

const us_average_by_census_region_selected_years = require("../use-of-energy/charts/us-average-by-census-region-selected-years");
us_average_by_census_region_selected_years(Highcharts, appPath);

const us_households_total_by_census_region = require("../use-of-energy/charts/us-households-total-by-census-region");
us_households_total_by_census_region(Highcharts, appPath);

const CONSUMPTION_HOME_CENSUS_REGION = require("../use-of-energy/charts/consumption-home-census-region");
CONSUMPTION_HOME_CENSUS_REGION(Highcharts, appPath);

const end_use_consumption_by_housing_type = require("../use-of-energy/charts/end-use-consumption-by-housing-type");
end_use_consumption_by_housing_type(Highcharts, appPath);

const residential_site_electricity_consumption_by_enduse = require("../use-of-energy/charts/residential-site-electricity-consumption-by-enduse");
residential_site_electricity_consumption_by_enduse(Highcharts, appPath);

const percentage_of_homes_with_refrigerators_freezers = require("../use-of-energy/charts/percentage-of-homes-with-refrigerators-freezers");
percentage_of_homes_with_refrigerators_freezers(Highcharts, appPath);

const energy_consumption_by_end_use_sectors = require("../use-of-energy/charts/energy-consumption-by-end-use-sectors");
energy_consumption_by_end_use_sectors(Highcharts, appPath);

const energy_consumption_by_end_use_sectors_column = require("../use-of-energy/charts/total-energy-consumption-by-end-use-sector-column");
energy_consumption_by_end_use_sectors_column(Highcharts, appPath);

const total_fuel_consumption_in_manufacturing = require("../use-of-energy/charts/total-fuel-consumption-in-manufacturing");
total_fuel_consumption_in_manufacturing(Highcharts, appPath);

const consumption_of_electricity_has_generally_declined = require("../use-of-energy/charts/consumption-of-electricity-has-generally-declined");
consumption_of_electricity_has_generally_declined(Highcharts, appPath);

const commercial_buildings_by_major_end_uses = require("../use-of-energy/charts/commercial-buildings-by-major-end-uses");
commercial_buildings_by_major_end_uses(Highcharts, appPath);

const major_energy_sources_used_in_commercial_buildings = require("../use-of-energy/charts/major-energy-sources-used-in-commercial-buildings");
major_energy_sources_used_in_commercial_buildings(Highcharts, appPath);

const energy_use_by_type_commercial_building = require("../use-of-energy/charts/energy-use-by-type-commercial-building");
energy_use_by_type_commercial_building(Highcharts, appPath);

const electricity_use_commercial_buildings_by_major_enduse = require("../use-of-energy/charts/electricity-use-commercial-buildings-by-major-enduse");
electricity_use_commercial_buildings_by_major_enduse(Highcharts, appPath);

const commercial_buildings_number = require("../use-of-energy/charts/commercial-buildings-number");
commercial_buildings_number(Highcharts, appPath);

const commercial_buildings_floorspace = require("../use-of-energy/charts/commercial-buildings-floorspace");
commercial_buildings_floorspace(Highcharts, appPath);

const commercial_buildings_fuel_use = require("../use-of-energy/charts/commercial-buildings-fuel-use");
commercial_buildings_fuel_use(Highcharts, appPath);

const commercial_buildings_electricity_natgas_use = require("../use-of-energy/charts/commercial-buildings-electricity-natgas-use");
commercial_buildings_electricity_natgas_use(Highcharts, appPath);

const commercial_buildings_energy_end_use_type = require("../use-of-energy/charts/commercial-buildings-energy-end-use-type");
commercial_buildings_energy_end_use_type(Highcharts, appPath);

const commercial_buildings_energy_use_type = require("../use-of-energy/charts/commercial-buildings-energy-use-type");
commercial_buildings_energy_use_type(Highcharts, appPath);

const commercial_buildings_electricity_end_uses = require("../use-of-energy/charts/commercial-buildings-electricity-end-uses");
commercial_buildings_electricity_end_uses(Highcharts, appPath);

const commercial_buildings_census_region_energy_use_type = require("../use-of-energy/charts/commercial-buildings-census-region-energy-use-type");
commercial_buildings_census_region_energy_use_type(Highcharts, appPath);

const commercial_building_floorspace_by_census_region = require("../use-of-energy/charts/commercial-building-floorspace-by-census-region");
commercial_building_floorspace_by_census_region(Highcharts, appPath);

const commercial_bldgs_intensity_trend = require("../use-of-energy/charts/commercial-bldgs-intensity-trend");
commercial_bldgs_intensity_trend(Highcharts, appPath);

const commercial_buildings_types_intensity = require("../use-of-energy/charts/commercial-buildings-types-intensity");
commercial_buildings_types_intensity(Highcharts, appPath);

const energy_consumption_commercial_buildings_by_census_region = require("../use-of-energy/charts/energy-consumption-commercial-buildings-by-census-region");
energy_consumption_commercial_buildings_by_census_region(Highcharts, appPath);

const energy_indicators_ratio = require("../use-of-energy/charts/energy-indicators-ratio");
energy_indicators_ratio(Highcharts, appPath);

const energy_indicators_index = require("../use-of-energy/charts/energy-indicators-index");
energy_indicators_index(Highcharts, appPath);

const energy_indicators_absolute = require("../use-of-energy/charts/energy-indicators-absolute");
energy_indicators_absolute(Highcharts, appPath);

const ev_cars_projections = require("../use-of-energy/charts/ev-cars-projections");
ev_cars_projections(Highcharts, appPath);

// US Energy Facts
const state_energy_data_system_map = require('../us-energy-facts/charts/state-energy-data-system-map');
state_energy_data_system_map(Highcharts, usSmallTopo, appPath);

const state_energy_profile_map = require('../us-energy-facts/charts/state-energy-profile-map');
state_energy_profile_map(Highcharts, usSmallTopo, appPath);

const ENERGY_PRODUCTION_BY_MAJOR_SOURCES = require("../us-energy-facts/charts/primary-energy-production-by-major-sources");
ENERGY_PRODUCTION_BY_MAJOR_SOURCES(Highcharts, appPath);

const energy_net_imports_by_major_sources_totals = require("../us-energy-facts/charts/energy-net-imports-by-major-sources-totals");
energy_net_imports_by_major_sources_totals(Highcharts, appPath);

const import_exports_primary_energy_overview = require("../us-energy-facts/charts/import-exports-primary-energy-overview");
import_exports_primary_energy_overview(Highcharts, appPath);

const primary_consumption_by_major_source = require("../us-energy-facts/charts/primary-consumption-by-major-source");
primary_consumption_by_major_source(Highcharts, appPath);

const primary_energy_production_by_major_source = require("../us-energy-facts/charts/primary-energy-production-by-major-source-history");
primary_energy_production_by_major_source(Highcharts, appPath);

// Electricity
const GENERATION_CAPACITY_BY_TYPE = require("../electricity/charts/generation-capacity-by-type");
GENERATION_CAPACITY_BY_TYPE(Highcharts, appPath);

const RETAIL_SALES_MAJOR = require("../electricity/charts/retail-sales-major");
RETAIL_SALES_MAJOR(Highcharts, appPath);

const GENERATION_CAPACITY_MAJOR = require("../electricity/charts/generation-capacity-major");
GENERATION_CAPACITY_MAJOR(Highcharts, appPath);

const GENERATING_CAPACITY_MAJOR_SOURCE = require("../electricity/charts/generating-capacity-major-source");
GENERATING_CAPACITY_MAJOR_SOURCE(Highcharts, appPath);

const GENERATION_RENEWABLE_SOURCES = require("../electricity/charts/generation-renewable-sources");
GENERATION_RENEWABLE_SOURCES(Highcharts, appPath);

const GENERATION_MAJOR_SOURCE = require("../electricity/charts/generation-major-source");
GENERATION_MAJOR_SOURCE(Highcharts, appPath);

const electric_storage_psh_gen = require("../electricity/charts/electric-storage-psh-gen");
electric_storage_psh_gen(Highcharts, appPath);

const electric_storage_bess_capacity = require("../electricity/charts/electric-storage-bess-capacity");
electric_storage_bess_capacity(Highcharts, appPath);

const residential_sector_electricity_consumption_by_major_end_uses = require("../electricity/charts/residential-sector-electricity-consumption-by-major-end-uses");
residential_sector_electricity_consumption_by_major_end_uses(Highcharts, appPath);

const RETAIL_MAJOR_SECTORS = require("../electricity/charts/retail-major-sectors");
RETAIL_MAJOR_SECTORS(Highcharts, appPath);

const commercial_sector_electricity_consumption_by_major_end_uses = require("../electricity/charts/commercial-sector-electricity-consumption-by-major-end-uses");
commercial_sector_electricity_consumption_by_major_end_uses(Highcharts, appPath);

const manufacturing_electricity_consumption_by_major_end_uses = require("../electricity/charts/manufacturing-electricity-consumption-by-major-end-uses");
manufacturing_electricity_consumption_by_major_end_uses(Highcharts, appPath);

const major_components_average_price_of_electricity = require("../electricity/charts/major-components-average-price-of-electricity");
major_components_average_price_of_electricity(Highcharts, appPath);


// Nuclear
const GENERATION_CAPACITY_GENERATION = require("../nuclear/charts/generation-capacity-generation");
GENERATION_CAPACITY_GENERATION(Highcharts, appPath);

const sources_of_uranium = require("../nuclear/charts/sources-of-uranium");
sources_of_uranium(Highcharts, appPath);

const available_generating_capacity_annual_basis = require("../nuclear/charts/available-generating-capacity-annual-basis");
available_generating_capacity_annual_basis(Highcharts, appPath);

// Wind
const GENERATION_SHARE_TOTAL = require("../wind/charts/generation-share-total");
GENERATION_SHARE_TOTAL(Highcharts, appPath);

const TOP_WIND_STATES = require("../wind/charts/top-wind-states");
TOP_WIND_STATES(Highcharts, usAllTopo, appPath);

const utility_scale_wind_generation = require("../wind/charts/utility-scale-wind-generation");
utility_scale_wind_generation(Highcharts, usSmallTopo, appPath);

// Hydropower
const GENERATION_SHARE_GENERATION = require("../hydropower/charts/generation-share-generation");
GENERATION_SHARE_GENERATION(Highcharts, appPath);

const TOP_HYDROPOWER_STATES = require("../hydropower/charts/top-hydropower-states");
TOP_HYDROPOWER_STATES(Highcharts, usAllTopo, appPath);

const hydro_generation_by_state = require("../hydropower/charts/hydro-generation-by-state");
hydro_generation_by_state(Highcharts, usSmallTopo, appPath);

//Geothermal
const GEOTHERMAL_ELECTRICITY_GENERATION = require("../geothermal/charts/geothermal-electricity-generation");
GEOTHERMAL_ELECTRICITY_GENERATION(Highcharts, usAllTopo, appPath);



// Toggles class on the clicked main menu item
$('.tray-item').click(function () {
    $(this).toggleClass("active");
    $('#d-' + this.id).toggleClass("active");
    $('.tray-display:not(#d-' + this.id + ')').removeClass("active");
    $('.tray-item:not(#' + this.id + ')').removeClass("active");
});
$('.menu-controls button').click(function () {
    $(this).parents('.active').removeClass("active");
    $('.tray-item').removeClass("active");
});

