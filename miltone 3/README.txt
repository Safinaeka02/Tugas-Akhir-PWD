FRONTEND TASK MANAGEMENT MAHASISWA — PHP NATIVE + MYSQL

Frontend ini dibuat mengikuti backend pada dokumen Milestone 2:
- PHP Native dan MySQL (XAMPP)
- GET read.php untuk membaca tugas
- POST create.php untuk menambahkan tugas
- PUT update.php untuk mengubah tugas
- DELETE delete.php untuk menghapus tugas
- Kolom tabel tasks: user_id, course_id, judul_tugas, deskripsi, tanggal_mulai, deadline, prioritas, status
- Status: belum_dikerjakan, sedang_dikerjakan, selesai
- Prioritas: rendah, sedang, tinggi

CARA MENJALANKAN
1. Ekstrak folder task-management-frontend-php ke C:\xampp\htdocs\
2. Pastikan folder backend dari Milestone 2 berada di C:\xampp\htdocs\backend\
   sehingga endpoint bisa diakses melalui http://localhost/backend/read.php
3. Jalankan Apache dan MySQL melalui XAMPP.
4. Import database.sql ke phpMyAdmin dan pastikan database task_management sudah tersedia.
5. Buka http://localhost/task-management-frontend-php/
6. Frontend otomatis mengambil data dari read.php.

PENYESUAIAN PENTING DI assets/app.js
- API = "http://localhost/backend" (ubah jika nama/lokasi folder backend berbeda).
- USER_ID = 1 mengikuti data contoh user pada file database.sql.
- Form menggunakan course_id = 1 sebagai nilai awal karena backend yang diberikan belum memiliki endpoint untuk membaca daftar mata kuliah. Ganti dengan ID yang benar jika menambah data courses.

CATATAN KESESUAIAN DENGAN BACKEND
1. Tidak dibuat login/registrasi karena backend Milestone 2 belum menyediakan endpoint autentikasi.
2. Tidak dibuat fitur tambah/edit/hapus mata kuliah karena endpoint courses belum tersedia.
3. Tidak dibuat kalender dinamis atau reminder karena backend belum menyediakan endpoint/fitur tersebut.
4. Update mengikuti parameter update.php yang tersedia. Endpoint update.php saat ini tidak mengubah course_id atau tanggal_mulai.
5. Pastikan backend mengizinkan request dari origin frontend jika browser menampilkan error CORS. Untuk pengembangan lokal, header CORS perlu ditambahkan di file PHP backend sesuai origin frontend.

Jika folder backend tidak bernama "backend", ubah konstanta API di assets/app.js.
