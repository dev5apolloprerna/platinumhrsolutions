<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Education;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        try{
            $education = Education::orderBy('educationId', 'desc')->paginate(env('PER_PAGE_COUNT'));
            return view('admin.education.index', compact('education'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function create(Request $request)
    {

        return view('admin.education.index');
    }

    public function store(Request $request)
    {

        $request->validate([
            'educationName' => 'required|unique:education',
        ]);

        try{

        $Education=new Education();
        $Education->educationName=$request->educationName;
        $Education->save();

        return redirect()->route('education.index')->with('success', 'Education Created Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function editview(Request $request, $id)
    {
        try{

        $data = Education::where(['educationId' => $id])->first();
        echo json_encode($data);
    } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request)
    {

        $id = $request->educationId;
        $request->validate([
            'editeducationName' => 'required|unique:education,educationName,' . $id . ',educationId'
            ]);
        try{
    
         Education::where('educationId' , $request->educationId)
         ->update([
            'educationName' => $request->editeducationName
            ]);

        return  redirect()->route('education.index')->with('success', 'Education Updated Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
   
    public function delete(Request $request)
    {
        try{

        Education::where(['iStatus' => 1, 'isDelete' => 0, 'educationId' => $request->educationId])->delete();
        return back()->with('success', 'Education Deleted Successfully!.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validateeditname(Request $request)
    {
        try{

        $data = Education::where(['iStatus' => 1, 'isDelete' => 0, 'educationName' => $request->editeducationName])->whereNotIN('educationId',[$request->educationId])->count();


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

        $data = Education::where(['iStatus' => 1, 'isDelete' => 0, 'educationName' => $request->educationName])->count();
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
