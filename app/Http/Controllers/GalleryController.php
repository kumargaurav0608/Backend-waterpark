<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryModel;

class GalleryController extends Controller
{
    //
     public function index()
    {
        return view('Gallery');
    }
    public function create()
    {
        return view('addGallery');
    }

    public function store(Request $request){
        // dd($request->file('photo'));

       $request->validate(
        
        [
             'imagetitle'=>'required',
             'photo' => 'required|image|max:2048',
        ]
        );

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');  // Get the UploadedFile object

        // Get original file name without extension
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // Get file extension
        $extension = $file->getClientOriginalExtension();

        // Sanitize filename (optional)
        $originalName = Str::slug($originalName);

        // Create unique filename
        $filename = $originalName . '_' . time() . '.' . $extension;

        // Store file in 'photos' directory of 'public' disk
        $path = $file->storeAs('photos', $filename, 'public');


            GalleryModel::create([
                'title'=>$request->imagetitle,
                'image'=>$path,
            ]);
           
        }

        return back()->with('success', 'Photos uploaded successfully!');
    }

    //get data 
    
}
