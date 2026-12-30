# wafaa-status-from-app
A simple PHP + MySQL form that saves name/age and toggles status live via AJAX.
<img width="699" height="393" alt="MySql" src="docs-images/image-01.png" />

http://wafa.ct.ws/index.php
# User Status Form (PHP + MySQL)

A simple project I built for a task: a form to enter a name and age,
save it to a MySQL database, display it in a table, and toggle each
record's status between 0 and 1 live with AJAX, without reloading the
page.

## File structure
wafaa-status-form-app/
├── index.php          # Main page: the form + the data table
├── toggle.php          # AJAX endpoint that flips a record's status in the database
├── db_connect.php       # Database connection settings
├── database.sql        # SQL to create the table
├── assets/
│   ├── style.css
│   └── script.js        # AJAX logic for the Toggle button


## How it works

1. **index.php** shows a form with two fields (name, age) and a submit
   button. On submit, the data is saved into the `users` table using
   prepared statements, to protect against SQL injection.
2. After saving, the page fetches all records from the table and
   displays them in an HTML table. Each row shows the name, age, a
   status badge, and a **Toggle** button.
3. Clicking Toggle doesn't reload the page. **script.js** sends a
   `fetch` (AJAX) request to **toggle.php** with just the record's id.
4. **toggle.php** reads the record's current status, flips it (0 ↔ 1),
   updates it in the database, and returns the result as JSON.
5. The JavaScript receives the response and updates the status badge
   in the table right away, with no page refresh.

## Step 1: Set up the database on InfinityFree

1. Logged into my InfinityFree account and opened the Control Panel
   (Vista Panel).
2. From **MySQL Databases** I created a new database and got:
   - Hostname
   - Username
   - Password
   - Database name
3. Opened **phpMyAdmin**, selected the database, went to the **SQL**
   tab, pasted the contents of `database.sql`, and clicked **Go** to
   create the `users` table.

## Step 2: Edit the connection file

Opened `db_connect.php` and filled in my real server credentials
(only in the copy deployed on hosting, not in this GitHub copy):

```php
$db_host = "sqlXXX.infinityfree.com";
$db_user = "if0_XXXXXXXX";
$db_pass = "your_password_here";
$db_name = "if0_XXXXXXXX_formdb";
```

## Step 3: Upload the files to InfinityFree

**Using File Manager:**
1. Opened **File Manager** from the InfinityFree control panel.
2. Went into the `htdocs` folder.
3. Uploaded all project files (index.php, toggle.php, db_connect.php,
   and the assets folder) directly into `htdocs`.

After uploading, I opened my site's link to confirm the form and
table were working correctly.

## Step 4: Push the project to GitHub

```bash
git init
git add .
git commit -m "Initial commit: PHP + MySQL form with AJAX toggle"
git branch -M main
git remote add origin https://github.com/USERNAME/REPO_NAME.git
git push -u origin main
```

## Security note

I kept the real database credentials out of this GitHub copy; the
values in `db_connect.php` here are just placeholders. The real
credentials only exist in the copy deployed on InfinityFree hosting.
