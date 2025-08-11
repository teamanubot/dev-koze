<script>
        function startPayment(productId) {
            const userName = '{{ Auth::guard('akun')->user()->name }}';
            const userEmail = '{{ Auth::guard('akun')->user()->email }}';
            const userPhone = '{{ Auth::guard('akun')->user()->whatsapp_number }}';

            fetch('{{ route('midtrans.token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        name: userName,
                        email: userEmail,
                        phone: userPhone
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.token) {
                        snap.pay(data.token, {
                            onSuccess: function(result) {
                                axios.post('{{ route('midtrans.success') }}', {
                                        product_id: productId,
                                        midtrans_result: JSON.parse(JSON.stringify(
                                            result)) // <-- ini kuncinya
                                    })
                                    .then(res => {
                                        window.location.href =
                                        '{{ route('cek-status') }}'; // 🔁 Redirect ke halaman cek status
                                    })
                                    .catch(error => {
                                        console.error(error);
                                        alert("Gagal menyimpan data. Silakan hubungi admin.");
                                    });
                            },
                            onPending: function(result) {
                                alert('Transaksi belum selesai.');
                            },
                            onError: function(result) {
                                alert('Terjadi kesalahan saat memproses pembayaran.');
                            }
                        });
                    } else {
                        alert(data.error || 'Gagal mendapatkan token Midtrans');
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Gagal terhubung ke server.');
                });
        }
    </script>