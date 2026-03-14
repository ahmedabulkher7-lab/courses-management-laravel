<!DOCTYPE html>
<html>
<style>
form {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

label {display: block;}

input[type=text], select {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #4CAF50;
  color: white;
  padding: 14px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #45a049;
}
</style>
<body>

<h2>تعديل الرحلة</h2>

<form action="{{ route('save_u_flight', $data['id']) }}" method="post">
    @csrf
  <label for="name"> Name</label>
  <input type="text" id="name" name="name" value="{{ old('name', $data['name']) }}" >
  <label for="notes"> Notes</label>
  <input type="text" id="notes" name="notes" value="{{ old('notes', $data['notes']) }}" >
  
  @error('name')
      <span style="color:red;">
        {{ $message }}
      </span>
  @enderror


  <input type="submit" value="Submit">
</form>

</body>
</html>