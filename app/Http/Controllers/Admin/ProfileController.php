<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'image' => 'nullable|image|max:4096',
        ]);

        $data = [
            'email' => $request->email ?: null,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($user->image);
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data'    => [
                'email' => $user->email,
                'phone' => $user->phone,
                'image' => $user->image ? asset('admin/images/'.$user->image) : null,
            ],
        ]);
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        if (! Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Old password is wrong',
            ], 422);
        }

        $user->update([
            'password' => $request->new_password,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }

    private function saveImage($file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = Str::uuid().'.'.$ext;
        $path = public_path('admin/images');

        if (! is_dir($path)) {
            mkdir($path, 0755, true);
        }

        ImageManager::usingDriver(Driver::class)
            ->decode($file)
            ->cover(400, 400)
            ->save($path.DIRECTORY_SEPARATOR.$name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        if (! $name) {
            return;
        }

        $full = public_path('admin/images/'.$name);
        if (is_file($full)) {
            unlink($full);
        }
    }
}
