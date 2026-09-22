<!-- ------------php start----------------- -->
<?php

// Function to display one question.
function displayQuestion($number, $name, $question, $options)
{
    ?>
<!-- ------------php end----------------- -->

<!-- ------------html start----------------- -->
<tr>

    <td>

        <!--PHP displays the question number and question text inside HTML.-->
        <b><?php echo $number . ". " . $question; ?></b>

        <br><br>
        <!-- ------------html end----------------- -->

        <!-- ------------php start----------------- -->
        <?php

            // Loop through all answer options.
            foreach ($options as $option) {

                ?>
        <!-- ------------php end----------------- -->

        <!-- ------------html start----------------- -->
        <input type="radio" name="<?php echo $name; ?>" value="<?php echo $option; ?>">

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
    </td>

</tr>
<!-- ------------html end----------------- -->

<!-- ------------php start----------------- -->
<?php
}
?>
<!-- ------------php end----------------- -->

<!-- ------------php start----------------- -->
<?php

// Question 1 options.
$options1 = ["Male", "Female", "Other"];

// Display question 1.
displayQuestion(1, "gender", "What is your gender?", $options1);
// displayQuestion(2, "age", "What is your age?", ["18-25", "26-35", "36-45", "46+"]);

?>
<!-- ------------php end----------------- -->