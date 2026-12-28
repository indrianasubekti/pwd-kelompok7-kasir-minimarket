function validasiProduk() {
    const nama = document.getElementById("nama_produk").value.trim();
    const harga = document.getElementById("harga").value;
    const stok = document.getElementById("stok").value;

    if (nama === "") {
        alert("Nama produk wajib diisi!");
        return false;
    }

    if (harga === "" || Number(harga) < 0) {
        alert("Harga tidak boleh kosong atau negatif!");
        return false;
    }

    if (stok === "" || Number(stok) < 0) {
        alert("Stok tidak boleh kosong atau negatif!");
        return false;
    }

    return true;
} 