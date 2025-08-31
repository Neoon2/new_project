<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MainController extends Controller
{
    public function editProfile(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $user = Auth::user();
        $relativePath = null;

        if ($request->hasFile('image')) {
            $directory = public_path('images/profile');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $file = $request->file('image');
            $uniqueFilename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $uniqueFilename);

            $relativePath = "images/profile/{$uniqueFilename}";

            // Optional: delete old image if needed
            if ($user->image && file_exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }

            $user->update([
                'image' => $relativePath,
            ]);
        }

        return back()->with('success', 'Image uploaded successfully.');
    }
    public function editname(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $user = Auth::user();
        [$firstName, $lastName] = explode(' ', $request->name, 2);
        $user->first_name = $firstName;
        $user->last_name = $lastName ?? '';
        $user->save();

        return back()->with('success', 'Name updated successfully.');
    }

    public function editemail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->email_verified_at = null; // force re-verification if needed
        $user->save();

        return back()->with('success', 'Email updated successfully.');
    }

    public function editphone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $user = Auth::user();
        $user->phone = $request->phone;
        $user->save();

        return back()->with('success', 'Phone updated successfully.');
    }

    public function editgender(Request $request)
    {
        $request->validate([
            'gender' => 'required|in:Male,Female,Other',
        ]);

        $user = Auth::user();
        $user->gender = $request->gender;
        $user->save();

        return back()->with('success', 'Gender updated successfully.');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

       if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->back()
        ->with('status', 'password-updated')
        ->with('success', 'Password updated successfully.');  
    }
}
