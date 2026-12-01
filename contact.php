<?php
// غيّر هذا البريد إلى البريد الرسمي للمكتب قبل النشر.
$recipient = "info@example.com";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html#contact");
    exit;
}
function clean_value($value) {
    return trim(str_replace(["\r", "\n"], " ", $value ?? ""));
}
$name = clean_value($_POST["name"] ?? "");
$email = filter_var(trim($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);
$phone = clean_value($_POST["phone"] ?? "");
$subject_type = clean_value($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");
$privacy = isset($_POST["privacy"]);

if (mb_strlen($name) < 2 || !$email || mb_strlen($message) < 10 || !$subject_type || !$privacy) {
    http_response_code(422);
    exit("يرجى الرجوع إلى النموذج والتأكد من إدخال جميع البيانات بشكل صحيح.");
}
$mail_subject = "استفسار قانوني جديد من موقع مكتب العدل";
$body = "الاسم: $name\nالبريد: $email\nالهاتف: $phone\nموضوع الاستفسار: $subject_type\n\nالرسالة:\n$message";
$host = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER["HTTP_HOST"] ?? "example.com");
$headers = "From: website@" . $host . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($recipient, "=?UTF-8?B?" . base64_encode($mail_subject) . "?=", $body, $headers)) {
    header("Location: index.html?sent=1#contact");
    exit;
}
http_response_code(500);
echo "تعذر إرسال الاستفسار حاليًا. يرجى التواصل مع المكتب عبر الهاتف أو البريد.";
?>
