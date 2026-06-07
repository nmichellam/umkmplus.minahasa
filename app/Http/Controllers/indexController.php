<?php

namespace App\Http\Controllers;

use App\Models\hewan;
use App\Models\produk;
use App\Models\produkPertanian;
use App\Models\umkmModel;

use Illuminate\Http\Request;

class indexController extends Controller
{
    public function index(){
        $maknan = umkmModel::where('jenis','Makanan Olahan')->count();
        $Peternakan = umkmModel::where('jenis','Peternakan')->count();
        $Pertanian = umkmModel::where('jenis','Pertanian')->count();
        $produkMakan = produk::all()->count();
        $produkPertanian = produkPertanian::all()->count();
        $hewan = hewan::all()->count();
        $umkms = umkmModel::all();
        


        
       
        return view('admin.index',compact('maknan','Peternakan','Pertanian',
        'produkMakan','produkPertanian','hewan','umkms'));
    }
    public function makananolahan()
    {
        $maknan = umkmModel::where('jenis','Makanan Olahan')->count();
        $Peternakan = umkmModel::where('jenis','Peternakan')->count();
        $Pertanian = umkmModel::where('jenis','Pertanian')->count();
        $produkMakan = produk::all()->count();
        $produkPertanian = produkPertanian::all()->count();
        $hewan = hewan::all()->count();


        $umkms = umkmModel::where('jenis','Makanan Olahan')->get();

        return view('admin.index',compact('maknan','Peternakan','Pertanian',
        'produkMakan','produkPertanian','hewan','umkms'));
    }
    public function pertanian()
    {
        $maknan = umkmModel::where('jenis','Makanan Olahan')->count();
        $Peternakan = umkmModel::where('jenis','Peternakan')->count();
        $Pertanian = umkmModel::where('jenis','Pertanian')->count();
        $produkMakan = produk::all()->count();
        $produkPertanian = produkPertanian::all()->count();
        $hewan = hewan::all()->count();


        $umkms = umkmModel::where('jenis','Pertanian')->get();

        return view('admin.index',compact('maknan','Peternakan','Pertanian',
        'produkMakan','produkPertanian','hewan','umkms'));
    }
    public function peternakan()
    {
        $maknan = umkmModel::where('jenis','Makanan Olahan')->count();
        $Peternakan = umkmModel::where('jenis','Peternakan')->count();
        $Pertanian = umkmModel::where('jenis','Pertanian')->count();
        $produkMakan = produk::all()->count();
        $produkPertanian = produkPertanian::all()->count();
        $hewan = hewan::all()->count();


        $umkms = umkmModel::where('jenis','Peternakan')->get();

        return view('admin.index',compact('maknan','Peternakan','Pertanian',
        'produkMakan','produkPertanian','hewan','umkms'));
    }
}
