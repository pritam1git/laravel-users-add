<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard for all users
    public function dashboard(){
        return view('admin.dashboard');
    }

    // Profile view
    public function profile(){
        $user = Auth::user();
        return view('admin.users.profile', compact('user'));
    }

    // Users list (admin only)
    public function index(){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Create user form (admin only)
    public function create(){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');
        return view('admin.users.create');
    }

    // Store new user (admin only)
    public function store(Request $request){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:4',
            'image'=>'nullable|image|max:2048',
        ]);

        $data = $request->only('name','email');
        $data['password'] = Hash::make($request->password);
        $data['is_admin'] = $request->is_admin ?? 0;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        User::create($data);
        return redirect()->route('users.index')->with('success','User added successfully');
    }

    // Edit user form (admin only)
    public function edit($id){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Update user (admin only)
    public function update(Request $request, $id){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');
        $user = User::findOrFail($id);

        $request->validate([
            'name'=>'required',
            'email'=>"required|email|unique:users,email,$id",
            'password'=>'nullable|min:4',
            'image'=>'nullable|image|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if($request->password){
            $user->password = Hash::make($request->password);
        }

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $user->image = $filename;
        }

        $user->save();
        return redirect()->route('users.index')->with('success','User updated successfully');
    }

    // Delete user (admin only)
    public function destroy($id){
        if (!Auth::user()->is_admin) abort(403,'Unauthorized');
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully');
    }
}
