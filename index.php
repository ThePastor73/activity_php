<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordPress Customization</title>
</head>
<body>
    <h1>Exploring WordPress Customization</h1>
    
    <p>Cristian Segura</p>
    
    <p>November 8, 2025</p>

    <?php
    // Define different types of variables
    $name = "Cristian"; // string
    $experienceYears = 5; // integer
    $isPhpDeveloper = true; // boolean

    // User-defined function using two variables
    function calculateExperience($developerName, $years) {
        return "$developerName has $years years of development experience.";
    }

    // Echo statement in heading 2
    echo "<h2>" . calculateExperience($name, $experienceYears) . "</h2>";

    // Echo statement comparing JavaScript and PHP
    echo "<p>While JavaScript runs in the browser and handles client-side operations, 
    PHP executes on the server side. JavaScript uses 'let' and 'const' for variable 
    declarations, while PHP uses the '$' symbol. Both languages are essential for 
    web development, with PHP being particularly strong in server-side processing 
    and database operations.</p>";
    ?>
</body>
</html>
