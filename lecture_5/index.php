<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form action="" method="post" >

            <input type="text" name="email" placeholder="please enter email"> 
            <br>
            <input type="password" name="password" placeholder="please enter a password">
            <br>
            <input type="tel" name="mobile" placeholder="please enter a mobile">
            <br>
            <button>Submit</button>


        </form>

        <?php
        
        if(isset($_POST["email"],$_POST["password"],$_POST["mobile"])){

            $email = $_POST["email"];
            $password = $_POST["password"];
            $mobile = $_POST["mobile"];


            $conn = mysqli_connect("127.0.0.1", "root", "", "EU_site_2026", 3306);
           

            $sql = "INSERT INTO users (email, password, mobile)
            VALUES ('$email', '$password', '$mobile')";
            mysqli_query($conn, $sql);

           

            

        }
        
        
        ?>
    

    </div>
    
</body>
</html>