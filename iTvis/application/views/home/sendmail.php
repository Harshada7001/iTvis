<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $company = strip_tags(trim($_POST["company"]));
    $message = strip_tags(trim($_POST["message"]));
    $agree = isset($_POST["agree"]) ? "Yes" : "No";

    // Validate
    if ( empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($company) || empty($message) ) {
        echo "Please fill all required fields correctly.";
        exit;
    }

    // Compose email
    $to = "supriya.spandigit@gmail.com";  // ✅ Put your email here
    $subject = "New Contact Form Submission";
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Company: $company\n";
    $body .= "Message: $message\n";
    $body .= "Agreed to receive communication: $agree\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send email
    if ( mail($to, $subject, $body, $headers) ) {
        echo "<script>alert('Your message has been sent successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "Something went wrong. Please try again.";
    }
} else {
    echo "Invalid Request";
}
?>
