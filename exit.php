<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/functions.php';

unset($_SESSION[quiz_session_key()]);
redirect('/index.php');
