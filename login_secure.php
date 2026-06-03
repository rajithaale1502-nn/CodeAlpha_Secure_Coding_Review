<?php
$conn = new mysqli("localhost", "root", "", "cyber_task");

$user = "admin";
$pass = "' OR '1'='1"; // SQL Injection Payload

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 3: Secure Login</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; text-align: center; }
        .query-box { background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; font-family: monospace; text-align: left; font-size: 14px; margin: 20px 0; }
        .status { padding: 15px; border-radius: 6px; font-weight: bold; font-size: 18px; }
        .success { background-color: #c6f6d5; color: #22543d; border: 1px solid #9ae6b4; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Secure Login Simulation</h2>
        <p><strong>Inputted Password:</strong> <code><?php echo htmlspecialchars($pass); ?></code></p>
        
        <div class="query-box">
            <strong>Defense Mechanism:</strong><br>
            <span style="color: #68d391;">Using Prepared Statements (Parameterized Queries)</span>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="status">Status: Login Successful</div>
        <?php else: ?>
            <div class="status success">
                🛡️ Status: Login Failed!<br>
                <span style="font-size: 14px; font-weight: normal;">The system treated the malicious input strictly as data and blocked the attack.</span>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>