<?php
require_once 'db_connect.php';

$message = "";
$statusClass = "";
$enteredUsername = "";
$executedSql = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $enteredUsername = $username;

    // Vulnerable concatenated SQL query
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $executedSql = $sql;
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $message = "Access Granted! Welcome, " . htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') . ".";
        $statusClass = "success";
    } else {
        $message = "Access Denied! Invalid username or password.";
        $statusClass = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vulnerable Login - SQL Injection Demo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; margin: 0; }
        .card { background: #fff; padding: 28px 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 420px; }
        h2 { margin-top: 0; color: #c0392b; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 9px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #c0392b; color: #fff; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; }
        button:hover { background: #a93226; }
        .result { margin-top: 18px; padding: 12px; border-radius: 4px; font-weight: bold; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .query-box { margin-top: 12px; padding: 10px; background: #f1f3f5; border-left: 4px solid #6c757d; font-family: Consolas, monospace; font-size: 12px; word-break: break-all; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Vulnerable Login (SQLi)</h2>
        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($enteredUsername, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password">

            <button type="submit">Login</button>
        </form>

        <?php if ($message !== ""): ?>
            <div class="result <?php echo $statusClass; ?>">
                <?php echo $message; ?>
            </div>
            <div class="query-box">
                <strong>Executed Query:</strong><br>
                <?php echo htmlspecialchars($executedSql, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
