<!DOCTYPE html>
<html>

<head>
    <title>PHP Inside HTML - 5 Practice Answers</title>
</head>

<body>

    <h1>PHP Inside HTML - Practice Answers</h1>


    <!-- ======================================================= -->
    <!-- QUESTION 1 — Just one switch -->
    <!-- ======================================================= -->

    <!-- ------------php start----------------- -->
    <?php

    // Store today's date as text in a PHP variable.
    $today = "10 August 2026";

    ?>
    <!-- ------------php end----------------- -->

    <!-- ------------html start----------------- -->
    <h1>Today's Date</h1>
    <!-- ------------html end----------------- -->

    <!-- ------------php start----------------- -->
    <?php

    // Open PHP again just to print the variable.
    echo $today;

    ?>
    <!-- ------------php end----------------- -->

    <hr>


    <!-- ======================================================= -->
    <!-- QUESTION 2 — PHP value inside an HTML tag -->
    <!-- ======================================================= -->

    <!-- ------------php start----------------- -->
    <?php

    // Store a website link in a PHP variable.
    $link = "https://google.com";

    ?>
    <!-- ------------php end----------------- -->

    <!-- ------------html start----------------- -->
    <!-- PHP is used inside the href attribute. -->
    <a href="<?php echo $link; ?>">Click here</a>
    <!-- ------------html end----------------- -->

    <hr>


    <!-- ======================================================= -->
    <!-- QUESTION 3 — A simple if/else switch -->
    <!-- ======================================================= -->

    <!-- ------------php start----------------- -->
    <?php

    // Store a number in a PHP variable.
    $number = 7;

    // Check if the number is even or odd.
    if ($number % 2 == 0) {

        ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
        <p>Even</p>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

    } else {

        ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
        <p>Odd</p>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

    }

    ?>
    <!-- ------------php end----------------- -->

    <hr>


    <!-- ======================================================= -->
    <!-- QUESTION 4 — Small loop with plain HTML list items -->
    <!-- ======================================================= -->

    <!-- ------------php start----------------- -->
    <?php

    // Store 3 colors in an array.
    $colors = ["Red", "Green", "Blue"];

    ?>
    <!-- ------------php end----------------- -->

    <!-- ------------html start----------------- -->
    <ul>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

        // Loop through every color in the array.
        foreach ($colors as $color) {

            ?>
            <!-- ------------php end----------------- -->

            <!-- ------------html start----------------- -->
            <li><?php echo $color; ?></li>
            <!-- ------------html end----------------- -->

            <!-- ------------php start----------------- -->
            <?php

            // End the foreach loop.
        }

        ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
    </ul>
    <!-- ------------html end----------------- -->

    <hr>


    <!-- ======================================================= -->
    <!-- QUESTION 5 — Loop + attribute together -->
    <!-- ======================================================= -->

    <!-- ------------php start----------------- -->
    <?php

    // Store 3 fruit names in an array.
    $fruits = ["Apple", "Banana", "Mango"];

    // Loop through every fruit in the array.
    foreach ($fruits as $fruit) {

        ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
        <!-- PHP is used inside the value attribute, and again to show the text. -->
        <input type="checkbox" value="<?php echo $fruit; ?>"> <?php echo $fruit; ?>
        <br>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

        // End the foreach loop.
    }

    ?>
    <!-- ------------php end----------------- -->

</body>

</html>