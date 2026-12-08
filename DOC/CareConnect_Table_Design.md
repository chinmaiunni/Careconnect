# CareConnect Database Table Design

Database Name: `db_careconnect`

Purpose: CareConnect is a home-care service platform that connects users, home nurses, pharmacies, and administrators. The database stores user registration details, nurse and pharmacy approvals, service bookings, medicine requests, complaints, feedback, payments, and health documents.

Note: The SQL dump defines primary keys and auto-increment constraints. It does not define physical foreign-key constraints. Foreign-key references listed below are logical relationships used by the project code.

Report Order Note: Tables are arranged in project report order, not raw database dump order. Core master and workflow tables are listed first; supporting tables such as `tbl_category`, `tbl_subcategory`, and `tbl_shift` are kept near the end.

## 1. tbl_admindetails

Description: Stores administrator login details.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| admin_id | int(11) | Unique admin ID. | Primary Key, Auto Increment, NOT NULL |
| admin_name | varchar(50) | Name of the administrator. | NOT NULL |
| admin_email | varchar(30) | Admin email used for login. | NOT NULL |
| admin_password | varchar(30) | Admin password used for login. | NOT NULL |

## 2. tbl_district

Description: Stores district names used for location selection.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| district_id | int(11) | Unique district ID. | Primary Key, Auto Increment, NOT NULL |
| district_name | varchar(50) | Name of the district. | NOT NULL |

## 3. tbl_place

Description: Stores place names under districts.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| place_id | int(11) | Unique place ID. | Primary Key, Auto Increment, NOT NULL |
| place_name | varchar(50) | Name of the place. | NOT NULL |
| district_id | int(11) | District to which the place belongs. | NOT NULL, Logical FK to tbl_district(district_id) |

## 4. tbl_servicetaken

Description: Stores services selected by each home nurse.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| servicetaken_id | int(11) | Unique service-taken ID. | Primary Key, Auto Increment, NOT NULL |
| service_id | int(11) | Service selected by nurse. | NOT NULL, Logical FK to tbl_servicetypes(service_id) |
| nurse_id | int(11) | Nurse who selected the service. | NOT NULL, Logical FK to tbl_homenurse(nurse_id) |

## 5. tbl_package

Description: Stores booking package types.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| package_id | int(11) | Unique package ID. | Primary Key, Auto Increment, NOT NULL |
| package_type | varchar(50) | Package name/type, such as Daily or Monthly. | NOT NULL |

## 6. tbl_servicetypes

Description: Stores home nursing service types.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| service_id | int(11) | Unique service ID. | Primary Key, Auto Increment, NOT NULL |
| service_type | varchar(100) | Name of the nursing service, such as Elderly Care or Post Surgery Care. | NOT NULL |

## 7. tbl_servicecharge

Description: Stores service charges for each service and package.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| charge_id | int(11) | Unique charge ID. | Primary Key, Auto Increment, NOT NULL |
| service_id | int(11) | Service for which amount is set. | NOT NULL, Logical FK to tbl_servicetypes(service_id) |
| package_id | int(11) | Package for which amount is set. | NOT NULL, Logical FK to tbl_package(package_id) |
| amount | varchar(30) | Service amount for the package. | NOT NULL |

## 8. tbl_newuser

Description: Stores registered user/patient details.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| user_id | int(11) | Unique user ID. | Primary Key, Auto Increment, NOT NULL |
| user_name | varchar(30) | Name of the user. | NOT NULL |
| user_gender | varchar(30) | Gender of the user. | NOT NULL |
| user_dob | varchar(30) | Date of birth of the user. | NOT NULL |
| user_address | varchar(30) | Address of the user. | NOT NULL |
| user_contact | varchar(30) | Contact number of the user. | NOT NULL |
| user_email | varchar(30) | User email used for login. | NOT NULL |
| user_password | varchar(30) | User password used for login. | NOT NULL |
| place_id | int(11) | User place/location. | NOT NULL, Logical FK to tbl_place(place_id) |

## 9. tbl_homenurse

Description: Stores registered home nurse details and approval status.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| nurse_id | int(11) | Unique nurse ID. | Primary Key, Auto Increment, NOT NULL |
| nurse_name | varchar(30) | Name of the home nurse. | NOT NULL |
| nurse_gender | varchar(30) | Gender of the nurse. | NOT NULL |
| nurse_dob | varchar(30) | Date of birth of the nurse. | NOT NULL |
| nurse_email | varchar(30) | Nurse email used for login. | NOT NULL |
| nurse_contact | varchar(30) | Contact number of the nurse. | NOT NULL |
| nurse_address | varchar(100) | Address of the nurse. | NOT NULL |
| place_id | int(11) | Place/location of the nurse. | NOT NULL, Logical FK to tbl_place(place_id) |
| nurse_qualification | varchar(50) | Nurse qualification. | NOT NULL |
| nurse_experience | varchar(30) | Nurse work experience. | NOT NULL |
| service_id | int(11) | Service ID field stored during nurse registration; detailed nurse services are handled through tbl_servicetaken. | NOT NULL, Logical FK to tbl_servicetypes(service_id) |
| nurse_proof | varchar(100) | Uploaded proof document file name. | NOT NULL |
| nurse_photo | varchar(100) | Uploaded nurse photo file name. | NOT NULL |
| nurse_password | varchar(30) | Nurse password used for login. | NOT NULL |
| nurse_status | int(11) | Approval status: 0 Pending, 1 Accepted, 2 Rejected. | NOT NULL, DEFAULT 0 |

## 10. tbl_pharmacy

Description: Stores registered pharmacy details and approval status.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| pharmacy_id | int(11) | Unique pharmacy ID. | Primary Key, Auto Increment, NOT NULL |
| pharmacy_owner | varchar(30) | Name of the pharmacy owner. | NOT NULL |
| pharmacy_email | varchar(30) | Pharmacy email used for login. | NOT NULL |
| pharmacy_contact | varchar(30) | Pharmacy contact number. | NOT NULL |
| pharmacy_name | varchar(30) | Name of the pharmacy. | NOT NULL |
| pharmacy_license | varchar(30) | Pharmacy license number. | NOT NULL |
| place_id | int(11) | Pharmacy place/location. | NOT NULL, Logical FK to tbl_place(place_id) |
| pharmacy_address | varchar(100) | Address of the pharmacy. | NOT NULL |
| pharmacy_password | varchar(30) | Pharmacy password used for login. | NOT NULL |
| pharmacy_photo | varchar(30) | Uploaded pharmacy photo file name. | NOT NULL |
| pharmacy_proof | varchar(30) | Uploaded pharmacy proof file name. | NOT NULL |
| pharmacy_status | int(11) | Approval status: 0 Pending, 1 Accepted, 2 Rejected. | NOT NULL, DEFAULT 0 |

## 11. tbl_booking

Description: Stores home nurse booking details made by users.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| booking_id | int(11) | Unique booking ID. | Primary Key, Auto Increment, NOT NULL |
| user_id | int(11) | User who made the booking. | NOT NULL, Logical FK to tbl_newuser(user_id) |
| nurse_id | int(11) | Home nurse selected for the booking. | NOT NULL, Logical FK to tbl_homenurse(nurse_id) |
| service_id | int(11) | Service selected for the booking. | NOT NULL, Logical FK to tbl_servicetypes(service_id) |
| booking_fordate | varchar(30) | Booking start date. | NOT NULL |
| booking_todate | varchar(30) | Booking end date. | NOT NULL |
| booking_days | varchar(30) | Number of booked days. | NOT NULL |
| booking_amount | varchar(30) | Total amount for the booked service. | NOT NULL |
| package_id | int(11) | Package type selected automatically by duration. | NOT NULL, Logical FK to tbl_package(package_id) |
| booking_status | int(11) | Booking status: 0 Pending, 1 Accepted, 2 Rejected, 3 Advance Paid, 4 Service Completed, 5 Completed/Closed, 6 Cancelled by User. | NOT NULL |

## 12. tbl_complaint

Description: Stores user complaints related to nurse bookings.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| complaint_id | int(11) | Unique complaint ID. | Primary Key, Auto Increment, NOT NULL |
| user_id | int(11) | User who submitted the complaint. | NOT NULL, Logical FK to tbl_newuser(user_id) |
| nurse_id | int(11) | Nurse against whom the complaint is raised. | NOT NULL, Logical FK to tbl_homenurse(nurse_id) |
| booking_id | int(11) | Related booking ID. | NOT NULL, Logical FK to tbl_booking(booking_id) |
| complaint_title | varchar(100) | Complaint subject/title. | NOT NULL |
| complaint_content | varchar(100) | Complaint details. | NOT NULL |
| complaint_reply | varchar(100) | Reply given by admin. | NOT NULL |
| complaint_date | varchar(30) | Date of complaint submission. | NOT NULL |
| complaint_status | int(11) | Complaint status: 0 Pending, 1 Replied. | NOT NULL |

## 13. tbl_feedback

Description: Stores user feedback for completed bookings.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| feedback_id | int(11) | Unique feedback ID. | Primary Key, Auto Increment, NOT NULL |
| user_id | int(11) | User who submitted feedback. | NOT NULL, Logical FK to tbl_newuser(user_id) |
| booking_id | int(11) | Booking for which feedback is submitted. | NOT NULL, Logical FK to tbl_booking(booking_id) |
| feedback_rating | int(11) | Rating value given by the user. | NOT NULL |
| feedback_content | varchar(100) | Feedback message/content. | NOT NULL |
| feedback_date | varchar(30) | Date of feedback submission. | NOT NULL |

## 14. tbl_healthdocument

Description: Stores health documents uploaded by users.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| document_id | int(11) | Unique health document ID. | Primary Key, Auto Increment, NOT NULL |
| user_id | int(11) | User who uploaded the document. | NOT NULL, Logical FK to tbl_newuser(user_id) |
| document_title | varchar(100) | Title/name of the document. | NOT NULL |
| document_type | varchar(50) | Type of document, such as Lab Report or Scan Report. | NOT NULL |
| document_condition | varchar(50) | Health condition/category related to the document. | NOT NULL |
| document_file | varchar(100) | Uploaded document file name. | NOT NULL |
| document_date | varchar(30) | Document date. | NOT NULL |
| document_notes | varchar(300) | Extra notes about the document. | NOT NULL |
| document_important | int(11) | Importance flag: 0 Normal, 1 Important. | NOT NULL, DEFAULT 0 |
| document_status | int(11) | Document active status: 1 Active, 0 Deleted/Inactive. | NOT NULL, DEFAULT 1 |

## 15. tbl_pharmacyrequest

Description: Stores medicine/prescription requests sent by users to pharmacies.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| request_id | int(11) | Unique medicine request ID. | Primary Key, Auto Increment, NOT NULL |
| user_id | int(11) | User who sent the request. | NOT NULL, Logical FK to tbl_newuser(user_id) |
| pharmacy_id | int(11) | Pharmacy selected by the user. | NOT NULL, Logical FK to tbl_pharmacy(pharmacy_id) |
| request_medicine | varchar(100) | Medicine name/details requested by the user. | NOT NULL |
| request_message | varchar(200) | Extra message from user to pharmacy. | NOT NULL |
| request_prescription | varchar(500) | Uploaded prescription file name. | NOT NULL |
| request_date | varchar(30) | Date on which request was sent. | NOT NULL |
| request_amount | varchar(30) | Amount entered by pharmacy after accepting request. | NOT NULL |
| request_reply | varchar(500) | Pharmacy reply or cancellation reason. | NOT NULL |
| payment_method | varchar(30) | Payment mode selected by user, such as Cash on Delivery or Online Payment. | NOT NULL |
| request_status | int(11) | Request status: 0 Pending, 1 Accepted/Waiting for Payment, 2 Cancelled, 3 COD Ready for Delivery, 4 Online Paid Ready for Delivery, 5 Delivered. | NOT NULL |
| delivery_otp | varchar(10) | OTP used to verify delivery completion. | NOT NULL |

## 16. tbl_category

Description: Stores category records for classification.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| category_id | int(11) | Unique category ID. | Primary Key, Auto Increment, NOT NULL |
| category_name | varchar(30) | Name of the category. | NOT NULL |

## 17. tbl_subcategory

Description: Stores subcategory records under categories.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| subcategory_id | int(11) | Unique subcategory ID. | Primary Key, Auto Increment, NOT NULL |
| subcategory_name | varchar(50) | Name of the subcategory. | NOT NULL |
| category_id | int(11) | Category to which the subcategory belongs. | NOT NULL, Logical FK to tbl_category(category_id) |

## 18. tbl_shift

Description: Stores possible shift durations.

| Field Name | Data Type | Description | Constraint |
|---|---|---|---|
| shift_id | int(11) | Unique shift ID. | Primary Key, Auto Increment, NOT NULL |
| shift_duration | varchar(30) | Duration of shift, such as 8 hours or 24 hours. | NOT NULL |

## Relationship Summary
| Relationship | Type |
|---|---|
| tbl_place.district_id -> tbl_district.district_id | Many places belong to one district |
| tbl_newuser.place_id -> tbl_place.place_id | Many users belong to one place |
| tbl_homenurse.place_id -> tbl_place.place_id | Many nurses belong to one place |
| tbl_pharmacy.place_id -> tbl_place.place_id | Many pharmacies belong to one place |
| tbl_booking.user_id -> tbl_newuser.user_id | Many bookings can belong to one user |
| tbl_booking.nurse_id -> tbl_homenurse.nurse_id | Many bookings can belong to one nurse |
| tbl_booking.service_id -> tbl_servicetypes.service_id | Many bookings can use one service |
| tbl_booking.package_id -> tbl_package.package_id | Many bookings can use one package |
| tbl_servicetaken.nurse_id -> tbl_homenurse.nurse_id | A nurse can select many services |
| tbl_servicetaken.service_id -> tbl_servicetypes.service_id | A service can be selected by many nurses |
| tbl_servicecharge.service_id -> tbl_servicetypes.service_id | A service can have many charges |
| tbl_servicecharge.package_id -> tbl_package.package_id | A package can have many charges |
| tbl_complaint.user_id -> tbl_newuser.user_id | A user can submit many complaints |
| tbl_complaint.nurse_id -> tbl_homenurse.nurse_id | A nurse can receive many complaints |
| tbl_complaint.booking_id -> tbl_booking.booking_id | A complaint belongs to a booking |
| tbl_feedback.user_id -> tbl_newuser.user_id | A user can submit many feedback records |
| tbl_feedback.booking_id -> tbl_booking.booking_id | Feedback belongs to a booking |
| tbl_healthdocument.user_id -> tbl_newuser.user_id | A user can upload many health documents |
| tbl_pharmacyrequest.user_id -> tbl_newuser.user_id | A user can send many medicine requests |
| tbl_pharmacyrequest.pharmacy_id -> tbl_pharmacy.pharmacy_id | A pharmacy can receive many medicine requests |
| tbl_subcategory.category_id -> tbl_category.category_id | Many subcategories belong to one category |

## Status Code Summary

| Field | Codes |
|---|---|
| tbl_booking.booking_status | 0 Pending, 1 Accepted, 2 Rejected, 3 Advance Paid, 4 Service Completed, 5 Completed/Closed, 6 Cancelled by User |
| tbl_pharmacyrequest.request_status | 0 Pending, 1 Accepted/Waiting for Payment, 2 Cancelled, 3 COD Ready for Delivery, 4 Online Paid Ready for Delivery, 5 Delivered |
| tbl_homenurse.nurse_status | 0 Pending, 1 Accepted, 2 Rejected |
| tbl_pharmacy.pharmacy_status | 0 Pending, 1 Accepted, 2 Rejected |
| tbl_complaint.complaint_status | 0 Pending, 1 Replied |
| tbl_healthdocument.document_important | 0 Normal, 1 Important |
| tbl_healthdocument.document_status | 1 Active, 0 Deleted/Inactive |

