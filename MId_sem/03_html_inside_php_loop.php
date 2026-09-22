<!-- ------------php start----------------- -->
<?php

// Store some options in an array.
$options = ["Yes", "No", "Maybe"];

// Start the loop.
foreach ($options as $option) {

    ?>
    <!-- ------------php end----------------- -->

    <!-- ------------html start----------------- -->
    <!-- HTML code is written here. -->

    <!-- PHP is used inside the HTML attribute. -->
    <input type="radio" value="<?php echo $option; ?>">

    <!-- PHP is used to display the option. -->
    <?php echo $option; ?>

    <br>
    <!-- ------------html end----------------- -->

    <!-- ------------php start----------------- -->
    <?php

    // PHP is opened again.
// The loop continues from here.
}

?>
<!-- ------------php end----------------- -->