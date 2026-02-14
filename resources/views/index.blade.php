<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
    <h2>🌱 Plant Management System</h2>
<a href="/plants/create" class="btn btn-add">+ Add New Plant</a>
    </div>

    <div class="plant-grid">
        @foreach($plants as $plant)
        <div class="plant-card">

            <img src="{{ asset('plant_images/'.$plant->image) }}" alt="Plant Image">

            <h3>{{ $plant->name }}</h3>
            <p class="category">{{ $plant->category }}</p>
            <p class="price">₹ {{ $plant->price }}</p>

            <div class="actions">
                <a href="/plants/edit/{{ $plant->id }}" class="btn btn-edit">Edit</a>
                <a href="/plants/delete/{{ $plant->id }}" class="btn btn-delete">Delete</a>
            </div>

        </div>
        @endforeach
    </div>

</div>

</body>
</div>
</body>
</html>