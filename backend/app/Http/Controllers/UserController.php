<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\User;
use App\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        $users = User::with('role')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|max:100','email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed','role_id'=>'nullable|exists:roles,id'
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('users.index')->with('success','User created');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'=>'required|max:100','email'=>"required|email|unique:users,email,{$user->id}",
            'role_id'=>'nullable|exists:roles,id','active'=>'sometimes|boolean'
        ]);
        $user->update($data);
        return redirect()->route('users.index')->with('success','User updated');
    }
}
