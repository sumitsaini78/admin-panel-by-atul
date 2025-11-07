<?php
// 1. डेटाबेस कनेक्शन शामिल करें
include 'connect.php';

// 2. मैसेज वैरिएबल सेट करें
$message = "";

// 3. ACTIONS को हैंडल करें

// --- ACTION: Add User (POST रिक्वेस्ट) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    
    $user = $_POST['username'];
    $full_name = $_POST['full_name']; 

    // ******** बदलाव यहाँ है ********
    // पासवर्ड को 'username' के बराबर सेट करें
    $default_pass = $user; 
    
    // डिफॉल्ट पासवर्ड को हैश करें
    $hashed_password = password_hash($default_pass, PASSWORD_DEFAULT);

    // SQL क्वेरी में full_name जोड़ें
    $stmt = $conn->prepare("INSERT INTO users (username, full_name, password_hash) VALUES (?, ?, ?)");
    
    // 'sss' का मतलब है तीन स्ट्रिंग (String, String, String)
    $stmt->bind_param("sss", $user, $full_name, $hashed_password);

    if ($stmt->execute()) {
        $message = "नया यूज़र सफलतापूर्वक बन गया! (डिफ़ॉल्ट पासवर्ड = $user)";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// --- ACTION: Delete or Toggle (GET रिक्वेस्ट) ---
// (यह हिस्सा पहले जैसा ही रहेगा)
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action'])) {
    $action = $_GET['action'];
    $user_id = $_GET['id'];
    // --- Delete User ---
    if ($action == 'delete' && isset($user_id)) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) { $message = "यूज़र सफलतापूर्वक डिलीट हो गया।"; } else { $message = "Error: " . $stmt->error; }
        $stmt->close();
    }
    // --- Toggle Status (Active/Inactive) ---
    if ($action == 'toggle_status' && isset($user_id)) {
        $stmt = $conn->prepare("UPDATE users SET status = (1 - status) WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) { $message = "यूज़र का स्टेटस अपडेट हो गया।"; } else { $message = "Error: " . $stmt->error; }
        $stmt->close();
    }
}


// 4. सभी यूज़र्स को डेटाबेस से लाएँ
$users_list = [];
$sql = "SELECT id, username, full_name, status FROM users";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users_list[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel</title>
    <style>
        /* (CSS पहले जैसा ही रहेगा) */
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { width: 90%; max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007BFF; padding-bottom: 5px; }
        .message { margin-bottom: 15px; padding: 10px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .user-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .user-table th, .user-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .user-table th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; cursor: pointer; border: none; font-size: 14px; }
        .btn-danger { background-color: #dc3545; }
        .btn-warn { background-color: #ffc107; color: #212529; }
        .btn-activate { background-color: #28a745; }
        .status-active { color: #28a745; font-weight: bold; }
        .status-inactive { color: #dc3545; font-weight: bold; }
        .add-form { border-top: 2px solid #007BFF; padding-top: 20px; }
        .add-form div { margin-bottom: 15px; }
        .add-form label { display: block; margin-bottom: 5px; font-weight: bold; }
        .add-form input[type="text"], .add-form input[type="password"] { width: 300px; padding: 8px; box-sizing: border-box; }
        .add-form input[type="submit"] { background-color: #007BFF; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="container">
        <h1>यूज़र कंट्रोल पैनल</h1>

        <?php 
        if (!empty($message)) {
            $msg_class = (strpos($message, 'Error') !== false) ? 'error' : 'success';
            echo "<div class='message $msg_class'>$message</div>";
        }
        ?>

        <h2>Manage Users</h2>
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password</th> 
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (count($users_list) > 0) {
                    foreach ($users_list as $user) {
                        echo "<tr>";
                        echo "<td>" . $user['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['full_name']) . "</td>";
                        
                        if ($user['status'] == 1) {
                            echo "<td><span class='status-active'>Active</span></td>";
                            $toggle_text = "Deactivate";
                            $toggle_class = "btn-warn";
                        } else {
                            echo "<td><span class='status-inactive'>Inactive</span></td>";
                            $toggle_text = "Activate";
                            $toggle_class = "btn-activate";
                        }
                        
                        echo "<td>";
                        echo "<a href='index.php?action=toggle_status&id=" . $user['id'] . "' class='btn $toggle_class'>$toggle_text</a> ";
                        echo "<a href='index.php?action=delete&id=" . $user['id'] . "' class='btn btn-danger' onclick='return confirm(\"पक्का? क्या आप इस यूज़र को डिलीट करना चाहते हैं?\");'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>डेटाबेस में कोई यूज़र नहीं मिला।</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="add-form">
            <h2>नया यूज़र जोड़ें</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div>
                    <label for="username">यूज़रनेम:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div>
                    <label for="full_name">password:</label>
                    <input type="text" id="full_name" name="full_name">
                </div>

                <div>
                    <input type="submit" value="Add User">
                </div>
            </form>
        </div>

    </div>

</body>
</html>