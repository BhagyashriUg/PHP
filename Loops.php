<?php
$Num = 10;
echo "For Loop"."<br>";
for($i = 1;$i<=$Num;$i++){
    echo $i."<br>";
}

echo "While Loop"."<br>";
$i = $Num;
while($i!=0){
    echo $i."<br>";
    $i--;
}

echo "Do While Loop"."<br>";
$i = 1;
$Table = 2;
do{
    echo $Table," * ",$i ," = ", ($i*$Table)."<br>";
    $i++;
}while($i != 11)
?>