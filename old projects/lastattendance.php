<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Palindrome Checker & Date/Time</title>
</head>
<body>

    <h2>Palindrome Checker</h2>

    <form method="GET">
        <table>
            <tr>
                <td><label>Enter a String:</label></td>
                <td><input type="text" name="inputString"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Check"></td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_GET['inputString']) && $_GET['inputString'] !== '') {
        $string   = trim($_GET['inputString']);
        $reversed = strrev($string);

        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Input</th><th>Reversed</th><th>Result</th></tr>";
        echo "<tr>";
        echo "<td>$string</td>";
        echo "<td>$reversed</td>";

        if (strtolower($string) == strtolower($reversed)) {
            echo "<td>\"$string\" is a PALINDROME!</td>";
        } else {
            echo "<td>\"$string\" is NOT a palindrome.</td>";
        }

        echo "</tr>";
        echo "</table>";
    }
    ?>

    <hr>

    <h2>Current Date & Time</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Date</th>
            <th>Time</th>
        </tr>
        <tr>
            <td><?php echo date("F j, Y"); ?></td>
            <td><?php echo date("h:i:s A"); ?></td>
        </tr>
    </table>

</body>
</html>