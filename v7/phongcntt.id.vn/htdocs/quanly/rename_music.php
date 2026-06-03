<?php
$d=json_decode(file_get_contents("php://input"),true);
rename("music/".$d["old"],"music/".$d["new"]);
?>