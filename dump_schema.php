<?php
$sql = file_get_contents(__DIR__ . '/tsoscoin_tos.sql');
preg_match_all('/CREATE TABLE `([^`]+)` \((.*?)\) ENGINE=/s', $sql, $matches, PREG_SET_ORDER);
foreach ($matches as $m) {
    echo "\n==================== TABLE: {$m[1]} ====================\n";
    echo trim($m[2]) . "\n";
}
