# TPQ Management System

The start of a web application for running a TPQ, a Qur'an learning center for children in Indonesia. The interface is in Indonesian.

## Status

Early and unfinished. The database design, the shared layout, sign-in, and registration are here. The dashboards and the pages in the menu have not been added yet, so links to them do not work.

## Planned features

The database already has tables for:

- Several mosques, each with its own teachers and students
- Three roles: central administrator, teacher, and student
- Memorization records and reading progress
- Teacher logbooks and weekly schedules
- Learning media and a student leaderboard

## Built with

PHP, MySQL, and the AdminLTE 3 interface.

## Repository structure

| Path | Contents |
| --- | --- |
| `index.php` | Sends each user to the right page for their role |
| `pages/` | Sign-in and registration |
| `includes/config.php` | Database connection and helper functions |
| `includes/header.php`, `sidebar.php`, `footer.php` | Shared page layout |
| `db.sql` | Database structure and a first administrator account |

## Running it locally

1. Install a local PHP and MySQL server, such as Laragon or XAMPP, and copy this repository into its web folder.
2. Create a database called `tpq_masjid` and import `db.sql`.
3. Check the connection settings in `includes/config.php`.
4. Add the CSS and JavaScript of [AdminLTE 3](https://adminlte.io/) in an `assets/` folder. The pages load them from there, and they are not part of this repository.
5. Open the folder in a browser.

## Author

[Muh Hafid Alkarim](https://hfdalkarim.github.io/Profile/)
