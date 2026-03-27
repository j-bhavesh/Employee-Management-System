<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('profile');

        return view('employee.profile.edit', compact('user'));
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $user->update(['name' => $request->string('name')]);

        $payload = $request->only(['phone', 'address', 'date_of_birth']);

        if ($request->hasFile('profile_image')) {
            $existing = $user->profile?->profile_image;
            if ($existing) {
                Storage::disk('public')->delete($existing);
            }

            $payload['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->profile()->updateOrCreate([], $payload);

        return to_route('employee.profile.edit')->with('status', 'Profile updated successfully.');
    }
}
