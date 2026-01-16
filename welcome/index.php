<?php
$result = '';

if (isset($_POST['action'])) {

    $input1 = $_POST['input1'];
    $input2 = $_POST['input2'];

    switch ($_POST['action']) {

        case 'add':
            $result = "Total: " . ($input1 + $input2);
            break;

        case 'perimeter':
            $result = "Perimeter: " . (($input1 + $input2) * 2);
            break;

        case 'average':
            $result = "Average: " . (($input1 + $input2) / 2);
            break;

        case 'bmi':
            $height = $input1;
            $weight = $input2;

            if ($height > 0) {
                $bmi = $weight / ($height * $height);
                $result = "BMI: " . round($bmi, 2);
            } else {
                $result = "Invalid height";
            }
            break;

        case 'minutes':
            $hour   = $input1;
            $minute = $input2;

            $result = "Total minutes: " . ($hour * 60 + $minute);
            break;

        case 'max':
            $result = "Max value: " . max($input1, $input2);
            break;
    }
}

include 'templates/form.html.php';
