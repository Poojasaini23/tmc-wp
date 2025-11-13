<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (isset($data['tmc_form_data_updated'])) {
        $formData = $data['tmc_form_data_updated'];

        $to = 'symentix.pooja@gmail.com'; // Replace with your email
        $from = 'wordpress@themigration.company';
        $subject = 'Form Submission';
        $headers = 'From: ' . $from . "\r\n" .
            'Reply-To: no-reply@example.com' . "\r\n" .
            'X-Mailer: PHP/' . phpversion();

        $message = "Form Data:\n\n";
        foreach ($formData as $key => $value) {
            $message .= "$key: $value\n";
        }

        // Send email
        if (mail($to, $subject, $message, $headers)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send email.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Form data is missing.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
