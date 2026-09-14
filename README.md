# Mini Banka Laravel

Laravel 12 ile geliştirilmiş mini bankacılık uygulaması.

## Canlı Demo

**[Uygulamayı canlı olarak aç](http://feneriumbanka.u02.dehasofteticaret.com/)**

Bu proje Laravel öğrenmek ve gerçek bir proje üzerinde Route, Controller, Model, Migration, Blade, Validation, Auth, Middleware, Eloquent ve veritabanı işlemlerini uygulamak amacıyla geliştirilmiştir.

## Özellikler

- Kullanıcı kayıt sistemi
- Login / Logout
- Laravel Auth ve Session
- Form validation
- Şifrelerin hashlenmesi
- Otomatik IBAN oluşturma
- Otomatik hesap numarası oluşturma
- Kullanıcı bakiyesi
- Para transferi
- Alıcı IBAN kontrolü
- Yetersiz bakiye kontrolü
- Kendine para gönderme engeli
- Güvenli transfer için `DB::transaction()`
- İşlem geçmişi
- Gönderilen / alınan para hareketleri
- Tarih filtresi
- Transfer açıklaması
- Profil fotoğrafı yükleme
- JPG / JPEG / PNG kontrolü
- Admin / User rol sistemi
- Admin Middleware
- Admin panelinde kullanıcı listeleme
- Responsive Blade arayüzü
- Feature testleri

## Kullanılan Teknolojiler

- PHP
- Laravel 12
- MySQL
- Blade
- HTML
- CSS
- JavaScript
- Vite
- PHPUnit

## Proje Mantığı

```text
Route
↓
Controller
↓
Model / Eloquent
↓
Database
↓
Blade
```

## Ekran Görüntüleri

### Giriş

![Giriş sayfası](screenshots/login..png)

### Kayıt

![Kayıt sayfası](screenshots/register..png)

### Kullanıcı Paneli

![Kullanıcı paneli](screenshots/dashboard..png)

### Para Transferi

![Para transferi](screenshots/transfer..png)

### İşlem Geçmişi

![İşlem geçmişi](screenshots/transactions.png)

### Profil

![Profil sayfası](screenshots/profile.png)

### Admin Paneli

![Admin paneli](screenshots/admin.png)
