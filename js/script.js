document.addEventListener("DOMContentLoaded", function () {
  // =========================
  // TOAST NOTIFICATION
  // =========================
  const toast = document.getElementById("toast-notification");

  function showToast(message, success = true) {
    if (!toast) return;

    toast.textContent = message;

    toast.classList.remove("bg-green-500", "bg-red-500");
    toast.classList.add(success ? "bg-green-500" : "bg-red-500");

    toast.classList.remove("opacity-0", "translate-y-10");
    toast.classList.add("opacity-100", "translate-y-0");

    setTimeout(() => {
      toast.classList.add("opacity-0", "translate-y-10");
      toast.classList.remove("opacity-100", "translate-y-0");
    }, 2500);
  }

  // =========================
  // MODAL DETAIL BUKU
  // =========================
  const modal = document.getElementById("book-detail-modal");
  const modalBody = document.getElementById("detail-modal-body");
  const closeModalBtn = document.getElementById("close-modal");

  // =========================
  // ELEMEN KERANJANG & CHECKOUT
  // =========================
  const cartButton = document.getElementById("cart-button");
  const cartModal = document.getElementById("cart-modal");
  const closeCartButton = document.getElementById("close-cart-button");
  const cartCountSpan = document.getElementById("cart-count");
  const removeSelectedBtn = document.getElementById("remove-selected-btn");
  const selectAllCheckbox = document.getElementById("select-all-cart-items");

  // Elemen Tambahan Langkah 2 (Checkout)
  const checkoutModal = document.getElementById("checkout-modal");
  const checkoutButton = document.getElementById("checkout-button");
  const closeCheckoutModalBtn = document.getElementById(
    "close-checkout-modal-btn",
  );
  const WHATSAPP_NUMBER = "6285624497358"; // Disesuaikan dengan nomor di index.php kamu

  // =========================
  // FUNGSI BUKA & TUTUP MODAL
  // =========================
  const openCartModal = () => {
    if (cartModal) {
      cartModal.classList.remove("hidden");
      cartModal.classList.add("flex", "active");
    }
  };

  const closeCartModal = () => {
    if (cartModal) {
      cartModal.classList.add("hidden");
      cartModal.classList.remove("flex", "active");
    }
  };

  const openCheckoutModal = () => {
    if (checkoutModal) {
      checkoutModal.classList.remove("hidden");
      checkoutModal.classList.add("flex", "active");
    }
  };

  const closeCheckoutModal = () => {
    if (checkoutModal) {
      checkoutModal.classList.add("hidden");
      checkoutModal.classList.remove("flex", "active");
    }
  };

  // Event Listener untuk Tombol Buka/Tutup
  if (cartButton) {
    cartButton.addEventListener("click", async (e) => {
      e.preventDefault();
      await updateCartView();
      openCartModal();
    });
  }

  if (closeCartButton) {
    closeCartButton.addEventListener("click", closeCartModal);
  }

  if (closeCheckoutModalBtn) {
    closeCheckoutModalBtn.addEventListener("click", closeCheckoutModal);
  }

  // =========================
  // AMBIL DATA & BUKA CHECKOUT
  // =========================
  if (checkoutButton) {
    checkoutButton.addEventListener("click", async (e) => {
      e.preventDefault();
      try {
        const response = await fetch(
          "actions/handle_cart.php?action=get_checkout_data",
        );
        const checkoutData = await response.json();

        if (checkoutData && checkoutData.items.length > 0) {
          populateCheckoutModal(checkoutData);
          closeCartModal(); // Tutup keranjang terlebih dahulu
          openCheckoutModal(); // Baru buka modal checkout
        } else {
          showToast("Pilih setidaknya satu buku untuk checkout.", false);
        }
      } catch (error) {
        console.error("Gagal mengambil data checkout:", error);
        showToast("Gagal memproses checkout.", false);
      }
    });
  }

  // =========================
  // ISI DATA MODAL CHECKOUT
  // =========================
  function populateCheckoutModal(data) {
    const summaryContainer = document.getElementById("checkout-summary");
    const totalContainer = document.getElementById("checkout-total");
    const whatsappBtn = document.getElementById("whatsapp-confirmation-btn");

    if (!summaryContainer || !totalContainer || !whatsappBtn) return;

    summaryContainer.innerHTML = ""; // Kosongkan data lama

    // Tampilkan daftar buku yang dicentang ke dalam modal checkout
    data.items.forEach((item) => {
      const itemElement = document.createElement("p");
      itemElement.className = "text-sm text-slate-600 flex justify-between";
      itemElement.innerHTML = `<span>${item.title} <strong>(${item.quantity}x)</strong></span>`;
      summaryContainer.appendChild(itemElement);
    });

    // Format Total Harga
    totalContainer.textContent = data.total_formatted;

    // Rangkai Teks Otomatis ke WhatsApp
    let message = `Halo, saya mau konfirmasi pesanan buku dari Toko Buku Sekolah Bekas:\n\n`;
    data.items.forEach((item) => {
      message += `- ${item.title} (${item.quantity}x)\n`;
    });
    message += `\n*Total Pembayaran: ${data.total_formatted}*\n\n`;
    message += `Saya akan segera melakukan pembayaran dan mengirimkan buktinya. Terima kasih!`;

    const encodedMessage = encodeURIComponent(message);
    whatsappBtn.href = `https://api.whatsapp.com/send?phone=${WHATSAPP_NUMBER}&text=${encodedMessage}`;
  }

  // =========================
  // KONFIRMASI WA & HAPUS CART
  // =========================
  const whatsappConfirmationBtn = document.getElementById(
    "whatsapp-confirmation-btn",
  );
  if (whatsappConfirmationBtn) {
    whatsappConfirmationBtn.addEventListener("click", () => {
      setTimeout(async () => {
        let body = new FormData();
        body.append("action", "remove_selected");

        await fetch("actions/handle_cart.php", {
          method: "POST",
          body,
        });

        await updateCartView();
        closeCheckoutModal();
        showToast("Pesanan Anda sedang diproses!");
      }, 1000); // Jeda 1 detik agar tab WA sukses terbuka dulu
    });
  }

  // =========================
  // TAMBAH KE KERANJANG (HOME)
  // =========================
  document.body.addEventListener("click", async function (e) {
    const button = e.target.closest(".add-to-cart-btn");
    if (!button) return;

    e.stopPropagation();
    const bookId = button.dataset.id;

    try {
      const formData = new FormData();
      formData.append("action", "add");
      formData.append("book_id", bookId);

      const response = await fetch("actions/handle_cart.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (data.success) {
        if (cartCountSpan) cartCountSpan.textContent = data.cart_count;
        showToast("Buku berhasil ditambahkan!", true);
      } else {
        showToast(data.message || "Gagal menambahkan buku.", false);
      }
    } catch (error) {
      console.error(error);
      showToast("Terjadi kesalahan koneksi.", false);
    }
  });

  // =========================
  // UPDATE TAMPILAN KERANJANG
  // =========================
  async function updateCartView() {
    try {
      const response = await fetch("actions/handle_cart.php?action=get_view");
      const cartData = await response.json();

      const cartItems = document.getElementById("cart-items");
      const cartTotal = document.getElementById("cart-total");
      const checkoutItemCount = document.getElementById("checkout-item-count");

      if (cartItems) cartItems.innerHTML = cartData.html;
      if (cartTotal) cartTotal.textContent = cartData.total_price_formatted;
      if (checkoutItemCount)
        checkoutItemCount.textContent = cartData.selected_item_count;
      if (cartCountSpan) cartCountSpan.textContent = cartData.cart_count;

      if (checkoutButton) {
        checkoutButton.disabled = cartData.selected_item_count === 0;
      }

      attachCartActionListeners();

      const allCheckboxes = document.querySelectorAll(".cart-item-checkbox");
      const checkedCheckboxes = document.querySelectorAll(
        ".cart-item-checkbox:checked",
      );

      if (selectAllCheckbox) {
        selectAllCheckbox.checked =
          allCheckboxes.length > 0 &&
          allCheckboxes.length === checkedCheckboxes.length;
      }
    } catch (error) {
      console.error("Gagal update tampilan keranjang:", error);
    }
  }

  // =========================
  // AKSI DI DALAM KERANJANG
  // =========================
  function attachCartActionListeners() {
    const cartItemsContainer = document.getElementById("cart-items");
    if (!cartItemsContainer) return;

    const newCartItemsContainer = cartItemsContainer.cloneNode(true);
    cartItemsContainer.parentNode.replaceChild(
      newCartItemsContainer,
      cartItemsContainer,
    );

    newCartItemsContainer.addEventListener("click", async (e) => {
      const target = e.target.closest("button, input");
      if (!target) return;

      const bookId = target.dataset.id;
      if (!bookId) return;

      let body = new FormData();
      body.append("book_id", bookId);

      if (target.matches(".quantity-change-btn")) {
        const quantitySpan = target.parentElement.querySelector("span");
        const currentQuantity = parseInt(quantitySpan.textContent);
        const change = target.dataset.action === "increase" ? 1 : -1;

        body.append("action", "update_quantity");
        body.append("quantity", currentQuantity + change);

        await fetch("actions/handle_cart.php", { method: "POST", body });
        await updateCartView();
      }
    });

    newCartItemsContainer.addEventListener("change", async (e) => {
      const target = e.target;
      if (!target.matches(".cart-item-checkbox")) return;

      const bookId = target.dataset.id;
      let body = new FormData();
      body.append("action", "toggle_select");
      body.append("book_id", bookId);

      await fetch("actions/handle_cart.php", { method: "POST", body });
      await updateCartView();
    });
  }

  if (removeSelectedBtn) {
    removeSelectedBtn.addEventListener("click", async () => {
      if (!confirm("Yakin ingin menghapus item yang dipilih?")) return;

      let body = new FormData();
      body.append("action", "remove_selected");

      try {
        await fetch("actions/handle_cart.php", { method: "POST", body });
        await updateCartView();
      } catch (error) {
        console.error("Gagal menghapus item:", error);
      }
    });
  }

  if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener("change", async (e) => {
      let body = new FormData();
      body.append("action", "toggle_select_all");
      body.append("checked", e.target.checked);

      try {
        await fetch("actions/handle_cart.php", { method: "POST", body });
        await updateCartView();
      } catch (error) {
        console.error("Gagal mengubah status semua item:", error);
      }
    });
  }

  // =========================
  // DETAIL BUKU MODAL (HOME)
  // =========================
  const featuredBooks = document.querySelector("#featured-books");
  if (featuredBooks) {
    featuredBooks.addEventListener("click", async function (e) {
      const card = e.target.closest(".book-card");
      if (!card || e.target.closest(".add-to-cart-btn")) return;

      const bookId = card.dataset.id;

      try {
        const response = await fetch(
          `actions/get_book_detail.php?id=${bookId}`,
        );
        const data = await response.json();

        if (!data.success) {
          showToast("Data buku tidak ditemukan.", false);
          return;
        }

        const book = data.book;
        modalBody.innerHTML = `
          <div class="flex flex-col md:flex-row gap-6 items-start text-slate-800">
            <div class="flex-shrink-0 mx-auto">
              <img src="${book.img_url}" alt="${book.title}" class="w-[200px] h-[300px] object-cover rounded-xl shadow-md" onerror="this.onerror=null;this.src='https://placehold.co/300x450/cccccc/ffffff?text=Gambar+Rusak';">
            </div>
            <div class="flex-1">
              <h2 class="text-2xl font-bold mb-1">${book.title}</h2>
              <p class="text-yellow-600 font-medium mb-3">${book.author}</p>
              <p class="text-indigo-600 text-3xl font-black mb-4">Rp ${Number(book.price).toLocaleString("id-ID")}</p>
              <div class="text-sm space-y-1 mb-4">
                <p><span class="font-semibold">Kondisi:</span> ${book.book_condition}</p>
                <p><span class="font-semibold">Kategori:</span> ${book.category}</p>
              </div>
              <button data-id="${book.id}" class="add-to-cart-btn w-full bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2.5 px-4 rounded-xl transition duration-300">
                <i class="fa-solid fa-cart-plus mr-2"></i>Tambah Ke Keranjang
              </button>
            </div>
          </div>
        `;

        if (modal) {
          modal.classList.remove("hidden");
          modal.classList.add("flex");
        }
      } catch (error) {
        console.error(error);
        showToast("Gagal mengambil detail buku.", false);
      }
    });
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }

  if (closeModalBtn) closeModalBtn.addEventListener("click", closeModal);
  if (modal) {
    modal.addEventListener("click", function (e) {
      if (e.target === modal) closeModal();
    });
  }
});
