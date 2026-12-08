-- Run this once on an existing db_careconnect database before using the delivery-area feature.
ALTER TABLE tbl_pharmacy
  ADD COLUMN pharmacy_delivery_areas VARCHAR(255) NOT NULL DEFAULT '' AFTER place_id;

-- Existing pharmacies initially deliver to their registered place.
UPDATE tbl_pharmacy
SET pharmacy_delivery_areas = place_id
WHERE pharmacy_delivery_areas = '';
