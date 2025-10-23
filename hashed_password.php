<!DOCTYPE html>
<html>
<head>
    <title>Hash Password</title>
</head>
<body>
    <h2>Hash Password using PHP</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            echo "<strong>Hashed Password:</strong><br><input type='text' value='$hashedPassword' style='width:100%;' readonly>";
        } else {
            echo "<p style='color:red;'>Please enter a password.</p>";
        }
    }
    ?>

    <form method="post">
        <label for="password">Enter Password:</label><br>
        <input type="text" id="password" name="password" required><br><br>
        <button type="submit">Generate Hash</button>
    </form>
</body>
</html>
