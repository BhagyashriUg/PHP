<?php

// Create and write file

$file = fopen("student.txt", "w");

fwrite($file, "Name: Bhagyashri\n");
fwrite($file, "Course: PHP\n");
fwrite($file, "Phase: File Handling\n");

fclose($file);

echo "<h3>File Created and Written</h3>";


// Read file

echo "<h3>File Content:</h3>";

$content = file_get_contents("student.txt");

echo nl2br($content);//conversion 


// Append data

$file = fopen("student.txt", "a");

fwrite($file, "Topic: Directory Functions\n");

fclose($file);

echo "<br><br>Data appended successfully";


// Check file

if (file_exists("student.txt")) {
    echo "<br>File exists";
}


// File size

echo "<br>File Size: " . filesize("student.txt") . " bytes";


// Rename file

rename("student.txt", "student_details.txt");

echo "<br>File renamed successfully";


// Create directory

if (!is_dir("php_files")) {

    mkdir("php_files");

    echo "<br>Directory created";

}


// List directory

echo "<h3>Directory Contents:</h3>";

$files = scandir(".");

foreach ($files as $file) {
    echo $file . "<br>";
}

?>
