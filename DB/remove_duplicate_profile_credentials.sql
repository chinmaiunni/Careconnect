-- For an older CareConnect database only, after taking a database backup.
-- The application reads email and password from tbl_login.
ALTER TABLE tbl_newuser DROP COLUMN user_email, DROP COLUMN user_password;
ALTER TABLE tbl_homenurse DROP COLUMN nurse_email, DROP COLUMN nurse_password;
ALTER TABLE tbl_pharmacy DROP COLUMN pharmacy_email, DROP COLUMN pharmacy_password;
