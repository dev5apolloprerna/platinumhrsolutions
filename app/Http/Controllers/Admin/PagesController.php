<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;

class PagesController extends Controller
{
    public function index()
    {
        $data = Pages::get();
        return view('admin.pages.index', compact('data'));
    }

    public function edit($id)
    {
        $data = Pages::whereId($id)->get();
        return view('admin.pages.edit', compact('data'));
    }

    public function update(Request $request)
    {
                $id=$request->id;

        $updateData = array(
            'Name' => $request->Name,
            'Title' => $request->Title,
            'Description' => $request->Description,
        );
        Pages::whereId($id)->update($updateData);
        $data = Pages::whereId($id)->get();

        return redirect()->route('pages.index')->with('success', 'Data Updated Successfully');
    }
}
