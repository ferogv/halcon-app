<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number','customer_number','customer_name','fiscal_data',
        'delivery_address','notes','ordered_at','status','created_by'
    ];

    protected $casts = ['fiscal_data'=>'array','ordered_at'=>'datetime'];

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class,'order_id');
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}
