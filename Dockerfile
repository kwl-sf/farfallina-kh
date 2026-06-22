# استخدم صورة PHP مع Apache
FROM php:8.2-apache

# تثبيت الملحقات المطلوبة
RUN docker-php-ext-install fileinfo

# تمكين mod_rewrite
RUN a2enmod rewrite

# نسخ جميع ملفات المشروع إلى مجلد Apache
COPY . /var/www/html/

# تغيير صلاحيات مجلد uploads
RUN chmod -R 777 /var/www/html/uploads

# تعيين مسار العمل
WORKDIR /var/www/html

# فتح المنفذ 80
EXPOSE 80