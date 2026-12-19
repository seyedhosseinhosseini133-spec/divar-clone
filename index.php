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
    // detect status column gracefully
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
    if ($category !== '' && $category !== 'همه') {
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

if (!db_ready() || (count($ads) === 0 && $q === '' && ($category === '' || $category === 'همه'))) {
    // show samples when DB unavailable or empty (and no active filter)
    if (!db_ready() || count($ads) === 0) $ads = $sampleAds;
}
if (db_ready() && count($ads) === 0) {
    // filtered result is empty: keep empty
}

$categories = ['همه', 'وسایل نقلیه', 'کالای دیجیتال', 'خانه و آشپزخانه', 'خدمات', 'وسایل شخصی', 'ورزش و سرگرمی', 'اجتماعی', 'سایر'];
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$demoMode = !db_ready();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7c1d2e">
    <title>دیوار | خرید و فروش آنلاین</title>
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
                <a class="brand" href="index.php" aria-label="دیوار">
                    <span class="brand-mark">دیوار</span>
                    <span class="brand-tag">نسخه ویژه</span>
                </a>
                <form class="searchbar" method="get" action="index.php">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="جستجو در همهٔ آگهی‌ها..." aria-label="جستجو">
                    <?php if ($category !== ''): ?><input type="hidden" name="cat" value="<?php echo e($category); ?>"><?php endif; ?>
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
            <section class="hero glass">
                <div class="hero-text">
                    <p class="eyebrow"><i class="fa-solid fa-sparkles"></i> خرید و فروش بی‌واسطه، سریع و امن</p>
                    <h1>هرچی می‌خوای، <span class="text-gradient">نزدیک خودت</span> پیدا کن</h1>
                    <p class="hero-sub">آگهی‌های تازه رو ببین، مقایسه کن و در چند ثانیه آگهی خودت رو منتشر کن. ساده، سریع و شیک.</p>
                    <div class="hero-cta">
                        <a class="btn-primary" href="sabt-agahi.php"><i class="fa-solid fa-plus"></i> ثبت آگهی رایگان</a>
                        <a class="btn-ghost" href="#ads"><i class="fa-solid fa-arrow-down"></i> مشاهده آگهی‌ها</a>
                    </div>
                </div>
                <div class="hero-panel">
                    <div class="hero-stats">
                        <div class="stat glass-soft">
                            <span class="stat-num"><?php echo count($ads); ?>+</span>
                            <span class="stat-label">آگهی فعال</span>
                        </div>
                        <div class="stat glass-soft">
                            <span class="stat-num">آسان</span>
                            <span class="stat-label">ثبت آگهی</span>
                        </div>
                        <div class="stat glass-soft">
                            <span class="stat-num">رایگان</span>
                            <span class="stat-label">بدون واسطه</span>
                        </div>
                    </div>
                    <div class="trust-row">
                        <span><i class="fa-solid fa-shield-halved"></i> تجربه کاربری امن</span>
                        <span><i class="fa-solid fa-bolt"></i> سریع و سبک</span>
                    </div>
                </div>
            </section>

            <?php if ($demoMode): ?>
            <div class="demo-badge glass-soft"><i class="fa-solid fa-circle-info"></i> حالت نمایشی: برای فعال شدن دیتابیس، فایل <code>database.sql</code> را در XAMPP ایمپورت کنید.</div>
            <?php endif; ?>

            <section class="categories" aria-label="دسته‌بندی‌ها">
                <div class="cat-scroll">
                    <?php foreach ($categories as $cat):
                        $active = ($category === $cat || ($category === '' && $cat === 'همه'));
                        $href = 'index.php?cat=' . urlencode($cat) . ($q !== '' ? '&q=' . urlencode($q) : '');
                    ?>
                        <a class="cat-chip <?php echo $active ? 'active' : ''; ?>" href="<?php echo $href; ?>"><?php echo e($cat); ?></a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section-head" id="ads">
                <div>
                    <h2>آگهی‌های تازه</h2>
                    <p class="muted"><?php echo $q !== '' ? 'نتایج جستجو برای «' . e($q) . '»' : 'جدیدترین آگهی‌های منتشرشده'; ?></p>
                </div>
                <?php if ($q !== '' || ($category !== '' && $category !== 'همه')): ?>
                    <a class="link-muted" href="index.php">حذف فیلتر</a>
                <?php endif; ?>
            </section>

            <?php if (count($ads) === 0): ?>
                <div class="empty glass">
                    <div class="empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                    <h3>آگهی‌ای پیدا نشد</h3>
                    <p>فعلاً آگهی‌ای با این مشخصات نداریم. می‌تونی اولین آگهی رو خودت ثبت کنی.</p>
                    <a class="btn-primary" href="sabt-agahi.php">ثبت آگهی</a>
                </div>
            <?php else: ?>
                <section class="ads-grid">
                    <?php foreach ($ads as $ad):
                        $img = !empty($ad['img_agahi']) ? $ad['img_agahi'] : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80&auto=format&fit=crop';
                        $title = $ad['onvan'] ?? 'بدون عنوان';
                        $meta1 = $ad['price'] ?? '';
                        $meta2 = $ad['karkard'] ?? '';
                        $meta3 = $ad['saat'] ?? '';
                        $city  = $ad['city'] ?? 'تهران';
                    ?>
                    <article class="ad-card glass">
                        <div class="ad-card-body">
                            <div class="ad-card-content">
                                <div class="ad-topline">
                                    <span class="ad-badge"><?php echo e($ad['category'] ?? 'آگهی'); ?></span>
                                </div>
                                <h3 class="ad-title"><?php echo e($title); ?></h3>
                                <div class="ad-meta">
                                    <?php if ($meta2 !== ''): ?><span><?php echo e($meta2); ?></span><?php endif; ?>
                                    <?php if ($meta1 !== ''): ?><span class="ad-price"><?php echo e($meta1); ?></span><?php endif; ?>
                                </div>
                                <div class="ad-foot">
                                    <span class="ad-time"><i class="fa-regular fa-clock"></i> <?php echo e($meta3 !== '' ? $meta3 : $city); ?></span>
                                    <span class="ad-city"><i class="fa-solid fa-location-dot"></i> <?php echo e($city); ?></span>
                                </div>
                            </div>
                            <div class="ad-thumb">
                                <img src="<?php echo e($img); ?>" alt="<?php echo e($title); ?>" loading="lazy">
                                <div class="ad-thumb-overlay"></div>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </main>

        <footer class="site-footer">
            <p>ساخته‌شده با ❤️ برای نمونه‌کار — <span class="brand-inline">دیوار</span></p>
        </footer>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item active" href="index.php"><span class="nav-icon"><i class="fa-solid fa-house"></i></span><span class="nav-label">آگهی‌ها</span></a>
            <a class="nav-item" href="#"><span class="nav-icon"><i class="fa-regular fa-bookmark"></i></span><span class="nav-label">نشان‌ها</span></a>
            <a class="nav-item nav-item-primary" href="sabt-agahi.php"><span class="nav-icon nav-icon-plus"><i class="fa-solid fa-circle-plus"></i></span><span class="nav-label">ثبت آگهی</span></a>
            <a class="nav-item" href="chat.php"><span class="nav-icon"><i class="fa-regular fa-comment-dots"></i></span><span class="nav-label">چت</span></a>
            <a class="nav-item" href="login.php"><span class="nav-icon"><i class="fa-regular fa-user"></i></span><span class="nav-label">دیوار من</span></a>
        </nav>
    </div>
</body>
</html>
