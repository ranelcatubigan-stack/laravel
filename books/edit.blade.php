<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookStore</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>



<div class="container">
  <h1>BookStore</h1>



  <form action="/books/{{ $item->id }}" method="POST" class="product-form">
    @csrf
    @method('PUT')
    

    <div class="form-group">
      <label for="book_nameinput">Book Name:</label>
      <input type="text" id="book_name" name="book_nameinput" value="{{ $item->book_name }}">
    </div>


    <div class="form-group">
      <label for="book_authorinput">Book Author:</label>
      <input type="text" id="book_author" name="book_authorinput" value="{{ $item->book_author }}">
    </div>

    <div class="form-group">
      <label for="book_stockinput">Book Stock:</label>
      <input type="text" id="book_stock" name="book_stockinput" value="{{ $item->book_stock }}">
    </div>

    <div class="form-group">
    <label for="book_dateinput">Book Date:</label>
    <input type="date" id="book_date" name="book_dateinput" class="form-control" value="{{ $item->book_date }}">
    </div>
    
    <button type="submit" class="btn-submit">Save</button>
  </form>

  <hr>

  <a href="/books">Back</a>

</body>
</html>