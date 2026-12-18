<?php
// Guard: do not list uploaded files.
http_response_code(403);
echo 'Forbidden';
