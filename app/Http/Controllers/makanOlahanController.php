<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\produk;
use App\Models\umkmModel;
use App\Models\transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class makanOlahanController extends Controller
{
    public function index(Request $request){
        $id = $request->route('id');
        $url = "/manageUmkm/MakananOlahan/";
        $produk =""  ;
        $produks = Produk::where('Umkm_id', $id)->get();
        
        if (request('week')) {
            $weekNumber = $request->week;
           
    
            // Fetch sales data with the associated product for the specified week
            $sales = Transaction::with('produk')
                ->where('Umkm_id', $id)
                ->whereBetween('created_at', $this->getWeekDateRange($weekNumber))
                ->paginate(10);
        } else {
            // If "search" parameter is not provided, fetch sales data without filtering
            $sales = Transaction::with('produk')
                ->where('Umkm_id', $id)
                ->paginate(10);
        }
        $salesForChart = Transaction::with('produk')
                ->select(DB::raw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(ammount) as total'))
                ->where('Umkm_id', $id)
                ->groupBy('year', 'month')
                ->get();
        $uniqueYearsCount = $salesForChart->groupBy('year');
        return view('umkmManage.makanan', compact('id', 'produks', 'sales','salesForChart','uniqueYearsCount','url','produk'));
        
    }
    private function getWeekDateRange($weekNumber)
{
    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth   = Carbon::now()->endOfMonth();

    switch ($weekNumber) {
        case 1:
            $startDate = $startOfMonth;
            $endDate   = $startOfMonth->copy()->addDays(6);
            break;
        case 2:
            $startDate = $startOfMonth->copy()->addDays(7);
            $endDate   = $startOfMonth->copy()->addDays(13);
            break;
        case 3:
            $startDate = $startOfMonth->copy()->addDays(14);
            $endDate   = $startOfMonth->copy()->addDays(20);
            break;
        case 4:
            $startDate = $startOfMonth->copy()->addDays(21);
            $endDate   = $endOfMonth;
            break;
        default:
            $startDate = $startOfMonth;
            $endDate   = $endOfMonth;
            break;
    }

    return [$startDate, $endDate];
}

    public function addProduct(Request $request, umkmModel $id){
        
        $validated = $request->validate([
            'Nama_produk' => 'required',
            'harga' => 'required',
            'kode_barang'=>'required' 
        ]);

        $validated['Umkm_id'] = $id->id;
        produk::create($validated);
        
        return redirect()->back()->with('message', 'succsess add');


        
        
    }
    public function addSale(Request $request, umkmModel $id){
        $validated = $request->validate([
            'Produk_id' => 'required',
            'jumlah' => 'required',
            'ammount'=>'required' 
        ]);

        $validated['Umkm_id'] = $id->id;
        transaction::create($validated);
        return redirect()->back()->with('message', 'succsess add');



    }
    public function editProduct(Request $request, umkmModel $id){
        $validated = $request->validate([
            'Nama_produk' => 'required',
            'harga' => 'required',
            'kode_barang'=>'required',
        ]); 
        $produk = $request->produk;
        Produk::where('id', $produk) // Assuming $id is the ID of the record you want to update
        ->update($validated);
        return redirect()->back()->with('message', 'succsess Update');

    }

    public function destroyProduct($id)
{
    $produk = Produk::findOrFail($id);

    // Hapus semua transaksi terkait produk
    $produk->transaction()->delete();

    // Hapus produk
    $produk->delete();

    return redirect()->back()->with('message', 'Produk & Transaksi berhasil dihapus!');
}
    public function editProductPenjualan(Request $request, $id)
{
    // Validasi input
    $validated = $request->validate([
        'Produk_id' => 'required',
        'jumlah'    => 'required|integer',
        'ammount'   => 'required|numeric',
        'sale_id'   => 'required',
        'date'      => 'required'
    ]);

    // Cari penjualan berdasarkan ID
    $sales = transaction::findOrFail($request->sale_id);

    // Update data
    $sales->update([
        'Produk_id'     => $validated['Produk_id'],
        'jumlah'        => $validated['jumlah'],
        'ammount'       => $validated['ammount'],
        'created_at'    => $validated['date']
    ]);

    return redirect()->back()->with('message', 'Penjualan berhasil diperbarui!');
}

public function destroySale($id, $sale)
{
    $data = transaction::findOrFail($sale); // Cari penjualan berdasarkan ID
    $data->delete(); // Hapus data
    return redirect()->back()->with('message', 'Penjualan berhasil dihapus!');
}



}
