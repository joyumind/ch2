سأشرح نظام دعم الوضع الداكن/الفاتح (Dark/Light Mode) بالتفصيل:

---

## 1. المفهوم الأساسي

نظام الوضعين يعتمد على **CSS Variables (المتغيرات)** التي تتغير قيمها حسب الوضع المختار.

```
┌─────────────────┐     ┌─────────────────┐
│   الوضع الفاتح   │     │   الوضع الداكن   │
│   (Light Mode)   │     │   (Dark Mode)    │
├─────────────────┤     ├─────────────────┤
│ --bg-body: #fff │     │ --bg-body: #000 │
│ --text-main: #000│    │ --text-main: #fff│
└─────────────────┘     └─────────────────┘
         ▲                       ▲
         └──────────┬────────────┘
                    │
            data-theme="light"
            data-theme="dark"
```

---

## 2. الكود المستخدم في المشروع

### أ. تعريف المتغيرات في `style.css`

```css
:root {
    /* ============== الوضع الفاتح (الافتراضي) ============== */
    --bg-body: #f8fafc;        /* خلفية الصفحة - رمادي فاتح جداً */
    --bg-card: #ffffff;         /* خلفية البطاقات - أبيض */
    --bg-hover: #f1f5f9;        /* خلفية عند المرور - رمادي فاتح */
    --text-main: #0f172a;       /* النص الرئيسي - كحلي غامق */
    --text-muted: #64748b;      /* النص الثانوي - رمادي */
    --border: #e2e8f0;          /* الحدود - رمادي فاتح */
}

/* ============== الوضع الداكن ============== */
[data-theme="dark"] {
    --bg-body: #050505;         /* خلفية الصفحة - أسود تقريباً */
    --bg-card: #0a0a0a;         /* خلفية البطاقات - أسود فاتح */
    --bg-hover: #141414;        /* خلفية عند المرور - رمادي داكن */
    --text-main: #ffffff;       /* النص الرئيسي - أبيض */
    --text-muted: #888888;      /* النص الثانوي - رمادي فاتح */
    --border: rgba(255,255,255,0.1); /* الحدود - شفافية بيضاء */
}
```

### ب. تطبيق المتغيرات على العناصر

```css
body {
    background-color: var(--bg-body);  /* ← يتغير حسب الوضع */
    color: var(--text-main);            /* ← يتغير حسب الوضع */
}

.card {
    background: var(--bg-card);        /* ← يتغير حسب الوضع */
    border: 1px solid var(--border);   /* ← يتغير حسب الوضع */
}
```

---

## 3. آلية التبديل بين الوضعين

### في `header.php` - تحديد الوضع الأولي

```php
<html lang="ar" dir="rtl" data-theme="<?php echo $_COOKIE['theme'] ?? 'light'; ?>">
    <!-- 
        ↓↓↓↓↓↓↓↓↓↓↓↓↓
        data-theme="light"  أو  data-theme="dark"
        
        يقرأ من الكوكيز إذا كان موجوداً، وإلا يستخدم 'light' افتراضياً
    -->
```

### في `footer.php` - دالة التبديل

```javascript
function toggleTheme() {
    // 1. الحصول على العنصر <html>
    const html = document.documentElement;
    
    // 2. معرفة الوضع الحالي
    const currentTheme = html.getAttribute('data-theme');
    
    // 3. تحديد الوضع الجديد (عكس الحالي)
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    // 4. تطبيق الوضع الجديد على الصفحة
    html.setAttribute('data-theme', newTheme);
    
    // 5. حفظ الوضع في الكوكيز لمدة سنة
    document.cookie = `theme=${newTheme}; path=/; max-age=31536000`;
}
```

---

## 4. شرح خطوة بخطوة

```
┌─────────────────────────────────────────┐
│           عند تحميل الصفحة              │
└─────────────────────────────────────────┘
                    │
                    ▼
┌─────────────────────────────────────────┐
│  هل يوجد كوكيز 'theme' محفوظ؟          │
└─────────────────────────────────────────┘
           │                │
          نعم              لا
           │                │
           ▼                ▼
┌─────────────┐      ┌─────────────────┐
│ استخدم      │      │ استخدم الوضع    │
│ القيمة      │      │ الفاتح (light)  │
│ المحفوظة    │      │ كافتراضي        │
└─────────────┘      └─────────────────┘
           │                │
           └────────┬───────┘
                    ▼
┌─────────────────────────────────────────┐
│  ضع data-theme="light/dark" في <html>  │
└─────────────────────────────────────────┘
                    │
                    ▼
┌─────────────────────────────────────────┐
│  CSS يقرأ المتغيرات ويطبق الألوان      │
└─────────────────────────────────────────┘
```

---

## 5. مثال عملي

### قبل التبديل (وضع فاتح):
```html
<html data-theme="light">
```
```css
body {
    background: #f8fafc;  /* ← رمادي فاتح */
    color: #0f172a;        /* ← كحلي غامق */
}
```

### بعد التبديل (وضع داكن):
```html
<html data-theme="dark">
```
```css
body {
    background: #050505;  /* ← أسود تقريباً */
    color: #ffffff;        /* ← أبيض */
}
```

---

## 6. زر التبديل في الواجهة

```html
<!-- يمكن وضعه في الشريط العلوي -->
<button onclick="toggleTheme()" class="theme-toggle" title="تبديل الوضع">
    <i class="fas fa-moon" id="themeIcon"></i>
</button>

<style>
.theme-toggle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--bg-card);
    color: var(--text-main);
    cursor: pointer;
    transition: var(--transition-fast);
}

.theme-toggle:hover {
    background: var(--gold-gradient);
    color: var(--navy-900);
}
</style>

<script>
// تحديث الأيقونة حسب الوضع
function updateThemeIcon() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    document.getElementById('themeIcon').className = isDark ? 'fas fa-sun' : 'fas fa-moon';
}

// تعديل دالة التبديل
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    html.setAttribute('data-theme', newTheme);
    document.cookie = `theme=${newTheme}; path=/; max-age=31536000`;
    
    updateThemeIcon(); // ← تحديث الأيقونة
}

// تحديث الأيقونة عند التحميل
updateThemeIcon();
</script>
```

---

## 7. ملخص المميزات

| الميزة | الوصف |
|--------|-------|
| **CSS Variables** | تغيير الألوان دون إعادة تحميل |
| **data-attribute** | `[data-theme="dark"]` يتحكم في المتغيرات |
| **Cookies** | حفظ تفضيل المستخدم |
| **انتقال سلس** | `transition` على جميع العناصر |
| **أيقونة متغيرة** | 🌙 / ☀️ حسب الوضع |

---

## 8. تحسينات إضافية مقترحة

### أ. تخزين في localStorage بدلاً من الكوكيز:
```javascript
// حفظ
localStorage.setItem('theme', 'dark');

// قراءة
const savedTheme = localStorage.getItem('theme') || 'light';
```

### ب. تفعيل الوضع الداكن تلقائياً حسب وقت النهار:
```javascript
const hour = new Date().getHours();
const isNight = hour < 6 || hour > 18; // قبل 6 صباحاً أو بعد 6 مساءً
if (isNight && !localStorage.getItem('theme')) {
    document.documentElement.setAttribute('data-theme', 'dark');
}
```

### ج. تفعيل الوضع الداكن حسب إعدادات النظام:
```javascript
if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    // النظام يفضل الوضع الداكن
    document.documentElement.setAttribute('data-theme', 'dark');
}
```

