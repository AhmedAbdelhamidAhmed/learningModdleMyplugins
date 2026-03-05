<?php
require_once('../../../config.php');
require_login();
require_capability('moodle/site:config', context_system::instance());
purge_all_caches();
echo "Caches purged! You can now visit index.php";
