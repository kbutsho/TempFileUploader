<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function uploadTemp(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $file = $request->file('file');

        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $tempPath = public_path('uploads/temp');

        $file->move($tempPath, $filename);

        return response()->json([
            'path' => 'uploads/temp/'.$filename,
            'filename' => $filename,
        ]);
    }

    private function moveTempToFinal($tempPath, $finalDir = 'uploads/products')
    {
        if (! $tempPath || ! file_exists(public_path($tempPath))) {
            return null;
        }

        $finalPathDir = public_path($finalDir);
        if (! file_exists($finalPathDir)) {
            mkdir($finalPathDir, 0755, true);
        }

        $fileName = basename($tempPath);
        rename(public_path($tempPath), $finalPathDir.'/'.$fileName);

        return $finalDir.'/'.$fileName;
    }

    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'photo_path' => 'required|string|max:255',
            'banner_path' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validation failed!');
        }

        $photoFinalPath = $this->moveTempToFinal($request->photo_path);
        $bannerFinalPath = $this->moveTempToFinal($request->banner_path);

        Product::create([
            'name' => $request->name,
            'photo' => $photoFinalPath,
            'banner' => $bannerFinalPath,
        ]);

        return redirect()->back()->with('success', 'Product saved successfully!');
    }
}
