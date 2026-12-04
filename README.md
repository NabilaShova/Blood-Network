# Blood Donor's Network

Early full-stack PHP project (circa 2018–2019) that connects **blood donors**, **members seeking blood**, and an **admin** through a simple MySQL-backed web app.

> **Status: historical / WIP for modern use.** This is a learning-era portfolio piece, not a production blood bank system. It has no real-time messaging (donors and seekers contact each other manually). Stack and security practices are aged; see [Limitations](#limitations--honest-wip).

---

## Problem

People who need blood and people who can donate often lack a shared, searchable place to find each other. This app was built to:

- Let members register and browse donors by blood group and related info
- Let donors register profiles (blood group, last donation date, contact details)
- Host a simple forum for blood requests and an announcements board
- Give an admin a dashboard to view members, donors, forums, feedback, and announcements

## Features (what the code implements)

| Area | What works in the codebase |
| --- | --- |
| Public home | `index.php` — member login, donor login, member signup |
| Members | Signup (`signup.php`), login (`member_check.php`), member home (`test.php`), browse donors / forums / announcements / feedback / contact |
| Donors | Registration (`regdonor2.php` → `adddonor.php`), login (`donor_check.php`), donor home (`donor.php`), forum posts, feedback, announcements |
| Admin | Separate login page (`administration.php` → `ad_log_process.php`), dashboard (`admin.php`) to view/search members & donors, forums, feedback, post announcements |
| Data | Sample MySQL dump in `Database/logintest.sql` (users, donors, forums, feedback, announcements) |

**Known product gap (from original project description):** no in-app real-time chat; users must contact each other offline using listed phone/email.

## Stack

| Layer | Choice |
| --- | --- |
| Language | PHP (procedural scripts; mysqli) |
| Database | MySQL / MariaDB |
| Front end | Server-rendered HTML, CSS; Bootstrap 3.3.7 + jQuery 3.3.1 via CDN on many pages |
| Auth | PHP sessions; member/donor passwords stored as **MD5** hashes; admin is a **hardcoded** username/password check in PHP (not a DB user) |
| Packaging | No Composer, no framework, no Docker — classic XAMPP/WAMP-style layout |

**Dependencies:** PHP with the **mysqli** extension, and a MySQL/MariaDB server. There is no `composer.json` or npm manifest. CDN assets need network access when loading those pages.

## Setup

1. Install a local stack with PHP + MySQL (e.g. XAMPP, WAMP, Laragon, or PHP built-in server + MySQL).
2. Create an empty database named `logintest`.
3. Import the sample schema and data:

   ```bash
   mysql -u root -p logintest < Database/logintest.sql
   ```

   (Or use phpMyAdmin → Import → select `Database/logintest.sql`.)

4. Copy the config example and adjust credentials to match your MySQL user:

   ```bash
   cp config.example.php config.php
   ```

   Edit `config.php` with your host, user, password, and database name.

5. **Important:** most scripts currently **hardcode** `localhost` / `root` / empty password / `logintest` inline (they do not load `config.php` yet). For a first local run, either:
   - use a MySQL `root` user with an empty password and DB `logintest` (typical default XAMPP), **or**
   - search/replace the connection arguments in the PHP files to match your setup.

6. Place this repo under your web root (e.g. `htdocs/Blood-Network`) **or** serve the project directory with PHP’s built-in server (see below).

## Run

From the project root (with MySQL running and `logintest` imported):

```bash
php -S 0.0.0.0:8080
```

Then open `http://localhost:8080/index.php`.

### Demo logins (local sample data only)

These exist so recruiters/reviewers can try the flows locally. **Do not reuse them anywhere public or production.**

| Role | How to open | Credentials |
| --- | --- | --- |
| Admin | `administration.php` | username `admin` / password `admin` (hardcoded in `ad_log_process.php`) |
| Member | Member Login on `index.php` | Sample users in SQL (e.g. `rifat`); password for several seeded accounts is `1234` (stored as MD5) |
| Donor | Donor Login on `index.php` | Sample donors in SQL (e.g. `r1f4t`); password for several seeded accounts is `1234` (stored as MD5) |

Other seeded rows use different MD5 hashes; easiest path for a known password is to **sign up a new member** or **register a new donor**.

`database-and-table.txt` is a plain-text sketch of the original CREATE TABLE statements (informational; prefer the SQL dump).

## Project layout (high level)

```
index.php / administration.php   Entry UIs (member/donor vs admin)
*_check.php / signup.php / add*.php   Auth and write endpoints
test.php / donor.php / admin.php      Role homes after login
contact.php / donor_contact.php / admin_contact.php   Role contact pages
Database/logintest.sql                Sample DB
config.example.php                    DB settings template (no secrets)
conn.php / dbh.php                    Legacy/unused connection experiments (see WIP)
```

## Limitations & honest WIP

- **Not production-ready:** MD5 passwords, SQL built from string concatenation, admin credentials in source, weak session checks on some pages.
- **Aged PHP:** uses patterns from ~PHP 7.2 era (`get_magic_quotes_gpc` in unused helpers; `dbh.php` still calls removed `mysql_*` APIs and is not used by the live flow).
- **Config not centralized:** `config.example.php` documents intended settings; runtime scripts still embed DB credentials.
- **No Composer / tests / CI / Docker.**
- **No real-time messaging** (by design of the original project).
- **Leftover file:** `project_perform_insert.php` targets a different database (`srbd2`) and is **not** part of Blood-Network flows — treat as accidental leftover.
- **Alternate/legacy scripts:** `login.php` / `donor_login.php` compare plaintext passwords (will not match MD5 sample data); the working paths are `member_check.php` and `donor_check.php`. `login.html` / `BDN.html` / `fake.php` are unused or demo stubs.
- **Contact links:** social “Contact” actions on the contact pages are plain links (invalid nested `<button><a>` markup was cleaned up).
- **Security note:** sample dump includes fictional contact details for demo personas; seeded passwords are weak and for local demos only.

## What a recruiter should take away

This repo shows early **full-stack web** work: multi-role auth flows, CRUD against MySQL, and a domain-specific UI for blood donation networking. It is **not** a data-science or modern security showcase. Prefer newer projects on the profile for production engineering or analytics depth.
