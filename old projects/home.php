<?php
    session_start();
?>
<html>
<body>
<form action="home.php" method="post">
<input type="submit" name="logout" value="logout"><br>
</form>
    This is the home page.<br>
</body>
</html>
 
<?php
    echo $_SESSION["username"]."<br>";
    echo $_SESSION["password"]."<br>";
 
    if(isset($_POST["logout"])) {
        session_destroy();
        header("location: Module5Act.php");
    }
?>