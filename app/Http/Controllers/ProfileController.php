<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(Request $request): RedirectResponse
{
    $user = $request->user();

    $data = $request->validate([
        'surname'    => 'required|string|max:255',
        'name'       => 'required|string|max:255',
        'patronymic' => 'nullable|string|max:255',
        'phone'      => 'nullable|string|max:20|unique:users,phone,' . $user->id,
        'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
    ]);

    $user->fill($data);

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}
public function orders(Request $request)
{
    $orders = $request->user()
        ->orders()
        ->latest()
        ->paginate(10);

    return view('profile.orders', compact('orders'));
}
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
