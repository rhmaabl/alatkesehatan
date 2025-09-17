<?php
// Test all critical functions
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Test All Critical Functions</h2>";

$tests = [];
$all_passed = true;

// Test 1: Database Connection
try {
    $database = new Database();
    $db = $database->getConnection();
    if ($db) {
        $tests[] = ['name' => 'Database Connection', 'status' => 'PASS', 'message' => 'Connected successfully'];
    } else {
        $tests[] = ['name' => 'Database Connection', 'status' => 'FAIL', 'message' => 'Connection failed'];
        $all_passed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Database Connection', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $all_passed = false;
}

// Test 2: Login Query
if ($db) {
    try {
        $username = "admin";
        $query = "SELECT id, username, email, password, full_name, role FROM users WHERE username = :username OR email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $tests[] = ['name' => 'Login Query', 'status' => 'PASS', 'message' => 'Query executed successfully'];
        } else {
            $tests[] = ['name' => 'Login Query', 'status' => 'FAIL', 'message' => 'No user found'];
            $all_passed = false;
        }
    } catch (Exception $e) {
        $tests[] = ['name' => 'Login Query', 'status' => 'FAIL', 'message' => $e->getMessage()];
        $all_passed = false;
    }
}

// Test 3: Helper Functions
try {
    $test_input = "  <script>alert('test')</script>  ";
    $sanitized = sanitize_input($test_input);
    if ($sanitized === "&lt;script&gt;alert('test')&lt;/script&gt;") {
        $tests[] = ['name' => 'Input Sanitization', 'status' => 'PASS', 'message' => 'XSS protection working'];
    } else {
        $tests[] = ['name' => 'Input Sanitization', 'status' => 'FAIL', 'message' => 'XSS protection not working'];
        $all_passed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Input Sanitization', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $all_passed = false;
}

// Test 4: Email Validation
try {
    if (validate_email("test@example.com") && !validate_email("invalid-email")) {
        $tests[] = ['name' => 'Email Validation', 'status' => 'PASS', 'message' => 'Email validation working'];
    } else {
        $tests[] = ['name' => 'Email Validation', 'status' => 'FAIL', 'message' => 'Email validation not working'];
        $all_passed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Email Validation', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $all_passed = false;
}

// Test 5: Currency Formatting
try {
    $formatted = format_rupiah(1000000);
    if ($formatted === 'Rp 1.000.000') {
        $tests[] = ['name' => 'Currency Formatting', 'status' => 'PASS', 'message' => 'Currency formatting working'];
    } else {
        $tests[] = ['name' => 'Currency Formatting', 'status' => 'FAIL', 'message' => 'Currency formatting not working'];
        $all_passed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Currency Formatting', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $all_passed = false;
}

// Display Results
echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'>";
echo "<th>Test</th><th>Status</th><th>Message</th>";
echo "</tr>";

foreach ($tests as $test) {
    $color = $test['status'] == 'PASS' ? '#d4edda' : '#f8d7da';
    $text_color = $test['status'] == 'PASS' ? '#155724' : '#721c24';
    echo "<tr style='background: $color;'>";
    echo "<td><strong>" . $test['name'] . "</strong></td>";
    echo "<td style='color: $text_color;'><strong>" . $test['status'] . "</strong></td>";
    echo "<td>" . htmlspecialchars($test['message']) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";

if ($all_passed) {
    echo "<h3 style='color: green;'>✅ All tests passed! System is ready.</h3>";
} else {
    echo "<h3 style='color: red;'>❌ Some tests failed. Please check the issues above.</h3>";
}

echo "<p><a href='login.php'>→ Test Login Page</a></p>";
echo "<p><a href='index.php'>→ Go to Homepage</a></p>";
?>
