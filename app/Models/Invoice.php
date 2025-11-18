<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [

    ];
    public function invoicedetail(){
        return $this->hasMany(InvoiceDetail::class,'invoices_id');
    }
    public function member(){
        return $this->belongsTo(Member::class,'members_id');
    }
      public function product(){
        return $this->belongsTo(Product::class,'products_id');
    }
}
