<!-- ------------php start----------------- -->
<!-- So PHP can be used inside: value ,src ,href ,id ,class ,name ,etc. -->
<?php

// Store a name in a PHP variable.
$name = "Rahul";

?>
<!-- ------------php end----------------- -->

<!-- ------------html start----------------- -->
<!DOCTYPE html>
<html>

<head>
    <title>PHP Inside HTML Attribute</title>
</head>

<body>

    <h2>Student Name</h2>

    <!-- PHP is used inside the value attribute. -->
    <input type="text" value="<?php echo $name; ?>">

</body>

</html>
<!-- ------------html end----------------- -->