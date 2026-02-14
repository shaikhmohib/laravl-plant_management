<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <title>Document</title>
</head>
<body>
<div class="container">
    <h2>Edit Plant 🌱</h2>
     <form method="POST" action="/plants/update/{{ $plant->id }}" enctype="multipart/form-data">
@csrf

<label>Plant Name</label>
<input type="text" name="name" value="{{ $plant->name }}">

<label>Category</label>
<input type="text" name="category" value="{{ $plant->category }}">

<label>Price</label>
<input type="number" name="price" value="{{ $plant->price }}">

<label>Description</label>
<textarea name="description">{{ $plant->description }}</textarea>

<label>Plant Image</label>
<input type="file" name="image">

@if($plant->image)
    <img src="{{ asset('plant_images/'.$plant->image) }}" class="plant-img">
@endif

<button type="submit" class="btn btn-edit">Update Plant</button>
</form>
</div>
</body>
</html>