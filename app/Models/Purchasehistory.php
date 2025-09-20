<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchasehistory extends Model
{
    protected $primaryKey = 'purchasehistoryid';
    protected $table='tblpurchasehistory';
    public $timestamps=false;
    protected $fillable=['userid','documentid','paymentpoints','purchased_at'];
    protected $casts = [
        'purchased_at' => 'datetime',
    ];
    public function document(){
        return $this->belongsTo(Document::class,'documentid','documentid');
    }
    public function user(){
        return $this->belongsTo(User::class,'userid','userid');
    }
}
