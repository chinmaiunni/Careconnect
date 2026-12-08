-- Empty CareConnect schema for a fresh local installation.
-- Import into a new db_careconnect database. No accounts or application records are included.

CREATE TABLE `tbl_admindetails` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(50) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_password` varchar(30) NOT NULL,
  `login_id` int(11) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nurse_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `booking_fordate` varchar(30) NOT NULL,
  `booking_todate` varchar(30) NOT NULL,
  `booking_days` varchar(30) NOT NULL,
  `booking_amount` varchar(30) NOT NULL,
  `booking_advance` varchar(30) NOT NULL DEFAULT '0',
  `package_id` int(11) NOT NULL,
  `booking_status` int(11) NOT NULL,
  PRIMARY KEY (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(30) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nurse_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `complaint_title` varchar(100) NOT NULL,
  `complaint_content` varchar(100) NOT NULL,
  `complaint_reply` varchar(100) NOT NULL,
  `complaint_date` varchar(30) NOT NULL,
  `complaint_status` int(11) NOT NULL,
  PRIMARY KEY (`complaint_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL AUTO_INCREMENT,
  `district_name` varchar(50) NOT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `feedback_rating` int(11) NOT NULL,
  `feedback_content` varchar(100) NOT NULL,
  `feedback_date` varchar(30) NOT NULL,
  PRIMARY KEY (`feedback_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_homenurse` (
  `nurse_id` int(11) NOT NULL AUTO_INCREMENT,
  `nurse_name` varchar(30) NOT NULL,
  `nurse_gender` varchar(30) NOT NULL,
  `nurse_dob` varchar(30) NOT NULL,
  `nurse_doj` varchar(30) NOT NULL,
  `nurse_contact` varchar(30) NOT NULL,
  `nurse_address` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL,
  `nurse_qualification` varchar(50) NOT NULL,
  `nurse_experience` varchar(30) NOT NULL,
  `nurse_proof` varchar(100) NOT NULL,
  `nurse_photo` varchar(100) NOT NULL,
  `nurse_status` int(11) NOT NULL DEFAULT 0,
  `login_id` int(11) NOT NULL,
  PRIMARY KEY (`nurse_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_login` (
  `login_id` int(11) NOT NULL AUTO_INCREMENT,
  `login_email` varchar(50) NOT NULL,
  `login_password` varchar(50) NOT NULL,
  `login_type` varchar(30) NOT NULL,
  PRIMARY KEY (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_newuser` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(30) NOT NULL,
  `user_gender` varchar(30) NOT NULL,
  `user_dob` varchar(30) NOT NULL,
  `user_address` varchar(30) NOT NULL,
  `user_contact` varchar(30) NOT NULL,
  `place_id` int(11) NOT NULL,
  `login_id` int(11) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_package` (
  `package_id` int(11) NOT NULL AUTO_INCREMENT,
  `package_type` varchar(50) NOT NULL,
  PRIMARY KEY (`package_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_pharmacy` (
  `pharmacy_id` int(11) NOT NULL AUTO_INCREMENT,
  `pharmacy_owner` varchar(30) NOT NULL,
  `pharmacy_contact` varchar(30) NOT NULL,
  `pharmacy_name` varchar(30) NOT NULL,
  `pharmacy_license` varchar(30) NOT NULL,
  `place_id` int(11) NOT NULL,
  `pharmacy_delivery_areas` varchar(255) NOT NULL DEFAULT '',
  `pharmacy_address` varchar(100) NOT NULL,
  `pharmacy_photo` varchar(30) NOT NULL,
  `pharmacy_proof` varchar(30) NOT NULL,
  `pharmacy_status` int(11) NOT NULL DEFAULT 0,
  `login_id` int(11) NOT NULL,
  PRIMARY KEY (`pharmacy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_pharmacyrequest` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `pharmacy_id` int(11) NOT NULL,
  `request_medicine` varchar(100) NOT NULL,
  `request_message` varchar(200) NOT NULL,
  `request_prescription` varchar(500) NOT NULL,
  `request_date` varchar(30) NOT NULL,
  `request_amount` varchar(30) NOT NULL,
  `request_reply` varchar(500) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `request_status` int(11) NOT NULL,
  `delivery_otp` varchar(10) NOT NULL,
  PRIMARY KEY (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL AUTO_INCREMENT,
  `place_name` varchar(50) NOT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`place_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_servicecharge` (
  `charge_id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `amount` varchar(30) NOT NULL,
  PRIMARY KEY (`charge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_servicetaken` (
  `servicetaken_id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `nurse_id` int(11) NOT NULL,
  PRIMARY KEY (`servicetaken_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_servicetypes` (
  `service_id` int(11) NOT NULL AUTO_INCREMENT,
  `service_type` varchar(100) NOT NULL,
  PRIMARY KEY (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_shift` (
  `shift_id` int(11) NOT NULL AUTO_INCREMENT,
  `shift_duration` varchar(30) NOT NULL,
  PRIMARY KEY (`shift_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL AUTO_INCREMENT,
  `subcategory_name` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`subcategory_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
