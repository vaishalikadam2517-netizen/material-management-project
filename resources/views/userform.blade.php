<div>
<h1>User Details</h1>
<form  action="adduser"  method='post'> 
 @csrf
Username:<input align="center" type='text' name='username' />
<span style="color:red">@error('username') {{$message}} @enderror</span> 
   <br/>
   Email: <input align="center" type='text' name='email' />
   <span style="color:red">@error('email') {{$message}} @enderror</span>
     <br/>
     mobile number: <input type='text' name='mbno' align="center" />
     <span style="color:red">@error('mbno') {{$message}} @enderror</span>
     <br/>
     <label for="PHP">PHP 
        <input type="checkbox" name='skill[]' id='php' value='php'>
     </label>
     <label for="HTML">HTML 
        <input type="checkbox" name='skill[]' id='html' value='html'>
     </label>
     <label for="CSS">CSS 
        <input type="checkbox" name='skill[]' id='css' value='css'>
     </label>
     <span style="color:red">@error('skill') {{$message}} @enderror</span>
     <br/>
     <label for="Male">Male 
        <input type="radio" name='gender' id='male' value='male'>
     </label>
     <label for="Female">Female 
        <input type="radio" name='gender' id='female' value='female'>
     </label> 
     <span style="color:red">@error('gender') {{$message}} @enderror</span>
     <br/>
     City:<select name=city> 
     <span style="color:red">@error('city') {{$message}} @enderror</span>
        <option value="Atpadi">Atpadi</option>
        <option value="kauthuli">kauthuli</option> 
        <option value="vita">vita</option>
        <option value="sangli">sangli</option></select>
        <br/>

    <button style='center'> submit</button>
</form>
</div>
<style>
form {
    text-align: center;
    border: 1px solid #ccc;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 300px;
    background-color: #f9f9f9;
  
}

input {
  margin: 10px;
}

button {
  margin: 5px;
}
</style>