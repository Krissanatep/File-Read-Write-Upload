<?php
$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "Krissanatep\n";
fwrite($myfile, $txt);
$txt = "Komchan HuaFuuu\n";
fwrite($myfile, $txt);
fclose($myfile);
echo "บันทึกข้อมูลเรียบร้อย";
?>