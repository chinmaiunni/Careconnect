# CareConnect: remaining work and project preferences

Audit date: 2026-09-13. This is a source-code and read-only database audit, not an end-to-end certification. No application code or database records were changed during this audit.

## User preferences to preserve

- Stack: PHP, HTML, CSS, JavaScript, MySQL on XAMPP.
- Edit application files directly. Do not introduce Python helpers for application work.
- Refer to User and Homenurse corresponding pages for Pharmacy designs; match their actual layouts, not just their colours.
- Keep page CSS inline in the PHP pages, as in the User/Homenurse modules. Do not recreate pharmacy-theme.css or add unnecessary design files/pages.
- Header/footer includes are already present in User, Homenurse and Pharmacy.
- Admin Shiftmanagement.php and Subcategory.php were explicitly removed at the user's request. Do not recreate them. Their database tables still exist; deletion of database tables has not been requested.
- Do not claim the project is complete based only on PHP syntax checks.
- User requested keeping the original simple session_start/session-ID validation approach. The attempted shared session policy, extra role guards and login/logout processing were reverted at their request. Do not reintroduce that architecture without a new explicit request; the audit findings below remain pending rather than fixed.

## Confirmed current state

- All 69 PHP files under PROJECT passed PHP 8.1.5 syntax checking.
- All full HTML PHP pages found by the static inventory have a stylesheet or style block. This does not establish that their layouts are finished.
- Pharmacy has Homepage, MyProfile, EditProfile, ChangePassword and ViewMedicineRequests, plus header/footer/session validation. pharmacy-theme.css is removed.
- Pharmacy homepage uses a welcome section, quick-access panel and four cards similar to User homepage.
- Pharmacy account layouts were updated after this audit: MyProfile now uses the User identity/details cards with the pharmacy photo; EditProfile and ChangePassword use the corresponding User form grids and buttons. CSS remains inline. PHP syntax and structural checks passed; signed-in browser visual verification remains pending.
- Live MySQL is reachable. pharmacy_delivery_areas exists in both the live schema and the supplied database dump.

## Priority 1: correctness and access control

- [ ] Implement actual logout and session isolation. Logout links point to Guest/Login.php, which does not destroy the session. No session_destroy or session_regenerate_id calls were found in PROJECT. Clear previous role identity when signing in and regenerate the session ID.
- [ ] Apply role/session guards before processing protected pages and stop execution after redirects. Pharmacy pages include SessionValidation; Admin/Homenurse validation files are not included by their pages. Examples: Admin/ViewPharmacy.php accepts approval actions without an admin guard; Admin/Category.php performs mutations without a guard. Several User pages only start a session or redirect without exit.
- [ ] Restrict nurse booking mutations to the signed-in nurse and valid current states. Homenurse/ViewBookings.php accepts/rejects by booking_id alone; AdditionalCharge.php reads and updates by booking_id alone. Validate completion eligibility, extra service and positive duration on the server.
- [ ] Validate booking ownership/completion for feedback and complaints. User/Feedback.php checks duplicate feedback but not ownership or completed status before inserting; Complaint.php retrieves the booking without the signed-in user restriction.
- [ ] Calculate nurse booking prices on the server. User/BookNurse.php stores POST txt_amount. Validate nurse approval, selected service membership, valid dates and positive duration. Existing overlap query should be made safe against simultaneous requests before production use.
- [ ] Replace SQL built from untrusted strings with prepared statements, including login, registration, profile edits and actions. Guest/Login.php directly interpolates submitted email/password. Apostrophes can also break ordinary form submissions.
- [ ] Hash passwords and update login/change-password flows with a migration for existing accounts. Current authentication compares/stores plaintext. Review password column lengths before migration.
- [ ] Protect mutations against CSRF and avoid GET for changes. Examples include nurse accept/reject, admin approvals/deletes and User/MyBookings.php cancellation. No CSRF mechanism was found in the inspected code/search.
- [ ] Escape displayed user content consistently. Examples: Pharmacy/ViewMedicineRequests.php renders request messages/names directly; complaint/feedback displays need the same review.
- [ ] Validate uploads on the server: allowed type, MIME/content, size, upload errors and successful move; use collision-resistant names and protect private files. Guest nurse/pharmacy registration preserves arbitrary supplied extensions; prescription upload checks extension only and ignores move failure. Current names use time() and files are linked directly under Assets/File.

## Priority 2: pharmacy and data consistency

- [ ] Use tbl_login.login_email consistently in pharmacy lists. Guest/Pharmacyreg.php saves the email in tbl_login and leaves pharmacy_email empty. User/ViewPharmacy.php and Admin/ViewPharmacy.php display pharmacy_email. Read-only live query confirmed one pharmacy with blank display email but nonblank login email.
- [ ] Enforce delivery-area eligibility when submitting a prescription, not only in the pharmacy list. User/SendPrescription.php checks pharmacy ID and approval, but not whether the pharmacy serves the signed-in user's place.
- [ ] Review pharmacy request validation. Accept uses submitted amount without positive numeric server validation; transitions report success based on query success rather than affected rows. Delivery OTP uses a short random code generated in User/MedicinePayment.php; add attempt limits and validate the transition atomically for real use.
- [ ] Decide whether pharmacy owners need to edit delivery areas after registration. They can select them during signup, but current Pharmacy/EditProfile.php only changes name, email, contact and address. This is an unconfirmed feature requirement, not an authorized new page.
- [ ] Add database uniqueness/integrity constraints after checking existing records. Live tbl_login has only a primary index, not a unique login_email constraint. Supplied dump has no foreign-key definitions. Form-level duplicate checks alone do not prevent races; profile updates also need duplicate validation.
- [ ] Document database import order. The main dump already contains pharmacy_delivery_areas; DB/add_pharmacy_delivery_areas.sql is only for older installations and its unconditional ALTER fails if run after the current dump.

## Priority 3: finish the requested design

- [x] Pharmacy/MyProfile.php: matched User/MyProfile.php's identity/details card layout with pharmacy photo (initial fallback), escaped pharmacy fields and responsive detail grid.
- [x] Pharmacy/EditProfile.php and ChangePassword.php: matched User form-page, form-head, form-grid and action-button layouts; removed table-based form markup. Preserved existing backend handlers and field names; added Back links.
- [ ] Pharmacy/ViewMedicineRequests.php: compare with User/MyMedicineRequests.php and Homenurse/ViewBookings.php for heading, table, action forms, badges, empty states and mobile scrolling. Preserve the pharmacy acceptance/payment/delivery workflow.
- [ ] Finish removing irrelevant copied CSS from Pharmacy/Homepage.php and ViewMedicineRequests.php. The three account pages now use their corresponding User page styles plus existing Pharmacy navigation/footer styles, with no external pharmacy theme file.
- [ ] Review Admin subpage navigation and mobile layout. Homepage has a sidebar; most Admin subpages use admin-theme.css with plain table/form markup and no equivalent navigation. Confirm desired Admin styling scope before a broad redesign.
- [ ] Complete browser visual checks at desktop and mobile sizes, including navigation by touch/keyboard, form errors, long values, empty lists and populated request states. These were not performed in this audit.

## Cleanup and verification before calling it complete

- [ ] Review unused vaccine/hospital code in Assets/AjaxPages/AjaxVaccine.php, CheckBooking.php and Slot.php. They reference tbl_vaccine, tbl_hospitalvaccine, tbl_slot or obsolete booking fields absent from the current schema. Search did not find current application callers; verify and remove only within agreed cleanup scope.
- [ ] Decide payment scope explicitly. User/Payment.php, FinalPayment.php and MedicinePayment.php validate card-shaped input and update local status; they do not process a real payment. For an academic demo, label this accurately and test simulated flows. Real payment integration is additional scope.
- [ ] Run registration -> approval -> login for User, Nurse and Pharmacy using agreed test records.
- [ ] Run nurse request -> accept/reject/cancel -> advance payment -> service completion -> final payment -> feedback/complaint/reply. Include invalid ownership and invalid-state cases.
- [ ] Run prescription -> accept/cancel -> simulated online/COD -> correct/incorrect delivery OTP -> delivered; verify both User and Pharmacy views.
- [ ] Verify failed uploads, duplicate email/contact, apostrophes, missing/invalid URL IDs, unavailable dates, repeated submissions and logout/session behaviour.
- [ ] Review setup documentation and database/table-design documents against the final implemented schema. Do not alter the saved SQL dump or live records merely to satisfy this checklist.

## Audit limits

Read source across Guest, User, Homenurse, Pharmacy, Admin and Ajax flows; ran syntax checks and read-only schema/count queries. No write-path tests, malicious submissions, browser visual tests, real payments or database migrations were executed. Items above distinguish confirmed code gaps from decisions/testing still needed. Update this checklist as fixes are verified.
