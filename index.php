<?php
if (!isset($_POST['val1'])) {
    include 'templates/form.html.php';
} else {
    $val1 = $_POST['val1'];
    $val2 = $_POST['val2'];
    $calc = $_POST['calc'];

    if (is_numeric($val1) && is_numeric($val2)) {
        switch ($calc) {
            case 'add':
                $result = $val1 + $val2;
                break;
            case 'sub':
                $result = $val1 - $val2;
                break;
            case 'mul':
                $result = $val1 * $val2;
                break;
            case 'div':
                if ($val2 == 0) {
                    $error = "Cannot divide by zero!";
                    include 'templates/error.html.php';
                    exit();
                }
                $result = $val1 / $val2;
                break;
            default:
                $result = 0;
        }
        $output = "The result is: " . $result;
        include 'templates/result.html.php';
    } else {
        $error = "Error: Please enter numeric values only.";
        include 'templates/error.html.php';
    }
}
?>
