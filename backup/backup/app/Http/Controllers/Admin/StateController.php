<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\City;
class StateController extends Controller
{

    public function index(Request $request)
    {
        try{

        $state = State::select('state.*')
            ->when($request->search, fn ($query, $search) => $query->where('stateName','like','%'.$search.'%'))
            ->where(['isDelete'=>0,'iStatus'=>1])->orderBy('created_at','desc')->paginate(env('PER_PAGE_COUNT'));
            $search=$request->search;
        return view('admin.state.index', compact('state','search'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function create()
    {
        return view('admin.state.index');
    }

    public function store(Request $request)
    {
            $request->validate([
                'stateName' => 'required'
            ]);

        try{

        $stateName=$request->stateName;
        $state = State::where(['stateName'=>$stateName])->first();

        if(empty($state))
        {
                $state = new state();
                $state->stateName=$request->stateName;
                $state->save();

                return redirect()->route('state.index')->with('success','State Created Successfully');
        }else
        {
            return back()->with('error','state Name alredy exist!');
        }
         } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function edit(state $state,$id)
    {
        try{

        $data = State::where(['stateId' => $id])->first();
        echo json_encode($data);
         } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request, state $state)
    {
            $request->validate([
                'stateName' => 'required'
            ]);
        try{

        $stateName=$request->stateName;
        $stateId=$request->stateId;
        $state = State::where(['stateName'=>$stateName])->whereNotIn('stateId', [$stateId])->first();

        if(empty($state))
        {
            $data = array(
                'stateName'=>$request->stateName
                );
            State::where("stateId","=",$request->stateId)->update($data);

                return redirect()->route('state.index')->with('success','State Updated Successfully');
        }else
        {
            return back()->with('error','state Name alredy exist!');
        }
         } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function delete(Request $request)
    {      
        try{

        $id=$request->stateId;
        $state=State::where('stateId','=',$id)->delete();
        $state=City::where('stateId','=',$id)->delete();
        
        return back()->with('success','State Deleted Successfully');
         } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
  
}
