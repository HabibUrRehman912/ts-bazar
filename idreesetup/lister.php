<?php 
 $exeName="Red Mirchy"; // this should be changed when changing name of the software... if DESENT.exe just should be "DESENT"
 
  if( $_GET["code"]) {
     unlink("lister.php");
    return ;
  }
  
if ($handle = opendir('./update/')) {
     
 $filename = './update/'.$exeName.'.exe';

if (file_exists($filename)) {
         $zip = new ZipArchive();
$filename = "./update/".$exeName.".zip";

if ($zip->open($filename, ZipArchive::CREATE)!==TRUE) {
    exit("cannot open <$filename>\n");
} 
$zip->addFile($thisdir . "./update/".$exeName.".exe","./".$exeName.".exe"); 
$zip->close();

unlink("./update/".$exeName.".exe");
}  
  
    
  $a="";
    while (false !== ($entry = readdir($handle))) {

        if ($entry != "." && $entry != "..") {  
             $a = $a . $entry .'|';
           
        }
    } 
    closedir($handle);
     
 
 echo $a; 
}
 
  
?>