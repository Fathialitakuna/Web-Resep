<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Recipe Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
</head>
<body>

<div class="form-container">
  <div class="form-image-side">
    <img src="{{ asset('img/chef.jpg') }}" alt="Chef Image">
  </div>

  <div class="form-side">
    <h4>About Us</h4>
    <h2>Cooking Together<br>With The Expert</h2>

    <!-- untuk mengirim data -->
    <form action="{{ route('reseps.store') }}" method="POST">
      @csrf 
      <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" placeholder="Enter recipe title">
      </div>

      <div class="form-group">
        <label for="content">Recipe</label>
        <textarea id="content" name="content" placeholder="Write your recipe here..."></textarea>
      </div>

      <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date">
      </div>

      <div class="form-group">
        <label for="by">By</label>
        <input type="text" id="by" name="by" placeholder="Your name">
      </div>

      <button type="submit">Submit Recipe</button>
    </form>
  </div>
</div>

</body>
</html>
