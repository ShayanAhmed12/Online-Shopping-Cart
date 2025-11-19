<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Categories;
use App\Models\Cart;
use App\Models\Orders;
use App\Models\OrderItems;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class FrontController extends Controller
{
    public function index()
    {
        

        $data = \DB::table('categories')
        ->select('*')
        ->join('products', 'categories.id', '=', 'products.cat_id')
        ->whereColumn('products.cat_id','=','categories.id')
        ->where('categories.category_status','=','Active')
        ->get();
        $categories = Categories::where('category_status','Active')->get();


        return view('index',compact('data','categories'));
    }
    public function shop()
    {

        $data = \DB::table('categories')
        ->select('*')
        ->join('products', 'categories.id', '=', 'products.cat_id')
        ->whereColumn('products.cat_id','=','categories.id')
        ->where('categories.category_status','=','Active')
        ->get();
        $categories = Categories::where('category_status','Active')->get();

        return view('shop',compact('data','categories'));
    }
    public function search(Request $request)
    {
        $categories = Categories::where('category_status','Active')->get();
        $search = $request->searchbar;

        $data = \DB::table('categories')
        ->select('*')
        ->join('products', 'categories.id', '=', 'products.cat_id')
        ->whereColumn('products.cat_id','=','categories.id')
        ->where('products.p_name','LIKE','%'.$search.'%')
        ->where('categories.category_status','=','Active')
        ->get();


        return view('search',compact('data','categories','search'));
    }
    public function viewcategory($id)
    {
        if(Categories::where('id',$id)->exists())
        {
            $categories = Categories::where('category_status','Active')->get();
            $category = Categories::where('id',$id)->first();
            $products = Products::where('cat_id',$category->id)->get();

            return view('products.category',compact('category','products','categories'));
        }
        else
        {
            return redirect(route('index'))->with('status',"Category does not exist.");
        }
    }
    public function viewproduct($categoryid,$productid)
    {
        if(Categories::where('id',$categoryid)->exists())
        {
            if(Products::where('id',$productid)->exists())
            {
                $categories = Categories::where('category_status','Active')->get();
                $category = Categories::where('id',$categoryid)->first();
                $products = Products::where('id',$productid)->first();

                $data = Products::where('products.cat_id','=',$products->cat_id)->get();

                return view('products.product',compact('category','products','categories','data'));
            }
            else
            {
                return redirect(route('index'))->with('status',"Product does not exist.");
            }
        }
        else
        {
            return redirect(route('index'))->with('status',"Category does not exist.");
        }
    }
    public function cart()
    {


        $categories = Categories::where('category_status','Active')->get();

        $carts = \DB::table('products')
        ->select('*')
        ->join('carts', 'products.id', '=', 'carts.prod_id')
        ->whereColumn('carts.prod_id','=','products.id')
        ->where('carts.user_id','=',Auth::user()->id)
        ->get();

        return view('cart',compact('categories','carts'));
    }
    public function deletecart($id)
    {

        Cart::find($id)->delete();

        return redirect(route('cart'))->with('msg_delete','Product Removed Successfully!');

    }
    public function addtocart(Request $request, $id)
    {
        $cart = new cart;
        $products = Products::find($id);

        $cart->user_id=Auth::user()->id;
        $cart->prod_id=$products->id;
        $cart->prod_qty=$request->prod_qty;

        $cart->save();

        return redirect()->back()->with('msg',"Product added to Cart.");
    }

    public function checkout()
    {
        if(Cart::where('user_id',Auth::user()->id)->count()<1)
        {
            return redirect(route('cart'))->with('msg_delete','You need to add items to cart first!');
        }
        else
        {
        $categories = Categories::where('category_status','Active')->get();

        $carts = \DB::table('products')
        ->select('*')
        ->join('carts', 'products.id', '=', 'carts.prod_id')
        ->whereColumn('carts.prod_id','=','products.id')
        ->where('carts.user_id','=',Auth::user()->id)
        ->get();

        return view('checkout',compact('categories','carts'));
        }
    }
    public function Savecheckout(Request $request)
    {

        $obj = new Orders();

        $obj->order_user = Auth::user()->id;
        $obj->order_status = '1';
        $obj->order_price = $request->order_price;
        $obj->order_first_name = $request->first_name;
        $obj->order_last_name = $request->last_name;
        $obj->order_address_1 = $request->address_1;
        $obj->order_address_2 = $request->address_2;
        $obj->order_city = $request->city;
        $obj->order_state = $request->state;
        $obj->order_zipcode = $request->zipcode;
        $obj->order_email = $request->email;
        $obj->order_phone = $request->phone;

        $obj->save();

        $o_id = $obj->id;

        $carts = \DB::table('products')
        ->select('*')
        ->join('carts', 'products.id', '=', 'carts.prod_id')
        ->whereColumn('carts.prod_id','=','products.id')
        ->where('carts.user_id','=',Auth::user()->id)
        ->get();
        foreach($carts as $c)
        {
            $data = new OrderItems();
            $products = Products::find($c->prod_id);

        $data->orderid = $obj->id;
        $data->product_id = $c->prod_id;
        $data->product_qty = $c->prod_qty;

        $products->stock = $c->stock - $c->prod_qty;

        $products->save();
        $data->save();

        }

        Cart::where('user_id',Auth::user()->id)->delete();
        Session::put('o_id', $o_id);

        return redirect()->route('payment')->with('alert_success','Your order has been placed successfully! Please Select a Payment method to continue!');

    }
    public function payment()
    {

        if(Session::get('o_id')!=null)
        {

        $categories = Categories::where('category_status','Active')->get();

        return view('payment',compact('categories'));
        }
        else
        {
            return redirect()->route('index');
        }
    }

    public function Savepayment(Request $request)
    {
        if (Session::get('o_id') != null) {

            $obj = new Payments();

            
            if ($request->payment_type == 'CC') {
                $obj->payment_orderid = Session::get('o_id');
                $obj->payment_type = $request->payment_type;
                $obj->payment_cc_num = $request->payment_cc_num;
                $obj->payment_cc_name = $request->payment_cc_name;
                $obj->payment_cc_expdate = $request->payment_cc_expdate;
                $obj->payment_cc_cvv = $request->payment_cc_cvv;
            }
            elseif(($request->payment_type == 'COD'))
            {
                $obj->payment_orderid = Session::get('o_id');
                $obj->payment_type = $request->payment_type;
            }
            else
            {
                return redirect()->route('payment')->with('alert_danger','An Error Occured when sending payment.');
            }

            $obj->save();

            $orders = Orders::find(Session::get('o_id'));

            $orders->order_payment = $request->payment_type;
            $orders->order_status = '2';

            $orders->save();

            Session::forget('o_id');



            return redirect(route('index'))->with('alert_success','Your order payment has been set successfully!');
        }
        else
        {
            return redirect()->route('index');
        }
    }
}
