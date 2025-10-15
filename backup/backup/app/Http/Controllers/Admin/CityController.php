<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
class CityController extends Controller
{

    public function index(Request $request)
    {
        try{

        $city = City::select('city.*',DB::raw('(select state.stateName from state where state.stateId=city.stateId limit 1) as stateName'))
            ->when($request->search, fn ($query, $search) => $query->where('stateId','=',$search))
            ->where(['isDelete'=>0,'iStatus'=>1])->orderBy('cityId','desc')->paginate(env('PER_PAGE_COUNT'));
            $search=$request->search;

        $state = State::where(['isDelete'=>0,'iStatus'=>1])->orderBy('stateName','asc')->get();

        return view('admin.city.index', compact('city','search','state'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function store(Request $request)
    {
            $request->validate([
                'cityName' => 'required',
                'state' => 'required'
            ]);
            try
        {
        $cityName=$request->cityName;
        $city = City::where(['cityName'=>$cityName])->first();

        if(empty($city))
        {
                $city = new city();
                $city->cityName=$request->cityName;
                $city->stateId=$request->state;
                $city->save();

                return redirect()->route('city.index')->with('success','City Created Successfully');
        }else
        {
            return back()->with('error','city Name alredy exist!');
        }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function edit(city $city,$id)
    {
        try{

        $data['city'] = City::where(['isDelete'=>0,'iStatus'=>1,'cityId' => $id])->first();
        $data['state'] = State::where(['isDelete'=>0,'iStatus'=>1])->get();
                echo json_encode($data);
        } catch (\Exception $e) {
        return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    }
    }

    public function update(Request $request, city $city)
    {
            $request->validate([
                'cityName' => 'required',
                'state' => 'required'
            ]);
        try
        {
            $cityName=$request->cityName;
            $cityId=$request->cityId;
            $city = City::where(['cityName'=>$cityName])->whereNotIn('cityId', [$cityId])->first();

            if(empty($city))
            {
                $data = array(
                    'cityName'=>$request->cityName,
                    'stateId'=>$request->state
                    );
                City::where("cityId","=",$request->cityId)->update($data);

                    return redirect()->route('city.index')->with('success','City Updated Successfully');

            }else
            {
                return back()->with('error','City Name alredy exist!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function delete(Request $request)
    {     
    try{

        $id=$request->cityId;
        $City=City::where('cityId','=',$id)->delete();
        
        return back()->with('success','City Deleted Successfully');
    } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
  
}
