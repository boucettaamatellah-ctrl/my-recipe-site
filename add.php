<?php 
include 'db.php'; 
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $imageName =time()."_". $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmpName, "uploads/" . $imageName);
    $category = $_post['category'];
    $sql = "INSERT INTO recips (nam, description, duration, image_url,category) 
            VALUES ('$name', '$description', '$duration', '$imageName','$category')";
    
    if($conn->query($sql)){
        header("location:index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة وصفة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { margin-top: 50px; max-width: 500px; }
        .card { padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-custom { background-color: #ff4757; border: none; color: white; }
        .btn-custom:hover { background-color: #e84118; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3 class="text-center mb-4">🍳 إضافة وصفة جديدة</h3>
        
        
        <form id="recipeForm" method="POST" enctype="multipart/form-data" >
            
            <div class="mb-3">
                <div class="mb-3">
    <label class="form-label">صورة الوصفة:</label>
    <input type="file" name="image" class="form-control" accept="image/*" required>
</div>
                <label class="form-label">اسم الأكلة:</label>
                <input type="text" name="name" id="recipeName" class="form-control" placeholder="اكتب اسم الوصفة هنا...">
            </div> 
            <div class="mb-3">
    <label class="form-label">وصف التحضير:</label>
    <textarea name="description" class="form-control" placeholder="اكتب طريقة التحضير هنا..." required></textarea>

<div class="mb-3">
    <label class="form-label">مدة الاستغراق (بالدقائق):</label>
    <input type="number" name="duration" class="form-control" placeholder="مثلاً: 30" required>
</div>
            <button type="submit" name="submit" class="btn btn-custom w-100">حفظ في القاعدة</button>
        </form>
    </div>
</div>

<script>
document.getElementById('recipeForm').onsubmit = function(e) {
    let input = document.getElementById('recipeName').value;
    
    if (input.trim() === "") {
        e.preventDefault(); // إيقاف الإرسال إذا كان الحقل فارغاً
        alert("خطأ: يرجى كتابة اسم الوصفة قبل الحفظ!");
    }
};
</script>

</body>
</html>
