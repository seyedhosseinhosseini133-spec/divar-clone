<?php
require("db.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$ads = [];

$sampleAds = [
    ['onvan'=>'آیفون ۱۳ پرو مکس ۲۵۶ گیگ','karkard'=>'در حد نو','price'=>'۳۵,۰۰۰,۰۰۰ تومان','saat'=>'لحظاتی پیش در تهران','img_agahi'=>'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=800&q=80&auto=format&fit=crop','category'=>'کالای دیجیتال','city'=>'تهران'],
    ['onvan'=>'مبل راحتی مینیمال ۷ نفره','karkard'=>'سالم و تمیز','price'=>'۱۸,۵۰۰,۰۰۰ تومان','saat'=>'۱ ساعت پیش در تهران','img_agahi'=>'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&q=80&auto=format&fit=crop','category'=>'خانه و آشپزخانه','city'=>'تهران'],
    ['onvan'=>'دوچرخه کوهستان حرفه‌ای','karkard'=>'کارکرده','price'=>'۶,۲۰۰,۰۰۰ تومان','saat'=>'۲ ساعت پیش در کرج','img_agahi'=>'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=800&q=80&auto=format&fit=crop','category'=>'ورزش و سرگرمی','city'=>'کرج'],
    ['onvan'=>'لپ‌تاپ لنوو ThinkPad X1','karkard'=>'کارکرده تمیز','price'=>'۲۲,۰۰۰,۰۰۰ تومان','saat'=>'امروز در تهران','img_agahi'=>'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80&auto=format&fit=crop','category'=>'کالای دیجیتال','city'=>'تهران'],
    ['onvan'=>'پژو ۲۰۶ تیپ ۵ سفید','karkard'=>'۱۴۰,۰۰۰ کیلومتر','price'=>'۴۸۰,۰۰۰,۰۰۰ تومان','saat'=>'دیروز در تهران','img_agahi'=>'https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&q=80&auto=format&fit=crop','category'=>'وسایل نقلیه','city'=>'تهران'],
    ['onvan'=>'اپل واچ سری ۹','karkard'=>'نو','price'=>'۱۹,۸۰۰,۰۰۰ تومان','saat'=>'۱۰ دقیقه پیش در تهران','img_agahi'=>'https://images.unsplash.com/photo-1434494878577-86c23bcb06b9?w=800&q=80&auto=format&fit=crop','category'=>'کالای دیجیتال','city'=>'تهران'],
];

if (db_ready()) {
    $sqlBase = "SELECT id, onvan, karkard, price, saat, img_agahi, category, city FROM agahi";
    $where = [];
    $params = [];
    $types = '';
    $hasStatus = false;
    $cols = @mysqli_query($db, "SHOW COLUMNS FROM agahi LIKE 'status'");
    if ($cols && mysqli_num_rows($cols) > 0) { $hasStatus = true; }
    if ($hasStatus) $where[] = "status = 'active'";
    if ($q !== '') {
        $where[] = "(onvan LIKE ? OR karkard LIKE ? OR price LIKE ?)";
        $like = '%' . $q . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
        $types .= 'sss';
    }
    if ($category !== '' && $category !== 'همه' && $category !== '') {
        $where[] = "category = ?";
        $params[] = $category;
        $types .= 's';
    }
    if (count($where) > 0) $sqlBase .= " WHERE " . implode(' AND ', $where);
    $sqlBase .= " ORDER BY id DESC";
    $stmt = @mysqli_prepare($db, $sqlBase);
    if ($stmt) {
        if ($types !== '') { @mysqli_stmt_bind_param($stmt, $types, ...$params); }
        @mysqli_stmt_execute($stmt);
        $result = @mysqli_stmt_get_result($stmt);
        while ($result && ($row = mysqli_fetch_assoc($result))) { $ads[] = $row; }
        @mysqli_stmt_close($stmt);
    } else {
        $fallback = @mysqli_query($db, "SELECT * FROM agahi ORDER BY id DESC");
        if ($fallback) { while ($row = mysqli_fetch_assoc($fallback)) { $ads[] = $row; } }
    }
}
if (!db_ready() || (count($ads) === 0 && $q === '' && $category === '')) { $ads = $sampleAds; }

$categories = [
    ['name' => 'املاک', 'icon' => 'fa-building'],
    ['name' => 'وسایل نقلیه', 'icon' => 'fa-car'],
    ['name' => 'کالای دیجیتال', 'icon' => 'fa-mobile-screen'],
    ['name' => 'خانه و آشپزخانه', 'icon' => 'fa-couch'],
    ['name' => 'خدمات', 'icon' => 'fa-screwdriver-wrench'],
    ['name' => 'وسایل شخصی', 'icon' => 'fa-shirt'],
    ['name' => 'سرگرمی و فراغت', 'icon' => 'fa-dice'],
    ['name' => 'اجتماعی', 'icon' => 'fa-user-group'],
    ['name' => 'تجهیزات و صنعتی', 'icon' => 'fa-briefcase'],
    ['name' => 'استخدام و کاریابی', 'icon' => 'fa-user-tie'],
];
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#a62626">
    <title>دیوار تهران: مرجع انواع نیازمندی و آگهی‌های نو و دست دو در شهر تهران</title>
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
                <div class="topbar-right">
                    <a class="brand" href="index.php" aria-label="دیوار">
                        <img class="brand-logo" src="https://s100.divarcdn.com/static/thewall-assets/mobile-logo.svg" alt="دیوار" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                        <span class="brand-fallback" style="display:none;">دیوار</span>
                    </a>
                    <button class="location-btn" type="button">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>تهران</span>
                    </button>
                    <button class="category-btn desktop-only" type="button">
                        <span>دسته‌ها</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>

                <form class="searchbar" method="get" action="index.php">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="جستجو در همهٔ آگهی‌ها" aria-label="جستجو در همهٔ آگهی‌ها">
                    <?php if ($category !== ''): ?><input type="hidden" name="cat" value="<?php echo e($category); ?>"><?php endif; ?>
                </form>

                <div class="topbar-left">
                    <a class="nav-link desktop-only" href="login.php">
                        <i class="fa-regular fa-user"></i>
                        <span>دیوار من</span>
                    </a>
                    <a class="nav-link desktop-only" href="chat.php">
                        <i class="fa-regular fa-comment"></i>
                        <span>چت</span>
                    </a>
                    <a class="nav-link desktop-only" href="#">
                        <span>پشتیبانی</span>
                    </a>
                    <a class="btn-primary" href="sabt-agahi.php">ثبت آگهی</a>
                </div>
            </div>
        </header>

        <div class="layout">
            <aside class="sidebar">
                <div class="sidebar-section">
                    <h2 class="sidebar-title">دسته‌ها</h2>
                    <ul class="category-list">
                        <li>
                            <a class="category-item <?php echo ($category === '' || $category === 'همه') ? 'active' : ''; ?>" href="index.php">
                                <span class="category-icon"><i class="fa-solid fa-layer-group"></i></span>
                                <span>همه آگهی‌ها</span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat):
                            $isActive = ($category === $cat['name']);
                            $href = 'index.php?cat=' . urlencode($cat['name']) . ($q !== '' ? '&q=' . urlencode($q) : '');
                        ?>
                        <li>
                            <a class="category-item <?php echo $isActive ? 'active' : ''; ?>" href="<?php echo $href; ?>">
                                <span class="category-icon"><i class="fa-solid <?php echo $cat['icon']; ?>"></i></span>
                                <span><?php echo e($cat['name']); ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-section sidebar-filters">
                    <div class="filter-box">
                        <button class="filter-toggle" type="button">
                            <i class="fa-solid fa-chevron-down"></i>
                            <span>قیمت</span>
                        </button>
                    </div>
                    <div class="filter-box">
                        <button class="filter-toggle" type="button">
                            <i class="fa-solid fa-chevron-down"></i>
                            <span>وضعیت آگهی</span>
                        </button>
                    </div>
                </div>

                <div class="sidebar-footer-links">
                    <a href="#">درباره دیوار</a>
                    <a href="#">پشتیبانی</a>
                    <a href="#">بلاگ</a>
                </div>
            </aside>

            <main class="main-content">
                <section class="hero-banner">
                    <div class="hero-banner-inner">
                        <div class="hero-copy">
                            <span class="hero-pill">جدیدترین آگهی‌های شهر</span>
                            <h1>خرید و فروش نزدیک خودت، <span class="hero-accent">سریع و مطمئن</span></h1>
                            <p>بهترین آگهی‌ها را ببین، مقایسه کن و آگهی خودت را رایگان ثبت کن.</p>
                            <div class="hero-actions">
                                <a class="btn-primary" href="sabt-agahi.php">ثبت آگهی رایگان</a>
                                <a class="btn-ghost hero-ghost" href="#ads">مشاهده آگهی‌ها</a>
                            </div>
                        </div>
                        <div class="hero-side">
                            <div class="hero-mini-stat"><strong><?php echo count($ads); ?>+</strong><span>آگهی فعال</span></div>
                            <div class="hero-mini-stat"><strong>رایگان</strong><span>ثبت آگهی</span></div>
                            <div class="hero-mini-stat"><strong>سریع</strong><span>جستجوی آسان</span></div>
                        </div>
                    </div>
                </section>

                <div class="content-head" id="ads">
                    <h2 class="section-title">آگهی‌های تازه</h2>
                    <span class="page-heading-text">دیوار تهران: انواع آگهی‌ها و خدمات در تهران</span>
                </div>

                <?php if ($q !== '' || $category !== ''): ?>
                <div class="active-filters">
                    <?php if ($q !== ''): ?><span class="filter-pill">جستجو: <?php echo e($q); ?></span><?php endif; ?>
                    <?php if ($category !== ''): ?><span class="filter-pill">دسته: <?php echo e($category); ?></span><?php endif; ?>
                    <a class="clear-filters" href="index.php">حذف همه</a>
                </div>
                <?php endif; ?>

                <?php if (count($ads) === 0): ?>
                    <div class="empty">
                        <img src="https://s100.divarcdn.com/statics/2024/05/empty-state.7f2a6d2a.svg" alt="" class="empty-ill" onerror="this.style.display='none'">
                        <h3>آگهی‌ای پیدا نشد</h3>
                        <p>با این فیلترها نتیجه‌ای پیدا نکردیم.</p>
                    </div>
                <?php else: ?>
                    <section class="ads-grid">
                        <?php foreach ($ads as $ad):
                            $img = !empty($ad['img_agahi']) ? $ad['img_agahi'] : '';
                            $title = $ad['onvan'] ?? 'بدون عنوان';
                            $meta1 = $ad['price'] ?? '';
                            $meta2 = $ad['karkard'] ?? '';
                            $meta3 = $ad['saat'] ?? '';
                        ?>
                        <article class="ad-card">
                            <a class="ad-card-link" href="#">
                                <div class="ad-card-body">
                                    <div class="ad-content">
                                        <h2 class="ad-title"><?php echo e($title); ?></h2>
                                        <div class="ad-lines">
                                            <?php if ($meta2 !== ''): ?><p class="ad-line"><?php echo e($meta2); ?></p><?php endif; ?>
                                            <?php if ($meta1 !== ''): ?><p class="ad-line"><?php echo e($meta1); ?></p><?php endif; ?>
                                            <?php if ($meta3 !== ''): ?><p class="ad-line ad-line-muted"><?php echo e($meta3); ?></p><?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ad-thumb <?php echo $img === '' ? 'ad-thumb-empty' : ''; ?>">
                                        <?php if ($img !== ''): ?>
                                            <img src="<?php echo e($img); ?>" alt="<?php echo e($title); ?>" loading="lazy">
                                        <?php else: ?>
                                            <i class="fa-regular fa-image"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </article>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            </main>
        </div>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item active" href="index.php">
                <span class="nav-icon"><i class="fa-solid fa-house"></i></span>
                <span class="nav-label">آگهی‌ها</span>
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-solid fa-list"></i></span>
                <span class="nav-label">دسته‌ها</span>
            </a>
            <a class="nav-item" href="sabt-agahi.php">
                <span class="nav-icon"><i class="fa-solid fa-circle-plus"></i></span>
                <span class="nav-label">ثبت آگهی</span>
            </a>
            <a class="nav-item" href="chat.php">
                <span class="nav-icon"><i class="fa-regular fa-comment"></i></span>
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
