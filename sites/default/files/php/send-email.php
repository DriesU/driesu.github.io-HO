<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Honeypot anti-spam check
    if (!empty($_POST['url'])) {
        echo '<script>alert("Spam detected."); window.location.href="' . htmlspecialchars($_SERVER['HTTP_REFERER']) . '";</script>';
        exit;
    }

    // Get the referrer URL
    $referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/';

    // Determine the language based on the submit button value
    if (isset($_POST['op'])) {
        $language = ($_POST['op'] === 'Submit') ? 'en' : 'nl';
    } else {
        echo '<script>alert("Submit button value not set."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        exit;
    }

    // Validate and sanitize inputs
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Check for missing fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        if ($language === 'en') {
            echo '<script>alert("Error: All fields are required."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        } else {
            echo '<script>alert("Fout: Alle velden zijn verplicht."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        }
        exit;
    }

    // Email configuration
    $to = 'info@hoeve-oswald.be';
    $email_subject = "Contact Form Submission: $subject";
    $email_body = ($language === 'en'
        ? "You have received a new message from the contact form.\n\n"
        : "U hebt een nieuw bericht ontvangen van het contactformulier.\n\n")
        . "Name: $name\n"
        . "Email: $email\n"
        . "Subject: $subject\n\n"
        . "Message:\n$message\n";

    // Additional headers
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send the email
    if (mail($to, $email_subject, $email_body, $headers)) {
        if ($language === 'en') {
            echo '<script>alert("Thank you, your message has been sent."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        } else {
            echo '<script>alert("Bedankt, je bericht is verzonden."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        }
    } else {
        if ($language === 'en') {
            echo '<script>alert("Sorry, something went wrong. Please try again."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        } else {
            echo '<script>alert("Sorry, er is iets misgegaan. Probeer het opnieuw."); window.location.href="' . htmlspecialchars($referrer) . '";</script>';
        }
    }

    exit;
} else {
    // Reject non-POST requests and show a popup
    echo '<script>alert("Invalid request."); window.location.href="/";</script>';
}
?>
