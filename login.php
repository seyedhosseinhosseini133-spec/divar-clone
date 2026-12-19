<?php
session_start();
require("db.php");

$step = 'mobile';
$mobile = '';
$error = '';
$success = '';

function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'send_code') {
        $mobile = preg_replace('/\D+/', '', $_POST['mobile'] ?? '');
        if (!preg_match('/^09\d{9}$/', $mobile)) {
            $error = 'شماره موبایل معتبر وارد کنید (مثلاً 09123456789).';
            $step = 'mobile';
        } else {
            $_SESSION['login_mobile'] = $mobile;
            $_SESSION['login_code'] = (string) random_int(10000, 99999); // demo code
            $step = 'code';
            $success = 'کد تایید (دمو): ' . $_SESSION['login_code'];
        }
    } elseif ($action === 'verify_code') {
        $mobile = $_SESSION['login_mobile'] ?? '';
        $code = trim($_POST['code'] ?? '');
        if ($mobile === '') {
            $error = 'ابتدا شماره موبایل را وارد کنید.';
            $step = 'mobile';
        } elseif ($code === '' || strlen($code) < 4) {
            $error = 'کد تایید را وارد کنید.';
            $step = 'code';
        } else {
            // Demo: accept any 4-5 digit code; store user
            $namefull = 'کاربر دیوار';
            $stmt = mysqli_prepare($db, "SELECT id FROM user WHERE mobile = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 's', $mobile);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $exists = mysqli_fetch_assoc($res);
                mysqli_stmt_close($stmt);

                if ($exists) {
                    $_SESSION['user_id'] = $exists['id'];
                    $_SESSION['user_mobile'] = $mobile;
                } else {
                    $stmt2 = mysqli_prepare($db, "INSERT INTO user (mobile, password, namefull) VALUES (?, ?, ?)");
                    if ($stmt2) {
                        $hashed = password_hash($code, PASSWORD_DEFAULT);
                        mysqli_stmt_bind_param($stmt2, 'sss', $mobile, $hashed, $namefull);
                        mysqli_stmt_execute($stmt2);
                        $_SESSION['user_id'] = mysqli_insert_id($db);
                        $_SESSION['user_mobile'] = $mobile;
                        mysqli_stmt_close($stmt2);
                    }
                }
            }
            unset($_SESSION['login_code']);
            header('Location: index.php?welcome=1');
            exit;
        }
    }
} elseif (isset($_SESSION['login_mobile']) && !isset($_SESSION['user_id'])) {
    $mobile = $_SESSION['login_mobile'];
    $step = 'code';
}

$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7c1d2e">
    <title>ورود به دیوار | دیوار من</title>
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
                <div class="topbar-title">دیوار من</div>
                <div class="topbar-actions">
                    <a class="icon-btn" href="index.php" aria-label="بازگشت"><i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </header>

        <main class="page page-narrow">
            <div class="page-heading">
                <p class="eyebrow">حساب کاربری</p>
                <h1>ورود به دیوار</h1>
                <p class="muted">برای ثبت آگهی و مدیریت گفتگوها وارد حساب کاربری‌ات شو.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?php echo e($error); ?></span></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><span><?php echo e($success); ?></span></div>
            <?php endif; ?>

            <div class="form-card auth-card">
                <?php if ($loggedIn): ?>
                    <div class="auth-logged">
                        <div class="auth-avatar"><i class="fa-regular fa-user"></i></div>
                        <h2>شما وارد شده‌اید</h2>
                        <p class="muted">شماره: <?php echo e($_SESSION['user_mobile'] ?? ''); ?></p>
                        <a class="btn-primary" href="index.php">رفتن به آگهی‌ها</a>
                    </div>
                <?php elseif ($step === 'mobile'): ?>
                    <form method="post" action="login.php" class="auth-form">
                        <input type="hidden" name="action" value="send_code">
                        <div class="field">
                            <label for="mobile">شمارهٔ موبایل</label>
                            <input class="input input-ltr" id="mobile" name="mobile" type="tel" inputmode="numeric" placeholder="09123456789" maxlength="11" value="<?php echo e($mobile); ?>" required>
                            <p class="field-hint">کد تایید برای این شماره ارسال می‌شود (در این نسخه دمو، کد روی همان صفحه نمایش داده می‌شود).</p>
                        </div>
                        <button class="btn-primary btn-block" type="submit">دریافت کد تایید</button>
                    </form>
                <?php else: ?>
                    <form method="post" action="login.php" class="auth-form">
                        <input type="hidden" name="action" value="verify_code">
                        <div class="field">
                            <label for="code">کد تایید</label>
                            <input class="input input-ltr" id="code" name="code" type="text" inputmode="numeric" placeholder="-----" maxlength="5" required>
                            <p class="field-hint">کد ارسال‌شده به <strong><?php echo e($mobile); ?></strong> را وارد کنید.</p>
                        </div>
                        <button class="btn-primary btn-block" type="submit">ورود</button>
                        <a class="btn-ghost btn-block" href="login.php?reset=1" onclick="event.preventDefault(); window.location='login.php';">تغییر شماره</a>
                    </form>
                <?php endif; ?>

                <p class="auth-terms">با ورود به دیوار، <a href="#">شرایط و قوانین</a> و <a href="#">سیاست حریم خصوصی</a> را می‌پذیرید.</p>
            </div>
        </main>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item" href="index.php"><span class="nav-icon"><i class="fa-solid fa-house"></i></span><span class="nav-label">آگهی‌ها</span></a>
            <a class="nav-item" href="#"><span class="nav-icon"><i class="fa-regular fa-bookmark"></i></span><span class="nav-label">نشان‌ها</span></a>
            <a class="nav-item nav-item-primary" href="sabt-agahi.php"><span class="nav-icon nav-icon-plus"><i class="fa-solid fa-circle-plus"></i></span><span class="nav-label">ثبت آگهی</span></a>
            <a class="nav-item" href="chat.php"><span class="nav-icon"><i class="fa-regular fa-comment-dots"></i></span><span class="nav-label">چت</span></a>
            <a class="nav-item active" href="login.php"><span class="nav-icon"><i class="fa-regular fa-user"></i></span><span class="nav-label">دیوار من</span></a>
        </nav>
    </div>
</body>
</html>


