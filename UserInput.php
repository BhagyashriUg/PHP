<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            text-align: center;
            margin-top: 150px;
            input{
                margin-top: 20px;
            }
            button{
                margin: 20px;
                margin-left: 140px;
            }
        }
    </style>
</head>
<body>
    
    <form method="post">
        <label>Enter a Number 1 : </label>
        <input type="number" name="a"><br>
        <label>Enter a Number 2 : </label>
        <input type="number" name="b">
        <br>
        <input type="submit" name="submit" value="Add">
    </form>
    <!--  -->
    <?php
        function Addition($a , $b){
            return $a+$b;
        }

        if(isset($_POST['submit'])){
            $num1 = $_POST['a'];
            $num2 = $_POST['b'];

            echo "Addition = ".addition($num1,$num2);
        }
    ?>
</body>
</html>