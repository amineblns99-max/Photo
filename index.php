<?php
if(isset($_FILES['image'])){
    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $fileName;

    if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
        $uploaded = true;
        $imageURL = $targetFile;
    } else {
        $error = "فشل رفع الصورة!";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>رفع وتحويل صورة</title>
<style>
body{font-family:sans-serif;text-align:center;padding:50px;background:#f0f0f0;}
input[type=file]{margin:20px 0;}
img{max-width:300px;margin:20px 0;}
a.download{display:block;margin-top:10px;background:#4CAF50;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;}
</style>
</head>
<body>
<h1>رفع وتحويل صورة</h1>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit">رفع الصورة</button>
</form>

<?php if(isset($uploaded) && $uploaded): ?>
    <h2>تم رفع الصورة بنجاح!</h2>
    <img id="preview" src="<?php echo $imageURL; ?>" alt="Preview">
    <a class="download" href="<?php echo $imageURL; ?>" download>تحميل الصورة</a>
<?php elseif(isset($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<script>
const fileInput = document.querySelector('input[type=file]');
const preview = document.getElementById('preview');
fileInput.addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            if(preview) preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
