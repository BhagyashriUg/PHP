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
                display: grid;
                border: 1px solid black;
                border-radius: 5px;
                width: 35%;
                height: max-content;
                padding: 5px;
                margin-left: 35%;
                input{
                    padding : 5px;
                    flex: 1;
                    margin-left: 8px;
                    margin: 5px;
                }
                button{
                    color: black;
                    background-color: skyblue;
                    border-radius: 5px;
                    padding: 5px;
                    text-align: center;
                    font-weight: bold;
                    margin-left: 43%;
                    width: max-content;

                }
            }
        }
    </style>
</head>
<body>
    <form method="post">
        <label>Enter Your Name : </label>
        <input type="text" placeholder="E.g. John Doe"><br>
        <label>Enter Your Age : </label>
        <input type="number"><br>
        <label>Enter Your Mobile number : </label>
        <input type="tel"><br>
        <label>Enter Your Email : </label>
        <input type="email" placeholder="abc@gmail.com"><br>
        <label>Enter Your Birth Date : </label>
        <input type="date"><br>
        <label>Select Your Blood Group :</label>
        <select>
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
        <input type="text" placeholder="E.g. Ganesh nagar niphad">
        <button>Submit</button>
    </form>

    <?php
        function Info(){





        }
    ?>
</body>
</html>