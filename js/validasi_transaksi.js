function validasiTransaksi() {
    const produk = document.getElementById("id_produk").ariaValueMax;
    const jumlah = document.getElementById("jumlah").value;

    if (!produk) {
        alert("produk wajib dipilih!");
        return false;
    }

    if (jumlah === "" || number(jumlah) <= 0) {
        alert("jumlah tidak boleh kosong atau nol!");
        return false;
    }

    return true;
}