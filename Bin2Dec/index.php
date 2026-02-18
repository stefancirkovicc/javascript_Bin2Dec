<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bin2Dec</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        form {
            margin-top: 20px;
        }
        input[type="number"] {
            padding: 10px;
            width: 200px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            border: none;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
        }
        .error {
            margin-top: 20px;
            font-size: 16px;
            color: red;
        }
    </style>
</head>
<body>

<?php

    session_start();


    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $binary = $_POST['binary'];

        $decimal = 0;

        
        if(strlen($binary) <= 8 && strlen($binary) > 0) {

            $valid = true;

            for ($i = 0; $i < strlen($binary); $i++) {
                if ($binary[$i] != '0' && $binary[$i] != '1') {
                    $valid = false;
                    break;
                }
            }

            if ($valid) {
                for ($i = 0; $i < strlen($binary); $i++) {
                    if ($binary[$i] == '1') {
                        $decimal += pow(2, strlen($binary) - 1 - $i);
                    }
                }


                $_SESSION['result'] = [
                    'binary' => $binary,
                    'decimal' => $decimal
                ];

                header("Location: index.php");
                exit();

                

            } else {
                $_SESSION['error'] =  "<div class='error'>Wrong input! Only 0 and 1 are allowed.</div>";

                header("Location: index.php");
                exit();


            }
        } else {
            $_SESSION['error'] = "<div class='error'>You must enter between 1 and 8 digits!</div>";

            header("Location: index.php");
            exit();
        }
    }
?>



    <h1>Convert Binary to Decimal Number</h1>

    <form action="" method="POST">
        <input type="number" name="binary" maxlength="8" placeholder="Enter binary number here...">
        <button type="submit">Convert</button>
    </form>



<?php 

if (isset($_SESSION['result'])) {
    echo '<div class="result">Conversion: ' . $_SESSION['result']['binary'] . ' = ' . $_SESSION['result']['decimal'] . '</div>';
    unset($_SESSION['result']);
}


if (isset($_SESSION['error'])) {
    echo '<div class="error">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

?>

    

</body>
</html>

