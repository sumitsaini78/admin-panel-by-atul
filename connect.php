<?php
// connect.php

$servername = "localhost";  // आपका सर्वर (ज़्यादातर 'localhost' होता है)
$username = "root";         // आपका डेटाबेस यूज़रनेम (XAMPP में डिफ़ॉल्ट 'root')
$password = "";             // आपका डेटाबेस पासवर्ड (XAMPP में डिफ़ॉल्ट खाली "")
$dbname = "my_panel";       // आपका डेटाबेस का नाम जो स्टेप 1 में बनाया

// कनेक्शन बनाएँ
$conn = new mysqli($servername, $username, $password, $dbname);

// कनेक्शन चेक करें
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // (इसे टेस्टिंग के बाद हटा दें)
?>