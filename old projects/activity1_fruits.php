<?php
// Activity 1: Fruit Directory using ARRAYS

$fruits = array(
    array(
        "name" => "Apple",
        "image" => "apple.jpg",
        "description" => "Color: Red / Green",
        "facts" => "Apples are rich in fiber and vitamin C. They help reduce the risk of heart disease and are one of the most popular fruits in the world."
    ),
    array(
        "name" => "Avocado",
        "image" => "avocado.jpg",
        "description" => "Color: Green",
        "facts" => "Avocados are high in healthy fats, particularly oleic acid. They are a great source of potassium, folate, and vitamins K, C, and B."
    ),
    array(
        "name" => "Banana",
        "image" => "banana.png",
        "description" => "Color: Yellow",
        "facts" => "Bananas are a healthful addition to a balanced diet, as they provide a range of vital nutrients and are a good source of fiber."
    ),
    array(
        "name" => "Cherry",
        "image" => "cherry.jpg",
        "description" => "Color: Dark Red",
        "facts" => "Cherries are packed with antioxidants and anti-inflammatory compounds. They can help improve sleep and reduce muscle soreness after exercise."
    ),
    array(
        "name" => "Coconut",
        "image" => "coconut.jpg",
        "description" => "Color: Brown / White",
        "facts" => "Coconuts provide healthy fats, fiber, and several important minerals. Coconut water is a natural electrolyte-rich drink."
    ),
    array(
        "name" => "Grape",
        "image" => "grapes.jpg",
        "description" => "Color: Purple / Green",
        "facts" => "Grapes contain powerful antioxidants including resveratrol. They support heart health and may help protect against certain types of cancer."
    ),
    array(
        "name" => "Mango",
        "image" => "mangos.jpg",
        "description" => "Color: Yellow / Orange",
        "facts" => "Mangoes are rich in vitamins A and C, and contain over 20 different vitamins and minerals. They are known as the king of fruits."
    ),
    array(
        "name" => "Orange",
        "image" => "orange.jpg",
        "description" => "Color: Orange",
        "facts" => "Oranges are an excellent source of vitamin C. They also contain fiber, potassium, and folate which support immune and heart health."
    ),
    array(
        "name" => "Pineapple",
        "image" => "pineapple.jpg",
        "description" => "Color: Yellow / Brown",
        "facts" => "Pineapples contain bromelain, an enzyme with anti-inflammatory properties. They are high in vitamin C and manganese."
    ),
    array(
        "name" => "Watermelon",
        "image" => "watermelon.jpg",
        "description" => "Color: Green / Red",
        "facts" => "Watermelons are 92% water, making them excellent for hydration. They are rich in lycopene, vitamin A, and vitamin C."
    ),
);

// Sort fruits alphabetically by name
usort($fruits, function($a, $b) {
    return strcmp($a["name"], $b["name"]);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Fruits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: white;
        }

        caption {
            font-size: 20px;
            font-weight: bold;
            padding: 10px;
            border: 2px solid black;
            background-color: #f9f9f9;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #ddd;
        }

        img {
            width: 100px;
            height: 80px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<table>
    <caption>My Fruits</caption>
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Description</th>
        <th>Facts</th>
    </tr>

    <?php foreach ($fruits as $fruit) { ?>
    <tr>
        <td><img src="<?php echo $fruit["image"]; ?>" alt="<?php echo $fruit["name"]; ?>"></td>
        <td><?php echo $fruit["name"]; ?></td>
        <td><?php echo $fruit["description"]; ?></td>
        <td><?php echo $fruit["facts"]; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
