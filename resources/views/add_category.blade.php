<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Hi</h1>
    <h3 for="">Add category</h3>
    
    <form action="addcategory" method="post">
        @csrf
    <label for="">Category name</label>
    <input type="text" name="name" id="" required><br>
    <h3>Select category</h3>
    @if ($category)
        
         <select name="select" id=""  >
        <option value="0">Select</option>
        @foreach ($category as $category)
             <option value={{  $category->id  }}>{{ $category->name }}</option>
            
        @endforeach
       
    </select>
    @endif
   <br><br>
    <input type="submit" value="Submit">

    </form>
    @if(session('message'))
        <p style="color: Green">{{ session('message') }}</p>
    @endif
</body>
</html>