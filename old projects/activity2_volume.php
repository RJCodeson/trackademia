<?php


function volumeCube($s) {
    return $s * $s * $s;
}

function volumeRectangularPrism($l, $w, $h) {
    return $l * $w * $h;
}

function volumeCylinder($r, $h) {
    return pi() * $r * $r * $h;
}

function volumePyramid($l, $w, $h) {
    return (1/3) * $l * $w * $h;
}

function volumeCone($r, $h) {
    return (1/3) * pi() * $r * $r * $h;
}

function volumeSphere($r) {
    return (4/3) * pi() * $r * $r * $r;
}

// --- Sample Values ---

$cube_s = 5;

$prism_l = 4;
$prism_w = 3;
$prism_h = 6;

$cylinder_r = 3;
$cylinder_h = 7;

$pyramid_l = 5;
$pyramid_w = 4;
$pyramid_h = 6;

$cone_r = 3;
$cone_h = 9;

$sphere_r = 4;



$results = array(
    array(
        "shape"   => "Cube",
        "values"  => "s = $cube_s",
        "formula" => "V = s&sup3;",
        "answer"  => volumeCube($cube_s)
    ),
    array(
        "shape"   => "Right Rectangular Prism",
        "values"  => "l = $prism_l, w = $prism_w, h = $prism_h",
        "formula" => "V = l &times; w &times; h",
        "answer"  => volumeRectangularPrism($prism_l, $prism_w, $prism_h)
    ),
    array(
        "shape"   => "Cylinder",
        "values"  => "r = $cylinder_r, h = $cylinder_h",
        "formula" => "V = &pi;r&sup2;h",
        "answer"  => round(volumeCylinder($cylinder_r, $cylinder_h), 2)
    ),
    array(
        "shape"   => "Pyramid",
        "values"  => "l = $pyramid_l, w = $pyramid_w, h = $pyramid_h",
        "formula" => "V = (1/3) &times; l &times; w &times; h",
        "answer"  => volumePyramid($pyramid_l, $pyramid_w, $pyramid_h)
    ),
    array(
        "shape"   => "Cone",
        "values"  => "r = $cone_r, h = $cone_h",
        "formula" => "V = (1/3) &times; &pi;r&sup2;h",
        "answer"  => round(volumeCone($cone_r, $cone_h), 2)
    ),
    array(
        "shape"   => "Sphere",
        "values"  => "r = $sphere_r",
        "formula" => "V = (4/3) &times; &pi;r&sup3;",
        "answer"  => round(volumeSphere($sphere_r), 2)
    ),
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volume of Shapes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
        }

        table {
            width: 70%;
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
        }

        th {
            background-color: #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>

<table>
    <caption>Volume of Shapes</caption>
    <tr>
        <th>Shape</th>
        <th>Values</th>
        <th>Formula</th>
        <th>Answer</th>
    </tr>

    <?php foreach ($results as $row) { ?>
    <tr>
        <td><?php echo $row["shape"]; ?></td>
        <td><?php echo $row["values"]; ?></td>
        <td><?php echo $row["formula"]; ?></td>
        <td><?php echo $row["answer"]; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
