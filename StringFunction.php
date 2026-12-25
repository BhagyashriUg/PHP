<?php
    $name = "Bhagyashri Ugalmugale";
    $course = "PHP Programming";

    // 1 . String Functions
    echo "<h1>String Function</h1>";

    echo "Original String : ",$name."<br>";
    echo "Upper Case : ",strtoupper($name)."<br>";
    echo "Lower Case : ",strtolower($name)."<br>";
    echo "Reverse : ",strrev($name)."<br>";

    // 2 String Length
    echo "<h3
    >String Length</h3>";
    echo "Length : ",strlen($name)."<br>";

    // 3 Concatenation
    echo "<h3>Concatenation</h3>";

    $fullName = trim($name)."-".$course;
    echo $fullName."<br>";

    // 4 Replace
    echo "<h3>Replace</h3>";
    $newCourse = str_replace("PHP","Java",$course);
    echo "Original : ".$course."<br>";
    echo "After Replace : ".$newCourse."<br>";

    // 5 Compare String
    echo "<h3>Compare String</h3>";

    $str1 = "PHP";
    $str2 = "PHP";

    if(strcmp($str1,$str2)==0){
        echo "Both string are equal<br>";
    }
    else{
        echo "String are different<br>";
    }

    // 6 Trim
    echo "<h3>Trim</h3>";
    $student = "   Bhagyashri   
    ";
    echo "Before Trim : [".$student."]<br>";
    $student = trim($student);
    echo "After Trim : [".$student."]<br>";

    // Explode
    //converting string to array
    echo "<h3>Explode</h3>";
    $subjects = "PHP,Java,Python,C++";
    $subjectArray = explode(",",$subjects);
    foreach($subjectArray as $subject){
        echo $subject."<br>";
    }

    //  8 Implode
    //converting array to string
    echo "<h3>Implode</h3>";
    $result = implode("|",$subjectArray);
    echo $result;
?>