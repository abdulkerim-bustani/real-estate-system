# Emlak Satış ve Kiralama Sistemi

## Proje Açıklaması

Emlak Satış ve Kiralama Sistemi, Laravel ve MySQL kullanılarak geliştirilmiş web tabanlı bir emlak yönetim uygulamasıdır.

Bu sistem sayesinde kullanıcılar satılık ve kiralık daire, villa, arsa ve iş yeri gibi emlak ilanlarını görüntüleyebilir. Kullanıcılar ilan detaylarını, fotoğrafları, fiyatı, konumu, alan bilgisini, oda ve banyo sayısını inceleyebilir.

Eğer ilan müsait ise giriş yapan kullanıcılar ilan sahibiyle iletişime geçebilir. Yönetici kullanıcılar ise ilan ekleme, düzenleme, silme, çoklu fotoğraf yükleme, tek tek fotoğraf silme, mesajları görüntüleme ve ilan durumunu yönetme işlemlerini yapabilir.

## Özellikler

- Kullanıcı kayıt ve giriş sistemi
- Yönetici paneli
- Emlak ilanı ekleme, düzenleme ve silme
- Her ilan için birden fazla fotoğraf yükleme
- İlan fotoğraflarını tek tek silme
- Şehir, emlak türü ve ilan türüne göre arama ve filtreleme
- İlan durumu yönetimi: Available, Sold, Rented
- Sale, Rent, Sold ve Rented durumları için farklı renkler
- Giriş yapan kullanıcılar için ilan sahibiyle iletişim formu
- Satılmış veya kiralanmış ilanlar için iletişim engeli
- Yönetici tarafından gelen mesajları görüntüleme
- Tüm ilanları yönetici panelinden yönetme

## Kullanılan Teknolojiler

- Laravel
- PHP
- MySQL
- Bootstrap 5
- HTML
- CSS
- Blade Template Engine
- XAMPP
- Git / GitHub

## Projeyi Çalıştırma

1. Projeyi klonlayın:

```bash
git clone https://github.com/your-username/real-estate-system.git
```

2. Proje klasörüne girin:

```bash
cd real-estate-system
```

3. Gerekli paketleri yükleyin:

```bash
composer install
```

4. `.env` dosyasını oluşturun:

```bash
copy .env.example .env
```

5. Uygulama anahtarını oluşturun:

```bash
php artisan key:generate
```

6. phpMyAdmin üzerinden veritabanı oluşturun:

```text
real_estate_db
```

7. `.env` dosyasındaki veritabanı bilgilerini düzenleyin:

```env
DB_DATABASE=real_estate_db
DB_USERNAME=root
DB_PASSWORD=
```

8. Migration işlemini çalıştırın:

```bash
php artisan migrate
```

9. Storage link oluşturun:

```bash
php artisan storage:link
```

10. Sunucuyu başlatın:

```bash
php artisan serve
```

Tarayıcıdan açın:

```text
http://127.0.0.1:8000
```

## Yönetici Girişi

Bir kullanıcıyı yönetici yapmak için önce normal kullanıcı olarak kayıt olun. Daha sonra phpMyAdmin üzerinden `users` tablosuna girip kullanıcının `role` değerini şu şekilde değiştirin:

```text
admin
```

Normal kullanıcılar için değer:

```text
user
```

Yönetici kullanıcı giriş yaptıktan sonra otomatik olarak dashboard sayfasına yönlendirilir.

## Proje Durumu

Projenin temel özellikleri başarıyla tamamlanmıştır.

## Geliştirici

Geliştiren: Abdulkerim Bustani  
Proje Türü: Emlak Web Uygulaması  
Framework: Laravel
