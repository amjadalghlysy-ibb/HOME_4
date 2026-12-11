<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_name = $_POST["std_name"];
    $statuss  = $_POST["statuss"];
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $image_name  = time() . "_" . basename($_FILES["std_image"]["name"]);
    $target_file = $upload_dir . $image_name;

    if ($std_name != "" && move_uploaded_file($_FILES["std_image"]["tmp_name"], $target_file)) {
        $insertSql = "INSERT INTO student (std_name, statuss, std_image) VALUES ('$std_name', $statuss, '$target_file')";
        if ($conn->query($insertSql)) {
            header("Location: index.php"); // لمنع تكرار الإضافة عند تحديث الصفحة
            exit;
        }
    }
}
$sql = "SELECT std_id, std_name, statuss, std_image FROM student ORDER BY std_id ASC";
$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);

$count = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أمجد مصلح الغليسي</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background-color: #f5f7fa;
            margin: 40px;
        }
        .add-box {
            background: #fff;
            width: 400px;
            margin: 0 auto 40px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .add-box h2 {
            text-align: center;
            margin-top: 0;
            color: #2c3e50;
        }
        .add-box label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }
        .add-box input, .add-box select, .add-box button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .add-box button {
            background-color: #2c3e50;
            color: #fff;
            font-size: 16px;
            border: none;
            cursor: pointer;
            margin-bottom: 0;
        }
        .add-box button:hover {
            background-color: #1a252f;
        }
        .cards-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .student-card {
            background: #fff;
            width: 220px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .student-card img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #2c3e50;
            margin-bottom: 12px;
        }
        .student-card h3 {
            margin: 8px 0;
            color: #2c3e50;
        }
        .pass {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            background-color: #e6f4ea;
            color: #137333;
            font-weight: bold;
        }
        .fail {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            background-color: #fce8e6;
            color: #c5221f;
            font-weight: bold;
        }
        .empty-msg {
            text-align: center;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <!-- الادخال-->
    <div class="add-box">
        <h2>إضافة طالب جديد</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <label>صورة الطالب:</label>
            <input type="file" name="std_image" accept="image/*" required>

            <label>اسم الطالب:</label>
            <input type="text" name="std_name" placeholder="أدخل اسم الطالب" required>

            <label>حالة الطالب:</label>
            <select name="statuss">
                <option value="1">ناجح</option>
                <option value="0">راسب</option>
            </select>

            <button type="submit">إضافة</button>
        </form>
    </div>
    <!-- العرض-->
    <div class="cards-container">
        <?php
        if ($count > 0) {
            for ($i = 0; $i < $count; $i++) {
                $name  = $students[$i]["std_name"];
                $image = $students[$i]["std_image"];

                if ($students[$i]["statuss"] == 1) {
                    $statusText = '<span class="pass">ناجح</span>';
                } else {
                    $statusText = '<span class="fail">راسب</span>';
                }
        ?>
                <div class="student-card">
                    <img src="<?php echo $image; ?>" alt="صورة الطالب">
                    <h3><?php echo $name; ?></h3>
                    <div><?php echo $statusText; ?></div>
                </div>
        <?php
            }
        } else {
        ?>
            <p class="empty-msg">لا توجد سجلات في الجدول حالياً</p>
        <?php } ?>
    </div>

</body>
</html>