<!-- ------------php start----------------- -->
<?php

// Store a name in a PHP variable.
$name = "Person 1";

?>
<!-- ------------php end----------------- -->

<!-- ------------html start----------------- -->
<!DOCTYPE html>
<html>

<head>
    <title>PHP Inside HTML</title>
</head>

<body>

    <h1>PHP Inside HTML</h1>

    <!-- PHP is used inside HTML to display the variable. -->
    <p>Hello <?php echo $name; ?>!</p>
    <p>Hello <?= $name; ?>!</p>

</body>

</html>
<!-- ------------html end----------------- -->