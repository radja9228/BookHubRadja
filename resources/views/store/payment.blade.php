  @extends('layouts.store')

  @section('title', 'Selesaikan Pembayaran — BookHub')

  @section('content')
    <div class="container" style="padding-top:48px; text-align: center; max-width: 600px;">
      <div class="form-card" style="padding: 32px;">
        <h2>Pesanan Berhasil Dibuat!</h2>
        <p style="color: #666; margin-top: 8px;">Nomor Pesanan: <strong>{{ $order->id }}</strong></p>
        <p style="margin: 20px 0;">Total yang harus dibayar: <strong style="font-size: 1.2rem; color: #2b7a78;">{{ format_idr($order->total) }}</strong></p>

        <button id="pay-button" class="btn btn-primary btn-lg btn-block" style="margin-top: 24px;">Bayar Sekarang</button>
      </div>
    </div>

    <!-- Tambahkan Script Midtrans Snap -->
    {{-- Gunakan https://app.midtrans.com/snap/snap.js untuk mode Production --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script type="text/javascript">
      document.getElementById('pay-button').onclick = function () {
        // Panggil snap.pay dengan Snap Token yang dikirim dari controller
        window.snap.pay('{{ $snapToken }}', {
          onSuccess: function (result) {
            alert("Pembayaran berhasil!");
            console.log(result);
            window.location.href = "{{ route('books.index') }}"; // Arahkan ke halaman sukses / riwayat pesanan
          },
          onPending: function (result) {
            alert("Menunggu pembayaran Anda!");
            console.log(result);
            window.location.href = "{{ route('books.index') }}";
          },
          onError: function (result) {
            alert("Pembayaran gagal!");
            console.log(result);
          },
          onClose: function () {
            alert('Anda menutup popup tanpa menyelesaikan pembayaran');
          }
        });
      };
    </script>
  @endsection