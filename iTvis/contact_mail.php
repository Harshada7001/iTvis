<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = strip_tags(trim($_POST["name"] ?? ""));
    $email   = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $company = strip_tags(trim($_POST["company"] ?? ""));
    $userMsg = strip_tags(trim($_POST["message"] ?? ""));
    $agree   = isset($_POST["agree"]) ? "Yes" : "No";

    // Recipient email
    $to = 'supriya.spandigit@gmail.com';
    $subject = 'New Enquiry Form - Matrimony';

    // Build email body
    $body  = '<html><body>';
    $body .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
    $body .= "<tr style='background: #eee;'><td><strong>Name:</strong></td><td>{$name}</td></tr>";
    $body .= "<tr><td><strong>Email:</strong></td><td>{$email}</td></tr>";
    $body .= "<tr><td><strong>Company:</strong></td><td>{$company}</td></tr>";
    $body .= "<tr><td><strong>Message:</strong></td><td>{$userMsg}</td></tr>";
    $body .= "<tr><td><strong>Agreed to Contact:</strong></td><td>{$agree}</td></tr>";
    $body .= "</table>";
    $body .= "</body></html>";

    // Headers
    $headers  = "From: inquiry@kv6.c97.mytemp.website\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    // Send
    if (mail($to, $subject, $body, $headers)) {
        echo "<h1>Thank you</h1><p>Your message has been sent successfully!</p>";
    } else {
        echo "<h1>Error</h1><p>Unable to send your message. Please try again later.</p>";
    }
} else {
    echo "Invalid request method.";
}
?>
