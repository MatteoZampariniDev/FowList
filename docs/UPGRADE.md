# Upgrading a live installation

This guide takes a running installation from commit `66b3574` (branch `main`, "Clear database
connection variables") to the version that contains the review fixes. It is written for the person
who runs the servers. The fixes were written and checked by AI agents. Neither they nor the person
who ran them had access to the live servers, their databases or their configuration, so every
statement about production below is either read from the code or marked as something to check.

The repository holds three applications that are upgraded together:

| Part | Folder | What it is |
|---|---|---|
| Main site | repository root | the list builder, saved lists, print pages, accounts |
| Second site | `ty/` | a separate copy of the same application for other periods |
| Admin panel | `ty/fowlistadministration/` | the data editor |

The error log that used to be in the repository was written by an installation in a folder named
`ty.fowlist.com`; its last entry is from December 2025. Look on the server for both: a folder
`ty/` inside the web root of the main site, and a folder `ty.fowlist.com`.

- If only the second exists, or both names lead to the same folder, read `ty/` in this guide as
  that folder, and leave `/ty` out of the addresses on its own host name.
- If they are two separate folders, do every step of section 2 in both. Then upgrade every folder
  that is in use, each with its own connection values (section 4, step 3). Both can be in use: one
  for visitors, the other for the admin panel. Move a folder that neither visitors nor the panel
  use out of the web root, once it is in your backup. Section 2 alone does not make the old code
  safe: any visitor can still reach the database through its other pages.
- Always open the admin panel at an address that contains `/ty/fowlistadministration/`: its login
  cookie is valid only there.
- If old copies of either site lie in other folders, move every copy that is no longer used out of
  the web root. A copy that must stay needs every step of section 2 and the upgrade too: section 2
  alone does not close the holes in the old pages.

## The short version

The whole procedure on one page, in this order. Each line names the part of this guide that has
the exact file names, commands and reasons. Read that part before you do the step: the details
there are what keep it safe. Read the notes above first, and look on the server for what they
name: a folder `ty.fowlist.com`, and old copies of either site in other folders. An old copy that
stays in the web root keeps the holes open, whatever you do here. If you have a separate test
installation, upgrade that one first.

**Today, without the upgrade** (these close holes that are open now)

1. Ask the people who edit data in the admin panel to finish their work. Back up all files and
   all databases to a place outside the web root (section 3.2). Never copy this first backup back
   as a whole: it holds the exposed files and the old passwords.
2. Delete the unused files on the server: the list in section 4, step 5,
   `ty/fowlistadministration/generatepw.php` and `listPrintGetPDF.php` (section 2, step 1).
3. Delete every `sess_*` file in `ty/sessions_tmp/`, then upload the new
   `ty/sessions_tmp/.htaccess` (section 2, step 2; section 4, step 2, says where the new files
   come from).
4. Change the database passwords, the admin panel passwords and the Turnstile secret key that can
   be read in the repository or its history. Enter each new database password and the new
   Turnstile key in the files on the server at once; the panel passwords are changed in the
   database. Rotate the Turnstile key on the existing widget; do not create a new widget.
   Afterwards delete the `sess_*` files once more (section 2, step 3).
5. Empty the tables `remember_tokens` and `password_reset` in the user database of each site, as
   close to the upgrade as you can (section 2, step 4).
6. Check in a browser that log and session files answer 403 or 404 (section 2, step 5). Then make
   the backups again (section 3.2): this second backup is the one for going back.

**Before the upgrade**

7. Check the server: PHP 7.4 or newer, the PHP extension `dom`, error logging switched on for the
   main site, HTTPS (section 3.1).
8. Run the queries of sections 3.3 and 3.4 and act on the answers as described there. Three of
   them can need a change before the upgrade: the size of `saved_lists.url` and `urlToList`, the
   right of each site's database user to `DELETE` from `remember_tokens` and `password_reset`,
   and the column `users.dpPresets`.

**The upgrade**

9. Choose a quiet moment, and ask the panel editors to close the admin panel until you are done
   (section 4, step 1). If the second backup of step 6 is not from today, make it again now.
10. Get the new files (section 4, step 2). Put your own connection values into
    `sqlServerinfo.php`, `ty/sqlServerinfo.php` and `ty/fowlistadministration/api/db.php`, and
    check that each of the three is right on the server (section 4, step 3).
11. Copy every other changed and new file to the server (section 4, step 4). Three exceptions:
    - copy `ty/.htaccess` only if the one on your server is still the same as in `66b3574`;
      otherwise keep yours and add the new rule by hand (section 4, step 6);
    - do not copy `listPrintGetPDF.php` unless you use it;
    - copy `cssVersion.php` and `ty/cssVersion.php` last.

    Then put your Turnstile secret key into `register.php` and `ty/register.php` again: the copy
    replaced it with the value of the repository (section 4, step 3).
    `ty/fowlistadministration/generatepw.php`, deleted in step 2, comes back with this copy: the
    new version answers 404 in a browser.
12. Make sure none of the files listed in section 4, step 5, is on the server again.
13. Unless `/error_log` and `/connection.log` of the main site already answer 403, add the rule
    that refuses them (section 4, step 6). If the second site answers on a host name of its own,
    allow that host name in the Turnstile widget (section 4, step 7).
14. Run the checks of section 5. Check 15 deletes and refills live tables: do it only if you
    rebuild anyway, and dump that database first. Then tell users and panel editors what behaves
    differently (section 6).

**If a check fails and the cause is not obvious**

Go back as section 7 describes: copy the second backup over the web root, except the items listed
there, then do everything that section says to do after copying. What you did in steps 1 to 6
stays.

## 1. What was tested, and what was not

Tested, on a throwaway copy that never touched a live system:

- All 94 PHP files pass `php -l` on PHP 7.4.33 and on PHP 8.3.38; the 8 changed scripts pass
  `node --check`.
- 234 scripted requests (builder, AJAX endpoints, login, registration, password reset, saved lists,
  print pages, admin panel; both sites) were replayed against `main` and against this version on
  PHP 7.4 and 8.3 with MariaDB 10.11.

  | | PHP 7.4, before | after | PHP 8.3, before | after |
  |---|---|---|---|---|
  | Requests ending in a fatal error | 9 | 0 | 7 | 0 |
  | Answers with status 500 or higher | 7 | 0 | 7 | 0 |
  | PHP warnings and notices logged | 325 | 34 | 315 | 33 |
  | SQL errors | 0 | 0 | 0 | 0 |

  About two thirds of the answers differ from `main`. They were compared with the intended
  changes in two rounds while the fixes were made, and no regression was left.
- 50 findings are critical or high. 10 are closed by deleting the file, 3 need new credentials
  (section 2), 37 are fixed in code. For 34 of those 37 a recorded run (a request on PHP 7.4, or
  for two of them a headless browser on a test page) shows the defect on `main` and its absence
  here. The other 3 are browser-side and were checked with script-level tests only.

Not tested:

- **The real database.** The repository has no schema file, so the test schema was inferred from
  the code, and most test data was made up. Section 3 lists the checks to run on the real schema.
- **Apache and the real PHP configuration.** The tests used PHP's built-in web server. `.htaccess`
  rules were not exercised.
- **A real browser on real pages**, the Cloudflare Turnstile captcha, outgoing mail, `wkhtmltopdf`
  and HTTPS.
- MySQL itself (only MariaDB 10.11).

Because of this, upgrade a copy first if you have one. If you do not, follow the order below. The
upgrade itself (section 4) can be undone; the clean-up of section 2 is meant to stay.

## 2. Do these first: they do not depend on the upgrade

These close holes that exist today and stay open until someone with server access acts. Removing a
value from the repository does not help: the repository is public and its history keeps every old
version. Do them in this order, at a quiet time, and ask the people who edit data in the admin
panel to finish first: step 2 logs them out, and an edit in progress is lost.

0. **Make the backups of section 3.2 first** (files and databases), outside the web root. Label
   this copy "before section 2". It holds the exposed files and the old passwords, so never copy
   it back as a whole. When section 2 is done, make the backups of section 3.2 again: that second
   copy is the one section 7 uses.
1. **Delete the unused files on the server now**: every file listed in section 4, step 5,
   `ty/fowlistadministration/generatepw.php` and `listPrintGetPDF.php`. No page of the running
   version uses or links to them, so nothing stops working, unless you open the PDF page by its
   address yourself. Why now:
   - `manage_table.php` and `ty/manage_table.php` show database tables to any visitor, without a
     login. Treat the tables of both sites as possibly read, the user accounts included (addresses
     and password hashes). Passwords set through the old reset page of the main site are stored as
     unsalted MD5, which is easy to reverse from a copy of the table. Whether to tell your users
     and ask them for new passwords is your decision.
   - `tokentransfer.php` creates a "remember me" login for every user each time anyone opens it.
   - `generatepw.php` adds an admin panel account, with the name and password written in the
     file, each time anyone opens it. The new version of this file answers 404 in a browser and
     only runs from the command line.
   - `listPrintGetPDF.php` builds a shell command from the address a visitor sends, without
     escaping it. The page stops with an error unless a `vendor/` folder is on the server. If
     one is there, a visitor may be able to run commands on the server. Delete the file even if
     you use the page: the new version passes the address safely, and you put it back with the
     upgrade (section 4, step 4). If a `vendor/` folder is there, also look in the web root for
     files you do not know before you make the second backup, and change every database password
     in `sqlServerinfo.php`, `ty/sqlServerinfo.php` and `ty/fowlistadministration/api/db.php` as
     in step 3, also one that was never in the repository.
2. **Delete the PHP session files of the admin panel**: every file named `sess_*` in
   `ty/sessions_tmp/`. Three such files were committed to the public repository. A session id in
   them that is still valid lets anyone use the admin panel as that user. Deleting them logs the
   panel users out; they log in again. Then copy `ty/sessions_tmp/.htaccess` from the new version
   to the server, so that new session files cannot be downloaded.
3. **Change these credentials**, if any of them is still in use. The values are not repeated here.
   - The database password in `sqlServerinfo.php`, line 23.
   - Four database passwords of the second site that are readable in the history (the file
     `ty/sqlServerinfo.php` as it stood before commit `66b3574` emptied it, for example at
     commit `a400af1`): the periods `TY`, `AT` and `CpC`, and the user database. The `TY`
     password was also in `ty/fowlistadministration/api/db.php`.
   - The admin panel password that was written in `ty/fowlistadministration/generatepw.php` in
     earlier commits, and the password of every panel account created with it.
   - The Cloudflare Turnstile secret key in `register.php` and `ty/register.php`, line 27, and the
     older key in the comment on line 28. In the Cloudflare dashboard, rotate the secret key of
     the existing widget and put the new value into both files at once. Do not create a new widget
     instead: a new widget has another site key, and the site key is written in `createUser.htm`
     and `ty/createUser.htm`. Until both files have the new value, registration can fail with
     "Failed human verification". If the older key belongs to another widget, rotate or delete
     that one too.

   After changing a password at the database, enter it at once in every file on the server that
   uses that database user: `sqlServerinfo.php`, `ty/sqlServerinfo.php` and
   `ty/fowlistadministration/api/db.php`. Until then the pages that use it cannot connect.

   The panel has no screen for changing a password. Do it in the database that
   `ty/sqlServerinfo.php` names in `$userDB`:

   ```sql
   SELECT id, username FROM admin_users;

   -- For each account you know: a new password.
   UPDATE admin_users SET password_hash = '<hash>' WHERE id = <id>;

   -- The same name more than once: generatepw.php adds a row each time it is opened. Keep one row
   -- (id 5 for the administrator, otherwise the one that has rows in user_database_access), give
   -- it the new password, and delete the others as below.

   -- For each account you do not know (never id 5, the administrator):
   DELETE FROM user_database_access WHERE user_id = <id>;
   DELETE FROM admin_users WHERE id = <id>;
   ```

   Make the hash on any machine with PHP. Run this, then type the new password and press Enter:

   ```
   php -r "echo password_hash(trim(fgets(STDIN)), PASSWORD_BCRYPT), PHP_EOL;"
   ```

   The password is read from the keyboard, so the shell cannot change it and it is not kept in the
   shell history. The hash is 60 characters long. Update the row; do not create a new account in
   its place: the administrator is the account with id 5, and a new account gets another id. Test
   the new login in a private browser window before you close your own session.

   When the panel passwords are changed and unknown accounts are removed, delete every `sess_*`
   file in `ty/sessions_tmp/` once more. A session opened with an old password stays valid until
   its file is gone.
4. **End all "remember me" logins and open reset links once**, in the user database of each site
   (it may be the same database):

   ```sql
   DELETE FROM remember_tokens;
   DELETE FROM password_reset;
   ```

   `tokentransfer.php` may have created logins for every user, and both tables may have been
   read. In the running version a reset link never expires, so a link read from the table still
   works today.

   What is lost: remembered logins (people log in again with their password) and reset links that
   were mailed but not used yet (people ask for a new one). One more thing can be lost while the
   old version is still running: a person whose builder page is open and whose login has just
   ended can save a list that is stored without an owner, although the page says "List saved
   successfully!". Run this step as close to the upgrade as you can. To find such lists
   afterwards:

   ```sql
   SELECT id, name, saveDate FROM saved_lists WHERE user_id IS NULL OR user_id = 0 ORDER BY id DESC;
   ```
5. **Check that log and session files cannot be downloaded.** First log in to the admin panel, so
   that a session file exists, and note its name. Then open these addresses in a browser, for each
   host name the sites answer on. Each must give 403 or 404, never a file:
   - `/error_log` and `/connection.log`
   - `/ty/error_log`, `/ty/connection.log`, `/ty/fowlistadministration/error_log` and
     `/ty/fowlistadministration/api/error_log`
   - `/ty/sessions_tmp/` followed by the name of the session file

   If a host name has `ty/` itself as its web root, also try the same addresses without `/ty`.
   If a log file is served, add a deny rule for it to the `.htaccess` of that folder (section 4,
   step 6, has the lines). After the upgrade the error log also holds one line per failed login,
   with the user name that was typed and the address it came from.

## 3. Checks before you start

Nothing in this section changes anything.

### 3.1 Server

- **PHP 7.4 or newer.** This is not a new requirement: `functions.php` on `main` already uses
  `??=` and arrow functions, which need 7.4. The code was run on 7.4 and 8.3.
- PHP extensions. Already needed by `main`: `mysqli`, `pdo_mysql`, `curl` (captcha check), `json`,
  `session`, `zlib` (print pages), `SimpleXML` (admin panel) and a working `mail()`. **New:
  `dom`**, used by the SVG upload of the admin panel; without it that upload ends in an error.
  Check with `php -m` or in your hosting panel.
- **Error logging on the main site.** `index.php` no longer shows PHP errors on the page (`main`
  switched them on). The repository sets `log_errors = On` only for `ty/` (`ty/.user.ini`).
  Confirm that `log_errors` is on for the main site too, and find out where its log is written.
  Otherwise an error is a blank page with no trace.
- The sites are served over HTTPS. `main` already sets its login cookies with the `Secure` flag
  outside local hosts, and password reset links are now written with `https://`.

### 3.2 Backups

If you made these before section 2, make them again now: the copy for going back must hold the
state after section 2.

1. Copy the whole web root, including `ty/`, to a place outside the web root.
2. Dump every database the sites use: the user database, each period database of the main site
   and each period database of the second site. The names are in the two `sqlServerinfo.php` files
   on the server and in `ty/fowlistadministration/api/db.php`.
3. Keep a copy of the three files that hold your connection values (section 4, step 3). They
   differ from the repository on purpose.

### 3.3 Database

Run these in the user database and note the answers.

```sql
-- 1. Saved list links get a little longer (see section 6). Both columns must have room.
SHOW COLUMNS FROM saved_lists WHERE Field IN ('url', 'urlToList', 'name', 'tournament');
SELECT MAX(CHAR_LENGTH(url)) AS longest_url, MAX(CHAR_LENGTH(urlToList)) AS longest_print_url
FROM saved_lists;

-- 2. Reset tokens are still 64 characters, as before.
SHOW COLUMNS FROM password_reset WHERE Field = 'token';

-- 3. Addresses used by more than one account: a password reset now changes one of them only.
SELECT email, COUNT(*) AS accounts, MIN(id) AS account_that_is_reset
FROM users WHERE id > 0 AND email <> '' GROUP BY email HAVING COUNT(*) > 1;

-- 4. Lists saved without a login. They are no longer offered to visitors who are not logged in.
SELECT COUNT(*) FROM saved_lists WHERE user_id IS NULL OR user_id = 0;

-- 5. Rights of the database user the sites connect with.
SHOW GRANTS;
```

What to do with the answers:

1. If `url` or `urlToList` is a `VARCHAR` and the longest stored value is within about 20 % of its
   size, widen the column (or change it to `TEXT`) before the upgrade. A space in a nation, book or
   list name is now stored as `%20` (three characters instead of one), `&` as `%26`, and so on. A
   link that is cut off at the column size opens an incomplete list. Columns of type `TEXT` or
   larger need nothing.
2. `token` must hold 64 characters. It did before, so no change is expected.
3. and 4. are for your information; section 6 says what changes.
5. Run it as the user each site uses for the user database (`$phpUsername` in `sqlServerinfo.php`,
   `$phpUsernameUserDB` in `ty/sqlServerinfo.php`). It needs `DELETE` on `remember_tokens` and
   `password_reset`. On the second site the delete from `remember_tokens` is new: without the
   right, a reset there changes the password and then fails before it removes the link.

### 3.4 What this version expects from the schema

Every SQL statement that was added or changed was compared with the statements of `66b3574`. One column is named in SQL for the first time, and the code copes when it is missing. Everything else uses tables and columns the current version already uses. The checks below tell you where you stand. None of them blocks the upgrade.

In the user database:

```sql
SHOW COLUMNS FROM users LIKE 'dpPresets';
```

The Settings dialog of the main site could not save before (check 10 in section 5); now it can. `login.php` has always contained code that adds this column when it is missing, and the first successful save runs it:

```sql
ALTER TABLE users ADD COLUMN dpPresets VARCHAR(50) DEFAULT 'Book';
```

If the query above returns no row, run this statement yourself before the upgrade. Then no web request changes the schema, and it does not matter whether the database user of the site may alter tables. If you leave it and that user may not alter tables, saving the settings fails with "An error occurred, please try again."; nothing else is affected.

In each period database of the second site (the admin panel can now work on each of them, section 6):

```sql
SHOW COLUMNS FROM admin_generators LIKE 'lookup_table';
SHOW TABLES LIKE 'admin_generated_tables';
SHOW COLUMNS FROM admin_tables;
SHOW COLUMNS FROM admin_columns;
```

- No `lookup_table` column: panel users other than the administrator cannot read a generator's lookup table unless it is marked accessible. Nothing fails.
- No `admin_generated_tables` in a period database: "Rebuild Live Tables" for that period answers with an error and changes nothing. This is read from the code, not run.
- `admin_tables` or `admin_columns` missing or with other columns in a period database: schema sync and column comparison fail for that period with an error.

In each period database of both sites:

```sql
SHOW COLUMNS FROM cmdCardUnitModForPrintDB LIKE 'pricePerTeam';
```

No row: the print pages keep the flat card price, as before.

## 4. The upgrade, step by step

Do the steps in this order. Up to step 5 the old files are still in your backup and nothing in the
database has changed.

### Step 1. Pick a quiet moment

Logged-in users stay logged in. Password reset links that were mailed before the upgrade stop
working (section 6).

Ask the people who edit data in the admin panel to finish, close the panel before you start and
open it again afterwards. A panel page that stays open keeps the old script, which the new server
code refuses in places ("POST required"): new rows would get no id.

While files are being copied, old and new files are mixed for a moment and a page can fail. Copy
quickly, or copy to a folder beside the web root first and move the files in one go.

### Step 2. Get the new files

Take the files from the merged branch (a checkout, or the ZIP download of that commit). The exact
list of what changed between your version and the new one is printed by:

```
git diff --name-status 66b3574 <new commit>
```

`M` is a changed file, `A` a new one, `D` a file to delete. The list at the time of writing is in
section 8.

### Step 3. Keep your connection values

Three files on the server hold values that are blank or different in the repository. Do not
overwrite them blindly. For each one, either type your values into a copy of the new file on your
own computer and then upload that copy, or keep your file on the server and make only the change
described here.

| File | Your values | What changed in the file |
|---|---|---|
| `sqlServerinfo.php` | the variables near the top: `$servername`, `$phpUsername`, `$phpPassword`, `$dbname`, `$dbnameFS`, `$dbnameGW`, `$userDB`, `$dbnameEW`, `$cookieDomain` | only the two connection blocks at the end (`if (!isset($pdo)) {` and `if (!isset($conn)) {`): a failed connection is written to the PHP error log and answered with status 503 and the text "Database temporarily unavailable." instead of printing the driver's message |
| `ty/sqlServerinfo.php` | `$servername[...]`, `$phpUsername[...]`, `$phpPassword[...]`, `$dbname[...]` for each period, and `$servernameUserDB`, `$phpUsernameUserDB`, `$phpPasswordUserDB`, `$userDB` | the same two blocks, the same change |
| `ty/fowlistadministration/api/db.php` | `$host`, `$dbname`, `$user`, `$pass` | the lines after them: the connection is opened inside `try`, and a failure is logged and answered with status 500 and "Database connection failed." |

`register.php` and `ty/register.php` hold the Turnstile secret key (line 27). The repository has a
value there. Put your new key (section 2) into both after copying them.

Check before you go on: open each of the three files on the server and confirm that your host,
user, password and database names are in it and that the file has no syntax error
(`php -l <file>`, if you have a shell).

### Step 4. Copy the changed and new files

Copy every file marked `M` or `A` to the same path on the server, except the three files of
step 3. Whichever way you chose there, they are done: copying them again would replace your values
with the ones of the repository, and the sites could no longer connect.

- `ty/.htaccess`: copy it only if the file on your server is the same as the one at `66b3574`. If
  it differs (for example by a rule you added in section 2, step 5), keep yours and make the change
  of step 6 by hand.
- `cssVersion.php` and `ty/cssVersion.php` are in the list (1.94 to 1.95, and 1.51 to 1.52). They
  make browsers load the new `index.js`, `listPrint.js` and `showListsScripts.js` instead of a
  cached copy. **Copy these two files last**, when every other file is in place. If a visitor
  loads a page in between, the browser keeps the old script under the new number; if you think
  that happened, raise both numbers by one more. If your server already has a higher number,
  raise yours by one instead of copying the file. Old scripts against new pages is the one
  combination that was not tested.
- `listPrintGetPDF.php`: the old version is deleted (section 2). Copy the new one only if you
  use the page (step 5); otherwise leave it deleted.
- `ty/sessions_tmp/.htaccess` is new. The folder `ty/sessions_tmp/` must stay on the server and
  stay writable by PHP: the admin panel keeps its sessions there.
- The folder `docs/` holds this guide. It is not needed on the server. If you upload it, upload
  its `.htaccess` too.

### Step 5. Delete the removed files on the server

If you already deleted these files in section 2, only check that none of them is on the server
again. For `listPrintGetPDF.php` see the end of this step.

These files are gone from the repository because each one is unused and either broken or open to
abuse (no login check, SQL built from the address bar, a table editor without access control, a
registration form without the captcha). Uploading the new version does not remove them. Until they
are deleted on the server they can still be called.

Main site:

```
dbmanage.php
indexBetaPDOMigration.php
manage_table.php
saveList.php
spb_index.php
tokentransfer.php
```

Second site and admin panel:

```
ty/createUserBeta.htm
ty/fowlistadministration/compare.php
ty/indexBetaPDOMigration.php
ty/loginBeta.php
ty/manage_table.php
ty/menuTemp.php
ty/registerBeta.php
ty/saveList.php
ty/spb_index.php
```

The whole folder `ty/export/` (12 files: old copies of `functions`, `index`, `listPrintGet`, `login`, `menu` and `showLists`, each also with ` 8` in its name).

`ty/error_log` and the 3 files `ty/sessions_tmp/sess_*` are no longer tracked either. On the server, delete the session files (section 2). The error log may stay, as long as it is not served (section 2); it is listed in `.gitignore` now.

`listPrintGetPDF.php` is still in the repository, in a corrected form. The old version must not
stay on the server (section 2, step 1). Copy the new one only if you use the page: nothing in the
application links to it, and it starts one `wkhtmltopdf` process per request for any visitor, if
that program is installed. The old version stopped with an error unless a `vendor/` folder was on
the server. The new one does not need that folder, so it may start working after the upgrade
without anyone having asked for it.

### Step 6. `.htaccess`

- `ty/.htaccess` has one new rule, placed after `RewriteEngine On`:

  ```
  # PHP writes its error log beside the scripts (.user.ini): never serve it.
  RewriteRule (^|/)error_log$ - [F,L]
  ```

  If the file on your server differs from the repository, add these two lines by hand instead of
  copying the file.
- The repository has no `.htaccess` for the main site, so none is delivered. A 404 in the checks
  of section 2 may only mean that the main site had no log file yet: the new version writes one
  line per failed login, so the file can appear after the upgrade. Unless `/error_log` and
  `/connection.log` already answer 403, add to the `.htaccess` in the web root (create the file
  if there is none):

  ```
  <FilesMatch "^(error_log|connection\.log)$">
      Require all denied
  </FilesMatch>
  ```

  (On Apache 2.2 use `Order allow,deny` and `Deny from all` inside the block.)

### Step 7. Cloudflare Turnstile for the second site

`ty/createUser.htm` now shows the same captcha widget as the main site. Registration on the second
site did not work without it, because `ty/register.php` has always required the captcha answer.

If the second site is served as `/ty/` under the host name of the main site, there is nothing to
do. Only if it answers on a host name the widget does not allow yet: add that host name to the
widget in the Cloudflare dashboard. Until then registration there fails with "Failed human
verification".

### Step 8. Check the result

Section 5 has the list. If a check fails and the cause is not obvious, go back (section 7) and
report what you saw.

## 5. Checks after the upgrade

Use a normal browser window and a test account. Do each line on the main site and, where it
applies, on the second site.

| # | Do this | Expect |
|---|---|---|
| 1 | Open the start page, choose a period, a nation and a book | The formations appear. No error text on the page |
| 2 | Build a small list: one formation, a few platoons, one option, one command card | Points add up as before for that unit |
| 3 | Open the browser's developer tools, Network tab, reload | `index.js?v=1.95` (second site: `?v=1.52`) is loaded |
| 4 | Log in | You are logged in. With a wrong password: the answer takes about one second longer, and says only that the login failed |
| 5 | Save the list with a name that contains a space and `&`, for example `Test A&B` | "List saved successfully!". The list is under "View all lists" with the full name |
| 6 | Open that list from "View all lists", change it, choose it under "Update selected", update | "List updated!". Its event, if it had one, is still set |
| 7 | Open an old list that was saved before the upgrade | It loads with the same units. Its total can differ where the old price was wrong (section 6) |
| 8 | Open the print view and the second print layout of a list | Both pages show the units, with prices |
| 9 | Under "View all lists": tick two lists, duplicate them, then delete the copies | Exactly two copies appear, each with its print buttons, and exactly those are deleted |
| 10 | Main site only: open Settings, change the points preset, save | "Settings saved successfully!" (this failed before) |
| 11 | Log out, request a password reset for the test account, open the link from the mail, set a new password, log in | The mail arrives at the address stored for the account, with an `https://` link. The new password works |
| 12 | Register a new account on the main site, and on the second site after step 7 | The captcha shows, and the account is created |
| 13 | Without logging in, open `/showLists.php` | No lists of other people |
| 14 | Admin panel: log in as the administrator, open a table, change one cell, reload | The change is saved |
| 15 | Admin panel, only if you rebuild anyway: **this deletes and refills live tables.** Dump that period's database immediately before. Choose the period whose database is named in `db.php`, the only one the button worked on before, then "Rebuild Live Tables" | "rebuilt N tables". If you have no copy to test on, skip this check |
| 16 | Admin panel: log in as a user who is not the administrator | Tables marked accessible can be opened and edited as before. Other tables answer "Invalid table" |
| 17 | Look at the PHP error log of each site after these steps | No "Fatal error" lines. One "Failed login" line for the wrong password of check 4. If that line is missing, logging is off (section 3.1) |
| 18 | Open `/error_log`, `/connection.log`, `/ty/error_log`, `/ty/sessions_tmp/` plus the name of an existing session file, `/manage_table.php`, `/ty/manage_table.php`, `/ty/fowlistadministration/generatepw.php`, `/listPrintGetPDF.php` unless you copied its new version on purpose, and `/docs/UPGRADE.md` if you uploaded it | 403 or 404 for every one. If check 17 found a log file under another name inside a web folder, open its address too. If whole pages answer 500 right after an `.htaccess` change, undo that change |

## 6. What behaves differently

Most changes only affect requests that were broken or hostile. These are the ones a normal user or
an editor can notice.

**Accounts**

- Password reset links are valid for one hour and at most one mail is sent per address every five
  minutes. Links mailed before the upgrade no longer work: the person asks for a new one.
- A reset stores the password with `password_hash()` (the main site stored MD5 at this point
  before; login already upgraded such passwords) and ends the "remember me" logins of that account.
- When several accounts share one address, a reset changes the account with the lowest id only,
  and the mail names its user name. Before, one reset changed the password of all of them.
- The reset form says the same thing whether or not the address is known.
- The reset mail of the second site still links to the reset page of the main site
  (`https://fowlist.com/reset_password.php`), as before. That works when both sites use the same
  user database. If yours do not, check 11 of section 5 fails on the second site with "Invalid or
  expired token.": change the address in `ty/send_reset_link.php`, line 44, to the reset page of
  the second site, and keep `?token=$token` at its end.
- After a wrong password the answer is delayed by one second and the attempt is written to the
  error log.
- Saving or updating a list without being logged in is refused with a message. Before, such
  requests wrote rows that belonged to nobody, or changed another person's list.

**Lists and prices**

- Links stored for saved lists are percent-encoded from now on. Lists saved earlier keep their old
  form and load as before.
- A few prices are calculated the way the builder shows them, so the total of an existing list can
  change when it is opened again: options with a flat price where a dynamic price exists, "replace
  all" options, command card counts, and some formation and card cases. The stored row keeps its old
  total until the list is saved again, so "View all lists" can show the old number for a while.
- Infantry with a Panzerfaust option is printed with its Panzerfaust picture where that picture
  exists, on PHP 7.4 and 8 alike.
- A platoon whose prerequisite is no longer selected is unticked together with its options and
  points, also when the HQ is switched.
- An allied formation whose book no longer matches is dropped when an old link is opened, instead of
  staying half selected.
- On the main site lists of the period `AT` are no longer mixed into "View all lists"; on the second site
  they are shown. This assumes both sites use the same user database.
- A copy made with "Duplicate" now keeps its print buttons. Copies made before the upgrade still
  have none: open such a list and save it with "Update selected" to get them.
- The Settings button is gone from the second site. It never worked there.
- The QR code on print pages now carries the points, which makes the code denser. Scan one printed
  page to be sure it still reads.

**Admin panel**

- The administrator is still the panel user with id 5. For every other user the server now enforces
  what the page already hid: tables without `access = 1` in `admin_tables` cannot be read or
  written (a table that a generator uses as lookup table can still be read), comments of such
  tables cannot be read or changed, `compareColumns.php` refuses them, and "sync column" and the
  validation page are for the administrator only.
- "Rebuild Live Tables" and "Sync Metadata for backend" work on the period chosen in the panel and
  are refused when no period is chosen. Before, they always worked on the default database of `db.php`.
- Uploaded SVG files are refused when they contain script. Files uploaded earlier are not checked
  again. To look for one: search `ty/img/*.svg` for `<script` and for ` on` followed by a word and
  `=` (for example `onload=`).
- Panel users other than the administrator can change or delete only their own comments. When they
  try to change the comment someone else wrote on a cell, the page answers "The comment was not
  saved: Access denied". The cell keeps showing the refused text until the page is loaded again,
  and a refused removal shows no message: the comment is back after a reload. A comment whose
  stored author name belongs to no current panel user can be changed or deleted only by the
  administrator. A comment the administrator changes counts as the administrator's from then on.
- `generatepw.php` no longer works in a browser (404). To add a panel account, set name and
  password in the file, run it from the command line inside `ty/fowlistadministration/`, then add
  the periods of the new account to `user_database_access` (`user_id`, `database_name`).
  Afterwards empty both values in the file again, and never commit the file with values in it.
- An edit is saved to its own table before another table or period is loaded.
- Typing a new value over the key of a row (its primary key column) now renames that row: the row
  under the old key is gone. Before, it added a second row and kept the old one. Tell the editors:
  to make a copy, insert a new row and fill it in, and do not type or paste over the key of an
  existing row. Other tables and saved lists that use the old key are not changed with it.
- Emptying a number cell stores `NULL` when the column allows it, and 0 otherwise. Before, it always
  stored 0.
- The first time you rebuild a period other than the one named in `db.php`, dump that period's
  database first. The rebuild deletes and refills the generated tables of that period from that
  period's own rules in `admin_generated_tables`, which the button never used before.
- The panel's script is loaded with a version number, so no cache has to be cleared.

**Operation**

- When a database cannot be reached, visitors get status 503 and a short text; the reason is in the
  PHP error log, not on the page.
- Errors of the login, registration and reset pages go to the error log instead of the page.

## 7. Going back

Copy the backed-up files over the web root again, with these exceptions. Do **not** copy back:

- the files deleted in section 4, step 5, `ty/fowlistadministration/generatepw.php` and
  `listPrintGetPDF.php` (the old version of the PDF page must not return);
- `ty/.htaccess` and the folder `ty/sessions_tmp/` (keep the new `.htaccess` files; the backup
  may also hold old session files);
- the `.htaccess` in the web root, if you added the log rule to it (section 4, step 6);
- any folder or old copy you moved out of the web root (see the notes at the top of this guide).

The old version does not need the deleted files, and restoring anything in this list opens the
holes of section 2 again.

After copying, check that `sqlServerinfo.php`, `ty/sqlServerinfo.php`,
`ty/fowlistadministration/api/db.php`, `register.php` and `ty/register.php` hold the current
passwords and keys, not older ones. Then set the numbers in `cssVersion.php` and
`ty/cssVersion.php` higher than any number either file has had on this server: 1.96 and 1.53 if
you copied the delivered files unchanged, more if you raised them (section 4, step 4). Otherwise
a browser can keep a new script with the old pages.

No database restore is needed for going back. This version changes no existing row on its own and
creates no table. It adds one column, `users.dpPresets`, the first time somebody saves the
settings, unless the column is already there (section 3.4); the old code ignores that column.
Exception: if "Rebuild Live Tables", "Sync Metadata for backend" or a column sync was used in the admin panel
and the result is wrong, restore that period's dump.

Rows written while the new version was live stay readable by the old code:

- lists saved meanwhile have percent-encoded links, which the old pages open correctly;
- passwords set through a reset are stored with `password_hash()`, which the old login accepts;
- reset tokens issued meanwhile work in the old reset page, which never expires a link. Remove
  them after going back: `DELETE FROM password_reset;`

The steps of section 2 (deleted files, changed credentials, ended logins) are not undone by going
back, and should not be.

## 8. File list at the time of writing

Compared with `66b3574`: 84 files changed, 4 added, 31 deleted. Print the current list with the command in section 4, step 2.

Changed, main site (37):

```
InitiatePDO.php
cleanup_expired_tokens.php
createUser.htm
cssVersion.php
duplicate_selected_url.php
duplicate_url.php
edit_multiple_url.php
fetchCardDetails.php
fetchPlatoonDetails.php
fetch_data.php
functions.php
getNewLink.php
htmlFunctions.php
index.js
index.php
listJsonGet.php
listPrint.js
listPrintGet.php
listPrintGetBFStyle.php
listPrintGetPDF.php
list_all_teams.php
login.php
menu.php
process.php
register.php
reset_link_sent.php
reset_password.php
saveNewLink.php
save_row.php
select_team_to_list.php
selectedCardConfig.php
selectedPlatoonConfig.php
send_reset_link.php
showLists.php
showListsFunctions.php
showListsScripts.js
sqlServerinfo.php
```

Changed, second site (34):

```
ty/.htaccess
ty/InitiatePDO.php
ty/createUser.htm
ty/cssVersion.php
ty/duplicate_selected_url.php
ty/duplicate_url.php
ty/edit_multiple_url.php
ty/fetchCardDetails.php
ty/fetchPlatoonDetails.php
ty/fetch_data.php
ty/functions.php
ty/getNewLink.php
ty/htmlFunctions.php
ty/index.js
ty/index.php
ty/initiate_reset_password.php
ty/listPrint.js
ty/listPrintGet.php
ty/listPrintGetBFStyle.php
ty/login.php
ty/menu.php
ty/process.php
ty/register.php
ty/reset_link_sent.php
ty/reset_password.php
ty/saveNewLink.php
ty/save_row.php
ty/selectedCardConfig.php
ty/selectedPlatoonConfig.php
ty/send_reset_link.php
ty/showLists.php
ty/showListsFunctions.php
ty/showListsScripts.js
ty/sqlServerinfo.php
```

Changed, admin panel (13):

```
ty/fowlistadministration/api/compareColumns.php
ty/fowlistadministration/api/db.php
ty/fowlistadministration/api/rebuild.php
ty/fowlistadministration/api/syncSchema.php
ty/fowlistadministration/api/table.php
ty/fowlistadministration/api/validate.php
ty/fowlistadministration/dpParse.html
ty/fowlistadministration/generatepw.php
ty/fowlistadministration/index.php
ty/fowlistadministration/js/admin.js
ty/fowlistadministration/js/adminValidation.js
ty/fowlistadministration/login.php
ty/fowlistadministration/validation.html
```

Added (4):

```
.gitignore
docs/.htaccess
docs/UPGRADE.md
ty/sessions_tmp/.htaccess
```

Deleted (31): see section 4, step 5.

## 9. Known gaps

- Thirteen confirmed findings are not fixed. Four need new credentials (section 2). Five sit in
  command card code of the second site that could not be run without its database, where a wrong
  fix would change saved card selections. One of these five, the database used for the settings of
  a force card, is probably closed by a change made for another finding; that was not run. One
  affects both sites: after a card platoon that can be taken more than once, the selection of a
  later card platoon can be lost; a fix would break links already saved. Three are choices for the
  site owner: the default of the display preference, a login limiter for the admin panel, and an
  `.htaccess` for the main site. The pull request lists them.
- Forty-nine further observations of the review could not be confirmed either way. They were not
  worked on as findings; a few are covered by changes made for others (the shell command of the
  PDF page is one).
- The checks named under "Not tested" in section 1.
