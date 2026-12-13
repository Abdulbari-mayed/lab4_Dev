<?php

include "db.php";


$student_name = $_POST['student_name'];
$student_status = $_POST['student_status'];


$image = $_FILES['student_image'];


if ($image['error'] !== UPLOAD_ERR_OK) {
    die("حدث خطأ أثناء رفع الصورة");
}


$allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
$file_type = mime_content_type($image['tmp_name']);

if (!in_array($file_type, $allowed_types)) {
    die("نوع الصورة غير مسموح");
}


$extension = pathinfo($image['name'], PATHINFO_EXTENSION);
$image_name = uniqid() . "." . $extension;

$image_path = "uploads/" . $image_name;


if (move_uploaded_file($image['tmp_name'], $image_path)) {

    $sql = "INSERT INTO students
    (student_image, student_name, student_status)
    VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sss",
        $image_path,
        $student_name,
        $student_status
    );

    if ($stmt->execute()) {

        echo "تمت إضافة الطالب بنجاح";
        echo "<br><a href='main.php'>العودة</a>";

    } else {
        echo "حدث خطأ أثناء حفظ البيانات";
    }

} else {
    echo "فشل حفظ الصورة";
}

?>