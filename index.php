<?php 
// الاتصال بقاعدة البيانات
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>موقع الوصفات</title>
    <!-- Bootstrap CSS (بما أنك تستخدمين كلاسات بووتستراب) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { background-color: #f8f9fa; min-height: 100vh; }
        .recipe-card h3 { font-size: 1.1rem; margin: 0; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- القائمة الجانبية -->
        <div class="col-md-4 sidebar p-4">
            <h4 id="main-title" class="mb-4">🔍 قائمة الأطباق</h4>
            
            <!-- خانة البحث اللي زدناها -->
            <div class="mb-3">
                <input type="text" id="search-input" class="form-control" placeholder="ابحث عن وصفة...">
            </div>

            <div class="list-group">
                <?php
                // جلب الأقسام
                $cat_res = $conn->query("SELECT DISTINCT category FROM recips");
                while($cat = $cat_res->fetch_assoc()):
                    $c_name = $cat['category'];
                    echo "<div class='fw-bold p-2 mt-3 bg-light text-secondary'>📁 " . ($c_name ? $c_name : "غير مصنف") . "</div>";

                    // جلب الوصفات داخل كل قسم
                    $recipes = $conn->query("SELECT * FROM recips WHERE category = '$c_name'");
                    while($r = $recipes->fetch_assoc()):
                        $active = (isset($_GET['id']) && $_GET['id'] == $r['id']) ? 'active' : '';
                        // السطر اللي كان فيه الخطأ تم تصحيحه هنا
                        echo "<a href='index.php?id=" . $r['id'] . "' class='list-group-item list-group-item-action recipe-card " . $active . "'>";
                        echo "<h3>" . $r['nam'] . "</h3>";
                        echo "</a>";
                    endwhile;
                endwhile;
                ?>
            </div>
            
            <a href="add.php" class="btn btn-outline-success w-100 mt-4">+ إضافة وصفة</a>
        </div>

        <!-- منطقة العرض -->
        <div class="col-md-8 main-content p-4">
            <?php
            if(isset($_GET['id'])){
                $id = $_GET['id'];
                $res = $conn->query("SELECT * FROM recips WHERE id = $id");
                $recipe = $res->fetch_assoc();
                if($recipe){
                    echo "<h1>" . $recipe['name'] . "</h1>";
                    echo "<hr>";
                    echo "<p>" . $recipe['description'] . "</p>";
                }
            } else {
                echo "<h2 class='text-muted'>اختر وصفة لعرض تفاصيلها</h2>";
            }
            ?>
        </div>
    </div>
</div>

<!-- ربط الجافا سكريبت (تأكدي أن الملف في نفس المجلد) -->
<script src="script.js"></script>
</body>
</html>