<?php
namespace App;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['order_id','type','url','uploaded_by','uploaded_at'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class,'uploaded_by');
    }
}
