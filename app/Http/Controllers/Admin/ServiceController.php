<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Service;
class ServiceController extends Controller
{

    public function index(Request $request)
    {
        try{
        $service = Service::select('services.*')
            ->when($request->search, fn ($query, $search) => $query->where('serviceName','like','%'.$search.'%'))
            ->where(['isDelete'=>0,'iStatus'=>1])->orderBy('created_at','desc')->paginate(env('PER_PAGE_COUNT'));
            $search=$request->search;
        return view('admin.service.index', compact('service','search'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
        
    }

    public function create()
    {
        return view('admin.service.index');
    }

    public function store(Request $request)
    {
            $request->validate([
                'serviceName' => 'required'
            ]);

            try{

            $img = "";
            if ($request->hasFile('Image')) 
            {
                $root = $_SERVER['DOCUMENT_ROOT'];
                $image = $request->file('Image');
                $img = time() . '.' . $image->getClientOriginalExtension();
                $destinationpath = $root . '/Service/';
                if (!file_exists($destinationpath)) {
                    mkdir($destinationpath, 0755, true);
                }
                $image->move($destinationpath, $img);
            }
                $Service = new Service();
                $Service->serviceName=$request->serviceName;
                $Service->serviceDescription=$request->serviceDescription;
                $Service->photo=$img;
                $Service->save();

                return redirect()->route('service.index')->with('success','Service Inserted Successfully');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function edit(service $service,$id)
    {
        try{

        $data = Service::where(['serviceId' => $id])->first();
        echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request, service $service)
    {
            $request->validate([
                'edit_serviceName' => 'required|unique:services,serviceName,' . $request->serviceId. ',serviceId',
            ]);


            try{

            $img = "";
            if ($request->hasFile('Image')) 
            {
                $root = $_SERVER['DOCUMENT_ROOT'];
                $image = $request->file('Image');
                $img = time() . '.' . $image->getClientOriginalExtension();
                $destinationpath = $root . '/Service/';
                if (!file_exists($destinationpath)) {
                    mkdir($destinationpath, 0755, true);
                }
                $image->move($destinationpath, $img);
                $oldImg = $request->input('hiddenImage') ? $request->input('hiddenImage') : null;

                if ($oldImg != null || $oldImg != "") {
                    if (file_exists($destinationpath . $oldImg)) {
                        unlink($destinationpath . $oldImg);
                    }
                }
            } else {
                $oldImg = $request->input('hiddenImage');
                $img = $oldImg;
            }
        $serviceName=$request->edit_serviceName;
        
            $data = array(
                'serviceName'=>$request->edit_serviceName,
                'serviceDescription'=>$request->serviceDescription,
                'photo'=>$img
                );
            Service::where("serviceId","=",$request->serviceId)->update($data);

                return redirect()->route('service.index')->with('success','Service Updated Successfully');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function delete(Request $request)
    {      
        try{
        $id=$request->serviceId;
        $delete = DB::table('services')->where(['iStatus' => 1, 'isDelete' => 0, 'serviceId' => $id])->first();

        $root = $_SERVER['DOCUMENT_ROOT'];
        $destinationpath = $root . '/Service/';
        if ($delete->photo && file_exists($destinationpath.'/'.$delete->photo)) {
            unlink($destinationpath  . $delete->photo);
        }

        $service=Service::where('serviceId','=',$id)->delete();
        
        return back()->with('success','Service Deleted Successfully');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
  
}
