<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        // try{

            $datas = Company::orderBy('company.companyId', 'desc')->paginate(env('PER_PAGE_COUNT'));
            return view('admin.company.index', compact('datas'));
        /*} catch (\Exception $e) {

        report($e);
 
        return false;
    }*/
    }

    public function store(Request $request)
    {
        $request->validate([
            'strPhoto' => 'required|image|max:1024', // Max size set to 1MB (1024KB)
        ]);

        try{

        $img = "";
        if ($request->hasFile('strPhoto')) {
            $root = $_SERVER['DOCUMENT_ROOT'];
            $image = $request->file('strPhoto');
            $img = time() . '.' . $image->getClientOriginalExtension();
            $mimeType = $image->getMimeType();
            $size=  list($width, $height) = getimagesize($image);
            $imgsize=$size[0].'x'.$size[1];


            $destinationpath = $root . '/Company/';
            if (!file_exists($destinationpath)) {
                mkdir($destinationpath, 0755, true);
            }
            $image->move($destinationpath, $img);
        }

        $update = Company::create([
            'strPhoto' => $img,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return back()->with('success', 'Image Uploaded Successfully.');
        } catch (\Exception $e) {

        report($e);
 
        return false;
    }
    }
     
    public function delete(Request $request)
    {
        // try
        // {
            $delete = DB::table('company')->where(['companyId' => $request->companyId])->first();

            $root = $_SERVER['DOCUMENT_ROOT'];
            $destinationpath = $root . '/Company/';
            $filePath = $destinationpath . $delete->strPhoto;

            if (file_exists($filePath)) {

            if ($delete->strPhoto) {
                unlink($destinationpath  . $delete->strPhoto);
            }
            }

            Company::where(['companyId' => $request->companyId])->delete();

            return back()->with('success', 'Image Deleted Successfully!.');
            /*} catch (\Exception $e) {

        report($e);
 
        return false;
    }*/
    }
}
