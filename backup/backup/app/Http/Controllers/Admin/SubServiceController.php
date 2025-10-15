<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;

class SubServiceController extends Controller
{

    public function index(Request $request,$id)
    {
        /*try
        {*/
            $sname=Service::select('services.serviceName','services.serviceId')->where(['serviceId'=>$id])->first();


            $service = SubService::select('sub_services.*',DB::raw('(select serviceName from services where services.serviceId = sub_services.serviceId limit 1) as serviceName'))
                ->when($request->search, fn ($query, $search) => 
                    $query->where('sub_serviceName', 'like', '%'.$search.'%')
                )
                ->where(['isDelete' => 0, 'iStatus' => 1])
                ->orderBy('created_at', 'desc')
                ->paginate(env('PER_PAGE_COUNT'));


            $search=$request->search;
        return view('admin.subservice.index', compact('service','search','sname'));
        /*} catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }*/
        
    }

    public function substore(Request $request)
    {                                                    
        
        $sname=Service::select('services.serviceName','services.serviceId')->where(['serviceId'=>$request->serviceId])->first();
        $id=$sname->serviceId;

            $request->validate([
                'sub_serviceName' => 'required'
            ]);

            // try{

            $img = "";
            if ($request->hasFile('Image')) 
            {
                $root = $_SERVER['DOCUMENT_ROOT'];
                $image = $request->file('Image');
                $img = time() . '.' . $image->getClientOriginalExtension();
                $destinationpath = $root . '/Service/subService/';
                if (!file_exists($destinationpath)) {
                    mkdir($destinationpath, 0755, true);
                }
                $image->move($destinationpath, $img);
            }
                $subService = new SubService();
                $subService->serviceId=$request->serviceId;
                $subService->sub_serviceName=$request->sub_serviceName;
                $subService->sub_serviceDescription=$request->sub_serviceDescription;
                $subService->photo=$img;
                $subService->save();

                return redirect()->route('subservice.index',$id)->with('success','Sub Service Inserted Successfully');
           /* } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }*/
    }

    public function edit(service $service,$id)
    {
        try{

        $data = SubService::select('sub_services.*',DB::raw('(select serviceName from services where services.serviceId = sub_services.serviceId limit 1) as serviceName'),DB::raw('(select serviceId from services where services.serviceId = sub_services.serviceId limit 1) as serviceId')
    )->where(['subserviceId' => $id])->first();
        echo json_encode($data);
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request, service $service)
    {
        $sname=Service::select('services.serviceName','services.serviceId')->where(['serviceId'=>$request->serviceId])->first();
        $id=$sname->serviceId;

            $request->validate([
                    'edit_sub_serviceName' => 'required|unique:sub_services,sub_serviceName,' . $request->subserviceId. ',subserviceId',
                ]);
            try{

            $img = "";
            if ($request->hasFile('Image')) 
            {
                $root = $_SERVER['DOCUMENT_ROOT'];
                $image = $request->file('Image');
                $img = time() . '.' . $image->getClientOriginalExtension();
                $destinationpath = $root . '/Service/subService/';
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
            $serviceName=$request->edit_sub_serviceName;
            $sname1=SubService::where(['sub_serviceName'=>$request->edit_sub_serviceName])->whereNotIn('subserviceId', [$request->subserviceId])->get();

            if(sizeof($sname1) == 0)
            {
                $data = array(
                'sub_serviceName'=>$request->edit_sub_serviceName,
                'sub_serviceDescription'=>$request->sub_serviceDescription,
                'photo'=>$img
                );
                SubService::where("subserviceId","=",$request->subserviceId)->update($data);

                return redirect()->route('subservice.index',$id)->with('success','Service Updated Successfully');
            }else
            {
                return back()->with('error','Sub Service Name alredy exist!');
            }

            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function delete(Request $request)
    {      
        try
        {
        $id=$request->subserviceId;
        $delete = DB::table('sub_services')->where(['iStatus' => 1, 'isDelete' => 0, 'subserviceId' => $id])->first();

        $root = $_SERVER['DOCUMENT_ROOT'];
        $destinationpath = $root . '/Service/subService/';
        if ($delete->photo && file_exists($destinationpath.'/'.$delete->photo)) 
        {
            unlink($destinationpath  . $delete->photo);
        }

        $service=SubService::where('subserviceId','=',$id)->delete();
        
        return back()->with('success','Service Deleted Successfully');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
  
}
