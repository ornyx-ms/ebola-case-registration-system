# Functional and Security Test Plan

## Test conditions
- Local XAMPP installation with Apache and MySQL running.
- Database: `ebola_surveillance` using the existing schema.
- Browser: current desktop browser.
- Test accounts: one account for each role (Health Officer, Contact Tracer, System Administrator).
- All test records must be synthetic.

## Test cases
| ID | Area | Test action | Expected result | Result |
|---|---|---|---|---|
| TC-01 | Login | Sign in with valid active account credentials | Dashboard opens and displays the correct role | To be tested |
| TC-02 | Login | Sign in with incorrect password | Login is rejected with a generic error | To be tested |
| TC-03 | Login | Sign in with inactive account | Login is rejected | To be tested |
| TC-04 | Cases | Health Officer creates a synthetic case | Case is saved and appears in case list | To be tested |
| TC-05 | Cases | Contact Tracer attempts to create/edit a case | Server returns access denied (HTTP 403) | To be tested |
| TC-06 | Contacts | Health Officer creates a synthetic contact | Contact is saved and visible | To be tested |
| TC-07 | Contacts | Contact Tracer creates a synthetic contact | Contact is saved and visible | To be tested |
| TC-08 | Exposures | Contact Tracer links a contact to a case | Exposure record is saved and visible | To be tested |
| TC-09 | Follow-ups | Contact Tracer records a follow-up | New follow-up appears in the contact history/list | To be tested |
| TC-10 | Referrals | Contact Tracer creates a referral | Referral is saved and visible | To be tested |
| TC-11 | Reports | Open Reports after adding test records | Counts and group summaries reflect saved records | To be tested |
| TC-12 | CSV | Export case records | CSV downloads and contains synthetic case rows | To be tested |
| TC-13 | User management | Administrator creates a Contact Tracer account | Account is created with hashed password and selected role | To be tested |
| TC-14 | User management | Non-administrator opens `users/index.php` directly | Server returns access denied (HTTP 403) | To be tested |
| TC-15 | User management | Administrator deactivates a non-self test account | Account status becomes inactive and login is rejected | To be tested |
| TC-16 | User management | Administrator attempts to deactivate/demote the last active administrator | Operation is rejected | To be tested |
| TC-17 | Audit | Administrator views Audit Logs after creating records/signing out | Available audit entries appear with action, user and timestamp | To be tested |
| TC-18 | Audit | Non-administrator opens `audit_logs/index.php` directly | Server returns access denied (HTTP 403) | To be tested |
| TC-19 | Session | User logs out and presses browser Back/opens dashboard URL | Protected pages require sign-in again | To be tested |
| TC-20 | Data integrity | Register one case with multiple contacts and multiple follow-ups for one contact | Relationships remain linked to correct records | To be tested |

## Test execution record
For each test, record: date, tester, test ID, actual result, Pass/Fail, screenshot or evidence filename, and corrective action if needed.

**Important:** This document is a test plan, not evidence that all tests have passed. Execute the tests in the local XAMPP environment and fill in the Result column based on observed behaviour.
