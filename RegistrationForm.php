<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin-top: 100px;
            form{
                float:left;
                background: linear-gradient(to right,lightpink,lavender);
                display: grid;
                border: 1px solid black;
                border-radius: 10px;
                width: 35%;
                height: max-content;
                padding: 10px;
                margin-left: 10%;
                label{
                    color: green;
                    font-weight:bold;
                }
                input{
                    border-radius: 10px;
                    padding : 5px;
                    flex: 1;
                    margin-left: 8px;
                    margin: 5px;
                }
                button{
                    margin:10px;
                    color: white;
                    background-color: black;
                    border-radius: 5px;
                    padding: 5px;
                    text-align: center;
                    font-weight: bold;
                    margin-left: 43%;
                    width: max-content;

                }
                select{
                    border-radius:10px;
                    padding:5px;
                }
            }
            #card{
                h3{
                    text-align:center;
                }
                margin-right:20%;
                margin-top:10%;
                border:1px solid black;
                border-radius:10px;
                background:linear-gradient(to left,lightpink,lavender);
                padding:15px;
                width: 25%;
                float:right;
            }
        }
    </style>
</head>
<body>
    <form method="post" id="myForm">
        <label>Enter Your Name : </label>
        <input type="text" id="name" name="name" placeholder="E.g. John Doe"><br>
        <label>Enter Your Age : </label>
        <input type="number" id="age" name="age"><br>
        <label>Enter Your Mobile number : </label>
        <input type="tel" id="MobNo" name="MobNo"><br>
        <label>Enter Your Email : </label>
        <input type="email" id="email" name="email" placeholder="abc@gmail.com"><br>
        <label>Enter Your Birth Date : </label>
        <input type="date" id="dob" name="DOB"><br>
        <label>Select Your Blood Group :</label>
        <select name="bloodgrp" id="bloodgrp">
            <option></option>
            <option>O+</option>
            <option>O-</option>
            <option>A+</option>
            <option>A-</option>
            <option>B+</option>
            <option>B-</option>
            <option>AB+</option>
            <option>AB-</option>
        </select>
        <br>
        <label>Enter Your Address : </label>
        <input type="text" id="addr" name="Addr" placeholder="E.g. Ganesh nagar niphad">
        <button type="submit" name="submit">Submit</button>
    </form>
    <div id="card">
        <h3>Student Information</h3>
        <?php
            function Info(){
                if(isset($_POST['submit'])){
                    $name = $_POST['name'];
                    $age = $_POST['age'];
                    $MobNo = $_POST['MobNo'];
                    $email = $_POST['email'];
                    $Dob = $_POST['DOB'];
                    $BloodGrp = $_POST['bloodgrp'];
                    $Addr = $_POST['Addr'];

                    echo "Name : ",$name."<br>";
                    echo "Age : ",$age."<br>";
                    echo "Mobile Number : ",$MobNo."<br>";
                    echo "Email : ",$email."<br>";
                    echo "Date of Birth : ",$Dob."<br>";
                    echo "Blood Group : ",$BloodGrp."<br>";
                    echo "Address : ",$Addr."<br>";
                }
            }
            Info();
        ?>
    <div>
</body>
</html>