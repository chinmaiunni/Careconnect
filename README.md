<div align="center">

# CareConnect

**Home nursing and pharmacy requests in one place**

A PHP and MySQL web app for booking home nursing services, sending prescriptions to pharmacies, and following medicine orders through delivery.

[Features](#features) · [Screenshots](#screenshots) · [Run locally](#run-locally) · [Try the demo](#try-the-demo)

</div>

## Features

| Role | What you can do |
| --- | --- |
| Patient | Register, find home nurses, book services, track bookings, submit prescriptions, track medicine orders, and send feedback or complaints. |
| Home nurse | Select the services you offer, review bookings, and add service charges. |
| Pharmacy | Set delivery areas, review prescriptions, respond with an order amount, and confirm delivery using an OTP. |
| Administrator | Approve providers, manage locations, services, prices and packages, and review bookings, orders, feedback, and complaints. |

The app also includes role-based sign-in and a Gmail SMTP email OTP flow for password resets.

## Screenshots

Captured from the local app. The forms are blank.

### Homepage

![CareConnect homepage with home nursing and pharmacy service links](screenshots/home.jpg)

### Sign-in

![CareConnect sign-in form and account registration links](screenshots/login.jpg)

### Patient registration

![CareConnect patient registration form with district and place selection](screenshots/registration.jpg)

## Run locally

Use XAMPP with Apache, PHP with `mysqli`, and MariaDB or MySQL. The local setup used PHP 8.1 and MariaDB 10.4.

1. Clone the repository into XAMPP's `htdocs` folder.

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/chinmaiunni/Careconnect.git
   cd Careconnect
   ```

2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. For a fresh install, create an empty `db_careconnect` database in [phpMyAdmin](http://localhost/phpmyadmin/) and import [`DB/schema.sql`](DB/schema.sql). The schema creates 18 tables without accounts or records. If you have a working database, keep it and skip the import.
4. Check [`PROJECT/Assets/Connection/Connection.php`](PROJECT/Assets/Connection/Connection.php) if your local database host, username, password, or database name differs.
5. Create the local directories for provider photos and verification files.

   ```powershell
   New-Item -ItemType Directory -Force -Path `
     PROJECT/Assets/File/HomeNurse, PROJECT/Assets/File/NurseProof, `
     PROJECT/Assets/File/Pharmacy, PROJECT/Assets/File/Proof
   ```

6. Open [the CareConnect homepage](http://localhost/Careconnect/PROJECT/index.php).

### Set up a fresh demo database

On a fresh import, create a local administrator so you can add the districts and places required for registration. In phpMyAdmin, select `db_careconnect`, open **SQL**, and run the following after replacing `replace-this` with a disposable local password of 6–30 characters. Use credentials created specifically for this demo.

```sql
START TRANSACTION;
SET @demo_email = 'admin@example.test';
SET @demo_password = 'replace-this';

INSERT INTO tbl_login (login_email, login_password, login_type)
VALUES (@demo_email, @demo_password, 'Admin');

INSERT INTO tbl_admindetails (admin_name, admin_email, admin_password, login_id)
VALUES ('Demo Administrator', @demo_email, @demo_password, LAST_INSERT_ID());
COMMIT;
```

Sign in as the demo administrator. Add a district and a place, then add service categories, service types, and charges for the home nursing flow. Use the corresponding approval screens after registering a home nurse or pharmacy.

### Optional password reset email

For local email testing, create `C:\xampp\careconnect-smtp.ini` outside `htdocs` with the following keys. Replace the example values with a test Gmail address and its app password.

```ini
username = "your-test-account@gmail.com"
password = "YOUR_APP_PASSWORD"
```

If XAMPP is installed elsewhere, update the config path in [`PROJECT/Guest/ForgotPassword.php`](PROJECT/Guest/ForgotPassword.php).

## Try the demo

1. **Book a home nurse.** Register a patient and a home nurse, approve the nurse as an administrator, let the nurse select a service, then book it from the patient account.
2. **Track a pharmacy order.** Register and approve a pharmacy, submit a fictional prescription from the patient account, and have the pharmacy respond with a price. Follow the order from the patient account and use the delivery OTP to close it.
3. **Review activity.** Sign in as an administrator to see bookings, pharmacy requests, feedback, and complaints.

## Project layout

| Path | Contents |
| --- | --- |
| [`PROJECT/Guest/`](PROJECT/Guest/) | Sign-in, registration and password reset |
| [`PROJECT/User/`](PROJECT/User/) | Patient account, bookings and medicine requests |
| [`PROJECT/Homenurse/`](PROJECT/Homenurse/) and [`PROJECT/Pharmacy/`](PROJECT/Pharmacy/) | Provider workflows |
| [`PROJECT/Admin/`](PROJECT/Admin/) | Administration and service configuration |
| [`DB/`](DB/) | Empty schema and migrations for older installations |
| [`screenshots/`](screenshots/) | Homepage, sign-in and registration previews |

**Demo scope:** Payment forms simulate status updates. Use fictional data and disposable credentials for local testing. The current application stores login passwords as plain text and is intended for local demonstration.
