<?php
session_start();

// Admin password (CHANGE THIS)
$admin_password = "securepass";

// Handle Login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["password"] === $admin_password) {
        $_SESSION["admin_logged_in"] = true;
    } else {
        $error = "Incorrect password!";
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// If not logged in, show login form
if (!isset($_SESSION["admin_logged_in"])) {
    ?>
    <form method="POST">
        <h2>Admin Login</h2>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    </form>
    <?php
    exit;
}

// Read logs from file
$log_file = "logs.txt";
$logs = file_exists($log_file) ? file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

// **Ensure Unique Logs Before Displaying**
$unique_logs = array_values(array_unique(array_map('trim', $logs)));

// **Remove Duplicates from `logs.txt` Permanently**
file_put_contents($log_file, implode("\n", $unique_logs) . "\n", LOCK_EX);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Logs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        // Auto-refresh every 10 seconds
        setTimeout(() => {
            location.reload();
        }, 10000);
    </script>
</head>
<body>
    <div class="container mt-5">
        <h2>Visitor Logs</h2>
        <a href="admin.php?logout=true" class="btn btn-danger mb-3">Logout</a>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>S/N</th>
                    <th>Time</th>
                    <th>IP</th>
                    <th>Location</th>
                    <th>ISP</th>
                    <th>Browser</th>
                    <th>Device</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sn = 1;
                foreach ($unique_logs as $log) {
                    $data = explode("|", trim($log));
                    if (count($data) < 6) continue; // Skip invalid log entries

                    echo "<tr>
                        <td>{$sn}</td>
                        <td>{$data[0]}</td>
                        <td>{$data[1]}</td>
                        <td>{$data[2]}</td>
                        <td>{$data[3]}</td>
                        <td>{$data[4]}</td>
                        <td>{$data[5]}</td>
                    </tr>";
                    $sn++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
