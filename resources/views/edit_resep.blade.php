<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
            <form action="{{ route('reseps.update', $resep->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title">Title</label>
                    <input name="title" type="text" value="{{$resep->title}}"> 
                </div>

                <!-- untuk meng get data dari id di bagian table yang bersifat textarea -->
                <div class="form-group">
                    <label for="content">Recipe</label>
                    <textarea id="content" name="content" value="">{{$resep->content}}</textarea>
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input name="date" type="date" value="{{$resep->date}}">
                </div>

                <div class="form-group">
                    <label for="by">By</label>
                    <input name="by" type="text" value="{{$resep->by}}">
                </div>

                <button type="submit">Submit Recipe</button>
            </form>
        </div>
    </div>
</body>

</html>