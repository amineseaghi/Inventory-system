<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Products;
use App\Models\Order;


class AdminController extends Controller
{
    public function addCategory()
    {
        return view('admin.addCategory');
    }

    public function postAddCategory(Request $request)
    {
        $category = new Category();
        $category->category_name=$request->category_name;
        $category->save();
        return redirect()->back();
    }

    public function viewCategory()
    {
        $categories = Category::all();
        return view('admin.viewcategory', compact('categories'));
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back();
    }

    public function updateCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.updatecategory', compact('category'));
    }

    public function postUpdateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->category_name=$request->category_name;
        $category->save();
        return redirect('/viewcategory');
    }

    public function addSupplier()
    {
        return view('admin.addsupplier');
    }

    public function postAddSupplier(Request $request)
    {
        $supplier = new Supplier();
        $supplier->supplier_name=$request->supplier_name;
        $supplier->supplier_contact=$request->supplier_contact;
        $supplier->save();
        return redirect()->back();
    }

    public function viewSupplier()
    {
        $suppliers = Supplier::all();
        return view('admin.viewsupplier', compact('suppliers'));

    }

    public function deleteSupplier($id)
    {
        $supplier = supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->back();

    }

    public function updateSupplier($id)
    {
        $supplier = supplier::findOrFail($id);
        return view('admin.updatesupplier', compact('supplier'));
    }

    public function postUpdateSupplier(Request $request, $id)
    {
        $supplier = supplier::findOrFail($id);
        $supplier->supplier_name=$request->supplier_name;
        $supplier->supplier_contact=$request->supplier_contact;
        $supplier->save();
        return redirect('/viewsupplier');
    }

    public function addProduct()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('admin.addproduct', compact('categories','suppliers'));
    }

    public function postAddProduct(Request $request)
    {
        $product = new Products();

        $image=$request->product_image; // ami.jpg
        if($image){

            $new_img_name=time().'.'.$image->getClientOriginalExtension();
            $product->product_image=$new_img_name; // 1234.jpg
        }


        $product->product_name=$request->product_name;
        $product->product_quantity=$request->product_quantity;
        $product->product_price=$request->product_price;
        $product->category_name=$request->category_name;
        $product->supplier_name=$request->supplier_name;

        $product->save();

        if($image && $product->save())
            {
                $request->product_image->move('db_img',$new_img_name);
            }
            return redirect()->back()->with('addproduct_message', 'Product Added Successfuly!');

    }

    public function viewProduct()
    {
        $products = Products::all();
        return view('admin.viewproduct', compact('products'));
    }

    public function deleteProduct($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();
        return redirect()->back();
    }

    public function updateProduct($id)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        $product = Products::findOrFail($id);
        return view('admin.updateproduct', compact('product','suppliers','categories'));
    }

    public function postUpdateProduct(Request $request, $id)
    {
        $product = Products::findOrFail($id);
        $image=$request->product_image; // ami.jpg
        if($image){

            $new_img_name=time().'.'.$image->getClientOriginalExtension();
            $product->product_image=$new_img_name; // 1234.jpg
        }


        $product->product_name=$request->product_name;
        $product->product_description=$request->product_description;
        $product->product_quantity=$request->product_quantity;
        $product->product_price=$request->product_price;
        $product->category_name=$request->category_name;
        $product->supplier_name=$request->supplier_name;

        $product->save();

        if($image && $product->save())
            {
                $request->product_image->move('db_img',$new_img_name);
            }
            return redirect()->back()->with('updateproduct_message', 'Product Updated Successfuly!');

    }

    public function viewOrders()
    {
        $orders = Order::all();
        $products = Products::where('product_quantity', '>', 0)->get();
        return view('admin.orders', compact('products', 'orders'));
    }

    public function postOrders($id)
    {
        $product = Products::findOrFail($id);
        $quantity = 1;

        $order = Order::where('product_id', $product->id)->first();
        if($order)
        {
            $order->product_quantity += $quantity;
        }
        else
        {
            $order = new Order();
            $order->product_id=$product->id;
            $order->product_name=$product->product_name;
            $order->product_quantity=$quantity;
            $order->product_price=$product->product_price;

        }

        $order->save();
        $product->product_quantity -= 1;
        $product->save();
        return redirect('/orders');

    }

    public function updateQuantity(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $product = Products::findOrFail($order->product_id);

        $newQty = $request->input('product_quantity');
        $oldQty = $order->product_quantity;

        //Calcule difference:
        $diff = $newQty - $oldQty;

        // Update order quantity
        $order->product_quantity = $newQty;
        $order->save();

        //if user increased order quantity, decrease stock
        if($diff > 0){
            $product->product_quantity -= $diff;
        }

        //if user decreased order quantity, return stock
        elseif($diff < 0){
            $product->product_quantity += abs($diff);
        }
        $product->save();

        return redirect()->back();

    }

    public function removeOrder($id)
    {
        $order = Order::findOrFail($id);
        $quantity = $order->product_quantity;
        $product = Products::findOrFail($order->product_id);
        $product->product_quantity += $quantity;
        $product->save();
        $order->delete();

        return redirect()->back();
    }


}
