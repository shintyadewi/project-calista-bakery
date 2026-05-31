document.addEventListener("DOMContentLoaded", () => {

    const btn = document.getElementById("btnPesan");
    const rekeningBox = document.getElementById("rekeningBox");

    // tampilkan rekening jika transfer
    document.addEventListener("change", function(e){

        if(e.target.name === "metode"){

            rekeningBox.style.display =
                e.target.value === "Transfer"
                ? "block"
                : "none";
        }
    });

    // format rupiah
    function rupiah(angka){
        return "Rp" + Number(angka).toLocaleString("id-ID");
    }

    // tombol pesan
    btn.addEventListener("click", function () {

        const nama = document.getElementById("nama").value.trim();
        const wa = document.getElementById("wa").value.trim();
        const tanggal = document.getElementById("tanggal_ambil").value;
        const metodeEl = document.querySelector('input[name="metode"]:checked');

        // validasi form
        if (!nama || !wa || !metodeEl || !tanggal) {

            alert("Lengkapi data dulu!");
            return;
        }

        const metode = metodeEl.value;

        let total = 0;

        let pesan = `*PESANAN BARU*\n\n`;

        pesan += `Nama: *${nama}${isMember ? " (MEMBER)" : ""}*\n`;
        pesan += `WA: ${wa}\n`;
        pesan += `Tanggal Ambil: ${tanggal}\n`;
        pesan += `Metode: ${metode}\n`;

if(metode === "Transfer"){
    pesan += ` Transfer BCA\n`;
    pesan += `No Rek: 0241547913\n`;
    pesan += `a/n Calista Bakery\n`;
}

pesan += `\n`;

        daftarPesanan.forEach(item => {

            let sub = item.jumlah * item.harga;

            total += sub;

            pesan += `- ${item.menu} (${item.jumlah} x ${rupiah(item.harga)}) = ${rupiah(sub)}\n`;
        });

        let dp = total * 0.5;

        pesan += `\n*TOTAL: ${rupiah(total)}*`;
        pesan += `\n*DP (50%): ${rupiah(dp)}*`;
        pesan += `\n*Sisa Bayar: ${rupiah(total - dp)}*`;
        pesan += `\n\n*Note: Transaksi melalui cash atau transfer tetap ada DP 50%*`;

        // simpan database
        fetch("simpan_pesanan.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                nama: nama,
                wa: wa,
                metode: metode,
                total: total,
                tanggal_ambil: tanggal,
                items: daftarPesanan
            })
        })

        .then(res => res.text())

        .then(res => {

            try {

                let json = JSON.parse(res);

                if (json.status === "success") {

                    window.open(
                        `https://wa.me/6282338830121?text=${encodeURIComponent(pesan)}`,
                        "_blank"
                    );

                    alert("Pesanan berhasil!");

                    document.getElementById("formPesan").reset();

                } else {

                    alert("ERROR: " + json.error);
                }

            } catch {

                alert("Server error!");
            }
        })

        .catch(() => {

            alert("Gagal koneksi ke server");
        });

    });

});