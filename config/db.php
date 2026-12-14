<?php
$DB_HOST=getenv('VULNLAB_DB_HOST') ?: '127.0.0.1';
$DB_USER=getenv('VULNLAB_DB_USER') ?: 'vulnlab';
$DB_PASS=getenv('VULNLAB_DB_PASS') ?: 'vulnlab123!';
$DB_NAME=getenv('VULNLAB_DB_NAME') ?: 'vulnlab';
$conn=new mysqli($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
if($conn->connect_error){die('DB connection failed: '.$conn->connect_error);} // VULN: 상세 오류 노출
$conn->set_charset('utf8mb4');
?>