-- Update city indicators sort_order to match user's desired order
-- Run this SQL to update existing records

UPDATE city_indicators SET sort_order = 1 WHERE indicator_key = 'population';
UPDATE city_indicators SET sort_order = 2 WHERE indicator_key = 'export';
UPDATE city_indicators SET sort_order = 3 WHERE indicator_key = 'gdp_per_capita';
UPDATE city_indicators SET sort_order = 4 WHERE indicator_key = 'textile_share';
UPDATE city_indicators SET sort_order = 5 WHERE indicator_key = 'metal_kitchen_share';
UPDATE city_indicators SET sort_order = 6 WHERE indicator_key = 'agricultural_growth';
UPDATE city_indicators SET sort_order = 7 WHERE indicator_key = 'industrial_zones';
UPDATE city_indicators SET sort_order = 8 WHERE indicator_key = 'investment_zone';
UPDATE city_indicators SET sort_order = 9 WHERE indicator_key = 'altitude';
UPDATE city_indicators SET sort_order = 10 WHERE indicator_key = 'gdp';
UPDATE city_indicators SET sort_order = 11 WHERE indicator_key = 'companies';
UPDATE city_indicators SET sort_order = 12 WHERE indicator_key = 'employment';

-- Update values to match user's data
UPDATE city_indicators SET value = 1156163, max_value = 2000000 WHERE indicator_key = 'population';
UPDATE city_indicators SET value = 1270, max_value = 3000 WHERE indicator_key = 'export';
UPDATE city_indicators SET value = 9000, max_value = 15000 WHERE indicator_key = 'gdp_per_capita';
UPDATE city_indicators SET value = 35, max_value = 100 WHERE indicator_key = 'textile_share';
UPDATE city_indicators SET value = 60, max_value = 100 WHERE indicator_key = 'metal_kitchen_share';
UPDATE city_indicators SET value = 20, max_value = 100 WHERE indicator_key = 'agricultural_growth';
UPDATE city_indicators SET value = 5, max_value = 10 WHERE indicator_key = 'industrial_zones';
UPDATE city_indicators SET value = 6, max_value = 6 WHERE indicator_key = 'investment_zone';
UPDATE city_indicators SET value = 568, max_value = 2000 WHERE indicator_key = 'altitude';
UPDATE city_indicators SET value = 8500, max_value = 20000 WHERE indicator_key = 'gdp';
UPDATE city_indicators SET value = 12500, max_value = 50000 WHERE indicator_key = 'companies';
UPDATE city_indicators SET value = 285000, max_value = 1000000 WHERE indicator_key = 'employment';

