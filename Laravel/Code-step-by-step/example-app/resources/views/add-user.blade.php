<html>
<head>
    @vite(['resources/css/app.css', 'resources/css/custom.css'])
    @vite(['resources/js/app.js'])

</head>
<body>
<form action="/add-user" method="post">
    @csrf
    <input type="text" name="username" placeholder="enter user name"/>
    <br/>
    <input type="phone" name="phone" placeholder="enter user phone"/>
    <br/>
    <input type="email" name="email" placeholder="enter user email"/>
    <br/>
    <input type="date" name="dob"/>
    <br/>
    <Label>Gender</Label>
    <input type="radio" name="gender" value="male"/><span>Male</span>
    <input type="radio" name="gender" value="female"/><span>Female</span>
    <br/>
    <Label>Skils</Label>
    <input type="checkbox" name="skills[]" value="laravel"/><span>Laravel</span>
    <input type="checkbox" name="skills[]" value="angular"/><span>Angular</span>
    <input type="checkbox" name="skills[]" value="react"/><span>React</span>
    <br/>
    <select name="" id="">
        <option value=""></option>
        <option value="noida">Noida</option>
        <option value="delhi">Delhi</option>
    </select>
    <br/>
    <input type="range" name="range" min="18"    max="100"/>
    <br/>
    <textarea name="bio">
    </textarea>

    <br/>
    <button>add new user</button>
</form>

</body>
</html>
