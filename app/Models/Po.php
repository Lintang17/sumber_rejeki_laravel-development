<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Po extends Model
{
    use SoftDeletes;

    protected $table = 'po';

    protected $fillable = [

        'kode_po',
        'tanggal',
        'customer',
        'no_hp',
        'alamat',
        'estimasi_awal',
        'estimasi_akhir',
        'keterangan',
        'status',
        'tanggal_dikirim',
        'tanggal_selesai',
        'total',
        'ongkir',
        'dp',
        'sisa_pembayaran',
        'status_pembayaran',
        'metode_pembayaran'
    ];

    public function detail()
    {
        return $this->hasMany(PoDetail::class, 'po_id');
    }
}