<?php
    require_once __DIR__ . "/FASTDB/FASTDB_DATABASE.php";

    $db = new FASTDB_DATABASE();

    echo $db->createFASTDB("testfast");