<?php
session_start();
require("db.php");

$error = '';
$success = false;
$image_path = '';
$form = [
    'name_agahi' => '',
    'work_agahi' => '',
    'price_agahi' => '',
    'city' => 'تهران',
    'category' => 'سایر',
    'description' => '',
    'phone' => ''
];

function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['my_image']) && $_FILES['my_image']['error'] === 0) {
    $file = $_FILES['my_image'];
    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($fileExt, $allowed, true)) {
        $error = 'فرمت عکس مجاز نیست. (JPG, PNG, GIF, WEBP)';
    } elseif ($fileSize > 5 * 1024 * 1024) {
        $error = 'حجم عکس نباید بیشتر از ۵ مگابایت باشد.';
    } else {
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        $newFileName = uniqid('img_', true) . '.' . $fileExt;
        $destination = 'uploads/' . $newFileName;
        if (move_uploaded_file($fileTmp, $destination)) {
            $image_path = $destination;
        } else {
            $error = 'خطا در ذخیره عکس.';
        }
    }
    // Preserve form values on image-only post
    foreach ($form as $k => $v) {
        if (isset($_POST[$k])) $form[$k] = trim($_POST[$k]);
    }
    if (isset($_POST['image_patch']) && $image_path === '') {
        $image_path = $_POST['image_patch'];
    }
}

// Handle ad submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ad'])) {
    foreach ($form as $k => $v) {
        if (isset($_POST[$k])) $form[$k] = trim($_POST[$k]);
    }
    if (!empty($_POST['image_patch'])) {
        $image_path = trim($_POST['image_patch']);
    }

    if ($form['name_agahi'] === '' || mb_strlen($form['name_agahi']) < 3) {
        $error = 'عنوان آگهی را وارد کنید (حداقل ۳ کاراکتر).';
    } elseif ($form['price_agahi'] === '') {
        $error = 'قیمت را وارد کنید.';
    } elseif ($form['work_agahi'] === '') {
        $error = 'وضعیت/کارکرد را وارد کنید.';
    } else {
        $saat = 'لحظاتی پیش در ' . $form['city'];

        // Try new schema first
        $stmt = mysqli_prepare($db, "INSERT INTO agahi (onvan, karkard, price, saat, img_agahi, category, city, description, phone, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssssssss',
                $form['name_agahi'], $form['work_agahi'], $form['price_agahi'], $saat,
                $image_path, $form['category'], $form['city'], $form['description'], $form['phone']
            );
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            // Fallback to old schema
            $stmt2 = mysqli_prepare($db, "INSERT INTO agahi (onvan, karkard, price, saat, img_agahi) VALUES (?, ?, ?, ?, ?)");
            $ok = false;
            if ($stmt2) {
                mysqli_stmt_bind_param($stmt2, 'sssss', $form['name_agahi'], $form['work_agahi'], $form['price_agahi'], $saat, $image_path);
                $ok = mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);
            }
        }

        if (!empty($ok)) {
            header('Location: index.php?posted=1');
            exit;
        } else {
            $error = 'خطا در ثبت آگهی. لطفاً دوباره تلاش کنید.';
        }
    }
}

$categories = ['وسایل نقلیه', 'کالای دیجیتال', 'خانه و آشپزخانه', 'خدمات', 'وسایل شخصی', 'ورزش و سرگرمی', 'اجتماعی', 'سایر'];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7c1d2e">
    <title>ثبت آگهی | دیوار</title>
    <link rel="icon" href="https://s100.divarcdn.com/static/thewall-assets/favicon-16x16.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lalezar&family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>
    <div class="app">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="index.php"><span class="brand-mark">دیوار</span><span class="brand-tag">نسخه ویژه</span></a>
                <div class="topbar-title">ثبت آگهی جدید</div>
                <div class="topbar-actions">
                    <a class="icon-btn" href="index.php" aria-label="بازگشت"><i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </header>

        <main class="page page-narrow">
            <div class="page-heading">
                <p class="eyebrow">چند قدم تا انتشار</p>
                <h1>آگهی‌ات رو ثبت کن</h1>
                <p class="muted">اطلاعات رو دقیق وارد کن تا خریدار راحت‌تر پیدات کنه.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <form class="form-card" action="sabt-agahi.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="image_patch" value="<?php echo e($image_path); ?>">

                <div class="form-section">
                    <div class="form-section-head">
                        <h2>عکس آگهی</h2>
                        <p>یک عکس خوب، شانس دیده‌شدن آگهی رو بیشتر می‌کنه.</p>
                    </div>
                    <div class="upload-row">
                        <label class="upload-box" for="image_agahi">
                            <?php if (!empty($image_path)): ?>
                                <img src="<?php echo e($image_path); ?>" alt="پیش‌نمایش" class="upload-preview">
                            <?php else: ?>
                                <div class="upload-placeholder">
                                    <i class="fa-solid fa-camera"></i>
                                    <span>افزودن عکس</span>
                                </div>
                            <?php endif; ?>
                        </label>
                        <input id="image_agahi" name="my_image" type="file" accept="image/*" hidden onchange="this.form.submit()">
                        <div class="upload-hint">
                            <strong>راهنما</strong>
                            <span>فرمت‌های JPG، PNG، WEBP — حداکثر ۵ مگابایت.</span>
                            <?php if (!empty($image_path)): ?><span class="text-success">عکس با موفقیت انتخاب شد.</span><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-head">
                        <h2>مشخصات آگهی</h2>
                    </div>

                    <div class="field">
                        <label for="name_agahi">عنوان آگهی <span class="req">*</span></label>
                        <input class="input" id="name_agahi" name="name_agahi" type="text" maxlength="80" placeholder="مثلاً: آیفون ۱۳ پرو ۲۵۶ گیگ" value="<?php echo e($form['name_agahi']); ?>" required>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="category">دسته‌بندی</label>
                            <select class="input" id="category" name="category">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat); ?>" <?php echo $form['category'] === $cat ? 'selected' : ''; ?>><?php echo e($cat); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="city">شهر</label>
                            <input class="input" id="city" name="city" type="text" placeholder="تهران" value="<?php echo e($form['city']); ?>">
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="price_agahi">قیمت <span class="req">*</span></label>
                            <input class="input" id="price_agahi" name="price_agahi" type="text" placeholder="مثلاً: ۳۵,۰۰۰,۰۰۰ تومان" value="<?php echo e($form['price_agahi']); ?>" required>
                        </div>
                        <div class="field">
                            <label for="work_agahi">وضعیت / کارکرد <span class="req">*</span></label>
                            <input class="input" id="work_agahi" name="work_agahi" type="text" placeholder="مثلاً: در حد نو" value="<?php echo e($form['work_agahi']); ?>" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="description">توضیحات</label>
                        <textarea class="input input-textarea" id="description" name="description" rows="4" placeholder="جزئیات مهم کالا یا شرایط فروش را بنویسید..."><?php echo e($form['description']); ?></textarea>
                    </div>

                    <div class="field">
                        <label for="phone">شماره تماس (اختیاری)</label>
                        <input class="input" id="phone" name="phone" type="tel" placeholder="09xxxxxxxxx" value="<?php echo e($form['phone']); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn-ghost" href="index.php">انصراف</a>
                    <button class="btn-primary btn-lg" type="submit" name="submit_ad" value="1">
                        <i class="fa-solid fa-check"></i>
                        ثبت آگهی
                    </button>
                </div>
            </form>
        </main>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item" href="index.php"><span class="nav-icon"><i class="fa-solid fa-house"></i></span><span class="nav-label">آگهی‌ها</span></a>
            <a class="nav-item" href="#"><span class="nav-icon"><i class="fa-regular fa-bookmark"></i></span><span class="nav-label">نشان‌ها</span></a>
            <a class="nav-item nav-item-primary active" href="sabt-agahi.php"><span class="nav-icon nav-icon-plus"><i class="fa-solid fa-circle-plus"></i></span><span class="nav-label">ثبت آگهی</span></a>
            <a class="nav-item" href="chat.php"><span class="nav-icon"><i class="fa-regular fa-comment-dots"></i></span><span class="nav-label">چت</span></a>
            <a class="nav-item" href="login.php"><span class="nav-icon"><i class="fa-regular fa-user"></i></span><span class="nav-label">دیوار من</span></a>
        </nav>
    </div>
</body>
</html>


