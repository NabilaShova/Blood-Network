<?php
/**
 * Database settings template for Blood Donor's Network.
 *
 * Copy to config.php and fill in local values:
 *   cp config.example.php config.php
 *
 * NOTE: Most PHP scripts in this repo still hardcode mysqli connection
 * arguments (localhost / root / empty password / logintest). They do not
 * automatically load this file yet. Use this file as the documented place
 * for credentials, and align script connection strings with these values
 * when you set up a non-default MySQL user.
 *
 * Do not commit config.php with real passwords.
 */

return [
    'db_host' => 'localhost',
    'db_user' => 'root',
    'db_pass' => '',          // set your local MySQL password
    'db_name' => 'logintest',
];
