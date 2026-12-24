<?php
function StudentDetails($name,$marks,$rollNo){
    echo "Roll No : ",$rollNo."<br>";
    echo "Name : ",$name."<br>";
    echo "Marks : ",$marks."<br>";
}

$name = "Bhagyashri";
$marks = 95;
$rollNo = 50;

StudentDetails($name,$marks,$rollNo);
?>