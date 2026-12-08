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
    <button>add new user</button>
</form>

</body>
</html>
