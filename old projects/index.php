<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Resume</title>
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

        /* Header section with photo and personal info */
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

        /* Navigation menu rows */
        .nav-section {
            width: 100%;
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

        .nav-section a:last-child {
            border-bottom: none;
        }

        /* Content section */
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
           
            <img src="dustin.jpg" alt="Profile Photo">
        </div>
        <div class="personal-info-box">
            <?php require("personal_info.php"); ?>
        </div>
    </div>

    
    <div class="nav-section">
        <a href="index.php">&#8226; Personal Information</a>
        <a href="career_objective.php">&#8226; Career Objective</a>
        <a href="educational_attainment.php">&#8226; Educational Attainment page</a>
        <a href="skills.php">&#8226; Skills page</a>
        <a href="affiliation.php">&#8226; Affiliation page</a>
        <a href="work_experience.php">&#8226; Work Experience Page</a>
    </div>

   
    <div class="content-section">
        <?php include("personal_info_full.php"); ?>
    </div>

</div>

</body>
</html>
