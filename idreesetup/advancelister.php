<?php
// Define the path to the folder
$directory = __DIR__ . '/update';

// Initialize an array to store file details
$fileList = [];

// Check if the directory exists
if (is_dir($directory)) {
    // Open the directory
    if ($handle = opendir($directory)) {
        // Loop through the directory and read the files
        while (false !== ($entry = readdir($handle))) {
            // Skip the current and parent directory entries
            if ($entry != "." && $entry != "..") {
                // Get the full path of the file
                $filePath = $directory . '/' . $entry;

                // Calculate the MD5 checksum of the file
                $checksum = md5_file($filePath);

                // Add the file name and checksum to the list
                $fileList[] = [
                    'filename' => $entry,
                    'checksum' => $checksum
                ];
            }
        } 
        closedir($handle);
    }
}
 
header('Content-Type: application/json');
echo json_encode($fileList);
?>
