<?php
require("db.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$sqlBase = "SELECT id, onvan, karkard, price, saat, img_agahi, category, city FROM agahi WHERE status = 'active'";
$params = [];
$types = '';

if ($q !== '') {
    $sqlBase .= " AND (onvan LIKE ? OR description LIKE ? OR karkard LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
if ($category !== '' && $category !== 'همه') {
    $sqlBase .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}
$sqlBase .= " ORDER BY id DESC";

$stmt = mysqli_prepare($db, $sqlBase);
if ($stmt && $types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
$ads = [];
if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $ads[] = $row;
    }
    mysqli_stmt_close($stmt);
} else {
    // Fallback for older schema without status/category columns
    $fallback = mysqli_query($db, "SELECT * FROM agahi ORDER BY id DESC");
    if ($fallback) {
        while ($row = mysqli_fetch_assoc($fallback)) { $ads[] = $row; }
    }
}

$categories = ['همه', 'وسایل نقلیه', 'کالای دیجیتال', 'خانه و آشپزخانه', 'خدمات', 'وسایل شخصی', 'ورزش و سرگرمی', 'اجتماعی', 'سایر'];
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#A62626">
    <title>دیوار تهران | خرید و فروش آنلاین</title>
    <link rel="icon" href="https://s100.divarcdn.com/static/thewall-assets/favicon-16x16.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="index.php" aria-label="دیوار">
                    <span class="brand-mark">دیوار</span>
                </a>
                <form class="searchbar" method="get" action="index.php">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="جستجو در همهٔ آگهی‌ها..." aria-label="جستجو">
                    <?php if ($category !== ''): ?>
                        <input type="hidden" name="cat" value="<?php echo e($category); ?>">
                    <?php endif; ?>
                </form>
                <div class="topbar-actions">
                    <div class="location-pill" title="شهر">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>تهران</span>
                    </div>
                    <a class="btn-primary desktop-only" href="sabt-agahi.php">
                        <i class="fa-solid fa-plus"></i>
                        <span>ثبت آگهی</span>
                    </a>
                    <a class="icon-btn desktop-only" href="login.php" aria-label="دیوار من">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </div>
        </header>

        <main class="page">
            <section class="hero">
                <div class="hero-text">
                    <p class="eyebrow">خرید و فروش بی‌واسطه</p>
                    <h1>هرچی می‌خوای، نزدیک خودت پیدا کن</h1>
                    <p class="hero-sub">آگهی‌های تازه تهران و شهرهای اطراف را ببین، یا خودت در چند ثانیه آگهی ثبت کن.</p>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-num"><?php echo count($ads); ?></span>
                        <span class="stat-label">آگهی فعال</span>
                    </div>
                    <div class="stat">
                        <span class="stat-num">آسان</span>
                        <span class="stat-label">ثبت آگهی</span>
                    </div>
                    <div class="stat">
                        <span class="stat-num">رایگان</span>
                        <span class="stat-label">بدون واسطه</span>
                    </div>
                </div>
            </section>

            <section class="categories" aria-label="دسته‌بندی‌ها">
                <div class="cat-scroll">
                    <?php foreach ($categories as $cat): 
                        $active = ($category === $cat || ($category === '' && $cat === 'همه'));
                        $href = 'index.php?cat=' . urlencode($cat) . ($q !== '' ? '&q=' . urlencode($q) : '');
                    ?>
                        <a class="cat-chip <?php echo $active ? 'active' : ''; ?>" href="<?php echo $href; ?>">
                            <?php echo e($cat); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section-head">
                <div>
                    <h2>آگهی‌های تازه</h2>
                    <p class="muted"><?php echo $q !== '' ? 'نتایج جستجو برای «' . e($q) . '»' : 'جدیدترین آگهی‌های منتشرشده'; ?></p>
                </div>
                <?php if ($q !== '' || ($category !== '' && $category !== 'همه')): ?>
                    <a class="link-muted" href="index.php">حذف فیلتر</a>
                <?php endif; ?>
            </section>

            <?php if (count($ads) === 0): ?>
                <div class="empty">
                    <div class="empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                    <h3>آگهی‌ای پیدا نشد</h3>
                    <p>فعلاً آگهی‌ای با این مشخصات نداریم. می‌تونی اولین آگهی رو خودت ثبت کنی.</p>
                    <a class="btn-primary" href="sabt-agahi.php">ثبت آگهی</a>
                </div>
            <?php else: ?>
                <section class="ads-grid">
                    <?php foreach ($ads as $ad): 
                        $img = !empty($ad['img_agahi']) ? $ad['img_agahi'] : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&q=80&auto=format&fit=crop';
                        $title = $ad['onvan'] ?? 'بدون عنوان';
                        $meta1 = $ad['price'] ?? '';
                        $meta2 = $ad['karkard'] ?? '';
                        $meta3 = $ad['saat'] ?? '';
                        $city  = $ad['city'] ?? 'تهران';
                    ?>
                    <article class="ad-card">
                        <div class="ad-card-body">
                            <div class="ad-card-content">
                                <h3 class="ad-title"><?php echo e($title); ?></h3>
                                <div class="ad-meta">
                                    <?php if ($meta2 !== ''): ?><span><?php echo e($meta2); ?></span><?php endif; ?>
                                    <?php if ($meta1 !== ''): ?><span class="ad-price"><?php echo e($meta1); ?></span><?php endif; ?>
                                </div>
                                <div class="ad-foot">
                                    <span class="ad-time"><?php echo e($meta3 !== '' ? $meta3 : $city); ?></span>
                                    <span class="ad-badge">آگهی</span>
                                </div>
                            </div>
                            <div class="ad-thumb">
                                <img src="<?php echo e($img); ?>" alt="<?php echo e($title); ?>" loading="lazy">
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </main>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item active" href="index.php">
                <span class="nav-icon"><i class="fa-solid fa-house"></i></span>
                <span class="nav-label">آگهی‌ها</span>
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-bookmark"></i></span>
                <span class="nav-label">نشان‌ها</span>
            </a>
            <a class="nav-item nav-item-primary" href="sabt-agahi.php">
                <span class="nav-icon nav-icon-plus"><i class="fa-solid fa-circle-plus"></i></span>
                <span class="nav-label">ثبت آگهی</span>
            </a>
            <a class="nav-item" href="chat.php">
                <span class="nav-icon"><i class="fa-regular fa-comment-dots"></i></span>
                <span class="nav-label">چت</span>
            </a>
            <a class="nav-item" href="login.php">
                <span class="nav-icon"><i class="fa-regular fa-user"></i></span>
                <span class="nav-label">دیوار من</span>
            </a>
        </nav>
    </div>
</body>
</html>
