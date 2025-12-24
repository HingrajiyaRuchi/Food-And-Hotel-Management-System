-- Migration: Enforce reservation_date <= CURRENT_DATE() + 3 MONTHS
-- Run this once on your database to add a check constraint ensuring reservation dates are not more than 3 months in the future.

-- Adds a max-date check. If your MySQL does not support CHECK constraints, skip this migration; the API already enforces the limit.

ALTER TABLE reservations
  ADD CONSTRAINT chk_reservation_date_max CHECK (reservation_date <= DATE_ADD(CURRENT_DATE(), INTERVAL 3 MONTH));

-- Note: Some MySQL/MariaDB versions may ignore CHECK constraints or not support adding them. If the ALTER TABLE fails, rely on the API-level validation in api.php which enforces this rule.
