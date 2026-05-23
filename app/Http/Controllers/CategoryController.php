<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   public function CategoryIndex(){
        $Categorys = Category::latest()->get();
        return view('FrontEnd.Categories.categoryList',compact('Categorys'));
    }
    public function CategoryCreate(){
       return view('FrontEnd.Categories.addCategory');
    }
    public function CategoryStore(Request $request){
        // dd($request->all());
        $request->validate([
            'name'=>'required'
        ]);
        Category::create([
            'name'=>$request->name,
        ]);
        flash()->success('Category Added successfully!');
        return redirect()->route('Category.index');
    }
     public function CategoryEdit(Request $request, $id){
            $Category = Category::find($id);
//            echo $Category;
        return view('FrontEnd.Categories.editCategory',compact('Category'));
    }

    public function CategoryUpdate(Request $request, $id){
       $Category = Category::find($id);
        $Category->update([
            'name'=>$request->name,
        ]);

        flash()->success('Category Updated successfully!');
        return redirect()->route('Category.index');
    }
   public function CategoryDelete(Request $request,$id){
        Category::find($id)->delete();
        return back();
    }
}
