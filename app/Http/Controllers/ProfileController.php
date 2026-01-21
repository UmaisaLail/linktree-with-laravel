<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function addProfilePage(){
        $user = auth()->user();
        return view('profile.create', compact('user'));
    }
    public function saveProfile(request $request, $id){
        $data = $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'facebook' => 'nullable',
            'twitter' => 'nullable',
            'instagram' => 'nullable',
            'linkedin' => 'nullable',
            'github' => 'nullable',
            'website' => 'nullable',
            'whatsapp' => 'nullable',

        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profiles', 'public');
        }

        $user = User::find($id);
        $user->update($data);
        return redirect()->route('dashboard');
    }
    public function profile($username){
        $user = User::where('username', $username)->first();
        $user->load('links');
        return view('profile.view', compact('user'));
    }
    public function editProfile(){
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }
    public function profileView(){
        $user = auth()->user();
        $user->load('links');
        return view('profile', compact('user'));
    }

    public function templates(){
        $user = auth()->user();
        return view('profile.templates', compact('user'));
    }

    public function updateTemplate(Request $request){
        $data = $request->validate([
            'template' => 'required|string|in:default,gradient,dark,minimal,neon,glassmorphism'
        ]);

        auth()->user()->update($data);
        return redirect()->back()->with('success', 'Template updated successfully!');
    }
}
