-- Migration: Add name column to order_items
-- Run this once on your database to persist menu item names in orders

ALTER TABLE order_items
    ADD COLUMN IF NOT EXISTS name VARCHAR(255) NULL AFTER menu_item_id;

-- If your MySQL version doesn't support ADD COLUMN IF NOT EXISTS, run:
-- ALTER TABLE order_items ADD COLUMN name VARCHAR(255) NULL AFTER menu_item_id;

-- After running this, existing orders will have NULL name. New orders will store name automatically.
