<?php
$result = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = $_POST['num1'] ?? 0;
    $num2 = $_POST['num2'] ?? 0;
    
    if (isset($_POST['+'])) {
        $result = $num1 + $num2;
    } elseif (isset($_POST['-'])) {
        $result = $num1 - $num2;
    } elseif (isset($_POST['*'])) {
        $result = $num1 * $num2;
    } elseif (isset($_POST['/'])) {
        if ($num2 == 0) {
            $error = "На ноль делить нельзя!";
        } else {
            $result = $num1 / $num2;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Калькулятор</title>
</head>
<body>
    <h1>Калькулятор</h1>
    
    <form method="POST">
        <input type="number" name="num1" step="any" required>
        <input type="number" name="num2" step="any" required>
        <br><br>
        
        <button type="submit" name="+">+</button>
        <button type="submit" name="-">-</button>
        <button type="submit" name="*">*</button>
        <button type="submit" name="/">/</button>
    </form>
    
    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
    
    <?php if ($result !== ''): ?>
        <p>Результат: <?php echo $result; ?></p>
    <?php endif; ?>
</body>
</html>