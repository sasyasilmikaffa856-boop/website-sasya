<?php
require_once "config/config.php";
require_once "includes/header.php";

$search_term = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

$sql = "SELECT * FROM books";
$conditions = [];
$params = [];
$types = '';

if (!empty($search_term)) {
    $conditions[] = "(title LIKE ? OR author LIKE ?)";
    $search_like = "%" . $search_term . "%";
    $types .= 'ss';
    array_push($params, $search_like, $search_like);
}

if (!empty($category_filter)){
    $conditions[] = "category = ?";
    $types .= 's';
    $params[] = $category_filter;
}

if (!empty($conditions)){
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY created_at DESC";
$stmt = $koneksi->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$books = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Kategori yang akan ditampilkan
$categories = ["Matematika", "Fisika", "Biologi", "Sejarah", "Kimia", "Bahasa"];
$category_icons = [
    "Matematika" => "fa-calculator text-indigo-500",
    "Fisika"     => "fa-atom text-teal-500",
    "Biologi"    => "fa-dna text-sky-500",
    "Sejarah"    => "fa-scroll text-rose-500",
    "Kimia"      => "fa-flask-vial text-amber-500",
    "Bahasa"     => "fa-language text-purple-500"
];

function getConditionBadge($condition) {
    switch ($condition) {
        case 'Like New':
        case 'Seperti Baru':
            return '<span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Seperti Baru</span>';
        case 'Baik':
            return '<span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Baik</span>';
        case 'Cukup':
            return '<span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Cukup</span>';
        default:
            return '<span class="bg-slate-100 text-slate-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">' . htmlspecialchars($condition) . '</span>';
    }
}
?>

<section class="hero-section text-white py-20 sm:py-32 bg-cover bg-center relative" style="background-image: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('assets/images/bg-hero.avif');">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">Cari Buku Sekolah Bekas di Sini!</h1>
        <p class="text-lg md:text-xl max-w-3xl mx-auto mb-8">Dapatkan buku pelajaran bekas layak pakai dengan harga lebih terjangkau. Hemat dan tetap berprestasi.</p>
        <a href="#featured-books" class="bg-blue-500 hover:bg-indigo-800 text-white font-bold py-3 px-8 rounded-full text-lg transition duration-300">Lihat Koleksi Buku</a>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <form action="index.php#featured-books" method="get" class="relative">
                <input type="text" name="search" value="<?= htmlspecialchars($search_term); ?>" placeholder="Cari buku pelajaran, Misal: Matematika Kelas X" class="w-full py-3 pl-4 pr-12 text-slate-700 border border-slate-300 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-4">
                    <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<section id="categories" class="py-16 bg-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center mb-10 text-slate-800">Jelajahi Berdasarkan Mata Pelajaran</h2>
        <div id="category-list" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-center">
            <?php foreach($categories as $cat): ?>
            <a href="index.php?category=<?= urlencode($cat); ?>#featured-books" class="category-card bg-white p-6 rounded-lg shadow-sm hover:shadow-lg transition-all text-slate-700 hover:text-indigo-600">
                <i class="fa-solid <?=$category_icons[$cat]; ?> text-4xl mb-3"></i>
                <h3 class="font-semibold"><?= $cat; ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="featured-books" class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-bold mb-2 text-slate-800">Koleksi Buku Sekolah Bekas</h2>
            <div id="filter-info" class="h-8 mb-8">
                <?php if (!empty($category_filter) || !empty($search_term)) : ?>
                    <span class="text-slate-600">Menampilkan Hasil Untuk 
                        <?php if (!empty($search_term)) echo "pencarian <strong>" . htmlspecialchars($search_term) . "</strong>"; ?>
                        <?php if (!empty($category_filter)) echo "kategori <strong>" . htmlspecialchars($category_filter) . "</strong>"; ?>
                    </span>
                    <a href="index.php#featured-books" class="ml-2 text-indigo-600 hover:underline text-sm font-semibold">Tampilkan Semua</a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if (count($books) > 0): ?>
                <?php foreach ($books as $book): ?>
                <div class="book-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-[1200ms] ease-out hover:-translate-y-2 hover:shadow-2xl cursor-pointer animate-fadeIn" data-id="<?= $book['id']; ?>">
                    <div class="relative">
                        <img src="<?= htmlspecialchars($book['img_url']) ?>" alt="" class="w-full h-64 object-cover" onerror="this.onerror=null;this.src='https://placehold.co/300x450/cccccc/ffffff?text=Gambar+Rusak';">
                        <div class="absolute top-2 left-2"><?= getConditionBadge(htmlspecialchars($book['book_condition'])) ?></div>
                    </div>
                    <div class="p-4 flex-grow">
                        <h3 class="text-lg font-bold mb-1 truncate text-slate-800 hover:text-indigo-600 transition"><?= htmlspecialchars($book['title']) ?></h3>
                        <p class="text-slate-600 mb-3 text-sm"><?= htmlspecialchars($book['author']) ?></p>
                    </div>
                    <div class="p-4 pt-0 mt-auto">
                        <p class="text-xl font-bold text-indigo-600 mb-3">Rp <?= number_format($book['price'], 0, ',', '.') ?></p>
                        <button data-id="<?= $book['id']; ?>" class="add-to-cart-btn w-full bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                            <i class="fa-solid fa-cart-plus mr-2"></i>Tambah Ke Keranjang
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-12">
                    <p class="text-slate-500 text-lg">Buku tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out forwards;
}

/* Penyelaras kelas .active dengan sistem flexbox Tailwind murni */
#checkout-modal.active, #cart-modal.active, #book-detail-modal.active {
    opacity: 1 !important;
    visibility: visible !important;
    display: flex !important;
}
</style>

<?php
require_once "includes/footer.php";
?>