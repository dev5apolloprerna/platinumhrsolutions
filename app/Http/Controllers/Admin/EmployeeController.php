<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Hash;


class EmployeeController extends Controller
{

    public function index(Request $request)
    {
        try{

        $employee = Employee::select('employee.*')
            ->when($request->search, fn ($query, $search) => $query->where('name','like','%'.$search.'%'))
           ->orderBy('employeeId','desc')->paginate(env('PER_PAGE_COUNT'));
            $search=$request->search;

        return view('admin.employee.index', compact('employee','search'));
        } catch (\Exception $e) {
            // Log the exception or handle it in any other way you prefer
            return redirect()->back()->with('error', 'An error occurred while updating the employee.');
        }
    }
    public function create()
    {
        return view('admin.employee.add');

    }

    public function store(Request $request)
    {
            $request->validate([
                'loginId' => 'required|unique:users',
            ]);
try{
                $user=new User();
                $user->name=$request->name;
                $user->email=$request->email;
                $user->mobile_number=$request->mobile;
                $user->loginId=$request->loginId;
                $user->password=Hash::make($request->password);
                $user->status=1;
                $user->save();

                $employee = new employee();
                $employee->userId=$user->id;
                $employee->name=$request->name;
                $employee->email=$request->email;
                $employee->mobile=$request->mobile;
                $employee->address=$request->address;
                $employee->loginId=$request->loginId;
                $employee->password=Hash::make($request->password);
                $employee->save();

                return redirect()->route('user.index')->with('success','User Created Successfully');
                } catch (\Exception $e) {
            // Log the exception or handle it in any other way you prefer
            return redirect()->back()->with('error', 'An error occurred while updating the employee.');
        }
    }

    public function edit(employee $employee,$id)
    {
        $employee = Employee::where(['employeeId' => $id])->first();
 
        return view('admin.employee.edit',compact('employee'));
   }

    public function update(Request $request, $id)
    {
        try {
        $employee=Employee::where(['employeeId'=>$id])->first();
            $data = array(
                'name'=>$request->name,
                'email'=>$request->email,
                'mobile'=>$request->mobile,
                'address'=>$request->address,
                );
            Employee::where("employeeId","=",$id)->update($data);

            $userdata = array(
                'name'=>$request->name,
                'email'=>$request->email,
                'mobile_number'=>$request->mobile
                );
            User::where("id","=",$employee->userId)->update($userdata);

        return redirect()->route('user.index')->with('success','User Updated Successfully');
        } catch (\Exception $e) {
            // Log the exception or handle it in any other way you prefer
            return redirect()->back()->with('error', 'An error occurred while updating the employee.');
        }
    }

    public function delete(Request $request)
    {       
    try{

        $id=$request->employeeId;
        $employee=Employee::where(['employeeId'=>$id])->first();

        Employee::where('employeeId','=',$id)->delete();
        User::where('id','=',$employee->userId)->delete();

        return back()->with('success','User Deleted Successfully');

        } catch (\Exception $e) {
            // Log the exception or handle it in any other way you prefer
            return redirect()->back()->with('error', 'An error occurred while updating the employee.');
        }
    }
    public function changepassword($id)
    {
        $userid=$id;
        return view('admin.employee.changepassword', compact('userid'));
    }
    public function updatepassword(Request $request,$id)
    {
     try{

        $employee = Employee::where('employeeId', '=', $id)->first();
        $user = User::where('id', '=', $employee->userId)->first();

            if (Hash::check($request->current_password, $user->password) && Hash::check($request->current_password, $employee->password)) 
            {
                $newpassword = $request->new_password;
                $confirmpassword = $request->new_confirm_password;

                if ($newpassword == $confirmpassword) 
                {
                    $User = DB::table('users')
                        ->where(['status' => 1, 'id' => $employee->userId])
                        ->update([
                            'password' => Hash::make($confirmpassword),
                        ]);
    
                        $User = DB::table('employee')
                        ->where(['employeeId' => $id])
                        ->update([
                            'password' => Hash::make($confirmpassword),
                        ]);
    
                    return back()->with('success', 'User Password Updated Successfully.');
                } else {
                    return back()->with('error', 'password and confirm password does not match');
                }
            } else {
                return back()->with('error', 'Current Password does not match');
            }
         } catch (\Exception $e) {
            // Log the exception or handle it in any other way you prefer
            return redirect()->back()->with('error', 'An error occurred while updating the employee.');
        }
    }
     public function editStatus($id)
    {
        try
        {
            $data=Employee::where(['employeeId'=>$id])->first();
            if($data->iStatus == 1)
            {
             $status=0;   
            }else{
            $status=1;     
            }
           
             $update = DB::table('employee')
                ->where(['employeeId' => $id])
                ->update([
                    'iStatus' => $status
                ]);
             $update = DB::table('users')
                ->where(['id' => $data->userId])
                ->update([
                    'status' => $status
                ]);
    
        return  redirect()->route('user.index')->with('success', 'Status Updated Successfully.');
        } catch (\Exception $e) {

        report($e);
 
        return false;
        }
    }
  
}
