<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Jobs;
use App\Models\Experience;
use App\Models\SalaryRange;
use App\Models\Industry;
use App\Models\Functions;
use App\Models\State;
use App\Models\City;
use App\Models\AppliedJob;
use App\Models\Education;

class JobsController extends Controller
{
     public function searchcandidate(Request $request)
    {
         try
         {
            $userId=auth()->user()->id;

            $Experience=Experience::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
            $SalaryRange=SalaryRange::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
            $Industry=Industry::where(['iStatus'=>1,'isDelete'=>0])->orderBy('IndustryName','asc')->get();
            $Functions=Functions::where(['iStatus'=>1,'isDelete'=>0])->orderBy('functionName','asc')->get();
            $State=State::where(['iStatus'=>1,'isDelete'=>0])->orderBy('stateName','asc')->get();
            $City=City::where(['iStatus'=>1,'isDelete'=>0])->orderBy('cityName','asc')->get();
            $Education=Education::where(['iStatus'=>1,'isDelete'=>0])->orderBy('educationName','asc')->get();


// \DB::enableQueryLog(); // Enable query log

            $appliedJob = AppliedJob::select('applied_jobs.*',DB::raw('(select state.stateName from state where state.stateId=applied_jobs.stateId limit 1) as state')
            ,DB::raw('(select city.cityName from city where city.cityId=applied_jobs.cityId limit 1) as city')
             ,DB::raw('(select experience.experienceName from experience where experience.experienceId=applied_jobs.experienceId limit 1) as experience')
             ,DB::raw('(select  industry.IndustryName from  industry where industry.industryId=applied_jobs.industryId limit 1) as industry')
             ,DB::raw('(select  jobs.jobTitle from  jobs where jobs.jobId=applied_jobs.jobId limit 1) as jobTitle')
             ,DB::raw('(select functions.functionName from functions where functions.functionId=applied_jobs.functionId limit 1) as functions')
             ,DB::raw('(select education.educationName from education where education.educationId=applied_jobs.educationId limit 1) as education')
             ,DB::raw('(select salary_range.name from salary_range where salary_range.salaryId=applied_jobs.current_CTC limit 1) as current_CTC')
            //  ,DB::raw('(select  industry.IndustryName from  industry where industry.industryId=jobs.industryId limit 1) as jobIndustry')
            //  ,DB::raw('(select functions.functionName from functions where functions.functionId=jobs.functionId limit 1) as jobFunctions')

             
        )
            ->when($request->name, fn ($query, $jobTitle) => $query->WhereIn(
            'applied_jobs.jobId',
            function ($query) use ($jobTitle) {
                $query->select('jobId')
                    ->from(with(new jobs)->getTable())
                    ->where('jobTitle', 'like',  '%' . $jobTitle .'%');
            }
        ))
            // ->when($request->jobTitle, fn ($query, $applied_jobs) => $query->where('jobTitle','like','%'.$jobTitle.'%'))
            ->when($request->experience, fn ($query, $experience) => $query->whereIn('applied_jobs.experienceId',$experience))
            ->when($request->salary, fn ($query, $salary) => $query->whereIn('applied_jobs.current_CTC',$salary))
            ->when($request->industry, fn ($query, $industry) => $query->whereIn('applied_jobs.industryId',$industry))
            ->when($request->functions, fn ($query, $functions) => $query->whereIn('applied_jobs.functionId',$functions))
            ->when($request->state, fn ($query, $state) => $query->whereIn('applied_jobs.stateId',$state))
            ->when($request->city, fn ($query, $city) => $query->whereIn('applied_jobs.cityId',$city))
            ->when($request->date, fn ($query, $ToDate) => $query->where('applied_jobs.created_at', '>=', date('Y-m-d 00:00:00', strtotime($ToDate))))
            ->when($request->education, fn ($query, $Education) => $query->whereIn('applied_jobs.educationId', $Education))
            ->when($request->gender, fn ($query, $Gender) => $query->whereIn('applied_jobs.gender', $Gender))
            ->when($request->email, fn ($query, $Email) => $query->where('applied_jobs.Email', '=',$Email))
            ->when($request->mobile, fn ($query, $Mobile) => $query->where('applied_jobs.Mobile', '=',$Mobile))
            ->when($request->company, fn ($query, $Company) => $query->where('applied_jobs.Company', '=',$Company))
            ->when($request->designation, fn ($query, $Designation) => $query->where('applied_jobs.Designation', '=',$Designation))

            ->where(['applied_jobs.isDelete'=>0,'applied_jobs.iStatus'=>1])->orderBy('created_at','desc')
            // ->leftJoin('jobs', 'jobs.jobId', '=', 'applied_jobs.jobId')
            ->paginate(env('PER_PAGE_COUNT'));
            // ->get();
            // dd(\DB::getQueryLog()); // Show results of log

            $name=$request->name;
            $experience=$request->input('experience', []);
            $industry=$request->input('industry',[]);
            $functions=$request->input('functions',[]);
            $state=$request->input('state',[]);
            $city=$request->input('city',[]);
            $salary=$request->input('salary',[]);
            $education=$request->input('education',[]);
            $gender=$request->input('gender',[]);
            $email=$request->email;
            $mobile=$request->mobile;
            $company=$request->company;
            $designation=$request->designation;
// dd($request);

        return view('admin.jobs.searchcandidate', compact('userId','appliedJob','name','experience','industry','functions','state','city','salary','Experience','SalaryRange','Industry','Functions','Education','State','City','education','gender','email','mobile','company','designation'));
         } catch (\Exception $e) {
                 return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
         }
    }
    public function index(Request $request)
    {
        try
        {

        $Experience=Experience::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $SalaryRange=SalaryRange::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $Industry=Industry::where(['iStatus'=>1,'isDelete'=>0])->orderBy('IndustryName','asc')->get();
        $Functions=Functions::where(['iStatus'=>1,'isDelete'=>0])->orderBy('functionName','asc')->get();
        $State=State::where(['iStatus'=>1,'isDelete'=>0])->orderBy('stateName','asc')->get();
        $City=City::where(['iStatus'=>1,'isDelete'=>0])->orderBy('cityName','asc')->get();

        $jobs = Jobs::select('jobs.*',DB::raw('(select state.stateName from state where state.stateId=jobs.stateId limit 1) as state')
            ,DB::raw('(select city.cityName from city where city.cityId=jobs.cityId limit 1) as city')
             ,DB::raw('(select experience.experienceName from experience where experience.experienceId=jobs.experienceId limit 1) as experience')
             ,DB::raw('(select salary_range.name from salary_range where salary_range.salaryId=jobs.salaryId limit 1) as salary')
             ,DB::raw('(select  industry.IndustryName from  industry where industry.industryId=jobs.industryId limit 1) as industry')
             ,DB::raw('(select functions.functionName from functions where functions.functionId=jobs.functionId limit 1) as functions')
             ,DB::raw('(select education.educationName from education where education.educationId=jobs.educationId limit 1) as education')
             ,DB::raw('(select count(applied_jobs.jobId) from applied_jobs where applied_jobs.jobId=jobs.jobId limit 1) as count')
        )
            ->when($request->jobTitle, fn ($query, $jobTitle) => $query->where('jobTitle','like','%'.$jobTitle.'%'))
            ->when($request->experience, fn ($query, $experience) => $query->where('experienceId','=',$experience))
            ->when($request->salary, fn ($query, $salary) => $query->where('salaryId','=',$salary))
            ->when($request->industry, fn ($query, $industry) => $query->where('industryId','=',$industry))
            ->when($request->functions, fn ($query, $functions) => $query->where('functionId','=',$functions))
            ->when($request->state, fn ($query, $state) => $query->where('stateId','=',$state))
            ->when($request->city, fn ($query, $city) => $query->where('cityId','=',$city))
            ->when($request->date, fn ($query, $ToDate) => $query->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime($ToDate))))
            ->where(['isDelete'=>0,'iStatus'=>1])->orderBy('created_at','desc')->paginate(env('PER_PAGE_COUNT'));

            $jobTitle=$request->jobTitle;
            $experience=$request->experience;
            $industry=$request->industry;
            $functions=$request->functions;
            $state=$request->state;
            $city=$request->city;
            $salary=$request->salary;

        return view('admin.jobs.index', compact('jobs','jobTitle','experience','industry','functions','state','city','Experience','SalaryRange','Industry','Functions','State','City','salary'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $Experience=Experience::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $SalaryRange=SalaryRange::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $Industry=Industry::where(['iStatus'=>1,'isDelete'=>0])->orderBy('IndustryName','asc')->get();
        $Functions=Functions::where(['iStatus'=>1,'isDelete'=>0])->orderBy('functionName','asc')->get();
        $State=State::where(['iStatus'=>1,'isDelete'=>0])->orderBy('stateName','asc')->get();
        $City=City::where(['iStatus'=>1,'isDelete'=>0])->orderBy('cityName','asc')->get();
        $Education=Education::where(['iStatus'=>1,'isDelete'=>0])->orderBy('educationName','asc')->get();


        return view('admin.jobs.add',compact('Experience','SalaryRange','Industry','Functions','State','City','Education'));
    }

    public function store(Request $request)
    {
        try
        {
            $Jobs = new Jobs();
            $Jobs->jobTitle=$request->jobTitle;
            $Jobs->jobDescription=$request->jobDescription;
            $Jobs->educationId=$request->education;
            $Jobs->experienceId=$request->experience;
            $Jobs->salaryId=$request->salary;
            $Jobs->industryId=$request->industry;
            $Jobs->functionId=$request->function;
            $Jobs->stateId=$request->state;
            $Jobs->cityId=$request->city;
            $Jobs->job_end_date=$request->job_end_date;
            $Jobs->enter_by=auth()->user()->id;
            $Jobs->save();

            if($request->saveAdd == 'saveAdd')
            {
                return redirect()->back()->with('success','Job Inserted Successfully');
            }else{
                return redirect()->route('jobs.index')->with('success','Job Inserted Successfully');
            }
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function edit(jobs $jobs,$id)
    {
        try
        {

        $Experience=Experience::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $SalaryRange=SalaryRange::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
        $Industry=Industry::where(['iStatus'=>1,'isDelete'=>0])->orderBy('IndustryName','asc')->get();
        $Functions=Functions::where(['iStatus'=>1,'isDelete'=>0])->orderBy('functionName','asc')->get();
        $State=State::where(['iStatus'=>1,'isDelete'=>0])->orderBy('stateName','asc')->get();
        $City=City::where(['iStatus'=>1,'isDelete'=>0])->orderBy('cityName','asc')->get();
        $Education=Education::where(['iStatus'=>1,'isDelete'=>0])->orderBy('educationName','asc')->get();

        $job = Jobs::where(['jobId' => $id])->first();

        return view('admin.jobs.edit',compact('job','Experience','Education','SalaryRange','Industry','Functions','State','City'));

        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }

    public function update(Request $request, $id)
    {
            try{

            $data = array(
                'jobTitle'=>$request->jobTitle,
                'jobDescription'=>$request->jobDescription,
                'educationId'=>$request->education,
                'experienceId'=>$request->experience,
                'salaryId'=>$request->salary,
                'industryId'=>$request->industry,
                'functionId'=>$request->function,
                'stateId'=>$request->stateId,
                'cityId'=>$request->cityId,
                'job_end_date'=>$request->job_end_date
                );
            Jobs::where("jobId","=",$id)->update($data);

                return redirect()->route('jobs.index')->with('success','Job Updated Successfully');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }
    public function appliedJob(Request $request,$id)
    {
        try
        {
            $jobid=$id;
            $userId=auth()->user()->id;

            $Experience=Experience::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
            $SalaryRange=SalaryRange::where(['iStatus'=>1,'isDelete'=>0])->orderBy('sequence','asc')->get();
            $Industry=Industry::where(['iStatus'=>1,'isDelete'=>0])->orderBy('IndustryName','asc')->get();
            $Functions=Functions::where(['iStatus'=>1,'isDelete'=>0])->orderBy('functionName','asc')->get();
            $State=State::where(['iStatus'=>1,'isDelete'=>0])->orderBy('stateName','asc')->get();
            $City=City::where(['iStatus'=>1,'isDelete'=>0])->orderBy('cityName','asc')->get();

            $jobs=Jobs::select('jobs.jobTitle','jobs.functionId','jobs.industryId',DB::raw('(select  industry.IndustryName from  industry where industry.industryId=jobs.industryId limit 1) as industry')
             ,DB::raw('(select functions.functionName from functions where functions.functionId=jobs.functionId limit 1) as functions')
             )->where(['jobId'=>$jobid])->first();

            $appliedJob = AppliedJob::select('applied_jobs.*','jobs.created_at as jobDate','jobs.jobTitle',DB::raw('(select state.stateName from state where state.stateId=applied_jobs.stateId limit 1) as state')
            ,DB::raw('(select city.cityName from city where city.cityId=applied_jobs.cityId limit 1) as city')
             ,DB::raw('(select experience.experienceName from experience where experience.experienceId=applied_jobs.experienceId limit 1) as experience')
             ,DB::raw('(select  industry.IndustryName from  industry where industry.industryId=applied_jobs.industryId limit 1) as industry')
             ,DB::raw('(select functions.functionName from functions where functions.functionId=applied_jobs.functionId limit 1) as functions')
             ,DB::raw('(select education.educationName from education where education.educationId=applied_jobs.educationId limit 1) as education')
        )
            ->where(['applied_jobs.isDelete'=>0,'applied_jobs.iStatus'=>1,'applied_jobs.jobId'=>$jobid])->orderBy('created_at','desc')
            ->join('jobs', 'jobs.jobId', '=', 'applied_jobs.jobId')
            ->paginate(env('PER_PAGE_COUNT'));
            $jobTitle=$request->jobTitle;
            $experience=$request->experience;
            $industry=$request->industry;
            $functions=$request->functions;
            $state=$request->state;
            $city=$request->city;


        return view('admin.jobs..applied-job', compact('jobs','appliedJob','jobTitle','experience','industry','functions','state','city','Experience','SalaryRange','Industry','Functions','State','City'));
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function delete(Request $request)
    {     
    try{

        $id=$request->jobId;
        $jobs=Jobs::where('jobId','=',$id)->delete();
        
        return back()->with('success','Job Deleted Successfully');
        } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
            }
    }   public function getCities($stateId)
    {
        $cities = City::where('stateId', $stateId)->get();
        return response()->json($cities);
    }

}
