<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $r)
    {
        $r->validate(['payment_method'=>'required|string']);
        $user = $r->user();
        $cart = CartItem::with('product')->where('user_id',$user->id)->get();
        if ($cart->isEmpty()) {
            return response()->json(['message'=>'Cart empty'], 422);
        }
        DB::beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $c) {
                $total += $c->qty * $c->product->price;
            }
            $order = Order::create([
                'user_id'=>$user->id,
                'total'=>$total,
                'payment_method'=>$r->payment_method,
                'status'=>'pending'
            ]);
            foreach ($cart as $c) {
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$c->product_id,
                    'qty'=>$c->qty,
                    'price'=>$c->product->price
                ]);
            }
            CartItem::where('user_id',$user->id)->delete();
            DB::commit();
            return response()->json(['order'=>$order],201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message'=>'Checkout failed','error'=>$e->getMessage()],500);
        }
    }
}
