SORU 1

Biz arkadasimla bir proje yapiyoruz. Film ve dizileri takip etmeye yonelik. Film ve dizi kayitlarinin kullanici bazli olmasini istiyoruz. Veritabaninda nasil bir iliski kurabiliriz?

Yapay Zeka Cevabi

Kullanicilar icin ayri bir users tablosu, film ve diziler icin ayri bir movies tablosu olusturabilirsiniz. Her film kaydina ait kullanicinin belirlenebilmesi icin movies tablosunda user_id alani bulunabilir. Boylece bir kullanici birden fazla film veya dizi kaydi ekleyebilir.

---

SORU 2

PHP'de kullanici sifrelerini guvenli sekilde nasil saklayabiliriz?

Yapay Zeka Cevabi

Sifreleri veritabanina dogrudan kaydetmek yerine password_hash() fonksiyonu ile sifrelenmis olarak saklayabilirsiniz. Kullanici girisi yaparken ise password_verify() fonksiyonu ile dogrulama yapilabilir.

Ornek:

$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

---

SORU 4

Film ve dizileri ekleme, duzenleme ve silme islemlerini nasil gerceklestirebiliriz?

Yapay Zeka Cevabi

MySQL veritabani uzerinde sirasiyla INSERT, UPDATE ve DELETE sorgulari kullanilabilir. Bu islemler PHP formlari ile desteklenerek kullanicilarin kayit eklemesi, guncellemesi ve silmesi saglanabilir.

---

SORU 5

Takip sisteminin arayuzunun daha profesyonel ve duzenli gozukmesi icin neler yapabiliriz?

Yapay Zeka Cevabi

Bootstrap'in hazir kart (card), tablo (table), form-control ve button siniflari kullanilabilir. Boylece giris ekrani, kayit ekrani ve kontrol paneli daha duzenli ve kullanici dostu gorunebilir.

---

SORU 6

Film ekleme ekraninda not alani bulunuyor ve veritabanina kaydediliyor. Ancak dashboard ekraninda notlar goruntulenmiyor. Bunu nasil duzeltebiliriz?

Yapay Zeka Cevabi

Dashboard sayfasindaki tabloda not alani goruntulenmiyorsa, kayitlari listeleyen tabloya veritabanindaki note sutunu eklenmelidir.

Ornek:

<th>Not</th>

ve kayitlari listelerken:

<td><?php echo $row["note"]; ?></td>

seklinde bir sutun eklenebilir.

Ayrica duzenleme ekraninda not alani bulunmuyorsa, kullanicilarin mevcut notlari guncelleyebilmesi icin edit_movie.php dosyasina bir textarea eklenmeli ve update_movie.php icerisinde not bilgisinin de guncellenmesi saglanmalidir.

---

SORU 7

Sence projede goze carpan mantik hatalari veya eksik kalan noktalar var mi?

Yapay Zeka Cevabi

Proje genel olarak calisiyor gibi gorunse de kullanici deneyimini etkileyen bazi eksikler olabilir.

Ornegin duzenleme ekraninda film veya dizi kaydinin yalnizca adi, kategorisi ve puani guncellenebiliyor; ancak tur veya durum bilgisi guncellenemiyorsa kullanici kayit uzerinde tam kontrol saglayamaz. Bu nedenle duzenleme ekranina tur ve durum alanlarinin da eklenmesi onerilir.

Ayrica film ekleme ekraninda not alani bulunmasina ragmen dashboard ekraninda notlar goruntulenmiyorsa kullanici ekledigi notlari goremez. Bu durumda listeleme tablosuna not sutunu eklenebilir.

Duzenleme ekraninda not alani bulunmuyorsa kullanici daha once girdigi notlari degistiremez. Bunun icin duzenleme formuna bir not alani eklenmeli ve guncelleme sorgusunda not bilgisinin de guncellenmesi saglanmalidir.

Son olarak kullanicilarin yalnizca kendi kayitlarini duzenleyebilmesi ve silebilmesi icin sorgularda kullanici kontrolu yapilmasi onerilir. Boylece farkli kullanicilarin kayitlarina erisimi engellenmis olur.
