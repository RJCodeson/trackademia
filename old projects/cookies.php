<?php
session_start();

setcookie("fave_food", "pizza", time() + 3600);
setcookie("fave_drink", "coffee", time() + 3600);
setcookie("fave_dessert", "ice cream", time() + 3600);
setcookie("name", "Dustin Robinson", time() + 3600);

$_SESSION["fave_food"] = "pizza";
$_SESSION["fave_drink"] = "coffee";
$_SESSION["fave_dessert"] = "ice cream";
$_SESSION["name"] = "Dustin Robinson";
?>

<!DOCTYPE html>
<html>
<body>

<?php
echo "fave_food = " . $_SESSION["fave_food"] . "<br>";
echo "fave_drink = " . $_SESSION["fave_drink"] . "<br>";
echo "fave_dessert = " . $_SESSION["fave_dessert"] . "<br>";
echo "name = " . $_SESSION["name"] . "<br>";
?>

</body>
</html>