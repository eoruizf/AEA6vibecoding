<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\StoresFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use StoresFiles;

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        unset($data['photo']);

        $oldPhoto = $user->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $this->storeFile($request, 'photo', 'users');
            $data['photo'] = $newPhoto;
        } elseif ($request->boolean('remove_photo') && $user->photo) {
            $data['photo'] = null;
        }

        $this->withStoredFiles($newPhoto, fn (): bool => $user->update($data));

        if ($oldPhoto && $oldPhoto !== $user->photo) {
            $this->deleteFiles($oldPhoto);
        }

        return back()->with('success', 'Perfil actualizado.');
    }
}
