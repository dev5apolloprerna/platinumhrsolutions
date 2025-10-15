<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Experience;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExperienceController extends Controller
{
    public function index(Request $request)
    {
        try{
        $experience = Experience::orderBy('experienceId', 'desc')->paginate(env('PER_PAGE_COUNT'));
        return view('admin.experience.index', compact('experience'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function create(Request $request)
    {
        return view('admin.experience.index');
    }

    public function store(Request $request)
    {
        try{

        $request->validate([
            'experienceName' => 'required|unique:experience',
            'sequence' => 'required|unique:experience',
        ]);
        $experience=new experience();
        $experience->experienceName=$request->experienceName;
        $experience->sequence=$request->sequence;
        $experience->save();

        return redirect()->route('experience.index')->with('success', 'Experience Created Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function editview(Request $request, $id)
    {
        try{

        $data = Experience::where(['experienceId' => $id])->first();
        echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request)
    {
        try{

        $id = $request->experienceId;
        $request->validate([
            'editexperienceName' => 'required|unique:experience,experienceName,' . $id . ',experienceId',
            'editsequence' => 'required|unique:experience,sequence,' . $id . ',experienceId'
            ]);
    
        $slug=Str::slug($request->editexperienceName);
         Experience::where('experienceId' , $request->experienceId)
         ->update([
            'experienceName' => $request->editexperienceName,
            'sequence' => $request->editsequence
            ]);

        return  redirect()->route('experience.index')->with('success', 'Experience Updated Successfully.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
   
    public function delete(Request $request)
    {
        try{

        Experience::where(['iStatus' => 1, 'isDelete' => 0, 'experienceId' => $request->experienceId])->delete();
        return back()->with('success', 'Experience Deleted Successfully!.');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
     public function validateeditname(Request $request)
    {
        try{
        $data = Experience::where(['iStatus' => 1, 'isDelete' => 0, 'experienceName' => $request->editexperienceName])->whereNotIN('experienceId',[$request->experienceId])->count();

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

            $data = Experience::where(['iStatus' => 1, 'isDelete' => 0, 'experienceName' => $request->experienceName])->count();
            if ($data > 0) {
                echo 1;
            } else {
                echo 0;
            }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }public function validateeditno(Request $request)
    {
        try{
        $data = Experience::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->editsequence])->whereNotIN('experienceId',[$request->experienceId])->count();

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

            $data = Experience::where(['iStatus' => 1, 'isDelete' => 0, 'sequence' => $request->sequence])->count();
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
