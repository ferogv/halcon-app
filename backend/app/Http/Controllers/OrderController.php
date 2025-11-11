<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Order;
use App\OrderStatusHistory;
use App\Photo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(){ $this->middleware('auth')->except(['publicSearch']); }

    public function index()
    {
        $orders = Order::orderBy('created_at','desc')->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function create(){ return view('orders.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_number'=>'required|unique:orders|max:50',
            'customer_number'=>'required|max:50','customer_name'=>'required|max:150',
            'fiscal_data'=>'nullable|json','delivery_address'=>'required|max:255','notes'=>'nullable'
        ]);
        $data['created_by'] = auth()->id();
        $order = Order::create($data);
        OrderStatusHistory::create(['order_id'=>$order->id,'status'=>$order->status,'changed_by'=>auth()->id()]);
        return redirect()->route('orders.index')->with('success','Order created');
    }

    public function show(Order $order)
    {
        $order->load('photos','statusHistory');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order){ return view('orders.edit', compact('order')); }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['customer_name'=>'required|max:150','delivery_address'=>'required|max:255','notes'=>'nullable']);
        $order->update($data);
        return redirect()->route('orders.index')->with('success','Order updated');
    }

    public function changeStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status'=>'required|in:Ordered,In process,In route,Delivered']);
        DB::transaction(function() use ($order,$data){
            $order->status = $data['status'];
            if ($data['status']=='In route') $order->in_route_at = now();
            if ($data['status']=='Delivered') $order->delivered_at = now();
            $order->save();
            OrderStatusHistory::create(['order_id'=>$order->id,'status'=>$order->status,'changed_by'=>auth()->id()]);
        });
        return redirect()->back()->with('success','Status updated');
    }

    public function uploadPhoto(Request $request, Order $order)
    {
        $data = $request->validate(['photo'=>'required|image|max:5120','type'=>'required|in:load,delivery']);
        $path = $request->file('photo')->store('orders','public');
        Photo::create(['order_id'=>$order->id,'type'=>$data['type'],'url'=>'/storage/'.$path,'uploaded_by'=>auth()->id()]);
        return redirect()->back()->with('success','Photo uploaded');
    }

    public function destroy(Order $order)
    {
        $order->delete(); // soft delete
        return redirect()->route('orders.index')->with('success','Order archived');
    }

    public function trash()
    {
        $orders = Order::onlyTrashed()->orderBy('deleted_at','desc')->get();
        return view('orders.trash', compact('orders'));
    }

    public function restore($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();
        return redirect()->route('orders.trash')->with('success','Order restored');
    }

    public function forceDelete($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        foreach ($order->photos as $p) {
            if ($p->url) {
                $rel = str_replace('/storage/','',$p->url);
                Storage::disk('public')->delete($rel);
            }
        }
        $order->forceDelete();
        return redirect()->route('orders.trash')->with('success','Order permanently deleted');
    }
}
