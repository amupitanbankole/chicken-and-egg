-- Run once on an existing Chicken and Egg database.
-- This updates the three starter products without deleting orders or other data.
UPDATE products
SET price = 5700.00, unit = 'crate',
    description = 'Fresh farm eggs sold by the crate.'
WHERE category = 'eggs' AND name = 'Farm Fresh Eggs';

UPDATE products
SET price = 12000.00, unit = 'kg',
    description = 'Live broilers sold by kilogram. Final weight is confirmed before fulfilment.'
WHERE category = 'live-chicken' AND name = 'Live Broiler Chicken';

UPDATE products
SET price = 5000.00, unit = 'kg',
    description = 'Cleaned and carefully packaged dressed chicken, sold by kilogram.'
WHERE category = 'dressed-chicken' AND name = 'Dressed Chicken';
