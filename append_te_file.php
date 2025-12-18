<?php
$myfile = fopen("newfile.txt", "a") or die("Unable to open file!");
$txt = "Lww\n";
fwrite($myfile, $txt);
$txt = "Loew\n";
fwrite($myfile, $txt);
fclose($myfile);

echo "เขียนข้อมูลท้ายไฟล์แล้ว"
?>