<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Industry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IndustryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $industry = Industry::orderBy('industryId', 'desc')->paginate(env('PER_PAGE_COUNT'));
            return view('admin.industry.index', compact('industry'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
        }

    public function create(Request $request)
    {
        return view('admin.industry.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'IndustryName' => 'required|unique:industry',
            'sequence' => 'required|unique:industry'
        ]);
        try{

        $Industry=new Industry();
        $Industry->IndustryName=$request->IndustryName;
        $Industry->sequence=$request->sequence;
        $Industry->save();


        return redirect()->route('industry.index')->with('success', 'Industry Created Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function editview(Request $request, $id)
    {
        try{

            $data = Industry::where(['industryId' => $id])->first();
            echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request)
    {
            $id = $request->industryId;
            $request->validate([
                'editIndustryName' => 'required|unique:industry,IndustryName,' . $id . ',industryId',
                'editsequence' => 'required|unique:industry,sequence,' . $id . ',industryId'
                ]);
        
        try
        {
            $slug=Str::slug($request->editIndustryName);
             Industry::where('industryId' , $request->industryId)
             ->update([
                'IndustryName' => $request->editIndustryName,
                'sequence' => $request->editsequence
                ]);

            return  redirect()->route('industry.index')->with('success', 'Industry Updated Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
   
    public function delete(Request $request)
    {
        try{
            Industry::where(['iStatus' => 1, 'isDelete' => 0, 'industryId' => $request->industryId])->delete();
            return back()->with('success', 'Industry Deleted Successfully!.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validateeditname(Request $request)
    {
        try{

        $data = Industry::where(['iStatus' => 1, 'isDelete' => 0, 'IndustryName' => $request->editIndustryName])->whereNotIN('industryId',[$request->industryId])->count();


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

            $data = Industry::where(['iStatus' => 1, 'isDelete' => 0, 'IndustryName' => $request->IndustryName])->count();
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
        $data = Industry::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->editsequence])->whereNotIN('industryId',[$request->industryId])->count();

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

            $data = Industry::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->sequence])->count();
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
