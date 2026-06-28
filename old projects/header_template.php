<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Resume - <?php echo $page_title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
        }

        .resume-container {
            width: 700px;
            margin: 0 auto;
            border: 2px solid black;
            background-color: white;
        }

        .header-section {
            display: flex;
            border-bottom: 2px solid black;
        }

        .photo-box {
            width: 160px;
            min-height: 150px;
            border-right: 1px solid black;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            flex-shrink: 0;
        }

        .photo-box img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
        }

        .personal-info-box {
            flex: 1;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-section a {
            display: block;
            padding: 10px 20px;
            border-bottom: 1px solid black;
            text-decoration: none;
            color: black;
            background-color: #f9f9f9;
        }

        .nav-section a:hover {
            background-color: #e0e0e0;
        }

        .nav-section a.active {
            background-color: #ccc;
            font-weight: bold;
        }

        .content-section {
            padding: 20px;
            border-top: 2px solid black;
        }

        h2 {
            margin-top: 0;
            color: #333;
        }

        ul {
            line-height: 1.8;
        }
    </style>
</head>
<body>
<div class="resume-container">

    <div class="header-section">
        <div class="photo-box">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/Default_pfp.svg/800px-Default_pfp.svg.png" alt="Profile Photo">
        </div>
        <div class="personal-info-box">
            <?php require("personal_info.php"); ?>
        </div>
    </div>

    <div class="nav-section">
        <a href="index.php" <?php if($page_title == "Personal Information") echo 'class="active"'; ?>>&#8226; Personal Information</a>
        <a href="career_objective.php" <?php if($page_title == "Career Objective") echo 'class="active"'; ?>>&#8226; Career Objective</a>
        <a href="educational_attainment.php" <?php if($page_title == "Educational Attainment") echo 'class="active"'; ?>>&#8226; Educational Attainment page</a>
        <a href="skills.php" <?php if($page_title == "Skills") echo 'class="active"'; ?>>&#8226; Skills page</a>
        <a href="affiliation.php" <?php if($page_title == "Affiliation") echo 'class="active"'; ?>>&#8226; Affiliation page</a>
        <a href="work_experience.php" <?php if($page_title == "Work Experience") echo 'class="active"'; ?>>&#8226; Work Experience Page</a>
    </div>

    <div class="content-section">
