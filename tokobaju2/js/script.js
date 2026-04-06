// Konfirmasi hapus
function konfirmasiHapus(url) {
    if (confirm("Yakin ingin menghapus data ini?")) {
        window.location.href = url;
    }
}

// Preview gambar sebelum upload
function previewGambar(input) {
    var preview = document.getElementById("preview-img");
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = "block";
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Hitung ulang total keranjang
function hitungTotal() {
    var total = 0;
    var baris = document.querySelectorAll(".baris-keranjang");

    for (var i = 0; i < baris.length; i++) {
        var harga = parseInt(baris[i].getAttribute("data-harga"));
        var qty   = parseInt(baris[i].querySelector(".input-qty").value);
        var sub   = harga * qty;

        baris[i].querySelector(".subtotal").innerText = "Rp " + sub.toLocaleString("id-ID");
        total += sub;
    }

    document.getElementById("grand-total").innerText = "Rp " + total.toLocaleString("id-ID");
}
