<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            text-align: center;
            padding-top: 50px;
        }
    </style>
</head>

<body>
    <!-- First Form -->
    <h3 style='color:red;'> One </h3>
    <form action="" method="post">
        <input type="number" name="NumberOne" placeholder="Enter The Number" required>
        <input type="submit" name="submit1" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit1'])) {
        $Number = intval($_POST['NumberOne']);
        for ($i = 1; $i <= $Number; $i++) {
            echo $i . "<br>";
        }
    }
    ?>
    <!-- Second Form -->
    <hr>
    <h3 style='color:red;'> Two </h3>
    <form action="" method="post">
        <input type="number" name="NumberTwo" placeholder="Enter The Number" required>
        <input type="submit" name="submit2" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit2'])) {
        $Number = intval($_POST['NumberTwo']);
        for ($i = 1; $i <= $Number; $i++) {
            if ($i % 2 == 0) {
                echo $i . "<br>";
            }
        }
    }
    ?>
    <!-- Third Form -->
    <hr>
    <h3 style='color:red;'> Three </h3>
    <form action="" method="post">
        <input type="number" name="NumberThree" placeholder="Enter The Count Number" required>
        <br> <br>
        <input type="text" name="Numbers" placeholder="Enter The Numbers" required>
        <input type="submit" name="submit3" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit3'])) {
        $Count = intval($_POST['NumberThree']);
        $Numbers = explode(" ", $_POST['Numbers']);
        $Max = $Numbers[0];
        for ($i = 1; $i < $Count; $i++) {
            if ($Numbers[$i] > $Max)
                $Max = $Numbers[$i];
        }
        echo $Max;
    }
    ?>
    <hr>
    <!-- Fourth Form -->
    <h3 style='color:red;'> Four </h3>
    <form action="" method="post">
        <input type="number" name="NumberFour" placeholder="Enter The Count Number" required>
        <input type="submit" name="submit4" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit4'])) {
        $Number = intval($_POST['NumberFour']);
        $isPrime = true;
        if ($Number <= 1) {
            $isPrime = false;
        } else {
            for ($i = 2; $i <= sqrt($Number); $i++) {
                if ($Number % $i == 0) {
                    $isPrime = false;
                    break;
                }
            }
        }
        if ($isPrime) {
            echo "The Number is Prime";
        } else {
            echo "The Number is Not Prime";
        }
    }
    ?>
    <hr>
    <!-- Fifth Form -->
    <h3 style='color:red;'> Five </h3>
    <form action="" method="post">
        <input type="number" name="NumberFive" placeholder="Enter The Count Number" required>
        <input type="submit" name="submit5" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit5'])) {
        $Number = $_POST['NumberFive'];
        $original = $Number;
        $reversed = 0;
        while ($Number > 0) {
            $digit = $Number % 10;
            $reversed = $reversed * 10 + $digit;
            $Number = (int)($Number / 10);
        }
        echo $reversed . "<br>";
        if ($original == $reversed) {
            echo "The Number is Palindrome";
        } else {
            echo "The Number is Not Palindrome";
        }
    }
    ?>
    <hr>
    <!-- Sixth Form -->
    <h3 style='color:red;'> Six </h3>
    <form action="" method="post">
        <input type="number" name="NumberSix" placeholder="Enter The Count Number" required>
        <input type="submit" name="submit6" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit6'])) {
        $Number = intval($_POST['NumberSix']);
        for ($i = 1; $i <= $Number; $i++) {
            if ($Number % $i == 0) {
                echo $i . "<br>";
            }
        }
    }
    ?>
    <hr>
    <!-- Seventh Form -->
    <h3 style='color:red;'> Seven </h3>
    <form action="" method="post">
        <input type="number" name="NumberSeven" placeholder="Enter The Count Number" required>
        <input type="number" name="NumberSevenInput" placeholder="Enter A Number" required>
        <input type="submit" name="submit7" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit7'])) {
        $NumberOne = intval($_POST['NumberSeven']);
        $NumberTwo = intval($_POST['NumberSevenInput']);
        $found = false;
        for ($i = $NumberOne; $i <= $NumberTwo; $i++) {
            $n = $i;
            $isLucky = true;
            while ($n > 0) {
                $digit = $n % 10;
                if ($digit != 4 && $digit != 7) {
                    $isLucky = false;
                    break;
                }
                $n = (int)($n / 10);
            }

            if ($isLucky) {
                echo $i . " ";
                $found = true;
            }
        }

        if (!$found) {
            echo "-1";
        }
    }
    ?>
    <hr>
    <!-- Eighth Form -->
    <h3 style='color:red;'> Eight </h3>
    <form action="" method="post">
        <input type="number" name="NumberEight" placeholder="Enter The Count Number" required>
        <input type="submit" name="submit8" value="Check">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit8'])) {
        $Number = intval($_POST['NumberEight']);
        $Start = "*";
        for ($i = 1; $i <= $Number; $i++) {
            echo $Start . "<br>";
            $Start .= "*";
        }
    }
    ?>
</body>

</html>