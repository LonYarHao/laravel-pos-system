<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
     // Show edit profile form
    public function editProfile()
    {
        return view('user.profile.edit');
    }

    // Handle profile update
    public function updateProfile(Request $request)
    {
        $this->checkProfileValidation($request);

        $data = $this->getProfileData($request);

        // If user uploaded a new image
        if ($request->hasFile('image')) {
            if (Auth::user()->profile != null) {
                $oldImagePath = public_path('profile/' . Auth::user()->profile);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $fileName = uniqid() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('profile'), $fileName);
            $data['profile'] = $fileName;
        } else {
            $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($data);

        Alert::success('Success', 'Profile updated successfully!');
        return back();
    }

    // Get data from request
    private function getProfileData($request)
    {
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];
    }

    // Change Password Page
        public function changePassword() {
            return view('user.profile.changePassword'); // path matches user section
        }

        // Handle Change Password
        public function changePasswordAction(Request $request) {
            $userRegisterPassword = Auth::user()->password;

            if (Hash::check($request->oldPassword, $userRegisterPassword)) {
                $this->checkPasswordValidation($request);

                User::where('id', Auth::user()->id)->update([
                    'password' => Hash::make($request->newPassword)
                ]);

                Alert::success('Success Title', 'Password changed successfully');
                return back();
            } else {
                Alert::error('Process fail....', 'Old password does not match!');
                return back();
            }
        }

        // Validation logic
        private function checkPasswordValidation($request) {
            $request->validate([
                'oldPassword' => 'required',
                'newPassword' => 'required|min:6|max:12',
                'confirmPassword' => 'required|min:6|max:12|same:newPassword',
            ]);
        }

    // Validation rules
    private function checkProfileValidation($request)
    {
        $request->validate([
            'name' => 'required|min:2|max:30',
            'email' => 'required|email|unique:users,email,'.Auth::user()->id,
            'phone' => 'required|max:12',
            'address' => 'nullable|max:200',
            'image' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg,gif',
        ]);
    }
}
