<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Orders;
use App\Models\OrderItems;
use App\Models\Products;
use App\Models\Categories;
use App\Models\Users;
use App\Models\Payments;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orderscount = Orders::count();
        $userscount = User::count();
        $productscount = Products::count();
        $categorycount = Categories::count();

        $ordersdata = Orders::where('order_status','<',4)->where('order_status','>',0)->count();
        $usersdata = User::where('role','>',0)->count();
        $productsdata = Products::where('stock','<',1)->count();
        $categorydata = Categories::where('category_status','=','Inactive')->count();


        return view('admin.dashboard',compact('orderscount','userscount','productscount','categorycount','ordersdata','usersdata','productsdata','categorydata'));
    }   
    public function AllProducts()
    {
        $data = \DB::table('categories')
    ->select('*')
    ->join('products', 'categories.id', '=', 'products.cat_id')
    ->whereColumn('products.cat_id','=','categories.id')
    ->get();


        return view('admin.AllProducts',compact('data'));

    }
    public function DeleteProducts($id)
    {

        Products::find($id)->delete();

        return redirect(route('AllProducts'))->with('msg_delete','Product Deleted Successfully!');

    }
    public function AddProducts()
    {
        $categories = Categories::paginate(10);

        return view('admin.AddProducts',compact('categories'));
    }
    public function SaveProducts(Request $request)
    {

        $obj = new Products();

        if($request->hasFile('image'))
        {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/products/',$filename);
            $obj->image = $filename;
        }


        $obj->p_name = $request->p_name;
        $obj->stock = $request->stock;
        $obj->p_desc_short = $request->p_desc_short;
        $obj->p_desc_long = $request->p_desc_long;
        $obj->p_price_regular = $request->p_price_regular;
        $obj->p_price_sale = $request->p_price_sale;
        $obj->cat_id = $request->cat_id;

        $obj->save();

        return redirect(route('AddProducts'))->with('msg','Product Added Successfully!');

    }
    public function EditProducts($id)
    {
        

        $data = Products::find($id);
        $categories = Categories::paginate(10);


        return view('admin.EditProducts',compact('data','categories'));
    }
    public function UpdateProducts(Request $request, $id)
    {

        $obj = Products::find($id);

        if($request->hasFile('image'))
        {
            $path = 'assets/uploads/products/'.$obj->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('assets/uploads/products/',$filename);
            $obj->image = $filename;

        }

        $obj->p_name = $request->p_name;
        $obj->stock = $request->stock;
        $obj->p_desc_short = $request->p_desc_short;
        $obj->p_desc_long = $request->p_desc_long;
        $obj->p_price_regular = $request->p_price_regular;
        $obj->p_price_sale = $request->p_price_sale;
        $obj->cat_id = $request->cat_id;

        $obj->save();

        return redirect(route('AllProducts'))->with('msg_update','Product Updated Successfully!');

    }



    public function AllCategory()
    {
        $data = Categories::paginate(10);


        return view('admin.AllCategory',compact('data'));
    }
    public function DeleteCategory($id)
    {

        Categories::find($id)->delete();

        return redirect(route('AllCategory'))->with('msg_delete','Category Deleted Successfully!');

    }
    public function AddCategory()
    {
        return view('admin.AddCategory');
    }
    public function SaveCategory(Request $request)
    {
        $obj = new Categories();

        $obj->category_name = $request->category_name;
        $obj->category_status = $request->category_status;

        $obj->save();

        return redirect(route('AddCategory'))->with('msg','Category Added Successfully!');
    }
    public function EditCategory($id)
    {
        
        $data = Categories::find($id);



        return view('admin.EditCategory',compact('data'));
    }
    public function UpdateCategory(Request $request, $id)
    {

        $obj = Categories::find($id);

        $obj->category_name = $request->category_name;
        $obj->category_status = $request->category_status;

        $obj->save();

        return redirect(route('AllCategory'))->with('msg_update','Category Updated Successfully!');

    }


    public function AllUsers()
    {
        $data = User::paginate(10);


        return view('admin.AllUsers',compact('data'));

    }
    public function EditUsers($id)
    {
        
        $data = User::find($id);



        return view('admin.EditUsers',compact('data'));
    }
    public function UpdateUsers(Request $request, $id)
    {
        $currentime = Carbon::now()->toDateString();

        $obj = User::find($id);
        
        $obj->updated_at = $currentime;
        $obj->role = $request->role;

        $obj->save();

        return redirect(route('AllUsers'))->with('msg_update','User Updated Successfully!');

    }

    public function AllOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('admin.AllOrders',compact('data'));

    }
    public function PendingOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->where('orders.order_status','<',4)
    ->where('orders.order_status','>',0)
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('admin.PendingOrders',compact('data'));

    }

    public function CompleteOrders()
    {

        $data = \DB::table('users')
    ->select('*')
    ->join('orders', 'users.id', '=', 'orders.order_user')
    ->whereColumn('orders.order_user','=','users.id')
    ->where('orders.order_status','=',4)
    ->orderBy('orders.created_at', 'desc')
    ->get();


        return view('admin.CompletedOrders',compact('data'));

    }
    public function DetailOrders($id)
    {

        $orders = Orders::find($id);

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->where('order_items.orderid','=',$id)
        ->get();

        $payments = Payments::where('payment_orderid',$id)->first();

        return view('admin.DetailOrders',compact('orders','items','payments'));
    }
    public function UpdateOrders($id)
    {

        $orders = Orders::find($id);

        $items = \DB::table('order_items')
        ->select('*')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.orderid', '=', 'orders.id')
        ->where('order_items.orderid','=',$id)
        ->get();

        $payments = Payments::where('payment_orderid',$id)->first();

        return view('admin.UpdateOrders',compact('orders','items','payments'));
    }

    public function SaveUpdatedOrders(Request $request, $id)
    {

        $obj = Orders::find($id);
        
        $obj->order_status = $request->order_status;

        $obj->save();

        return redirect(route('AllOrders'))->with('msg_update','Order Updated Successfully!');

    }
}
