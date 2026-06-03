<?php
session_start();
require_once 'config/config.php';

// --- KEAMANAN: Cek Sesi Admin ---
//
//
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil data buku
$result = $koneksi->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $result->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
?>

<section class="py-12 bg-slate-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-6 sm:p-8 rounded-lg shadow-lg">

            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <h1 class="text-3xl font-bold text-slate-800">Kelola Inventaris Buku</h1>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg">
        <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
<div class="mb-4 p-4 rounded-md <?php echo $_GET['status'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
    <?php 
    if ($_GET['status'] === 'success') echo "<strong>Berhasil!</strong> Data buku berhasil disimpan.";
    if ($_GET['status'] === 'deleted') echo "<strong>Berhasil!</strong> Data buku berhasil dihapus.";
    if ($_GET['status'] === 'error') echo "<strong>Gagal!</strong> Terjadi kesalahan.";    
    ?>
</div>
<?php endif; ?>

<form id="admin-form" action="actions/save_book.php" method="POST" class="grid md:grid-cols-2 gap-6 mb-8">
<input type="hidden" name="book_id" id="book-id">

<div>
<label class="block text-sm font-medium">Judul Buku</label>
<input type="text" id="book-title" name="title" class="w-full border rounded-md" required>
</div>
<div>
<label for="book-author" class="block text-sm font-medium">Penulis</label>
<input type="text" id="book-author" name="author" class="w-full border rounded-md" required>
</div>
<div>
<label for="book-price" class="block text-sm font-medium">Harga</label>
<input type="number" id="book-price" name="price" class="w-full border rounded-md" required>
</div>
<div>
<label for="book-condition" class="block text-sm font-medium">Kondisi</label>
 <select id="book-condition" id="book-condition" name="book_condition" class="w-full border-slate-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
    <option>Seperti Baru</option>
    <option>Baik</option>
    <option>Cukup</option>
</select>
</div>
<div class="md:col-span-2">
 <label for="book-category" class="block text-sm font-medium text slate-700 mb-1">Mata Pelajaran</label>
 <select id="book-category" name="category" class="w-full border-slate focus:border-indigo-500 focus:ring-indigo-500" required>
    <option>Matematika</option>
    <option>Fisika</option>
    <option>Kimia</option>
    <option>Biologi</option>
    <option>Sejarah</option>
    <option>Bahasa</option>
    <option>Lainnya</option>
</select>
</div>
<div class="md:col-span-2">
 <label for="book-img" class="block text-sm font-medium text-slate-700 mb-1">URL Gambar</label>
<input type="text" id="book-img" name="img_url" class="w-full border slate-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
</div>
<div class="md:col-span-2">
  <label for="book-description" class="block text-sm font-medium text slate-700 mb-1">Deskripsi Buku</label>
  <textarea id="book-description" id="book-description" name="description" rows="3" class="w full border-slate-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
</div>
<div class="md:col-span-2 flex justify-end space-x-3">
  <button type="reset" id="cancel-edit-btn" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-2 px-4 rounded-lg">Reset</button>
<button type="submit" id="form-submit-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg">Tambah Buku</button>
</div>
</form>

  <h2 class="text-2xl font-bold mb-4 border-t pt-6">Daftar Buku Saat Ini (<?php echo count($books); ?>)</h2>
<div class="space-y-3">
<?php if (count($books) > 0): ?>
<?php foreach ($books as $book): ?>
  <div class="flex flex-wrap items-center justify-between bg-slate 50 p-3 rounded-md border">
    <div class="flex-grow">
         <p class="font-semibold"><?php echo htmlspecialchars($book['title']); ?> <span class="font-normal text-slate-600">- <?php echo htmlspecialchars($book['author']); ?></span></p>
<p class="text-sm text-slate-500">Rp <?php echo number_format($book['price']); ?> | Kondisi: <?php echo htmlspecialchars($book['book_condition']); ?> | Kategori: <?php echo htmlspecialchars($book['category']); ?></p>
    </div>
    <div class="space-x-2 flex-shrink-0 mt-2 sm:mt-0">
        <button data-book='<?php echo htmlspecialchars(json_encode($book), ENT_QUOTES, 'UTF-8'); ?>' class="edit-btn text-blue 500 hover:text-blue-700 px-2 py-1" title="Edit">
        <i class="fa-solid fa-pen-to-square"></i> Edit
         </button>
 <a href="actions/delete_book.php?id=<?php echo $book['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini secara permanen?')" class="text-red-500 hover:text-red-700 px-2 py-1" title="Hapus">
                                    <i class="fa-solid fa-trash"></i> Hapus
</a>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
     <p class="text-slate-500 text-center py-4">Belum ada buku di inventaris. Silakan tambahkan buku baru menggunakan form di atas.</p>
     <?php endif; ?>
     </div>
     </div>    
     </div>
</section>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const editButtons = document.querySelectorAll(".edit-btn");

    const form = document.getElementById("admin-form");
    const bookIdInput = document.getElementById("book-id");
    const titleInput = document.getElementById("book-title");
    const authorInput = document.getElementById("book-author");
    const priceInput = document.getElementById("book-price");
    const conditionInput = document.getElementById("book-condition");
    const categoryInput = document.getElementById("book-category");
    const imgInput = document.getElementById("book-img");
    const descInput = document.getElementById("book-description");

    const submitBtn = document.getElementById("form-submit-btn");
    const cancelBtn = document.getElementById("cancel-edit-btn");

    editButtons.forEach(button => {
        button.addEventListener("click", function () {
            const bookData = JSON.parse(this.dataset.book);

            // Isi form
            bookIdInput.value = bookData.id;
            titleInput.value = bookData.title;
            authorInput.value = bookData.author;
            priceInput.value = bookData.price;
            conditionInput.value = bookData.book_condition;
            categoryInput.value = bookData.category;
            imgInput.value = bookData.img_url;
            descInput.value = bookData.description;

            // Ubah tombol
            submitBtn.textContent = "Update Buku";

            // Scroll ke form biar UX enak
            form.scrollIntoView({ behavior: "smooth" });
        });
    });

    // Tombol reset → balik ke mode tambah
    cancelBtn.addEventListener("click", function () {
        bookIdInput.value = "";
        submitBtn.textContent = "Tambah Buku";
    });
});
</script>
 <?php require_once 'includes/footer.php'; // Memuat footer
 ?>