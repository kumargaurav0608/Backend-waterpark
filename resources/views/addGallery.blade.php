<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Photos to Gallery</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<a href="{{ url('/Gallery') }}" class="btn btn-primary p-2 m-2">Back</a>
<div class="border border-dark col-lg-6 m-auto mt-2 p-4 ">
    <!-- It is never too late to be what you might have been. - George Eliot -->
     <h1 class="text-center ">Add images to Gallery </h1>
     @if (session('success'))
        <div  class="alert alert-success" >
            {{ session('success') }}
        </div>
     @endif

    <form action="{{ route('gallery.store') }}" method="post" enctype="multipart/form-data" class="col-lg-6">
    @csrf
    <div class="mb-3">
        <label for="Title" class="form-label">Title</label>
        <input type="text" class="form-control" placeholder="Enter image name" name="imagetitle" id="imagetitle">
    </div>

     <div class="mb-3">
        <label for="photo">Select Photos</label>
        <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid
        @enderror">
         @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
        @enderror
     </div>

     <button type="submit" class="btn btn-primary ">Upload Photos</button>

    </form>


</div>

</body>
    <!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 </html>
