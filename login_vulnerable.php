<?php
$conn = new mysqli("localhost", "root", "", "cyber_task");

$user = "admin"; 
$pass = "' OR '1'='1"; // SQL Injection Payload

$sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 3: Vulnerable Login</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; text-align: center; }
        .query-box { background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; font-family: monospace; text-align: left; font-size: 14px; overflow-x: auto; margin: 20px 0; }
        .status { padding: 15px; border-radius: 6px; font-weight: bold; font-size: 18px; }
        .danger { background-color: #fed7d7; color: #c53030; border: 1px solid #feb2b2; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Vulnerable Login Simulation</h2>
        <p><strong>Inputted Password:</strong> <code><?php echo htmlspecialchars($pass); ?></code></p>
        
        <div class="query-box">
            <strong>Executed SQL Query:</strong><br>
            <span style="color: #f6ad55;"><?php echo $sql; ?></span>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="status danger">
                ⚠️ Status: Login Successful!<br>
                <span style="font-size: 14px; font-weight: normal;">The SQL Injection bypassed the password check completely.</span>
            </div>
        <?php else: ?>
            <div class="status">Status: Login Failed</div>
        <?php endif; ?>
    </div>
</body>
</html>