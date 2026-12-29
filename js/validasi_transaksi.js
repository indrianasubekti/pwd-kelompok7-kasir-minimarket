function validasiTransaksi() {
    var selectProduk = document.getElementById("id_produk");
    var produk = selectProduk.value;
    var jumlahInput = document.getElementById("jumlah").value;
    var jumlah = parseInt(jumlahInput, 10);

    if (produk === "") {
        alert("Produk wajib dipilih terlebih dahulu.");
        return false;
    }

    if (jumlahInput === "" || isNaN(jumlah) || jumlah <= 0) {
        alert("Jumlah tidak boleh kosong atau nol.");
        return false;
    }

    var stok = parseInt(selectProduk.options[selectProduk.selectedIndex].getAttribute("data-stok"), 10);
    if (jumlah > stok) {
        alert("Jumlah melebihi stok tersedia (" + stok + ").");
        return false;
    }

    return true;
}