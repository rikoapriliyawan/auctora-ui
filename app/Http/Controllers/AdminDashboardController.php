<?php
namespace App\Http\Controllers;
use App\Services\ApiClient;
class AdminDashboardController extends Controller
{
    public function index(ApiClient $api)
    {
        $serviceErrors=[];
        $get=function($service,$path) use ($api,&$serviceErrors) {
            $r=$api->panggil($service,'GET',$path);
            if($r['status']!==200){$serviceErrors[$service]=ApiClient::pesanGalat($r);return null;}
            return $r['data']['data'] ?? [];
        };
        $orders=$get('pesanan','/pesanan');
        $payments=$get('pembayaran','/pembayaran');
        $catalog=$get('stok','/admin/katalog');
        $confirmed=$payments===null?null:collect($payments)->where('status','dikonfirmasi');
        $products=$catalog===null?null:collect($catalog['produk']??[]);
        $stock=$catalog===null?null:collect($catalog['barang']??[]);
        $pending=$orders===null?null:collect($orders)->where('status','menunggu_pembayaran');
        $low=$stock?->filter(fn($b)=>(int)$b['stok']<=5)->sortBy('stok')->take(8);
        $sync=$orders===null||$confirmed===null?null:$pending->whereIn('id',$confirmed->pluck('pesanan_id'))->count();
        return view('admin.dashboard',compact('serviceErrors','orders','confirmed','products','stock','pending','low','sync'));
    }
}
