<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Order;
use App\OrderStatusHistory;
use App\Photo;
use App\User;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $creator = User::where('email','alice.sales@halcon.local')->first();

        $orders = [
            ['INV-1004','CUST-004','Constructora Norte','{"rfc":"NORT123456"}','Calle 10 101',null,'Delivered'],
            ['INV-1003','CUST-003','Grupo Riviera','{"rfc":"RIV123456"}','Av. Tulum 789',null,'In route'],
            ['INV-1001','CUST-001','Constructora Maya','{"rfc":"MAYA123456"}','Av. Kukulkan 123',null,'Ordered'],
        ];

        foreach ($orders as $o) {
            $order = Order::firstOrCreate(['invoice_number'=>$o[0]],[
                'customer_number'=>$o[1],'customer_name'=>$o[2],'fiscal_data'=>$o[3],
                'delivery_address'=>$o[4],'notes'=>$o[5],'status'=>$o[6],'created_by'=>$creator->id ?? null
            ]);
            OrderStatusHistory::firstOrCreate(['order_id'=>$order->id,'status'=>$order->status,'changed_by'=>$creator->id ?? null]);
        }

        $order4 = Order::where('invoice_number','INV-1004')->first();
        if ($order4) Photo::firstOrCreate(['order_id'=>$order4->id,'type'=>'delivery','url'=>'/storage/orders/INV-1004-delivery.jpg','uploaded_by'=>$creator->id ?? null]);

        $order3 = Order::where('invoice_number','INV-1003')->first();
        if ($order3) Photo::firstOrCreate(['order_id'=>$order3->id,'type'=>'load','url'=>'/storage/orders/INV-1003-load.jpg','uploaded_by'=>$creator->id ?? null]);
    }
}
