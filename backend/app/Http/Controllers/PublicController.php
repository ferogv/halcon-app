<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Order;

class PublicController extends Controller
{
    public function search(Request $request)
    {
        $invoice = $request->get('invoice');
        $order = null;
        if ($invoice) {
            $order = Order::with('photos')->where('invoice_number',$invoice)->first();
        }
        return view('public.search', compact('order'));
    }
}
