<?php
include "db.php";


$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>نظام الطلاب</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }

        .form-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        input, select, button {
            padding: 10px;
            margin: 8px 0;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background: #2463a5;
            color: white;
            border: none;
            cursor: pointer;
        }

        .students {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px #ccc;
        }

        .card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="form-box">

        <h2>إضافة طالب جديد</h2>

        <form action="studentpage.php" method="POST"
              enctype="multipart/form-data">

            <label>صورة الطالب:</label>
            <input type="file" name="student_image"
                   accept="image/jpeg,image/png,image/webp" required>

            <label>اسم الطالب:</label>
            <input type="text" name="student_name" required>

            <label>حالة الطالب:</label>
            <select name="student_status" required>
                <option value="">اختر الحالة</option>
                <option value="ناجح">ناجح</option>
                <option value="راسب">راسب</option>
            </select>

            <button type="submit">إضافة الطالب</button>

        </form>

    </div>

    <h2>قائمة الطلاب</h2>

    <div class="students">

        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="card">

                <img src="<?php echo htmlspecialchars($row['student_image']); ?>"
                     alt="صورة الطالب">

                <h3>
                    <?php echo htmlspecialchars($row['student_name']); ?>
                </h3>

                <?php if ($row['student_status'] == "ناجح") { ?>

                    <p class="success">ناجح</p>

                <?php } else { ?>

                    <p class="fail">راسب</p>

                <?php } ?>

            </div>

        <?php } ?>

    </div>

</body>
</html>