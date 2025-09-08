<?php
session_start();


if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'هاتف سامسونج',
            'description' => 'هاتف ذكي من سامسونج',
            'price' => 1500,
            'category' => 'إلكترونيات'
        ],
        [
            'id' => 2,
            'name' => 'كتاب PHP',
            'description' => 'تعلم PHP من الصفر',
            'price' => 100,
            'category' => 'كتب'
        ],
    ];
}

$products = &$_SESSION['products']; 
$errors = [];
$successMessage = '';
$submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    foreach ($products as $index => $p) {
        if ($p['id'] === $deleteId) {
            unset($products[$index]);
            $_SESSION['products'] = array_values($products);
            $successMessage = '✅ تم حذف المنتج بنجاح.';
            break;
        }
    }
}


$editProduct = null;
$editId = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;

if ($editId) {
    foreach ($products as $p) {
        if ($p['id'] === $editId) {
            $editProduct = $p;
            $submittedData = $p; 
            break;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_id'])) {

    $submittedData['name'] = trim($_POST['name'] ?? '');
    $submittedData['description'] = trim($_POST['description'] ?? '');
    $submittedData['price'] = trim($_POST['price'] ?? '');
    $submittedData['category'] = trim($_POST['category'] ?? '');


    if ($submittedData['name'] === '') {
        $errors['name'] = 'الاسم مطلوب.';
    }
    if ($submittedData['description'] === '') {
        $errors['description'] = 'الوصف مطلوب.';
    }
    if ($submittedData['price'] === '' || !is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = 'السعر يجب أن يكون رقمًا موجبًا.';
    }
    if ($submittedData['category'] === '') {
        $errors['category'] = 'اختر فئة.';
    }


    if (empty($errors)) {
        if ($editProduct) {

            foreach ($products as &$p) {
                if ($p['id'] === $editId) {
                    $p['name'] = $submittedData['name'];
                    $p['description'] = $submittedData['description'];
                    $p['price'] = $submittedData['price'];
                    $p['category'] = $submittedData['category'];
                    $successMessage = '✅ تم تعديل المنتج بنجاح.';
                    break;
                }
            }
        } else {

            $newId = !empty($products) ? end($products)['id'] + 1 : 1;
            $newProduct = [
                'id' => $newId,
                'name' => $submittedData['name'],
                'description' => $submittedData['description'],
                'price' => $submittedData['price'],
                'category' => $submittedData['category'],
            ];
            $products[] = $newProduct;
            $successMessage = '✅ تم إضافة المنتج بنجاح!';
        }

        $_SESSION['products'] = array_values($products);

        $submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
        $editProduct = null;
        $editId = null;

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Stock Master 📦</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<h1 class="mb-4 text-center">Stock Master 📦</h1>

<div class="container mt-5">
    

    <?php if ($successMessage): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            يرجى تصحيح الأخطاء التالية:
        </div>
    <?php endif; ?>


    <div class="card mb-5">
        <div class="card-header"><?= $editProduct ? '✏️ تعديل المنتج' : '➕ إضافة منتج جديد' ?></div>
        <div class="card-body">
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['name']) ?>">
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($submittedData['description']) ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['description']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر$</label>
                    <input type="number" step="0.01" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($submittedData['price']) ?>">
                    <?php if (isset($errors['price'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['price']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفئة</label>
                    <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                        <option value="">اختر فئة</option>
                        <?php
                        $categories = ['إلكترونيات', 'ملابس', 'كتب', 'ألعاب'];
                        foreach ($categories as $cat):
                            $selected = $submittedData['category'] === $cat ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        endforeach;
                        ?>
                    </select>
                    <?php if (isset($errors['category'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['category']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $editProduct ? '✏️ تعديل المنتج' : '➕ إضافة المنتج' ?>
                </button>
                <?php if ($editProduct): ?>
                    <a href="index.php" class="btn btn-secondary ms-2">إلغاء</a>
                <?php endif; ?>
            </form>
        </div>
    </div>


    <h2>📋 قائمة المنتجات</h2>
    <table class="table table-striped">
        <thead class="table-dark">
        <tr>
            <th>رقم</th>
            <th>الاسم</th>
            <th>الوصف</th>
            <th>السعر</th>
            <th>الفئة</th>
            <th>إجراءات</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $prod): ?>
            <tr>
                <td><?= htmlspecialchars($prod['id']) ?></td>
                <td><?= htmlspecialchars($prod['name']) ?></td>
                <td><?= htmlspecialchars($prod['description']) ?></td>
                <td><?= number_format($prod['price'], 2) ?> $</td>
                <td><?= htmlspecialchars($prod['category']) ?></td>
                <td>
                    <a href="?edit_id=<?= $prod['id'] ?>" class="btn btn-sm btn-warning">✏️ تعديل</a>

                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟');">
                        <input type="hidden" name="delete_id" value="<?= $prod['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">🗑️ حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
