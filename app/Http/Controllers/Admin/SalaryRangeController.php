<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalaryRange;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SalaryRangeController extends Controller
{
    public function index(Request $request)
    {
        try {
            $salary_range = SalaryRange::orderBy('salaryId', 'desc')->paginate(env('PER_PAGE_COUNT'));
            return view('admin.salary_range.index', compact('salary_range'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
        }

    public function create(Request $request)
    {
        return view('admin.salary_range.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:salary_range',
            'sequence' => 'required|unique:salary_range'
        ]);
        try{

        $slug=Str::slug($request->name);
        $SalaryRange=new SalaryRange();
        $SalaryRange->name=$request->name;
        $SalaryRange->sequence=$request->sequence;
        $SalaryRange->save();


        return redirect()->route('salary_range.index')->with('success', 'Salary Range Created Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function editview(Request $request, $id)
    {
        try{

            $data = SalaryRange::where(['salaryId' => $id])->first();
            echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request)
    {
            $id = $request->salaryId;
            $request->validate([
                'editName' => 'required|unique:salary_range,name,' . $id . ',salaryId',
                'editsequence' => 'required|unique:salary_range,sequence,' . $id . ',salaryId'
                ]);
        
        try
        {
            $slug=Str::slug($request->editName);
             SalaryRange::where('salaryId' , $request->salaryId)
             ->update([
                'name' => $request->editName,
                'sequence' => $request->editsequence
                ]);

            return  redirect()->route('salary_range.index')->with('success', 'Salary Range Updated Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
   
    public function delete(Request $request)
    {
        try{
            SalaryRange::where(['iStatus' => 1, 'isDelete' => 0, 'salaryId' => $request->salaryId])->delete();
            return back()->with('success', 'Salary Range Deleted Successfully!.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validateeditname(Request $request)
    {
        try{

        $data = SalaryRange::where(['iStatus' => 1, 'isDelete' => 0, 'name' => $request->editName])->whereNotIN('salaryId',[$request->salaryId])->count();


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

            $data = SalaryRange::where(['iStatus' => 1, 'isDelete' => 0, 'name' => $request->name])->count();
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
        $data = SalaryRange::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->editsequence])->whereNotIN('salaryId',[$request->salaryId])->count();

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

            $data = SalaryRange::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->sequence])->count();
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
