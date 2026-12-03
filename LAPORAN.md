# LAPORAN UAS PRAKTIKUM INTEROPERABILITAS
## IMPLEMENTASI REST API BLOG MENGGUNAKAN LARAVEL

### IDENTITAS MAHASISWA

- Nama: Elga Maulidia Akbari
- NIM: 362558302130
- Mata Kuliah: Praktikum Interoperabilitas


## 1. AUTHENTICATION

Authentication atau autentikasi merupakan proses untuk memastikan identitas pengguna sebelum dapat mengakses sistem. Pada project ini, autentikasi dibuat menggunakan Laravel Sanctum.

Terdapat empat fitur autentikasi yang diterapkan, yaitu:

1. **Register**
   Register digunakan untuk mendaftarkan pengguna baru. Pengguna harus mengisi nama, email, password, dan konfirmasi password. Password yang dimasukkan akan disimpan dalam bentuk hash di database.

2. **Login**
   Login digunakan untuk masuk ke dalam sistem menggunakan email dan password yang sudah terdaftar. Jika data yang dimasukkan benar, sistem akan memberikan token menggunakan Laravel Sanctum.

3. **Logout**
   Logout digunakan untuk mengakhiri akses pengguna dengan menghapus token yang sedang digunakan.

4. **Profile**
   Profile digunakan untuk menampilkan nama pengguna yang sedang login melalui endpoint API.

Token yang diperoleh setelah login digunakan sebagai bukti autentikasi ketika pengguna mengakses endpoint API yang membutuhkan login.

File yang digunakan:
- `app/Http/Controllers/Api/AuthController.php`
- `routes/api.php`

## 2. AUTHORIZATION

Authorization atau otorisasi merupakan proses untuk mengatur hak akses pengguna terhadap fitur yang tersedia pada sistem.

Pada project ini, otorisasi diterapkan menggunakan Token Abilities dari Laravel Sanctum. Setiap token memiliki hak akses yang berbeda sesuai dengan mode login yang dipilih.

Pembagian hak akses yang diterapkan adalah
1. **Mode Read:** Memiliki izin untuk membaca blog (`blogs:read`).
2. **Mode Edit:** Memiliki izin membaca dan mengubah blog (`blogs:read`, `blogs:update`).
3. **Mode Delete:** Memiliki izin membaca dan menghapus blog (`blogs:read`, `blogs:delete`).
4. **Mode Manage:** Memiliki izin membaca, mengubah, menambahkan, dan menghapus blog.

Jika pengguna tidak memilih mode saat login, sistem akan menggunakan mode Read sebagai pilihan default.

Selain menggunakan Token Abilities, project ini juga menerapkan pemeriksaan kepemilikan blog menggunakan `EnsureOwnerTrait`.

Pemeriksaan dilakukan dengan membandingkan ID pengguna yang sedang login dengan `user_id` pada data blog. Dengan demikian, pengguna hanya dapat melihat detail, mengubah, dan menghapus blog miliknya sendiri.

Jika pengguna mencoba mengakses blog milik pengguna lain, sistem akan menolak permintaan tersebut dengan respons HTTP 403 Forbidden.

File yang digunakan:
- `app/Http/Controllers/Api/AuthController.php`
- `app/Http/Controllers/Api/BlogController.php`
- `app/Trait/EnsureOwnerTrait.php`
- `routes/api.php`

## 3. CRUD

CRUD merupakan proses pengelolaan data yang terdiri dari Create, Read, Update, dan Delete. Pada project ini, pengelolaan data blog menggunakan konsep BREAD, yaitu Browse, Read, Edit, Add, dan Delete.

Berikut penjelasan masing-masing operasi:

1. **Browse**
   Browse digunakan untuk menampilkan daftar blog yang tersimpan di database. Data yang ditampilkan mencakup ID blog, judul, isi, tanggal pembuatan, serta informasi pengguna yang memiliki blog tersebut.

2. **Read**
   Read digunakan untuk menampilkan detail blog berdasarkan ID. Sebelum data ditampilkan, sistem memeriksa apakah pengguna yang sedang login merupakan pemilik blog.

3. **Edit**
   Edit digunakan untuk mengubah data blog, seperti judul dan isi. Pengguna hanya dapat mengubah blog miliknya sendiri.

4. **Add**
   Add digunakan untuk menambahkan data blog baru. Blog yang dibuat akan otomatis dihubungkan dengan pengguna yang sedang login.

5. **Delete**
   Delete digunakan untuk menghapus data blog berdasarkan ID. Pengguna hanya dapat menghapus blog miliknya sendiri.

Endpoint yang digunakan:
- `GET /api/blogs` untuk Browse.
- `GET /api/blog/{id}` untuk Read.
- `PUT /api/blog/{id}` untuk Edit.
- `POST /api/blogs` untuk Add.
- `DELETE /api/blog/{id}` untuk Delete.

File yang digunakan:
- `app/Http/Controllers/Api/BlogController.php`
- `app/Models/Blog.php`
- `app/Models/User.php`
- `routes/api.php`

## 4. VALIDATION

Validation atau validasi digunakan untuk memeriksa data yang dimasukkan pengguna sebelum diproses oleh sistem.

Pada project ini, validasi menggunakan fitur validation yang tersedia pada Laravel.

Validasi pada proses Register meliputi:
1. Nama wajib diisi dan harus berupa string.
2. Email wajib diisi, memiliki format email yang benar, dan belum digunakan oleh pengguna lain.
3. Password wajib diisi dan minimal terdiri dari 8 karakter.
4. Konfirmasi password harus sesuai dengan password yang dimasukkan.

Sementara itu, validasi pada data blog meliputi:
1. Title wajib diisi, berupa string, dan maksimal 255 karakter.
2. Content wajib diisi dan harus berupa string.

Apabila data yang dimasukkan tidak sesuai dengan ketentuan tersebut, sistem akan menolak permintaan dan memberikan respons HTTP 422 Unprocessable Entity beserta informasi kesalahan validasi.

Pengujian validasi juga dilakukan untuk memastikan sistem dapat menolak data yang tidak sesuai, baik pada proses registrasi, penambahan blog, maupun perubahan blog.

File yang digunakan:
- `app/Http/Controllers/Api/AuthController.php`
- `app/Http/Controllers/Api/BlogController.php`
- `tests/Feature/Api/ValidationTest.php`

## 5. INTEGRATION TESTING

Integration Testing merupakan pengujian yang dilakukan untuk memastikan beberapa bagian aplikasi dapat bekerja bersama dengan baik.

Pada project ini, pengujian dilakukan menggunakan Pest PHP. Pengujian dilakukan pada endpoint pengelolaan blog, mulai dari menambahkan blog, menampilkan daftar blog, menampilkan detail blog, mengubah blog, hingga menghapus blog. Pengujian juga dilakukan untuk memastikan data berhasil disimpan ke database dan sistem dapat menolak data yang tidak sesuai dengan aturan validasi.

Pada pengujian endpoint yang membutuhkan autentikasi, pengguna disimulasikan sebagai pengguna yang sudah login menggunakan Laravel Sanctum.

Pengujian dilakukan melalui dua file berikut:

**A. BlogCrudTest.php**
Pengujian ini dilakukan untuk memastikan fitur pengelolaan blog dapat berjalan dengan baik. Terdapat lima pengujian yang dilakukan, yaitu:

1. Memastikan blog berhasil dibuat dan disimpan ke database.
2. Memastikan daftar blog dapat ditampilkan oleh pengguna yang memiliki izin membaca.
3. Memastikan detail blog dapat ditampilkan oleh pemiliknya.
4. Memastikan pengguna dapat mengubah blog miliknya sendiri.
5. Memastikan pengguna dapat menghapus blog miliknya sendiri.

**B. ValidationTest.php**
Pengujian ini dilakukan untuk memastikan sistem dapat menolak data yang tidak sesuai dengan aturan validasi. Terdapat tiga pengujian yang dilakukan, yaitu:

1. Memastikan registrasi ditolak ketika data yang dimasukkan tidak valid.
2. Memastikan penambahan blog ditolak ketika data tidak valid.
3. Memastikan perubahan blog ditolak ketika data tidak valid.

Berdasarkan hasil pengujian, seluruh pengujian pada kedua file tersebut berhasil dijalankan.

File yang digunakan:
- `tests/Feature/Api/BlogCrudTest.php`
- `tests/Feature/Api/ValidationTest.php`

## 6. UNIT TESTING

Unit Testing merupakan pengujian yang dilakukan untuk memeriksa fungsi atau bagian tertentu dari program secara terpisah.

Pada project ini, Unit Testing digunakan untuk menguji logika kepemilikan blog melalui file `BlogOwnershipTest.php`.

Pengujian dilakukan menggunakan tiga kondisi, yaitu:
1. **Pemilik:** Memeriksa kondisi ketika pengguna merupakan pemilik blog.
2. **Pengguna lain:** Memeriksa kondisi ketika pengguna bukan pemilik blog.
3. **Tanpa owner:** Memeriksa kondisi ketika blog tidak memiliki pemilik.

Pengujian tersebut bertujuan untuk memastikan bahwa logika pemeriksaan kepemilikan blog berjalan sesuai dengan kondisi yang diberikan.

Berdasarkan hasil pengujian, ketiga kondisi tersebut berhasil dijalankan tanpa kesalahan.

File yang digunakan:
- `app/Support/BlogOwnership.php`
- `tests/Unit/BlogOwnershipTest.php`

## 7. HASIL PENGUJIAN KESELURUHAN

Setelah seluruh fitur selesai dibuat, pengujian dilakukan dengan menjalankan perintah berikut melalui terminal:

`php artisan test`

Berdasarkan hasil pengujian, diperoleh hasil sebagai berikut:

1. BlogOwnershipTest: 3 pengujian berhasil.
2. Unit ExampleTest: 1 pengujian berhasil.
3. BlogCrudTest: 5 pengujian berhasil.
4. ValidationTest: 3 pengujian berhasil.
5. Feature ExampleTest: 1 pengujian berhasil.

Secara keseluruhan, terdapat 13 pengujian yang berhasil dijalankan dengan 32 assertions. Tidak terdapat pengujian yang gagal.

## 8. KESIMPULAN

Berdasarkan praktikum yang telah dilakukan, project REST API Blog berhasil dibuat menggunakan Laravel dengan menerapkan enam materi yang diminta, yaitu Authentication, Authorization, CRUD, Validation, Integration Testing, dan Unit Testing.

Laravel Sanctum digunakan untuk mengatur autentikasi dan hak akses pengguna. Selain itu, sistem juga menerapkan pemeriksaan kepemilikan blog agar pengguna tidak dapat mengubah atau menghapus data milik pengguna lain.

Pengujian dilakukan menggunakan Pest PHP untuk memastikan fitur-fitur yang telah dibuat dapat berjalan sesuai dengan fungsinya.

Berdasarkan hasil pengujian menggunakan perintah `php artisan test`, seluruh 13 pengujian dengan 32 assertions berhasil dijalankan.

Dengan demikian, project REST API Blog telah berhasil dibuat dan diuji sesuai dengan materi yang ditentukan dalam UAS Praktikum Interoperabilitas.


## REPOSITORY GITHUB

https://github.com/elgamaulidia/praktikum-api