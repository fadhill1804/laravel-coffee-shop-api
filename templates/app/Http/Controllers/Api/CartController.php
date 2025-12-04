<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $r)
    {
        $data = $r->validate([
            'product_id'=>'required|exists:products,id',
            'qty'=>'nullable|integer|min:1'
        ]);
        $user = $r->user();
        $qty = $data['qty'] ?? 1;
        $item = CartItem::where('user_id',$user->id)->where('product_id',$data['product_id'])->first();
        if ($item) {
            $item->qty += $qty;
            $item->save();
        } else {
            $item = CartItem::create([
                'user_id'=>$user->id,
                'product_id'=>$data['product_id'],
                'qty'=>$qty
            ]);
        }
        $item->load('product');
        return response()->json($item);
    }

    public function list(Request $r)
    {
        $items = CartItem::with('product')->where('user_id',$r->user()->id)->get()->map(function($i){
            $i->subtotal = $i->qty * $i->product->price;
            return $i;
        });
        return response()->json($items);
    }

    public function updateQty(Request $r, $id)
    {
        $data = $r->validate(['qty'=>'required|integer|min:1']);
        $item = CartItem::where('id',$id)->where('user_id',$r->user()->id)->firstOrFail();
        $item->qty = $data['qty'];
        $item->save();
        return response()->json($item);
    }

    public function deleteItem(Request $r, $id)
    {
        $item = CartItem::where('id',$id)->where('user_id',$r->user()->id)->firstOrFail();
        $item->delete();
        return response()->json(['message'=>'Removed']);
    }
}
