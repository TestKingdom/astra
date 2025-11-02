<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function addcat(Request $req){
    
        // $field=$req->input("name");
        // dd($field);
        // $cat=Category::create($field);
        // dd($cat);
        
        if($req->input('select')){
            // dd($req->input('select'));
        $user=Category::create(
            ["name"=>$req->input('name'),
             "parent_id"=>$req->input('select')
            ]);
        // dd($user);
        return redirect('/home')->with('message','added sub-category');
        }

         Category::create(["name"=>$req->input('name')]);
         return redirect('/home')->with('message','added category');
    }


    //listing categories

    public function listcat($parentId = NULL)
    {
        // Only for top-level request
        $output = $this->buildTree($parentId);
        // dd($output);
        // Render view once
        return view('list_category', ['output' => $output]);
    }

     
    public function buildTree($parentId)
    {
        
        $categories = Category::where('parent_id', $parentId)
                             ->where('status',1)
                              ->get();
        // $categories=Category::get();
        // dd($categories);
        if ($categories->isEmpty()) {
            return ''; // base case: no more children
        }

        $output = "<ul>";

        foreach ($categories as $category) {
            $output .= "<li>" . ($category->name);

            // dd($output);
            // Recursive call for children of this category
            $output .= $this->buildTree($category->id);

            $output .= "</li>";
            
        }
        // dd( $output);
        $output .= "</ul>";

        return $output;
      
      
    }     
        
 }

