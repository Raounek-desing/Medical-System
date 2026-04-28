<?php
require_once __DIR__ . '/../libs/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// قمت بتغيير الاسم هنا ليصبح sendConfirmationEmail ليطابق استدعاءك في ملف الحجز
function sendConfirmationEmail($patientEmail, $patientName, $doctorName, $date, $time) {
    $mail = new PHPMailer(true);

    try {
        // إعدادات السيرفر
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        // ملاحظة: تأكدي من صحة الإيميل (يوجد كلمة email مكررة في إيميلك)
        $mail->Username   = 'kobziliraounak@gmail.com'; 
        $mail->Password   = 'kyrt bmld epym psrq';     
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);
        // المستلم
        $mail->setFrom('kobziliraounak@gmail.com', 'Health Clinic');
        $mail->addAddress($patientEmail, $patientName);

        // المحتوى
        $mail->isHTML(true);
        $mail->Subject = 'Appointment Confirmation - Health Clinic';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
                <h2 style='color: #2563eb;'>Hello $patientName,</h2>
                <p>Your appointment has been successfully requested at <b>Health Clinic</b>.</p>
                <hr style='border: 0; border-top: 1px solid #eee;'>
                <p><b>Doctor:</b> Dr. $doctorName</p>
                <p><b>Date:</b> $date</p>
                <p><b>Time:</b> $time</p>
                <p>Status: <span style='color: #f59e0b;'>Pending Confirmation</span></p>
                <br>
                <p style='font-size: 12px; color: #888;'>Thank you for choosing Health Clinic.</p>
            </div>";

        $mail->send();
        return true;
    }catch (Exception $e) {
    // هذا السطر سيطبع لكِ السبب الحقيقي للخطأ في المتصفح
    echo "Mailer Error: " . $mail->ErrorInfo; 
    return false;
}
}
