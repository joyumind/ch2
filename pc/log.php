<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتب الأستاذة شريفة العمري | محاماة - مكناس</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&family=Tajawal:wght@300;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --black-bg: #050505;
            --black-card: #0f0f0f;
            --gold-primary: #d4af37;
            --gold-gradient: linear-gradient(135deg, #d4af37 0%, #f4d03f 50%, #b8860b 100%);
            --text-gray: #a0a0a0;
            --transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; outline: none; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--black-bg);
            color: #fff;
            overflow-x: hidden;
        }

        /* التحكم في التبديل */
        .mode-switcher {
            position: fixed;
            top: 30px;
            left: 30px;
            z-index: 9999;
            background: rgba(20, 20, 20, 0.8);
            backdrop-filter: blur(10px);
            padding: 5px;
            border-radius: 50px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            display: flex;
            gap: 5px;
        }

        .mode-btn {
            padding: 10px 25px;
            border-radius: 40px;
            border: none;
            cursor: pointer;
            font-family: 'Cairo';
            font-weight: 700;
            background: transparent;
            color: var(--text-gray);
            transition: var(--transition);
        }

        .mode-btn.active {
            background: var(--gold-gradient);
            color: #000;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        /* النسخة المكتبية (Desktop View) */
        .view-desktop {
            display: none;
            min-height: 100vh;
        }

        .view-desktop.active { display: block; }

        .desktop-hero {
            height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 10%;
            position: relative;
            background: radial-gradient(circle at 70% 50%, rgba(212, 175, 55, 0.08) 0%, transparent 50%);
        }

        .hero-content {
            max-width: 700px;
            z-index: 2;
        }

        .gold-tag {
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: block;
        }

        .hero-title {
            font-family: 'Cairo';
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 30px;
            background: linear-gradient(to bottom, #fff 50%, #888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-luxury {
            padding: 18px 45px;
            background: transparent;
            border: 1px solid var(--gold-primary);
            color: var(--gold-primary);
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn-luxury:hover {
            background: var(--gold-primary);
            color: #000;
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.3);
        }

        /* نسخة الهاتف (Mobile View) */
        .view-mobile {
            display: none;
            max-width: 450px;
            margin: 0 auto;
            min-height: 100vh;
            background: var(--black-bg);
            border-right: 1px solid #1a1a1a;
            border-left: 1px solid #1a1a1a;
            padding-bottom: 100px;
        }

        .view-mobile.active { display: block; }

        .mobile-header {
            padding: 40px 25px;
            text-align: center;
        }

        .mobile-profile {
            width: 100px;
            height: 100px;
            border: 2px solid var(--gold-primary);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--black-card);
        }

        .mobile-profile i { font-size: 2.5rem; color: var(--gold-primary); }

        .app-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 20px;
        }

        .app-card {
            background: var(--black-card);
            padding: 25px 15px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid #1a1a1a;
            transition: var(--transition);
        }

        .app-card i {
            font-size: 1.8rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            display: block;
        }

        .app-card h4 { font-size: 0.9rem; font-weight: 600; }

        .bottom-nav {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 400px;
            background: rgba(30, 30, 30, 0.8);
            backdrop-filter: blur(20px);
            height: 70px;
            border-radius: 35px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .nav-item { color: var(--text-gray); font-size: 1.2rem; cursor: pointer; }
        .nav-item.active { color: var(--gold-primary); }

        /* الأنيميشن */
        .reveal { opacity: 0; transform: translateY(30px); transition: 1s all ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }

    </style>
</head>
<body>

    <div class="mode-switcher">
        <button class="mode-btn active" onclick="switchView('desktop', this)">
            <i class="fas fa-desktop"></i> نسخة المكتب
        </button>
        <button class="mode-btn" onclick="switchView('mobile', this)">
            <i class="fas fa-mobile-alt"></i> نسخة الهاتف
        </button>
    </div>

    <section id="desktopView" class="view-desktop active">
        <div class="desktop-hero">
            <div class="hero-content">
                <span class="gold-tag reveal">العدالة | الكفاءة | النزاهة</span>
                <h1 class="hero-title reveal">مكتب الأستاذة<br>شريفة العمري</h1>
                <p style="color: var(--text-gray); font-size: 1.2rem; margin-bottom: 40px; line-height: 1.8;" class="reveal">
                    خبرة قانونية رائدة في مدينة مكناس. نلتزم بحماية حقوقكم وتقديم الاستشارات القانونية الدقيقة في مختلف المجالات القضائية.
                </p>
                <div class="reveal">
                    <button class="btn-luxury" onclick="alert('اتصل بنا: 05XXXXXXXX')">حجز استشارة قانونية</button>
                    <button style="margin-right: 20px; background: none; border: none; color: #fff; cursor: pointer; font-weight: 700;">
                        <i class="fas fa-play-circle" style="color: var(--gold-primary); font-size: 2.5rem; vertical-align: middle; margin-left: 10px;"></i>
                        تعرف علينا
                    </button>
                </div>
            </div>
            
            <div style="position: absolute; left: 0; top: 0; width: 50%; height: 100%; background: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover; opacity: 0.2; mask-image: linear-gradient(to right, transparent, black);"></div>
        </div>
    </section>

    <section id="mobileView" class="view-mobile">
        <div class="mobile-header">
            <div class="mobile-profile">
                <i class="fas fa-balance-scale"></i>
            </div>
            <h2 style="font-family: 'Cairo';">أ. شريفة العمري</h2>
            <p style="color: var(--gold-primary); font-size: 0.8rem; letter-spacing: 2px;">محامية بهيئة مكناس</p>
        </div>

        <div class="app-grid">
            <div class="app-card">
                <i class="fas fa-gavel"></i>
                <h4>قضايا الأسرة</h4>
            </div>
            <div class="app-card">
                <i class="fas fa-file-signature"></i>
                <h4>قانون عقاري</h4>
            </div>
            <div class="app-card">
                <i class="fas fa-shield-alt"></i>
                <h4>القانون المدني</h4>
            </div>
            <div class="app-card">
                <i class="fas fa-handshake"></i>
                <h4>وساطة تجارية</h4>
            </div>
            <div class="app-card" style="grid-column: span 2; display: flex; align-items: center; justify-content: center; gap: 15px;">
                <i class="fab fa-whatsapp" style="margin: 0;"></i>
                <h4 style="margin: 0;">استشارة فورية عبر واتساب</h4>
            </div>
        </div>

        <div class="bottom-nav">
            <div class="nav-item active"><i class="fas fa-home"></i></div>
            <div class="nav-item"><i class="fas fa-search"></i></div>
            <div class="nav-item"><i class="fas fa-calendar-alt"></i></div>
            <div class="nav-item"><i class="fas fa-map-marker-alt"></i></div>
        </div>
    </section>

    <script>
        // وظيفة التبديل بين النسخ
        function switchView(view, btn) {
            // تحديث الأزرار
            document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // تحديث العرض
            if(view === 'mobile') {
                document.getElementById('desktopView').classList.remove('active');
                document.getElementById('mobileView').classList.add('active');
                document.body.style.background = '#000';
            } else {
                document.getElementById('mobileView').classList.remove('active');
                document.getElementById('desktopView').classList.add('active');
                document.body.style.background = '#050505';
            }
        }

        // أنيميشن الظهور التدريجي
        window.addEventListener('scroll', reveal);
        function reveal() {
            var reveals = document.querySelectorAll('.reveal');
            for(var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var revealTop = reveals[i].getBoundingClientRect().top;
                var revealPoint = 150;
                if(revealTop < windowHeight - revealPoint) {
                    reveals[i].classList.add('active');
                }
            }
        }
        // تشغيل الأنيميشن عند التحميل
        window.onload = reveal;
    </script>
</body>
</html>