# User Guide — Ebola Surveillance Information System

## 1. Purpose and scope
This is an academic prototype for organizing surveillance information entered by authorized users. It uses fictitious/synthetic records only. It does not diagnose Ebola, predict outbreaks, recommend treatment, or make clinical decisions. It is not approved for real outbreak operations.

## 2. Starting the application
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open `http://localhost/ebola_surveillance/` in a browser.
3. Sign in with the email address and password assigned to your account.
4. Select a module from the Dashboard.
5. Use **Log out** when finished.

## 3. User roles
- **Health Officer:** can view surveillance modules and reports; create and update case records and contact records; view exposure, follow-up and referral records.
- **Contact Tracer:** can view surveillance modules and reports; create and update contact records; create exposure, follow-up and referral records; view case records.
- **System Administrator:** can view surveillance modules and reports; create/manage user accounts; review audit logs. The administrator does not create or update operational surveillance records in this prototype.

## 4. Main workflows
### Register a case
1. Sign in as a Health Officer.
2. Open **Case Registration**.
3. Select the create/register option.
4. Enter the required fictitious case details and choose a case status.
5. Save and confirm the record appears in the case list.

### Register a contact and link exposure
1. Sign in as a Health Officer or Contact Tracer.
2. Open **Contact Registration** and create a fictitious contact record.
3. Where applicable, add an exposure link to an existing case.
4. Open the contact record to review details and linked exposure information.

### Record follow-up
1. Open **Follow-up Records**.
2. Select the contact.
3. Enter the follow-up date and outcome.
4. Add only brief, surveillance-relevant notes; do not enter unnecessary personal or clinical details.
5. Save and confirm the follow-up appears in the record history.

### Record a referral
1. Open **Referrals**.
2. Select the relevant contact and/or case.
3. Enter the referral date, destination, reason and status.
4. Save and confirm the referral is listed.

### View reports
1. Open **Reports** from the Dashboard.
2. Review totals and grouped summaries.
3. Use the CSV export only with synthetic project data.

### Manage users (System Administrator only)
1. Open **User Management**.
2. Create an account with a unique email and assign one of the three permitted roles.
3. To change an account, select **Manage** beside that user.
4. Use inactive status to disable an account. Accounts are not physically deleted, preserving audit traceability.
5. Password reset is optional when editing an account; leave both password fields blank to retain the existing password.

### Review audit logs (System Administrator only)
Open **Audit Logs** to search/filter recorded actions. The interface is read-only.

## 5. Safe test data
Use names such as `Synthetic Contact 001`, invented phone numbers that cannot reach real people, and clearly fictitious locations. Never enter real patient names, phone numbers, addresses, test results, or other identifiable health information.

## 6. Troubleshooting
- **Database connection failed:** confirm MySQL is running and check `config/database.php` credentials.
- **Access denied:** sign in with an account whose role is authorized for that action.
- **No records shown:** confirm the record was saved and clear list filters.
- **Page shows a database error:** note the exact error and page URL; do not alter or drop the database. Share the error text for diagnosis.
