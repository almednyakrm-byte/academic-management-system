# نظام إدارة أكاديمية (إنشاء، تعديل، حذف، تتبع دورات ومتقدمين)
==========================

### Overview & Project Purpose
---------------------------

نظام إدارة أكاديمية هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة دورات ومتقدمين في المؤسسات الأكاديمية. يتيح للمستخدمين إنشاء، تعديل، حذف، وتتبع دورات ومتقدمين بسهولة و效率.

### Project Structure Mapping
---------------------------

* `app/`: مجلد تطبيق PHP
 + `config/`: مجلد إعدادات التطبيق
 + `controllers/`: مجلد المحددات
 + `models/`: مجلد النماذج
 + `routes/`: مجلد الطرق
 + `views/`: مجلد الإجابة
* `docker/`: مجلد تطبيق Docker
 + `docker-compose.yml`: ملف تكوين Docker Compose
 + `Dockerfile`: ملف تكوين Docker
* `docs/`: مجلد dokumentation
* `tests/`: مجلد الاختبارات

### Running the Environment using Docker-compose up
---------------------------------------------------

1. تأكد من أن Docker و Docker Compose مثبتين على جهازك.
2. افتح مجلد المشروع في شاشة команд.
3. استخدم الأمر التالي لتشغيل بيئة التطبيق:
bash
docker-compose up -d

4. افتح متصفح ويب واكتب `http://localhost:8080` لفتح تطبيق النظام الإداري.
5. استخدم اسم المستخدم `admin` و كلمة المرور `password` لولوج إلى التطبيق.

### Modules, Tables, and Roles
-----------------------------

* **Modules**:
 + دورات (Courses)
 + متقدمين (Students)
 + مستخدمين (Users)
* **Tables**:
 + `courses`: جدول دورات
 + `students`: جدول متقدمين
 + `users`: جدول مستخدمين
 + `course_students`: جدول علاقات بين دورات ومتقدمين
* **Roles**:
 + `admin`: دور الإدارة
 + `teacher`: دور المعلم
 + `student`: دور المتقدم

### Contact Developer Details
-----------------------------

* **Developer Name**: [Your Name]
* **Email**: [your email]
* **Phone**: [your phone number]
* **LinkedIn**: [your LinkedIn profile]
* **GitHub**: [your GitHub profile]

### License
--------

نظام إدارة أكاديمية يصدر تحت رخصة MIT. يمكنك استخدام هذا التطبيق بشكل حر و بدون أي قيود.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
