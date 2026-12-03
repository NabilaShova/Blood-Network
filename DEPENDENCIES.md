# Dependencies

Blood Donor's Network has **no Composer or npm packages**. Runtime needs:

| Requirement | Notes |
| --- | --- |
| PHP | Historically developed on ~PHP 7.2; needs the **mysqli** extension |
| MySQL or MariaDB | Import `Database/logintest.sql` into database `logintest` |
| Web server | Apache (XAMPP/WAMP) or `php -S` built-in server |
| Browser CDN (optional) | Many pages load Bootstrap 3.3.7 and jQuery 3.3.1 from public CDNs |

There is no lockfile. See `config.example.php` for database settings and the root `README.md` for setup and known limitations.
