<?php
    session_start();
?>
 
<html>
<body>
<form action="Module5Act.php" method="post">
    Username : <br>
<input type="text" name="username"><br>
    Password : <br>
<input type="password" name="password"><br>
<input type="submit" name="login" value="login"><br>
</form>
    This is the login page.<br>
</body>
</html>
<?php
 
    if (isset($_POST["login"])) {
        if(!empty($_POST["username"]) && !empty($_POST["password"])) {
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["password"] = $_POST["password"];
            header("location: home.php");
            }
        else {
            echo "Missing username/password <br>";
        }
    }
 
?>