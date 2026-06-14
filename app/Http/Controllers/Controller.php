<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Pricing;
use App\Models\Slider;
use App\Models\Jobpost;
use App\Models\Cities;
use App\Models\Industry;
use App\Models\JobType;
use App\Models\CareerUsers;
use App\Models\AppliedJobposts;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    function language(Request $request)
    {
        session()->put('locale', $request->lang);
        App::setLocale($request->lang);


        $lang = resource_path('lang/' . session()->get('locale'));
        Cache::forget('translations');
        Cache::rememberForever('translations', function () use ($lang) {
            return collect(File::allFiles($lang))->flatMap(function ($file) {
                return [
                    $translation = $file->getBasename('.php') => trans($translation),
                ];
            })->toJson();
        });

        return redirect()->back();
    }

    function theme(Request $request)
    {
        session()->put('theme', $request->theme);

        return redirect()->back();
    }

    function quroosh()
    {

        $slider = Slider::where('status', 'published')
            ->where('add_to', 'quroosh')
            ->orderBy('order')
            ->get();

         $section = Service::where('slug', 'quroosh')
            ->with('features')
            ->firstOrFail();


        $pricing = Pricing::orderBy('order')->get();
        $i = 0;
        foreach ($pricing as $plane) {
            $pricing[$i]->pricing_check = Pricing::select('pricing_checklist.title', 'pricing_checklist.title_ar')
                ->leftJoin('pricing_check', 'pricing.id', '=', 'pricing_check.pricing_id')
                ->leftJoin('pricing_checklist', 'pricing_checklist.id', '=', 'pricing_check.pricing_checklist_id')
                ->WHERE('pricing.id', $plane->id)
                ->orderBy('pricing_checklist.order')
                ->get();


            $pricing[$i]->pricing_uncheck = Pricing::select('pricing_checklist.title', 'pricing_checklist.title_ar')
                ->leftJoin('pricing_uncheck', 'pricing.id', '=', 'pricing_uncheck.pricing_id')
                ->leftJoin('pricing_checklist', 'pricing_checklist.id', '=', 'pricing_uncheck.pricing_checklist_id')
                ->WHERE('pricing.id', $plane->id)
                ->orderBy('pricing_checklist.order')
                ->get();
            $i++;
        }


        return view('sections.quroosh', compact('section', 'pricing', 'slider'));
    }

    function login()
    {
        $isCareer= true;





        return view('sections.login', compact('isCareer'));
    }

    function career_register(Request $request)
    {

        $isCareer= true;




        $careerUsers = CareerUsers::where('email', $request->email)
        ->get();

if(isset($careerUsers[0])){
    //print_r($careerUsers[0]['password']);
    //exit;

        return redirect()->route('login');

    }else{

        $createdat = date('Y-m-d');

        $user = new CareerUsers();
        $user->fullname = $request->fullname ?? null;
        $user->email = $request->email ?? null;
        $user->role_id = 1;
        $user->password = password_hash($request->password, PASSWORD_DEFAULT) ?? null;
        $user->createdat = $createdat;





        if ($user->save()) {
            $careerUsers2 = CareerUsers::where('email', $request->email)
            ->get();
            //return redirect()->route('career');
            Session::put('email', $careerUsers2[0]['email']);
            Session::put('role_id', $careerUsers2[0]['role_id']);
            Session::put('id_user', $careerUsers2[0]['id_user']);
            Session::put('lastActive', time());
        }
        return redirect()->route('career');
    }




        //return view('sections.login', compact('isCareer'));
    }


    function change_resume(Request $request)
    {

        if($request->resume){

            $request->validate([
                'resume' => 'required|mimes:pdf',
            ]);

        $email = Session::get('email');
  $resume = $request->resume->getClientOriginalName();




  //hash email
  $hash = md5($email);
  $filename = $hash . $resume;


    if (move_uploaded_file($request->file('resume'), 'assets/resume/' . $filename)) {

        CareerUsers::where('email',$email)->update(['resume' => $filename]);
    }

}

        $isCareer= true;


    return redirect()->route('career.career_myresume');



        //return view('sections.login', compact('isCareer'));
    }


    function change_pic(Request $request)
    {
        if($request->picture){
            $request->validate([
                'picture' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            ]);
        $email = Session::get('email');
  $picture = $request->picture->getClientOriginalName();




  //hash email
  $hash = md5($email);
  $filename = $hash . $picture;


    if (move_uploaded_file($request->file('picture'), 'assets/images/' . $filename)) {

        CareerUsers::where('email',$email)->update(['profile_pic' => $filename]);
    }

    }

        $isCareer= true;


    return redirect()->route('career.career_editprofile');



        //return view('sections.login', compact('isCareer'));
    }

    function change_password(Request $request)
    {
        if($request->newPassword){
        $email = Session::get('email');
        $newPassword = $request->newPassword;

        $password = password_hash($newPassword, PASSWORD_DEFAULT);




        CareerUsers::where('email',$email)->update(['password' => $password]);

    }

        $isCareer= true;


    return redirect()->route('career.career_editprofile');



        //return view('sections.login', compact('isCareer'));
    }



    function change_profile(Request $request)
    {
        if($request->fullname){
        $email_sess = Session::get('email');
        $fullName = $request->fullname;
        $email = $request->email;
        $aboutme = $request->aboutme;
        $headline = $request->headline;
        $phoneno = $request->phoneno;
        $dob = $request->dob;
        $gender = $request->gender;
        $region = $request->region;
        $city = $request->city;
        $address = $request->address;
        $education = $request->education;
        $skills = $request->skills;





        CareerUsers::where('email',$email_sess)->update(['fullname' => $fullName,'email' => $email,'aboutme' => $aboutme,'headline' => $headline,'contactno' => $phoneno,'dob' => $dob,'gender' => $gender,'state_id' => $region,'city_id' => $city,'address' => $address,'education_id' => $education,'skills' => $skills]);

        return redirect()->route('career.career_dashboard');
        //
    }




    return redirect()->route('career.career_editprofile');



        //return view('sections.login', compact('isCareer'));
    }

    function career_login(Request $request)
    {

        $isCareer= true;


        $careerUsers = CareerUsers::where('email', $request->email)
        ->get();

if(isset($careerUsers[0])){
    //print_r($careerUsers[0]['password']);
    //exit;
        if (password_verify($request->password, $careerUsers[0]['password']) && $careerUsers[0]['email'] == $request->email) {

            //return redirect()->route('career');
            Session::put('email', $careerUsers[0]['email']);
            Session::put('role_id', $careerUsers[0]['role_id']);
            Session::put('id_user', $careerUsers[0]['id_user']);
            Session::put('lastActive', time());
        }
        return redirect()->route('career');
    }else{
        return redirect()->route('login');
    }




        //return view('sections.login', compact('isCareer'));
    }




    function career_logout()
    {


        $isCareer= true;

        Session::flush();



        return redirect()->route('career');
        //return view('sections.login', compact('isCareer'));
    }


    function career_dashboard()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.dashboard', compact('isCareer'));
    }

    function career_add_job()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.addJob', compact('isCareer'));
    }


    function career_manage_job()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.manageJobs', compact('isCareer'));
    }

    function career_manage_applications()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.manageApplications', compact('isCareer'));
    }

    function career_editprofile()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.editProfile', compact('isCareer'));
    }

    function career_myresume()
    {


        $isCareer= true;

        //Session::flush();



        //return redirect()->route('career');
        return view('sections.myResume', compact('isCareer'));
    }

    function career()
    {
        $isCareer= true;

        $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
        ->orderByDesc('createdat')
        ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
        ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
        ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
        ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
        ->get();

        $districtOrCities = Cities::orderBy('name')
            ->get();

        $jobCategories = Industry::orderBy('name')
            ->get();

        $jobsType = JobType::orderBy('type')
            ->get();



        return view('sections.findJobs', compact('job_post','districtOrCities','jobCategories','jobsType','isCareer'));
    }

    function search(Request $request)
    {

        $isCareer= true;

        if($request->searchKeyword){
            $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
            ->orderByDesc('createdat')
            ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
            ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
            ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
            ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
            ->where('jobtitle', 'like', '%' . $request->searchKeyword . '%')
            ->get();
        }else if($request->location_search){
            $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
            ->orderByDesc('createdat')
            ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
            ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
            ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
            ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
            ->where('job_post.city_id', $request->location_search)
            ->get();
        }else if($request->category_search){
            $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
            ->orderByDesc('createdat')
            ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
            ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
            ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
            ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
            ->where('job_post.industry_id', $request->category_search)
            ->get();
        }else if($request->job_type_search){
            $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
            ->orderByDesc('createdat')
            ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
            ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
            ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
            ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
            ->where('job_post.job_status', $request->job_type_search)
            ->get();
        }else{
            $job_post = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'industry.name as job_category', 'company.profile_pic as profile_pic')
            ->orderByDesc('createdat')
            ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
            ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
            ->leftJoin('industry', 'job_post.industry_id', '=', 'industry.id')
            ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
            ->get();
        }



        $districtOrCities = Cities::orderBy('name')
            ->get();

        $jobCategories = Industry::orderBy('name')
            ->get();

        $jobsType = JobType::orderBy('type')
            ->get();



        return view('sections.findJobs', compact('job_post','districtOrCities','jobCategories','jobsType','isCareer'));
    }

    function career_details($id_jobpost)
    {
        $isCareer= true;

        $jobDetails = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'states.name as states_name', 'company.companyname as companyname', 'company.profile_pic as profile_pic', 'education.name as education_name')
        ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
        ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
        ->leftJoin('states', 'job_post.state_id', '=', 'states.id')
        ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
        ->leftJoin('education', 'job_post.edu_qualification', '=', 'education.id')
        ->where('id_jobpost', $id_jobpost)
        ->firstOrFail();

        if(Session::get('id_user')){

        $jobpost = AppliedJobposts::where('id_user', Session::get('id_user'))
        ->where('id_jobpost', $id_jobpost)
        ->get();

        if(isset($jobpost[0])){
            $isApplied= false;
        }else{
            $isApplied= true;
        }
    }else{
        $isApplied= true;
    }





        return view('sections.jobDetails', compact('jobDetails','isCareer','isApplied'));
    }

    function career_applyjob($id_jobpost)
    {
        $isCareer= true;

        if(Session::get('id_user')){

        }else{
            return redirect()->route('login');
        }


        $createdat = date("Y-m-d");


        $appjob = new AppliedJobposts();
        $appjob->id_user = Session::get('id_user');
        $appjob->id_jobpost = $id_jobpost;
        $appjob->id_company = 4;
        $appjob->id_applied = 0;
        $appjob->createdat = $createdat;

        $appjob->save();


        $jobDetails = Jobpost::select('job_post.*', 'districts_or_cities.name as city_name', 'job_type.type as job_type', 'states.name as states_name', 'company.companyname as companyname', 'company.profile_pic as profile_pic', 'education.name as education_name')
        ->leftJoin('districts_or_cities', 'job_post.city_id', '=', 'districts_or_cities.id')
        ->leftJoin('job_type', 'job_post.job_status', '=', 'job_type.id')
        ->leftJoin('states', 'job_post.state_id', '=', 'states.id')
        ->leftJoin('company', 'job_post.id_company', '=', 'company.id_company')
        ->leftJoin('education', 'job_post.edu_qualification', '=', 'education.id')
        ->where('id_jobpost', $id_jobpost)
        ->firstOrFail();


        if(Session::get('id_user')){

        $jobpost = AppliedJobposts::where('id_user', Session::get('id_user'))
        ->where('id_jobpost', $id_jobpost)
        ->get();

        if(isset($jobpost[0])){
            $isApplied= false;
        }else{
            $isApplied= true;
        }
    }else{
        $isApplied= true;
    }





        return view('sections.jobDetails', compact('jobDetails','isCareer','isApplied'));
    }

}
