-- Migration: Enforce reservation_date >= CURRENT_DATE()
-- Run this once on your database to add a check constraint ensuring reservation dates are not in the past.

-- MySQL 8+ supports ADD CONSTRAINT CHECK. If your MySQL version doesn't, please enforce this validation in application logic (api.php already enforces it).

ALTER TABLE reservations
  ADD CONSTRAINT chk_reservation_date CHECK (reservation_date >= CURRENT_DATE());

-- If your MySQL does not support ADD CONSTRAINT CHECK, skip this migration. The API-level validation will still prevent past dates.
