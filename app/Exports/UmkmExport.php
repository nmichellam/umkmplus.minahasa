<?php

namespace App\Exports;

use App\Models\UmkmModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UmkmExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return UmkmModel::all([
            'Nama_umkm','pemilik','alamat','no1','no2','NIB','NPWP','waktu_berdiri','jenis',
            'Pirt','bpom','halal','merek','hak_cipta','email','website','fb','ig','tokped','shopee','bukalapak',
            'Asset','omset','tenagaL','tenagaP','desa','kab','prov','nas','exp','kapasitas'
        ]);
    }

    public function headings(): array
    {
        return [
            'Nama UMKM',
            'Pemilik',
            'Alamat',
            'No Telp 1',
            'No Telp 2',
            'NIB',
            'NPWP',
            'Waktu Berdiri',
            'Jenis Usaha',
            'NO P.IRT',
            'NO BPOM',
            'NO Sertifikat Halal',
            'NO Hak Merek',
            'NO Hak Cipta',
            'Email',
            'Website',
            'Facebook',
            'Instagram',
            'Tokopedia',
            'Shopee',
            'Bukalapak',
            'Asset',
            'Omset Bulanan',
            'Pegawai Laki-laki',
            'Pegawai Perempuan',
            'Desa',
            'Kota',
            'Provinsi',
            'Nasional',
            'Export',
            'Kapasitas Produksi Per Hari'
            // 'No Telpon',
            // 'Jenis Usaha',
            // 'Modal',
            // 'Created At',
            // 'Updated At'
        ];
    }
}
