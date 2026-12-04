
<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
</head>
<body>

    <h2>Simple PHP Calculator</h2>

    <form method="POST">

        Enter First Number:
        <input type="number" name="num1" required>
        <br><br>

        Enter Second Number:
        <input type="number" name="num2" required>
        <br><br>

        Select Operation:
        <select name="operation">
            <option value="add">Addition (+)</option>
            <option value="sub">Subtraction (-)</option>
            <option value="mul">Multiplication (*)</option>
            <option value="div">Division (/)</option>
        </select>

        <br><br>

        <button type="submit" name="calculate">
            Calculate
        </button>

    </form>

    <?php

    if (isset($_POST['calculate'])) {

        $a = $_POST['num1'];
        $b = $_POST['num2'];
        $op = $_POST['operation'];

        if ($op == "add") {
            $result = $a + $b;
        }
        elseif ($op == "sub") {
            $result = $a - $b;
        }
        elseif ($op == "mul") {
            $result = $a * $b;
        }
        elseif ($op == "div") {

            if ($b != 0) {
                $result = $a / $b;
            }
            else {
                $result = "Cannot divide by zero!";
            }
        }

        echo "<p>Result: $result";

    }

    ?>

</body>
</html>
