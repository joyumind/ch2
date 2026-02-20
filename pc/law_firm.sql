-- _____________________________________________________________________________
-- إنشاء قاعدة البيانات (إذا لم تكن موجودة)
-- _____________________________________________________________________________
CREATE DATABASE IF NOT EXISTS law_firm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE law_firm;

-- _____________________________________________________________________________
-- 1. جدول المستخدمين (Users)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('محامٍ', 'مساعد قانوني', 'إداري') NOT NULL COMMENT 'الدور: محامٍ، مساعد قانوني، إداري',
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    phone VARCHAR(30) UNIQUE,
    address TEXT,
    cin VARCHAR(20) UNIQUE COMMENT 'رقم البطاقة الوطنية',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_email (email),
    INDEX idx_users_cin (cin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 2. جدول العملاء (Clients)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    phone VARCHAR(30),
    address TEXT,
    cin VARCHAR(20) UNIQUE COMMENT 'رقم البطاقة الوطنية',
    ice VARCHAR(50) UNIQUE COMMENT 'رقم التعريف الضريبي',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_clients_email (email),
    INDEX idx_clients_cin (cin),
    INDEX idx_clients_ice (ice)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 4. جدول أنواع القضايا (CaseTypes)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS CaseTypes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(255) NOT NULL UNIQUE,
    name_fr VARCHAR(255) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 7. جدول المدن (Cities)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(255) NOT NULL UNIQUE,
    name_fr VARCHAR(255) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 6. جدول أنواع المحاكم (CourtTypes)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS CourtTypes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(255) NOT NULL UNIQUE,
    name_fr VARCHAR(255) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 5. جدول المحاكم (Courts)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Courts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(255) NOT NULL,
    name_fr VARCHAR(255),
    court_type_id INT,
    city_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (court_type_id) REFERENCES CourtTypes(id) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (city_id) REFERENCES Cities(id) ON DELETE SET NULL ON UPDATE CASCADE,
    UNIQUE (name_ar, city_id), -- اسم المحكمة يجب أن يكون فريداً داخل المدينة
    INDEX idx_courts_court_type_id (court_type_id),
    INDEX idx_courts_city_id (city_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 3. جدول القضايا (Cases)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_number VARCHAR(100) NOT NULL UNIQUE COMMENT 'رقم القضية',
    title VARCHAR(255) NOT NULL COMMENT 'عنوان القضية',
    description TEXT COMMENT 'وصف القضية',
    case_type_id INT,
    court_id INT,
    client_id INT NOT NULL,
    assigned_lawyer_id INT,
    filing_date DATE COMMENT 'تاريخ التسجيل',
    status ENUM('نشطة', 'مؤرشفة', 'معلقة', 'مغلقة') DEFAULT 'نشطة' COMMENT 'الحالة: نشطة، مؤرشفة، معلقة، مغلقة',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_type_id) REFERENCES CaseTypes(id) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (court_id) REFERENCES Courts(id) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (client_id) REFERENCES Clients(id) ON DELETE CASCADE ON UPDATE CASCADE, -- إذا حذف العميل تحذف قضاياه
    FOREIGN KEY (assigned_lawyer_id) REFERENCES Users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_cases_case_type_id (case_type_id),
    INDEX idx_cases_court_id (court_id),
    INDEX idx_cases_client_id (client_id),
    INDEX idx_cases_assigned_lawyer_id (assigned_lawyer_id),
    INDEX idx_cases_status (status),
    INDEX idx_cases_filing_date (filing_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 8. جدول الجلسات (Sessions)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    session_date DATE NOT NULL,
    session_time TIME,
    location VARCHAR(255),
    notes TEXT,
    status ENUM('مجدولة', 'مكتملة', 'مؤجلة', 'ملغاة') DEFAULT 'مجدولة' COMMENT 'الحالة: مجدولة، مكتملة، مؤجلة، ملغاة',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id) REFERENCES Cases(id) ON DELETE CASCADE ON UPDATE CASCADE, -- إذا حذفت القضية تحذف جلساتها
    INDEX idx_sessions_case_id (case_id),
    INDEX idx_sessions_session_date (session_date),
    INDEX idx_sessions_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 10. جدول أنواع الوثائق (DocumentTypes)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS DocumentTypes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(255) NOT NULL UNIQUE,
    name_fr VARCHAR(255) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 9. جدول الوثائق (Documents)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    title_ar VARCHAR(255) NOT NULL,
    title_fr VARCHAR(255),
    file_path VARCHAR(500) NOT NULL COMMENT 'مسار الملف على الخادم',
    document_type_id INT,
    upload_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id) REFERENCES Cases(id) ON DELETE CASCADE ON UPDATE CASCADE, -- إذا حذفت القضية تحذف وثائقها
    FOREIGN KEY (document_type_id) REFERENCES DocumentTypes(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_documents_case_id (case_id),
    INDEX idx_documents_document_type_id (document_type_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 11. جدول المعاملات المالية (Transactions)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT, -- يمكن أن تكون المعاملة غير مرتبطة بقضية مباشرة (مثلاً مصروفات عامة للمكتب)
    client_id INT, -- يمكن أن تكون المعاملة مرتبطة بعميل مباشرة (مثلاً دفعة عامة)
    amount DECIMAL(15, 2) NOT NULL COMMENT 'المبلغ',
    transaction_type ENUM('دفعة', 'فاتورة', 'مصروف') NOT NULL COMMENT 'نوع المعاملة: دفعة، فاتورة، مصروف',
    description TEXT COMMENT 'وصف المعاملة',
    transaction_date DATE NOT NULL,
    payment_status ENUM('معلقة', 'مكتملة', 'ملغاة') DEFAULT 'معلقة' COMMENT 'حالة الدفع: معلقة، مكتملة، ملغاة',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id) REFERENCES Cases(id) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (client_id) REFERENCES Clients(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_transactions_case_id (case_id),
    INDEX idx_transactions_client_id (client_id),
    INDEX idx_transactions_transaction_type (transaction_type),
    INDEX idx_transactions_transaction_date (transaction_date),
    INDEX idx_transactions_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- 12. جدول الإعدادات (Settings)
-- _____________________________________________________________________________
CREATE TABLE IF NOT EXISTS Settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE COMMENT 'مفتاح الإعداد',
    setting_value TEXT COMMENT 'قيمة الإعداد'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- _____________________________________________________________________________
-- إضافة بعض البيانات الأولية (أمثلة)
-- _____________________________________________________________________________

-- إضافة أدوار مستخدمين (إذا لم تكن ستدار عبر ENUM مباشرة في الكود)
-- لا حاجة لهذا الجدول إذا كان Enum في Users كافياً

-- إضافة أنواع قضايا
INSERT IGNORE INTO CaseTypes (name_ar, name_fr) VALUES
('قانون تجاري', 'Droit commercial'),
('قانون عقاري', 'Droit immobilier'),
('قانون الأسرة', 'Droit de la famille'),
('قانون جنائي', 'Droit pénal'),
('قانون الشغل', 'Droit du travail'),
('استشارات قانونية', 'Conseil juridique');

-- إضافة مدن
INSERT IGNORE INTO Cities (name_ar, name_fr) VALUES
('الدار البيضاء', 'Casablanca'),
('الرباط', 'Rabat'),
('مراكش', 'Marrakech'),
('فاس', 'Fès'),
('طنجة', 'Tanger');

-- إضافة أنواع محاكم
INSERT IGNORE INTO CourtTypes (name_ar, name_fr) VALUES
('محكمة ابتدائية', 'Tribunal de première instance'),
('محكمة استئناف', 'Cour d''appel'),
('محكمة تجارية', 'Tribunal de commerce'),
('محكمة إدارية', 'Tribunal administratif'),
('محكمة النقض', 'Cour de cassation');

-- إضافة أنواع وثائق
INSERT IGNORE INTO DocumentTypes (name_ar, name_fr) VALUES
('مذكرة جوابية', 'Mémoire en réponse'),
('عريضة افتتاحية', 'Requête introductive d''instance'),
('حكم قضائي', 'Jugement'),
('عقد', 'Contrat'),
('تقرير خبرة', 'Rapport d''expertise');

-- إضافة إعدادات أولية
INSERT IGNORE INTO Settings (setting_key, setting_value) VALUES
('office_name_ar', 'اسم مكتب المحاماة'),
('office_name_fr', 'Nom du Cabinet d''Avocats'),
('office_address', 'العنوان هنا، المدينة، المغرب'),
('office_phone', '+212 XXXXXXXXX'),
('office_email', 'email@example.com');

-- إضافة مستخدم إداري افتراضي (يجب تغيير كلمة المرور!)
-- كلمة المرور هنا هي 'password123' (يجب تجزئتها بشكل آمن في التطبيق الفعلي)
INSERT IGNORE INTO Users (username, password_hash, role, full_name, email, cin) VALUES
('admin', '$2y$10$yoursecurepasswordhashhere', 'إداري', 'المدير العام', 'admin@example.com', 'A123456');

-- إضافة محام افتراضي
INSERT IGNORE INTO Users (username, password_hash, role, full_name, email, cin) VALUES
('lawyer1', '$2y$10$anothersecurepasswordhash', 'محامٍ', 'الأستاذ كريم بناني', 'lawyer1@example.com', 'B789012');