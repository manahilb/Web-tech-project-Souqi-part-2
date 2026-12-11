# SOUQI - Part 2 (COS10026 Web Technology, Group G05)

Souqi is a fictional online shop in Doha. This is the PHP and MySQL version of our recruitment website.

## How to run it (XAMPP)

1. Put the project2 folder in C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and make a database called souqi_db.
4. Import souqi_db.sql (Import tab). This makes the about, eoi, jobs and user tables.
   Note: importing it again deletes the old tables first, so back up any applications you want to keep.
5. (Optional) Import fictional_eoi_records.sql to get test applications for the manager page.
6. Open http://localhost/project2/

Manager login: username admin, password admin (link at the bottom of every page).

settings.php uses host localhost, user root, no password, database souqi_db.

## Files and who made them

| File | What it does | Member |
| --- | --- | --- |
| settings.php | Database connection | Manahil |
| souqi_db.sql | Database (about, eoi, jobs, user tables) | Manahil |
| about.php | About page, team list comes from the about table | Manahil |
| styles/about.css | About page styles | Minna |
| index.php | Homepage, open roles come from the jobs table | Hussien |
| jobs.php | Jobs page from the database, search, team filter, salary sort | Hussien |
| search.php | Search results (loads jobs.php) | Hussien |
| styles/styles.css, styles/index.css, styles/jobs.css, styles/images/, images/ | Shared styles, homepage and jobs styles, background graphics and pictures | Hussien |
| apply.php | Application form, fills in the job reference from the Jobs page | Mubashir |
| process_eoi.php | Checks the form on the server, saves the EOI, shows the EOI number | Mubashir |
| header.inc, footer.inc | Shared header and footer on every page. First version set up by Manahil, final version (About and Manager Login links, company email) integrated by Mubashir | Manahil, Mubashir |
| styles/apply.css, styles/eoi-result.css | Apply and result page styles | Mubashir |
| login.php, logout.php, manage.php | Manager login, manager page (with CSRF token), logout | Minna |
| styles/manage.css | Login and manager page styles | Minna |
| fictional_eoi_records.sql | Test applications for the manager page | Minna |

## Main features

- Every page uses the same header.inc and footer.inc.
- Jobs page, homepage roles and closing dates come from the jobs table.
- Search by title, team, skills, description, responsibilities or job reference. Filter by team and sort by salary.
- "Apply for this role" fills in the job reference on the apply form.
- process_eoi.php checks every field on the server, checks the job reference is in the jobs table, makes the eoi table if it is missing, saves with a prepared statement and shows the EOI number. It redirects after saving so a refresh does not save it twice. Opening it directly goes back to apply.php.
- Manager page: list all EOIs, list by job reference, list by first and/or last name, delete all EOIs for a job reference (with a confirm box), change an EOI status, and sort the results. Login uses password_verify, sessions and a token on every manager form.
- No JavaScript is used.

## Notes

- The TST99 records in fictional_eoi_records.sql are fake on purpose, for showing the delete option.
- Acknowledgement: Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging and testing. Every PHP file and both SQL files have a short acknowledgement comment, and the footer shows it on every page.
