<?php
/**
 * NOT part of Blood Donor's Network.
 *
 * This path previously held an accidental leftover from a different project
 * (employee/performance inserts against database `srbd2`, with redirects to
 * an unrelated host). The old body was removed from the live tree so it
 * cannot be executed from this repository.
 */
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
echo "Disabled leftover script — not part of Blood-Network.\n";
exit;
