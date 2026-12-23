<?php
$Percentage = 90;

if($Percentage<=100 && $Percentage>=90){
    echo "Grade A";
}
else if($Percentage<90 && $Percentage>=75){
    echo "Grade B";
}
else if($Percentage<75 && $Percentage>=50){
    echo "Grade C";
}
else{
    echo "Failed";
}
?>