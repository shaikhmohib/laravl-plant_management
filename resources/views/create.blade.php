<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

</head>
<body>
    <div class="container">
    <h2>Add New Plant 🌿</h2>
    <form method="POST" action="/plants/store" enctype="multipart/form-data">
@csrf

<label>Plant Name</label>
<input type="text" name="name">

<label>Category</label>
<input type="text" name="category">

<label>Price</label>
<input type="number" name="price">

<label>Description</label>
<textarea name="description"></textarea>

<label>Plant Image</label>
<input type="file" name="image">

<button type="submit" class="btn btn-edit">Save Plant</button>
</form>
</div>
</body>
</html>