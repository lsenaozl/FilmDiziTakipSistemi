# Film ve Dizi Takip Sistemi

Bu proje, Web Tabanlı Programlama dersi kapsamında geliştirilmiş bir Film ve Dizi Takip Sistemi uygulamasıdır.

Kullanıcılar sisteme kayıt olabilir, giriş yapabilir ve izledikleri veya izlemeyi planladıkları film ve dizileri takip edebilirler.

## Kullanılan Teknolojiler

* PHP
* MySQL
* HTML
* Bootstrap 5
* XAMPP

## Özellikler

* Kullanıcı kaydı oluşturma
* Güvenli giriş sistemi
* Şifrelerin hashlenerek saklanması
* Oturum yönetimi (Session)
* Film ve dizi ekleme
* Film ve dizileri listeleme
* Kayıt güncelleme
* Kayıt silme
* Not ekleme ve güncelleme
* Kullanıcıya özel kayıt görüntüleme

## Veritabanı Yapısı

### Users Tablosu

* id
* username
* email
* password

### Movies Tablosu

* id
* user_id
* title
* type
* genre
* release_year
* status
* rating
* note

## Güvenlik

* Şifreler `password_hash()` ile saklanmaktadır.
* Giriş işlemlerinde `password_verify()` kullanılmaktadır.
* Oturum yönetimi PHP Session yapısı ile sağlanmaktadır.
* Kullanıcılar yalnızca kendi kayıtları üzerinde işlem yapabilmektedir.

## Geliştiriciler

* Sena Öz
* Songül Can

##  Canlı Demo

http://95.130.171.20/~st23360859033

## Video Linki
* https://youtu.be/xSQ3hvXvLC8
