<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\Products;
use App\Models\Categories;

class UserController extends Controller
{
    public function dashboard()
    {

        $categories = Categories::where('category_status','Active')->get();


        return view('user.dashboard',compact('categories'));
    }  
    public function userorders()
    {

        $categories = Categories::where('category_status','Active')->get();

        $orders = Orders::where('order_user',Auth::user()->id)->orderBy('created_at', 'desc')->get();

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->whereColumn('order_items.orderid','=','orders.id')
        ->get();



        return view('user.userorders',compact('categories','items','orders'));
    }

    public function userorders_payment(Request $request)
    {
        $o_id = $request->order_id;

        Session::put('o_id', $o_id);

        return redirect(route('payment'));

    }
    public function userorderdetails($id)
    {
        $categories = Categories::where('category_status','Active')->get();


        $orders = Orders::find($id);

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->where('order_items.orderid','=',$id)
        ->get();

        $payments = Payments::where('payment_orderid',$id)->first();

        return view('user.userorderdetails',compact('orders','items','payments','categories'));
    }
    public function saveuserorderdetails(Request $request, $id)
    {

        $obj = Orders::find($id);
        
        $obj->order_status = $request->order_status;

        $obj->save();

        return redirect(route('userorders'))->with('alert_danger','Order #'.$id.' Has been Cancelled!');

    }
    
}
