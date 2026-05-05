<?php 
include 'db.php'; 
// تفعيل إظهار الأخطاء للمساعدة في الحل
error_reporting(E_ALL); 
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { background: #fff; min-height: 100vh; border-left: 1px solid #ddd; }
        .main-content { padding: 30px; }
        .recipe-box { background: #fff; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- القائمة الجانبية -->
        <div class="col-md-4 sidebar p-4">
            <h4 class="mb-4">🔍 قائمة الأطباق</h4>
            <div class="list-group">
                <?php
                // جلب الأقسام كما في صورتك الأخيرة
                $cat_res = $conn->query("SELECT DISTINCT category FROM recips");
                while($cat = $cat_res->fetch_assoc()):
                    $c_name = $cat['category'];
                    echo "<div class='fw-bold p-2 mt-3 bg-light text-secondary'>📂 " . ($c_name ? $c_name : "غير مصنف") . "</div>";
                    
                    $recipes = $conn->query("SELECT * FROM recips WHERE category = '$c_name'");
                    while($r = $recipes->fetch_assoc()):
                        $active = (isset($_GET['id']) && $_GET['id'] == $r['id']) ? 'active' : '';
                        echo "<a href='index.php?id=".$r['id']."' class='list-group-item list-group-item-action $active'>🍴 ".$r['nam']."</a>";
                    endwhile;
                endwhile;
                ?>
            </div>
            <a href="add.php" class="btn btn-outline-success w-100 mt-4">+ إضافة وصفة</a>
        </div>

        <!-- منطقة العرض -->
        <div class="col-md-8 main-content">
            <?php
            if(isset($_GET['id'])){
                $id = intval($_GET['id']);
                $res = $conn->query("SELECT * FROM recips WHERE id = $id");
                if($row = $res->fetch_assoc()){
                    ?>
                    <div class="recipe-box">
                        <!-- عرض الصورة بناءً على الأسماء الجديدة مثل mlfouf 3inab.jpg -->
                        <img src="uploads/<?php echo $row['image_url']; ?>" class="w-100" style="height:400px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/800x400?text=الصورة+غير+موجودة'">
                        
                        <div class="p-4">
                            <h1 class="text-primary"><?php echo $row['nam']; ?></h1>
                            <span class="badge bg-warning text-dark mb-3"><?php echo $row['category']; ?></span>
                            <hr>
                            <h5>طريقة التحضير:</h5>
                            <p style="white-space: pre-line; line-height: 1.7;"><?php echo $row['description']; ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center mt-5 text-muted'><h3>الرجاء اختيار أكلة من القائمة</h3></div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>