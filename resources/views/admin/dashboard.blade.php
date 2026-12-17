@extends('layout')
@section('judul','Dashboard')
@section('isi')
<div class="admin-heading"><div><small>RINGKASAN TOKO</small><h1>Dashboard</h1><p class="redup">Data aktual dari layanan Auctora · seluruh periode</p></div><a class="tombol" href="/toko">Lihat toko ↗</a></div>
@foreach($serviceErrors as $layanan=>$pesan)<div class="notif galat">{{ ucfirst($layanan) }}: {{ $pesan }}</div>@endforeach
<div class="metric-grid">
<div class="kartu metric"><small>Pembayaran dikonfirmasi</small><strong>{{ $confirmed===null?'—':'Rp '.number_format($confirmed->sum('nominal'),0,',','.') }}</strong><span>Nominal bruto, termasuk ongkir</span></div>
<div class="kartu metric"><small>Total pesanan</small><strong>{{ $orders===null?'—':count($orders) }}</strong><span>Online dan POS, termasuk dibatalkan</span></div>
<div class="kartu metric"><small>Menunggu pembayaran (online)</small><strong>{{ $pending===null?'—':$pending->count() }}</strong><span>Termasuk status yang belum sinkron</span></div>
<div class="kartu metric"><small>Produk aktif</small><strong>{{ $products===null?'—':$products->where('aktif',true)->count() }}</strong><span>Katalog toko online</span></div>
</div>
@if($sync!==null && $sync>0)<div class="notif galat">{{ $sync }} pesanan memiliki pembayaran dikonfirmasi tetapi status masih menunggu pembayaran. Periksa sinkronisasi RabbitMQ.</div>@endif
<div class="dashboard-grid"><section class="kartu"><h2>Pesanan terbaru</h2><div class="table-scroll"><table><thead><tr><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse(array_slice($orders??[],0,8) as $p)<tr><td>{{ $p['nama_pelanggan']??'—' }}</td><td>Rp {{ number_format($p['total'],0,',','.') }}</td><td>{{ str_replace('_',' ',$p['status']??'POS') }}</td><td><a href="{{ route('transaksi.show',$p['id']) }}">Detail</a></td></tr>@empty<tr><td colspan="4">{{ $orders===null?'Data tidak tersedia':'Belum ada pesanan' }}</td></tr>@endforelse
</tbody></table></div><p><a href="/transaksi">Lihat semua transaksi →</a></p></section>
<section class="kartu"><h2>Stok rendah</h2><p class="redup">SKU dengan stok ≤ 5, termasuk barang POS lama.</p>@forelse($low??[] as $b)<p class="stock-row"><span>{{ $b['nama'] }}</span><strong>{{ $b['stok'] }} pcs</strong></p>@empty<p>{{ $stock===null?'Data tidak tersedia':'Tidak ada SKU stok rendah' }}</p>@endforelse<p><a href="/stok">Kelola stok →</a></p></section></div>
@endsection
