<?php

function sendOtpEmail($toEmail, $otp) {
    $subject = "SpaceECE Password Reset OTP";
    $message = "Your OTP for password reset is: $otp\n\nThis OTP is valid for 10 minutes.";
    $headers = "From: noreply@spaceece.com";

    return mail($toEmail, $subject, $message, $headers);
}

function sendOtpSMS($mobile, $otp) {
    // Example using Fast2SMS
    $fields = [
        "sender_id" => "TXTIND",
        "message"   => "Your SpaceECE OTP is $otp. Valid for 10 minutes.",
        "language"  => "english",
        "route"     => "q",
        "numbers"   => $mobile,
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($fields),
        CURLOPT_HTTPHEADER => [
            "authorization: YOUR_FAST2SMS_API_KEY",
            "accept: */*",
            "content-type: application/json"
        ],
    ]);

    curl_exec($curl);
    curl_close($curl);
    return true;
}
