const tambahButtons = document.querySelectorAll(".tambah-btn");
const batalkanButtons = document.querySelectorAll(".batalkan-btn");

tambahButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    Swal.fire({
      icon: "info",
      title: "Produk sudah ada di keranjang!",
      text: "Produk yang kamu pilih sudah ada dalam keranjang!",
      confirmButtonColor: "#ff69b4",
    });
  });
});

batalkanButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    Swal.fire({
      title: "Apakah kamu yakin akan menghapus produk ini?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#f06292",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal",
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire("Dihapus!", "Produk berhasil dihapus.", "success");
      }
    });
  });
});
