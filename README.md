# Bruce Wheels

Bruce Wheels is a PHP and MySQL-based vehicle dealership web
application. It provides a vehicle catalog and customer functions,
alongside an administrative area for managing vehicle inventory and
viewing system information.

## Live Demo

**Website:** [Bruce Wheels](http://bruce-wheels.infy.click/)

The project is deployed and accessible online. You can use the following test accounts to explore the different user roles and features.

### Test Accounts

| Email              | Role          | Password |
| ------------------ | ------------- | -------- |
| `cx1@gmail.com`    | Customer      | `123`    |
| `cx2@gmail.com`    | Customer      | `123`    |
| `staff1@gmail.com` | Staff         | `123`    |
| `admin1@gmail.com` | Administrator | `123`    |

## Requirements

- XAMPP (PHP with the PDO MySQL extension, Apache, MySQL/MariaDB)
- A web browser

## Setup (local, XAMPP)

Follow the steps in order. The order matters, especially steps 5 to 8.

1. **Extract the project.** Extract the ZIP so the folder is exactly:

   ```text
   C:\xampp\htdocs\bruce-wheels
   ```

   Check that `index.php` is directly inside `bruce-wheels` (not inside
   a second `bruce-wheels` folder).

2. **Start the servers.** Open the XAMPP Control Panel and start
   **Apache** and **MySQL**.

3. **Create the database.** Open `http://localhost/phpmyadmin`, click
   **New**, and create a database named `bruce_wheels` with collation
   `utf8mb4_unicode_ci`.

4. **Check the configuration.** Open `config/config.php` and
   `config/db.php` and confirm they match your setup. Default XAMPP
   values are: host `localhost`, database `bruce_wheels`, user `root`,
   empty password. The base URL should correspond to `/bruce-wheels/`.

5. **Import the schema.** In phpMyAdmin, click `bruce_wheels` in the
   left sidebar so it is selected, open the **Import** tab, choose
   `database/schema.sql`, and click **Go**. This creates the nine
   tables.

6. **Create the test accounts.** Open the website:

   ```text
   http://localhost/bruce-wheels/
   ```

   Go to **Register** and create these four accounts. Choose any
   password you like for each (remember them for testing):

   | Email              | Used as                                                   |
   | ------------------ | --------------------------------------------------------- |
   | `cx1@gmail.com`    | Customer                                                  |
   | `cx2@gmail.com`    | Second customer (owns some sample reservations and sales) |
   | `staff1@gmail.com` | Staff                                                     |
   | `admin1@gmail.com` | Administrator                                             |

   Everyone who registers starts as a customer. The next step assigns
   the staff and admin roles.

7. **Import the sample data.** Back in phpMyAdmin, make sure
   `bruce_wheels` is still selected, open **Import**, choose
   `database/seed.sql`, and click **Go**. This sets the roles of the
   accounts above and fills the catalog, vehicles, photos,
   reservations, sales and wishlists.

8. **Test it.** Refresh the website and log in:
   - `admin1@gmail.com` can open the admin dashboard at
     `http://localhost/bruce-wheels/admin.php`
   - `staff1@gmail.com` is the staff account
   - `cx1@gmail.com` and `cx2@gmail.com` are customers

> **Warning:** `schema.sql` drops and recreates all nine tables, so any
> data already in them is deleted. Do not run it on a database whose
> data you want to keep. `seed.sql` clears and reloads the catalog,
> vehicles, photos, reservations, sales and wishlists (not the user
> accounts), so vehicles added by hand are removed when it runs. Both
> files can safely be run again.

## Troubleshooting

| Problem                                                                                          | Likely cause and fix                                                                                                                                                                          |
| ------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `#1046 No database selected` when importing                                                      | Click `bruce_wheels` in the phpMyAdmin sidebar, then import again.                                                                                                                            |
| `#1048 Column 'user_id' cannot be null` (or `customer_id` / `sold_by`) when importing `seed.sql` | One or more test accounts do not exist yet. Register all four accounts in step 6 (check the exact emails), then run `seed.sql` again.                                                         |
| `#1050 Table already exists`                                                                     | An older copy of the tables exists. Re-import the current `schema.sql`; it drops the old tables first.                                                                                        |
| `#1062 Duplicate entry`                                                                          | `seed.sql` was edited or partially run. Run `seed.sql` again from the top; it clears the sample data first.                                                                                   |
| `#1452 Cannot add or update a child row`                                                         | `seed.sql` was run before `schema.sql`, or the schema import failed partway. Re-import `schema.sql`, register the accounts if needed, then import `seed.sql`.                                 |
| `#1146 Table doesn't exist`                                                                      | `schema.sql` was imported into a different database. Select `bruce_wheels` and import it again.                                                                                               |
| Cannot log in as staff or admin                                                                  | `seed.sql` has not been run yet, or ran before the accounts existed. Make sure the accounts are registered, then run `seed.sql`.                                                              |
| Database connection error / blank page                                                           | MySQL is not running, or the values in `config/db.php` are wrong (host, database name, user, password).                                                                                       |
| Page, CSS or image paths are broken                                                              | Check the base URL in `config/config.php` and that the folder is named `bruce-wheels` inside `htdocs`. Open the site through `http://localhost/bruce-wheels/`, not by double-clicking a file. |
| Vehicle images do not show                                                                       | Only vehicle 3 has sample photos (`assets/img/vehicles/3-1.webp`, `3-2.webp`). Make sure the `assets/` folder was extracted. Other vehicles show no photo.                                    |
| Apache will not start                                                                            | Another program is using port 80 (Skype, IIS, etc.). Stop it or change Apache's port in XAMPP, and use that port in the URL and base URL.                                                     |
| Import fails because the file is too large                                                       | Not expected for these files. If it happens, raise `upload_max_filesize` and `post_max_size` in `php.ini`, then restart Apache.                                                               |

## Where to start

Always use the website through Apache:

```text
http://localhost/bruce-wheels/
```

Do not open PHP files directly from the file manager. They need to be
served by Apache so PHP can execute and connect to MySQL.

For administrative tasks, sign in with an account that has the admin
role, then open the admin dashboard. It links to the administrative
pages under `admin_page/`.

## Project structure

```text
bruce-wheels/
├── admin_page/
│   ├── backup-download.php
│   ├── backup-restore.php
│   ├── backup.php
│   ├── inventory.php
│   ├── reports.php
│   ├── vehicleadd.php
│   └── vehicleedit.php
├── assets/
├── config/
│   ├── config.php
│   └── db.php
├── database/
│   ├── schema.sql
│   └── seed.sql
├── includes/
│   ├── helpers.php
│   ├── init.php
│   └── queries.php
├── .gitignore
├── README.md
├── admin.php
├── catalog.php
├── index.php
├── login.php
├── logout.php
├── mark-sold.php
├── my-reservations.php
├── register.php
├── reservations.php
├── reserve.php
├── vehicle.php
└── wishlist.php
```

### Main folders

| Folder        | Purpose                                                                                                 |
| ------------- | ------------------------------------------------------------------------------------------------------- |
| `admin_page/` | Administrative pages for inventory, adding and editing vehicles, reports, and database backup/recovery. |
| `assets/`     | Front-end resources such as stylesheets, scripts, images, logos, and other static files.                |
| `config/`     | Application configuration and the MySQL/PDO database connection.                                        |
| `database/`   | Database schema (`schema.sql`) and sample data (`seed.sql`).                                            |
| `includes/`   | Shared PHP initialization, helper functions, and reusable database queries.                             |

### Important files

| File                                        | Purpose                                                                                               |
| ------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `index.php`                                 | Main entry page of the website.                                                                       |
| `catalog.php`                               | Displays the vehicle catalog.                                                                         |
| `vehicle.php`                               | Displays an individual vehicle's details.                                                             |
| `login.php` / `register.php` / `logout.php` | User authentication pages and logout handling.                                                        |
| `reserve.php`                               | Handles a vehicle reservation.                                                                        |
| `reservations.php`                          | Reservation-related page for the administrative workflow.                                             |
| `my-reservations.php`                       | Displays a customer's reservations.                                                                   |
| `wishlist.php`                              | Handles a customer's wishlist.                                                                        |
| `mark-sold.php`                             | Handles marking a vehicle as sold.                                                                    |
| `admin.php`                                 | Main administrative dashboard, with links to management pages.                                        |
| `admin_page/inventory.php`                  | Displays and manages the vehicle inventory.                                                           |
| `admin_page/vehicleadd.php`                 | Form and processing for adding a vehicle.                                                             |
| `admin_page/vehicleedit.php`                | Form and processing for editing an existing vehicle.                                                  |
| `admin_page/reports.php`                    | Administrative reports page.                                                                          |
| `admin_page/backup.php`                     | Backup and recovery interface.                                                                        |
| `admin_page/backup-download.php`            | Exports records from the nine database tables into a downloadable JSON backup.                        |
| `admin_page/backup-restore.php`             | Validates an uploaded JSON backup and restores its records to the existing database.                  |
| `config/config.php`                         | Application configuration, such as the base URL and project paths.                                    |
| `config/db.php`                             | Creates the database connection used by the application.                                              |
| `includes/init.php`                         | Loads the session, configuration, database connection, helpers, and query functions needed by pages.  |
| `includes/helpers.php`                      | Shared helper functions: output escaping, URL generation, redirects, flash messages, and role checks. |
| `includes/queries.php`                      | Reusable database query functions.                                                                    |
| `database/schema.sql`                       | Defines the database tables and relationships.                                                        |
| `database/seed.sql`                         | Assigns roles to the test accounts and loads the sample data.                                         |

## Database overview

The database is named `bruce_wheels` and contains nine tables:

- `users`
- `makes`
- `models`
- `variants`
- `vehicles`
- `vehicle_photos`
- `reservations`
- `wishlists`
- `sales`

The vehicle data is relational: makes are associated with models, models
with variants, and vehicles with variants. Related records such as
photos, reservations, wishlists, and sales refer to the relevant
vehicles and/or users through foreign keys.

User roles are `customer`, `staff`, and `admin`. New registrations
start as `customer`.

## Backup and recovery

The backup and recovery pages are located in `admin_page/`.

1. Sign in as an admin, open the admin dashboard, and choose
   **Backup & Recovery**.
2. Use **Download Backup** to export the records from the nine tables
   into a JSON file.
3. Keep the downloaded backup file somewhere safe.
4. To restore, select a valid Bruce Wheels JSON backup and follow the
   confirmation step on the page.

**Recovery warning:** Restoring a backup replaces the current records in
the application's tables with the records from the selected backup.
Download a current backup before restoring. The backup covers database
records only; it does not include uploaded vehicle image files or
scheduled backups. Recovery expects the existing tables and columns to
match the schema in `database/schema.sql`.

## Development notes

- Shared initialization is loaded through `includes/init.php`.
- Database access is provided through `config/db.php`.
- Reusable helper functions are in `includes/helpers.php`.
- Reusable SQL operations are in `includes/queries.php`.
- Keep credentials and other environment-specific secrets out of Git.
  Configure them locally and do not commit real passwords.
- When working with Git branches, check `git status` before switching
  branches so uncommitted changes are not lost.
