<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Helper;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function indexPage() {
        return redirect()->route('login');
    }

    public function loginUI() {
        return view('login');
    }

    public function login(Request $request) {

        $request->validate([
            'email' => ['required'],
            'pword' => ['required'],
        ],['pword.required' => 'The password field is required.']);

        $user = User::where('email',$request->email)
        ->where('user_status_id',1)
        ->first();

        if(!$user || !Hash::check($request->pword,$user->pword)) {
            return redirect()->back()->withInput()->with('fail','Invalid Email or Password, Please try again.');
        }
    
        $request->session()->put('user', $user);
        return redirect('/dashboard');
    }

    public function logout(Request $request) {
        $request->session()->forget('user');
        $request->session()->flush();
        return redirect()->route('login');
    }

    public function changepw() {
        return view('changepw');
    }

    public function storeChange(Request $request) {

        $user = User::find($request->session()->get('user')['id']);

        if(!Hash::check($request->current_password,$user->pword)) {
            return redirect()->back()->with('fail','Your current password is incorrect.');
        }

        $validated = $request->validate([
            'password' => ['required', 'max:50','min:8','confirmed'],
            'password_confirmation' => ['required'],
        ]);

        $user->pword = Hash::make($request->password);
        $user->pword_reset = 0;
        $user->update();

        $request->session()->forget('user');
        $request->session()->flush();
        return redirect()->route('login')->with('success','Your have successfully changed your password. Please login your account');

        return $request;
    }


    public function index()
    {
        if(Helper::isAdmin()) { 
            $users = User::join('user_role','users.user_role_id','=','user_role.id')
            ->join('user_status','users.user_status_id','=','user_status.id')
            ->get(['users.*','user_role.description as role','user_status.description as status']);
            return view('dashboard.users.list',['users'=>$users]);
        }
        return redirect()->back();
       
    }

    public function myAccount() {
        return view("dashboard.my-account");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(Helper::isAdmin()) { 
            return view('dashboard.users.create');
        }
        return redirect()->back();
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required','unique:users','email'],
            'firstname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'lastname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'user_role_id' => ['required'],
            'user_status_id' => ['required'],
        ]);

        $model = new User;
        $model->first_name = $request->firstname;
        $model->middle_name = $request->middlename ?? '';
        $model->last_name = $request->lastname;
        $model->email = $request->email;
        $model->user_status_id = $request->user_status_id;
        $model->user_role_id = $request->user_role_id;
        $model->pword = Hash::make($request->email);
        $model->pword_reset = 1;

        if($model->save()) {
            return redirect()->route('dashboard.users.list')->with('success','Record has been successfully added.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(Helper::isAdmin()) { 
            $user = User::find($id);
            return view('dashboard.users.edit',['user' => $user]);
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'email' => ['required'],
            'firstname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'middlename' => ['max:30','regex:/^[a-zA-Z\s]+$/'],
            'lastname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'user_role_id' => ['required'],
            'user_status_id' => ['required'],
        ]);

        $model = User::find($id);

        $model->first_name = $request->firstname;
        $model->middle_name = $request->middlename;
        $model->last_name = $request->lastname;
        $model->email = $request->email;
        $model->user_status_id = $request->user_status_id;
        $model->user_role_id = $request->user_role_id;
        $model->update();

        return redirect()->route('dashboard.users.list')->with('success','Record has been successfully updated.');
    }

    public function reset(string $id)
    {
        $model = User::find($id);
        $model->pword = Hash::make($model->email);
        $model->pword_reset = 1;
        $model->update();
        return redirect()->route('dashboard.users.list')->with('success','Record has been successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
