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
<a href="{{ url('/') }}" class="btn btn-primary p-2 m-2">Back</a>

<a href="{{ url('/add-photos') }}" class="btn btn-primary p-2 m-2">Add Photos</a>

<!-- List of all Gallery -->

</body>
</html>