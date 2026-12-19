<?php
session_start();
require("db.php");
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7c1d2e">
    <title>چت | دیوار</title>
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
                <div class="topbar-title">چت و پیام‌ها</div>
                <div class="topbar-actions">
                    <a class="icon-btn" href="index.php" aria-label="بازگشت"><i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </header>

        <main class="page page-narrow chat-page">
            <div class="chat-layout">
                <aside class="chat-sidebar">
                    <div class="chat-tabs">
                        <button class="chat-tab active" data-tab="messages" onclick="switchTab('messages', this)">پیام‌ها</button>
                        <button class="chat-tab" data-tab="notifications" onclick="switchTab('notifications', this)">اعلان‌ها</button>
                    </div>

                    <div class="chat-list" id="tab-messages">
                        <button class="chat-list-item active" onclick="openRoom('پشتیبانی دیوار', 'سلام! این یک محیط نمایشی چت است. برای اتصال پیام‌رسان واقعی باید بک‌اند پیام‌رسانی اضافه شود.', this)">
                            <div class="chat-avatar chat-avatar-brand"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="chat-list-body">
                                <div class="chat-list-top">
                                    <strong>پشتیبانی دیوار</strong>
                                    <span class="chat-time">امروز</span>
                                </div>
                                <p>به دیوار خوش آمدید 👋</p>
                            </div>
                        </button>
                        <button class="chat-list-item" onclick="openRoom('فروشنده نمونه', 'سلام، آگهی هنوز موجوده و قابل بازدید هست.', this)">
                            <div class="chat-avatar"><i class="fa-regular fa-user"></i></div>
                            <div class="chat-list-body">
                                <div class="chat-list-top">
                                    <strong>فروشنده نمونه</strong>
                                    <span class="chat-time">دیروز</span>
                                </div>
                                <p>سلام، آگهی هنوز موجوده؟</p>
                            </div>
                        </button>
                    </div>

                    <div class="chat-list" id="tab-notifications" style="display:none;">
                        <div class="empty empty-small">
                            <div class="empty-icon"><i class="fa-regular fa-bell"></i></div>
                            <h3>اعلان جدیدی ندارید</h3>
                            <p>وقتی اتفاق جدیدی بیفتد اینجا خبرتان می‌کنیم.</p>
                        </div>
                    </div>
                </aside>

                <section class="chat-room">
                    <div class="chat-room-head">
                        <div class="chat-room-user">
                            <div class="chat-avatar chat-avatar-brand"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <strong id="roomTitle">پشتیبانی دیوار</strong>
                                <span class="room-status">آنلاین (نمونه)</span>
                            </div>
                        </div>
                    </div>

                    <div class="chat-messages" id="chatMessages">
                        <div class="msg msg-in">
                            <div class="msg-bubble">
                                <p id="roomSeed">سلام! این یک محیط نمایشی چت است. برای اتصال پیام‌رسان واقعی باید بک‌اند پیام‌رسانی اضافه شود.</p>
                                <span class="msg-time">۱۰:۳۰</span>
                            </div>
                        </div>
                        <div class="msg msg-in">
                            <div class="msg-bubble">
                                <p>می‌تونی از بخش «ثبت آگهی» اولین آگهی خودت رو منتشر کنی.</p>
                                <span class="msg-time">۱۰:۳۱</span>
                            </div>
                        </div>
                    </div>

                    <div class="chat-compose">
                        <input id="chatInput" class="input chat-input" type="text" placeholder="پیامی بنویسید..." onkeydown="if(event.key==='Enter'){sendMsg();}">
                        <button class="send-btn" type="button" onclick="sendMsg()" aria-label="ارسال">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </section>
            </div>
        </main>

        <nav class="bottom-nav" aria-label="ناوبری اصلی">
            <a class="nav-item" href="index.php"><span class="nav-icon"><i class="fa-solid fa-house"></i></span><span class="nav-label">آگهی‌ها</span></a>
            <a class="nav-item" href="#"><span class="nav-icon"><i class="fa-regular fa-bookmark"></i></span><span class="nav-label">نشان‌ها</span></a>
            <a class="nav-item nav-item-primary" href="sabt-agahi.php"><span class="nav-icon nav-icon-plus"><i class="fa-solid fa-circle-plus"></i></span><span class="nav-label">ثبت آگهی</span></a>
            <a class="nav-item active" href="chat.php"><span class="nav-icon"><i class="fa-regular fa-comment-dots"></i></span><span class="nav-label">چت</span></a>
            <a class="nav-item" href="login.php"><span class="nav-icon"><i class="fa-regular fa-user"></i></span><span class="nav-label">دیوار من</span></a>
        </nav>
    </div>

    <script>
    function switchTab(name, btn) {
        document.querySelectorAll('.chat-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('tab-messages').style.display = name === 'messages' ? 'block' : 'none';
        document.getElementById('tab-notifications').style.display = name === 'notifications' ? 'block' : 'none';
    }
    function openRoom(title, seed, el) {
        document.getElementById('roomTitle').textContent = title;
        document.getElementById('roomSeed').textContent = seed;
        document.querySelectorAll('.chat-list-item').forEach(i => i.classList.remove('active'));
        if (el) el.classList.add('active');
        const msgs = document.getElementById('chatMessages');
        // keep first two template messages but update first text
        msgs.querySelectorAll('.msg-out').forEach(m => m.remove());
        if (window.innerWidth < 900) {
            document.querySelector('.chat-room').scrollIntoView({behavior:'smooth'});
        }
    }
    function sendMsg() {
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text) return;
        const wrap = document.createElement('div');
        wrap.className = 'msg msg-out';
        const time = new Date().toLocaleTimeString('fa-IR', {hour:'2-digit', minute:'2-digit'});
        wrap.innerHTML = '<div class="msg-bubble"><p></p><span class="msg-time"></span></div>';
        wrap.querySelector('p').textContent = text;
        wrap.querySelector('.msg-time').textContent = time;
        document.getElementById('chatMessages').appendChild(wrap);
        input.value = '';
        const box = document.getElementById('chatMessages');
        box.scrollTop = box.scrollHeight;
    }
    </script>
</body>
</html>


