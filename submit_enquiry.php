<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest = trim($_POST['service_interest'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $source = trim($_POST['source'] ?? 'Website');

    if ($name !== '' && $phone !== '') {
        $stmt = $pdo->prepare("INSERT INTO enquiries (name, phone, email, service_interest, message, source) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $email, $interest, $message, $source]);
    }

    $redirect = ($source === 'Home CTA Form') ? 'index.php?enquiry=success#why-cta' : 'contact.php?enquiry=success#enquiryForm';
    header("Location: $redirect");
    exit;
}

header("Location: index.php");
exit;