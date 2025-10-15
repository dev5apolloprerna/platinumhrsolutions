<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Functions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FunctionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $function = Functions::orderBy('functionId', 'desc')->paginate(env('PER_PAGE_COUNT'));
            return view('admin.function.index', compact('function'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
        }

    public function create(Request $request)
    {
        return view('admin.function.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'functionName' => 'required|unique:functions',
            'sequence' => 'required|unique:functions'
        ]);
        try{

        $Functions=new Functions();
        $Functions->functionName=$request->functionName;
        $Functions->sequence=$request->sequence;
        $Functions->save();


        return redirect()->route('function.index')->with('success', 'Function Created Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function editview(Request $request, $id)
    {
        try{

            $data = Functions::where(['functionId' => $id])->first();
            echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request)
    {
            $id = $request->functionId;
            $request->validate([
                'editfunctionName' => 'required|unique:functions,functionName,' . $id . ',functionId',
                'editsequence' => 'required|unique:functions,sequence,' . $id . ',functionId'
                ]);
        
        try
        {
            $slug=Str::slug($request->editfunctionName);
             Functions::where('functionId' , $request->functionId)
             ->update([
                'functionName' => $request->editfunctionName,
                'sequence' => $request->editsequence
                ]);

            return  redirect()->route('function.index')->with('success', 'Function Updated Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
   
    public function delete(Request $request)
    {
        try{
            Functions::where(['iStatus' => 1, 'isDelete' => 0, 'functionId' => $request->functionId])->delete();
            return back()->with('success', 'Function Deleted Successfully!.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validateeditname(Request $request)
    {
        try{

        $data = Functions::where(['iStatus' => 1, 'isDelete' => 0, 'functionName' => $request->editfunctionName])->whereNotIN('functionId',[$request->functionId])->count();


            if ($data > 0) {
                echo 1;
            } else {
                echo 0;
            }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validatename(Request $request)
    {
        try{

            $data = Functions::where(['iStatus' => 1, 'isDelete' => 0, 'functionName' => $request->functionName])->count();
            if ($data > 0) {
                echo 1;
            } else {
                echo 0;
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function validateeditno(Request $request)
    {
        try{
        $data = Functions::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->editsequence])->whereNotIN('functionId',[$request->functionId])->count();

            if ($data > 0) {
                echo 1;
            } else {
                echo 0;
            }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
     public function validateno(Request $request)
    {
        try{

            $data = Functions::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->sequence])->count();
            if ($data > 0) {
                echo 1;
            } else {
                echo 0;
            }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
}
