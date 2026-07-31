<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class MenuController extends Controller
{
    public function index()
    {
        return view('admin.menu.index');
    }

    public function list()
    {
        $menus = Menu::orderBy('short_order')->orderBy('id')->get()->map(function ($menu) {
            return [
                'id'          => $menu->id,
                'title'       => $menu->title,
                'subtitle'    => $menu->subtitle,
                'price'       => $menu->price,
                'short_order' => $menu->short_order,
                'status'      => $menu->status,
                'image'       => $menu->image ? asset('admin/images/'.$menu->image) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $menus,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'short_order' => 'nullable|integer|min:0',
            'status'      => 'nullable',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        try {
            $imageName = $this->saveImage($request->file('image'));

            Menu::create([
                'title'       => $request->title,
                'subtitle'    => $request->subtitle,
                'price'       => $request->price,
                'short_order' => (int) $request->input('short_order', 0),
                'status'      => $request->boolean('status'),
                'image'       => $imageName,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Menu created successfully',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'short_order' => 'nullable|integer|min:0',
            'status'      => 'nullable',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'price'       => $request->price,
            'short_order' => (int) $request->input('short_order', 0),
            'status'      => $request->boolean('status'),
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($menu->image);
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $menu->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Menu updated successfully',
        ]);
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $this->deleteImage($menu->image);
        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu deleted successfully',
        ]);
    }

    public function toggleStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->status = ! $menu->status;
        $menu->save();

        return response()->json([
            'success' => true,
            'message' => $menu->status ? 'Menu marked available' : 'Menu marked unavailable',
            'status'  => $menu->status,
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
            ->scaleDown(width: 800)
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
