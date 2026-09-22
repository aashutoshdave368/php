<!-- ------------php start----------------- -->
<?php

// Name of the radio button group.
$name = "gender";

// Store radio button options in an array.
$options = ["Male", "Female", "Other"];

?>
<!-- ------------php end----------------- -->

<!-- ------------html start----------------- -->
<!DOCTYPE html>
<html>

<head>
    <title>Radio Button Example</title>
</head>

<body>

    <h2>Select Gender</h2>
    <!-- ------------html end----------------- -->

    <!-- ------------php start----------------- -->
    <?php

    // Loop through every option in the array.
    foreach ($options as $option) {

        ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
        <!--
            PHP puts the option value inside
            the HTML value attribute.
        -->
        <input type="radio" name="<?php echo $name; ?>" value="<?php echo $option; ?>">

        <!-- PHP displays the option text. -->
        <?php echo $option; ?>

        <br>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

        // End the foreach loop.
    }

    ?>
    <!-- ------------php end----------------- -->

    <!-- ------------html start----------------- -->
</body>

</html>
<!-- ------------html end----------------- -->