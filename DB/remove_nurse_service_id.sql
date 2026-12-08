-- For older CareConnect databases only, after taking a database backup.
-- Nurse services remain in tbl_servicetaken.
ALTER TABLE tbl_homenurse DROP COLUMN service_id;
