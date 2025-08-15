<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="front/js/scripts.js"></script>
<!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
<!-- * *                               SB Forms JS                               * *-->
<!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
<!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
<script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>4

<script>
    function updateDateTime() {
        const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
        const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        const now = new Date();
        const dayName = days[now.getDay()];
        const date = String(now.getDate()).padStart(2, '0');
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        const formatted = `${dayName}, ${date} ${monthName} ${year} <br> ${hours} : ${minutes} : ${seconds}`;

        document.getElementById('datetime-display').innerHTML = formatted;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000); // update setiap 1 detik
</script>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-sewa').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const kamarId = btn.dataset.kamarId;
                const name = btn.dataset.nama;
                const email = btn.dataset.email;
                const nomor = btn.dataset.nomor;

                fetch("{{ route('midtrans.token') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            kamar_id: kamarId,
                            name: name,
                            email: email,
                            nomor: nomor
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.token) {
                            snap.pay(data.token, {
                                onSuccess: function(result) {
                                    fetch("{{ route('midtrans.success') }}", {
                                            method: "POST",
                                            headers: {
                                                "Content-Type": "application/json",
                                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                            },
                                            body: JSON.stringify({
                                                kamar_id: kamarId,
                                                midtrans_result: result
                                            })
                                        })
                                        .then(res => res.json())
                                        .then(response => {
                                            if (response.status ===
                                                'success') {
                                                alert(
                                                    'Pembayaran berhasil!');
                                                window.location.reload();
                                            } else {
                                                alert(
                                                    'Terjadi kesalahan saat menyimpan data.');
                                            }
                                        });
                                },
                                onPending: function(result) {
                                    alert("Menunggu pembayaran.");
                                },
                                onError: function(result) {
                                    alert("Pembayaran gagal.");
                                },
                                onClose: function() {
                                    alert("Transaksi dibatalkan.");
                                }
                            });
                        } else {
                            alert('Gagal mendapatkan Snap Token.');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert("Terjadi kesalahan koneksi.");
                    });
            });
        });
    });
</script>
