// array untuk menyimpan produk di keranjang
let keranjang = [];

// fungsi untuk filter produk berdasarkan kategori yg dipilih
function filterProducts(kategori) {
  // filter produk dengan delay
  setTimeout(() => {
    const productItems = document.querySelectorAll(".product-item");

    productItems.forEach((item) => {
      const itemKategori = item.getAttribute("data-kategori");

      // logika tampilkan atau sembunyikan
      if (kategori === "Semua" || itemKategori === kategori) {
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });
  }, 300);
}

// fungsi untuk menambah produk ke keranjang
function tambahKeKeranjang(nama, harga, image) {
  // mengecek apakah produk sudah ada di keranjang
  const produkSudahAda = keranjang.some((item) => item.nama === nama);

  if (produkSudahAda) {
    Swal.fire({
      icon: "info",
      title: "Produk Sudah Ada",
      text: "Produk yang kamu pilih sudah ada dalam keranjang!",
      confirmButtonColor: "#4b847d",
    });
    return;
  }

  // menambahkan produk ke array keranjang
  keranjang.push({
    nama: nama,
    harga: harga,
    image: image,
  });

  // mengupdate tampilan keranjang
  tampilkanKeranjang();

  // menampilkan notifikasi sukses(untuk lebih mudah agar tau kalau udh ada produk yg ditambah)
  Swal.fire({
    icon: "success",
    title: "Berhasil",
    text: `${nama} ditambahkan ke keranjang!`,
    timer: 1500,
    showConfirmButton: false,
    confirmButtonColor: "#4b847d",
  });
}

// fungsi untuk menampilkan keranjang
function tampilkanKeranjang() {
  const keranjangContainer = document.getElementById("keranjangContainer");
  keranjangContainer.innerHTML = "";

  if (keranjang.length === 0) {
    keranjangContainer.innerHTML =
      '<p class="text-muted">Keranjang belanja kosong</p>';
    return;
  }

  // loop untuk menampilkan setiap item
  keranjang.forEach((produk, index) => {
    // memuat elemen item keranjang
    const itemDiv = document.createElement("div");
    itemDiv.className = "keranjang-item mb-3 p-3 border-light-green rounded";
    itemDiv.innerHTML = `
      <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-grow-1">
          <img src="${produk.image}" alt="${produk.nama}" class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
          <div>
            <p class="mb-1"><strong>${produk.nama}</strong></p>
          </div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <p class="mb-0 text-success fw-bold">${produk.harga}</p>
          <button class="btn btn-danger btn-sm" onclick="hapusFromKeranjang(${index})">Batalkan</button>
        </div>
      </div>
    `;
    keranjangContainer.appendChild(itemDiv);
  });
}

// fungsi untuk menghapus produk dari keranjang
function hapusFromKeranjang(index) {
  const namaItem = keranjang[index].nama;

  // menampilkan konfirmasi menggunakan SweetAlert2
  Swal.fire({
    title: "Apakah kamu yakin?",
    text: `Akan menghapus ${namaItem} dari keranjang`,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#4b847d",
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal",
  }).then((result) => {
    if (result.isConfirmed) {
      // menghapus dari array
      keranjang.splice(index, 1);
      // mengpdate tampilan
      tampilkanKeranjang();

      // menampilkan notifikasi sukses
      Swal.fire({
        icon: "success",
        title: "Dihapus",
        text: `${namaItem} telah dihapus dari keranjang`,
        timer: 1500,
        showConfirmButton: false,
        confirmButtonColor: "#4b847d",
      });
    }
  });
}

// menginisialisasi keranjang saat halaman dimuat
document.addEventListener("DOMContentLoaded", function () {
  tampilkanKeranjang();
});
