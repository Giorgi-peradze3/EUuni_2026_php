<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registration</title>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>Create Account</h2>
            <p>Fill in your details to get started</p>
        </div>

        <form action="" method="post">
            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="text" id="email" name="email" placeholder="example@mail.com" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="input-group">
                <label for="mobile">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" placeholder="+995 5XX XX XX XX" required>
            </div>

            <button type="submit">Submit</button>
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