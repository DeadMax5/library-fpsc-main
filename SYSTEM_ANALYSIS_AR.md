# تحليل نظام مكتبة FPSC

## 📋 نظرة عامة على المشروع
**المشروع**: نظام إدارة مكتبة رقمية (Digital Library Management System)  
**الإطار العمل**: Laravel 12.0 + PHP 8.2+  
**الحالة**: في مرحلة تطوير نشطة  
**الميزات الأساسية**: إدارة الكتب، المعاينة المحدودة، طلبات الكتب، إدارة المستخدمين

---

## 🏗️ معمارية النظام

### الطبقات الرئيسية:

```
┌─────────────────────────────────────────┐
│      Frontend (Blade Templates)         │
│  - Bootstrap UI                         │
│  - Vite (Build Tool)                    │
└────────────┬────────────────────────────┘
             │
┌────────────▼────────────────────────────┐
│     Controllers (HTTP Layer)            │
│  - AdminDashboardController             │
│  - BookPreviewController                │
│  - BookRequestController                │
│  - UserBookController                   │
│  - ProfileController                    │
└────────────┬────────────────────────────┘
             │
┌────────────▼────────────────────────────┐
│      Services (Business Logic)          │
│  - BookManagementService                │
│  - PreviewEngineService                 │
│  - WorkflowService                      │
└────────────┬────────────────────────────┘
             │
┌────────────▼────────────────────────────┐
│     Models (Database Layer)             │
│  - User, Book, Category, BookRequest    │
│  - BookPreviewSession, BookRating, etc. │
└────────────┬────────────────────────────┘
             │
┌────────────▼────────────────────────────┐
│     Database                            │
│  - Migrations + Seeders                 │
│  - AWS S3 (File Storage)                │
└─────────────────────────────────────────┘
```

---

## 📦 المكونات الرئيسية

### 1. **النماذج (Models)** - 18 نموذج أساسي:

| النموذج | الوصف |
|--------|--------|
| **User** | المستخدمون (أساتذة، طلاب، مسؤولو النظام) |
| **Book** | الكتب الرقمية المخزنة في النظام |
| **Category** | تصنيفات الكتب |
| **BookRequest** | طلبات إضافة كتب جديدة |
| **BookPreviewSession** | جلسات معاينة الكتب (5% من الكتاب فقط) |
| **BookPreviewPage** | الصفحات المتاحة للمعاينة |
| **BookRating** | تقييمات المستخدمين للكتب |
| **BookToc** | جدول محتويات الكتاب |
| **AuditLog** | سجل تدقيق شامل للعمليات |
| **Role** | الأدوار والصلاحيات |
| **UserEducation** | المؤهلات التعليمية |
| **UserExperience** | الخبرات المهنية |
| **UserSkill** | المهارات |
| **UserCertificate** | الشهادات |
| **RequestMessage** | الرسائل بين المستخدمين والمسؤولين |
| **SystemFeedback** | تعليقات النظام |
| **Captcha** | التحقق من الهوية |
| **WorkflowTransition** | انتقالات سير العمل |

---

### 2. **الخدمات (Services)**:

#### **BookManagementService**
```
- إنشاء سجلات الكتب الجديدة
- تخزين ملفات PDF على AWS S3
- تخزين صور الأغلفة
- حساب عدد الصفحات
- حساب hash SHA256 للملفات
```

#### **PreviewEngineService**
```
- إدارة جلسات المعاينة (120 دقيقة)
- حد أقصى 5% من محتوى الكتاب
- إنشاء روابط موقعة (Signed URLs)
- إدارة انتهاء الصلاحيات
- تتبع جلسات المستخدمين/الضيوف
```

#### **WorkflowService**
```
- إدارة سير عمل طلبات الكتب
- انتقالات الحالات (pending → approved → published)
- إشعارات تلقائية
- سجل التغييرات
```

---

### 3. **المتحكمات (Controllers)**:

#### المتحكمات الرئيسية:
| المتحكم | المسؤوليات |
|--------|-----------|
| **AdminDashboardController** | لوحة التحكم (إحصائيات، تقارير) |
| **AdminBookController** | إدارة الكتب (تحرير، حذف، نشر) |
| **AdminUserController** | إدارة المستخدمين والأدوار |
| **AdminCategoryController** | إدارة التصنيفات |
| **AdminAuditController** | عرض سجلات التدقيق |
| **BookPreviewController** | عرض معاينات الكتب |
| **BookRequestController** | معالجة طلبات الكتب الجديدة |
| **PublicBookController** | الفهرس العام (البحث، التحميل) |
| **UserBookController** | رفع الكتب من قبل المستخدمين |
| **ProfileController** | إدارة ملفات المستخدمين |
| **NotificationController** | الإشعارات |

---

### 4. **المسارات (Routes)**:

#### المسارات العامة:
```
GET  /about                      → صفحة عن النظام
GET  /catalog                    → فهرس الكتب
GET  /book/{id}                  → عرض تفاصيل الكتاب
```

#### مسارات المستخدمين المسجلين:
```
GET  /dashboard                  → لوحة التحكم الشخصية
GET  /catalog                    → البحث والفهرس
POST /book/{id}/favorite         → إضافة المفضلة
POST /book/{id}/preview          → بدء معاينة
GET  /book/{id}/download         → تنزيل الكتاب كاملاً
```

#### إدارة الطلبات:
```
POST /book-requests              → إرسال طلب كتاب جديد
GET  /requests                   → عرض جميع الطلبات
GET  /requests/{id}              → تفاصيل الطلب
POST /requests/{id}/message      → إرسال رسالة
PUT  /requests/{id}              → تحديث حالة الطلب (موافقة/رفض)
```

#### إدارة الملف الشخصي:
```
GET  /profile                    → عرض الملف الشخصي
PUT  /profile                    → تحديث البيانات الأساسية
PUT  /profile/password           → تغيير كلمة المرور
POST /profile/experience         → إضافة خبرة
POST /profile/education          → إضافة مؤهل
POST /profile/skill              → إضافة مهارة
POST /profile/certificate        → إضافة شهادة
```

#### رفع الكتب:
```
GET  /books/upload               → صفحة الرفع
POST /books/upload               → حفظ الكتاب الجديد
GET  /my-books                   → قائمة كتبي
PUT  /books/{id}                 → تعديل الكتاب
DELETE /books/{id}               → حذف الكتاب
```

---

## 🔐 نظام التحقق والأمان

### المصادقة:
- نظام تسجيل الدخول القياسي
- كود OTP لتأكيد الهوية
- إرسال OTP عبر البريد الإلكتروني
- Captcha للحماية من البريد المزعج

### التفويض:
- نظام الأدوار (Roles)
- تحكم قائم على الأذونات (Middleware)
- فحوصات الصلاحيات في المتحكمات

### التتبع والتدقيق:
- AuditLog شامل لجميع العمليات الحساسة
- تسجيل تغييرات الكتب
- تسجيل محاولات الوصول
- AuthLoggerSubscriber للأحداث

---

## 📊 البيانات الأساسية

### اتفاقية البيانات للكتاب:
```php
[
    'isbn',                    // الترقيم الدولي
    'deposit_number',          // رقم الإيداع
    'title',                   // العنوان الرئيسي
    'secondary_titles',        // عناوين ثانوية
    'author',                  // المؤلف الرئيسي
    'other_authors',           // مؤلفون آخرون
    'publisher',               // الناشر
    'publish_year',            // سنة النشر
    'category_id',             // التصنيف
    'language',                // اللغة
    'material_type',           // نوع المادة (PDF، ePub، إلخ)
    'keywords',                // كلمات مفتاحية
    'license_type',            // نوع الترخيص
    'pdf_storage_path',        // مسار S3
    'cover_storage_path',      // مسار غلاف S3
    'file_hash_sha256',        // بصمة الملف (للتحقق)
    'total_pages',             // عدد الصفحات
    'file_size_bytes',         // حجم الملف
    'is_active',               // نشط/غير نشط
    'publish_status',          // مسودة/منشور
    'allow_full_download',     // السماح بالتنزيل الكامل
    'created_by',              // منشئ السجل
    'published_at'             // تاريخ النشر
]
```

---

## 💾 التخزين والملفات

### S3 AWS:
```
s3://
  private_books/             → ملفات PDF الخاصة
  covers/                    → صور الأغلفة
  public/                    → الملفات العامة
```

### نقل الملفات:
- استخدام Flysystem (AWS S3 v3)
- حفظ آمن للملفات الخاصة
- توليد URLs موقعة للمعاينة

---

## 🔔 نظام الإشعارات

### أنواع الإشعارات:
1. **NewMessageNotification** - رسالة جديدة على الطلب
2. **NewRequestNotification** - طلب كتاب جديد
3. **RequestStatusNotification** - تحديث حالة الطلب
4. **OtpMail** - إرسال كود OTP

---

## 🧪 الاختبارات والتطوير

### إطار الاختبارات:
- **Pest v3.8** (اختبارات مميزة)
- **MockeryPHP** (模拟الكائنات)
- **FakerPHP** (بيانات وهمية)

### أدوات التطوير:
- **Laravel Sail** - بيئة Docker
- **Laravel Pail** - مراقب السجلات
- **Laravel Pint** - صيغة الكود
- **Laravel Tinker** - REPL تفاعلي

---

## 📝 الميزات المتقدمة

### 1. معاينة الكتب المحدودة:
- حد أقصى 5% من محتوى الكتاب
- جلسات تنتهي بعد 120 دقيقة
- روابط موقعة آمنة
- تتبع الصفحات المعروضة

### 2. نظام طلبات الكتب:
- تقديم طلب بكتاب جديد
- رسائل ثنائية الاتجاه مع الإدارة
- سير عمل حالات (pending → approved)
- إشعارات تلقائية

### 3. التعريف المخصص (HashIds):
- إخفاء معرفات قاعدة البيانات الحقيقية
- استخدام Hash بدلاً من IDs
- أمان إضافي للـ URLs

### 4. إدارة الملف الشخصي الغنية:
- التعليم والخبرة المهنية
- المهارات والشهادات
- صور الملف الشخصي
- البيانات الديموغرافية

---

## 🛠️ التقنيات المستخدمة

### Backend:
- **Laravel 12.0** - إطار عمل
- **PHP 8.2+** - لغة البرمجة
- **Eloquent ORM** - العمل مع قاعدة البيانات

### Frontend:
- **Blade Templates** - محركات القوالب
- **Vite** - أداة البناء
- **Bootstrap** - CSS Framework

### الخدمات الخارجية:
- **AWS S3** - تخزين الملفات
- **Sendmail/SMTP** - البريد الإلكتروني
- **Query Builder** (Spatie) - بناء الاستعلامات المتقدمة

### الأمان:
- **HashIds v13** - تشفير المعرفات
- **Captcha** - التحقق من الهوية
- **Laravel Breeze** - نظام مصادقة آمن

---

## 📈 قياس الأداء

### العمليات الرئيسية:
```
1. معاينة الكتاب      → BookPreviewController + PreviewEngineService
2. تحميل الكتاب       → PublicBookController + S3
3. طلب كتاب جديد      → BookRequestController + WorkflowService
4. إدارة الملف        → ProfileController + Multiple Models
5. رفع كتاب جديد      → UserBookController + BookManagementService
```

---

## 🔧 الملفات المساعدة والنصوص

### ملفات المساعدة:
- `get_latest_otp_v2.php` - استرجاع OTP الأخير
- `get_latest_otp.php` - إصدار قديم
- `debug_db.php` - أداة تصحيح قاعدة البيانات
- `test_user_save.php` - اختبار حفظ المستخدم

---

## 📋 هيكل المشروع

```
library-fpsc-main/
├── app/
│   ├── Console/          → أوامر Artisan المخصصة
│   ├── Http/
│   │   ├── Controllers/  → 13+ متحكم
│   │   ├── Middleware/   → فحوصات المصادقة
│   │   └── Requests/     → التحقق من البيانات
│   ├── Models/           → 18 نموذج
│   ├── Services/         → 3 خدمات رئيسية
│   ├── Listeners/        → AuthLoggerSubscriber
│   ├── Mail/             → OtpMail
│   ├── Notifications/    → 3 إشعارات
│   ├── Traits/           → HashIdObfuscation
│   └── Providers/        → AppServiceProvider
├── config/               → ملفات الإعدادات
├── database/
│   ├── migrations/       → نقل قاعدة البيانات
│   ├── factories/        → بيانات وهمية
│   └── seeders/          → بذور البيانات
├── resources/
│   ├── views/            → قوالب Blade
│   ├── js/               → كود JavaScript
│   └── css/              → الأنماط
├── routes/               → تعريفات الطرق
├── tests/                → اختبارات Pest
├── storage/              → السجلات والملفات المؤقتة
└── public/               → نقطة دخول الويب
```

---

## 🚀 الخطوات التالية المقترحة

1. **التوسيع**: إضافة ميزات بحث متقدمة (Elasticsearch)
2. **الأداء**: تخزين مؤقت (Redis) لطلبات متكررة
3. **التقارير**: لوحة تحكم تقارير شاملة
4. **التكامل**: واجهات برمجية (APIs) RESTful
5. **الاختبارات**: تغطية أعلى من اختبارات الوحدة
6. **التوثيق**: توثيق API شاملة

---

## 📞 الملاحظات المهمة

✅ نظام محترم وقابل للتوسيع  
✅ معمارية نظيفة وفعالة  
✅ أمان قوي مع AuditLog شامل  
⚠️ قد يحتاج إلى تحسينات الأداء على مقياس كبير  
⚠️ التوثيق قد يحتاج إلى تحسين  

---

**آخر تحديث**: 2026-08-18
