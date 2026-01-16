<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Week 2 – PHP Forms</title>
</head>
<body>

<form method="post">

    <input type="number" name="input1" required>
    <input type="number" name="input2" required>

    <br><br>

    <button name="action" value="add">Calc Total</button>
    <button name="action" value="perimeter">Calc Perimeter</button>
    <button name="action" value="average">Calc Average</button>
    <button name="action" value="bmi">Calc BMI</button>
    <button name="action" value="minutes">Calc Total Minutes</button>
    <button name="action" value="max">Find Max Value</button>

</form>

<p>
    <?php echo htmlspecialchars($result, ENT_QUOTES, 'UTF-8'); ?>
</p>

</body>
</html>
