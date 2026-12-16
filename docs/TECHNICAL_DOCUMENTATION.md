# Technical Documentation

## 1. System overview
The Ebola Surveillance Information System is a browser-based academic prototype implemented with PHP, MySQL/MariaDB, HTML, CSS and JavaScript, and intended to run locally using XAMPP.

## 2. Architecture
- **Presentation layer:** PHP-rendered pages, HTML forms and CSS styles.
- **Application layer:** PHP modules implement authentication, validation, role checks and workflows.
- **Data layer:** MySQL/MariaDB stores user accounts and surveillance records.

## 3. Main modules
- Authentication: login and logout.
- Dashboard: record counts and module navigation.
- Case registration: case record creation, viewing and updating.
- Contact registration: contact record creation, viewing and updating.
- Exposure records: links contacts to cases and records exposure details.
- Follow-up records: stores repeated follow-up entries for contacts.
- Referrals: stores limited referral information.
- Reports: summary counts, grouped statistics and CSV export.
- User Management: administrator-only account creation, updates, role assignment and activation status.
- Audit Logs: administrator-only read-only activity history.

## 4. Database entities
The prototype uses the existing database tables: `users`, `cases`, `contacts`, `exposures`, `follow_ups`, `referrals`, and `audit_logs`. The intended relationships include one case to many exposure records, one contact to many exposure records, and one contact to many follow-up records. Referral records may be associated with a contact, a case, or both, according to the existing schema.

## 5. Security controls implemented in the application
- Password verification using PHP password hashing functions.
- Active/inactive account check at login.
- Session regeneration after successful login.
- Server-side role checks on restricted pages and write handlers.
- Prepared SQL statements for database operations.
- Output escaping for displayed user-supplied values.
- CSRF tokens on selected data-entry and update forms.
- Audit records for selected user and surveillance actions.
- User deactivation rather than deletion to preserve traceability.

## 6. Role permissions
| Role | Permissions |
|---|---|
| Health Officer | View surveillance modules/reports; create and update cases and contacts; view exposure, follow-up and referral records |
| Contact Tracer | View surveillance modules/reports; create and update contacts; create exposure, follow-up and referral records; view cases |
| System Administrator | View surveillance modules/reports; manage user accounts; view audit logs; no operational surveillance record create/update permissions in this prototype |

## 7. Installation
1. Install/start XAMPP.
2. Place the `ebola_surveillance` folder under `C:\xampp\htdocs\`.
3. Ensure the existing database `ebola_surveillance` and tables are present.
4. Check `config/database.php` for local MySQL host, database, username and password.
5. Open `http://localhost/ebola_surveillance/`.

Do not import a new SQL file over an existing populated database. Back up the project folder and database before updates.

## 8. Scope limitations
This prototype uses synthetic data only. It does not diagnose, predict outbreaks, provide clinical decision support, manage treatment, or function as a full electronic medical record. It is not production-ready and must not be used for real patient or outbreak data.

## 9. Further work
- Execute and document all tests in `TEST_PLAN.md`.
- Review the workflow with public-health literature and, where possible, a relevant practitioner.
- Improve deployment security before any non-academic use (HTTPS, hardened server configuration, backups, access monitoring and formal privacy review).
