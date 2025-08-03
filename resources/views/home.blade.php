<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Laravel Project</title>
</head>
<body>
    @auth
    <h1>Logged in</h1>
    <form action="/logout" method="POST">
        @csrf
        <button>LOGOUT</button>
    </form>
    <div style="border: 3px solid black;">
        <h2>Create a new post</h2>
        <form action="/create-post" method='POST'>
            @csrf
            <input type="text" name="title" placeholder="Blog Title:">
            <textarea name="body" placeholder="What are your thoughts?"></textarea>
            <button>Post!</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>Current Posts</h2>
        @foreach($posts as $post)
        <div style="background-color: gray; padding:10px; margin:10px"> 
            <h3>{{$post['title']}}</h3>
            <p>{{$post['body']}}</p>
            <p><a href="/edit-post/{{$post->id}}">Edit</a></p>
            <form action="/delete-post/{{$post->id}}" method="POST">
                @csrf
                @method('DELETE')
                <button>Delete</button>
            </form>
        </div>
        @endforeach
    </div>

    @else
    <h1>Test page</h1>
    <div style="border: 3px solid black;">
        <h2>REGISTER</h2>
        <form action="/register" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Name">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button>Register</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>LOGIN</h2>
        <form action="/login" method="POST">
            @csrf
            <input type="text" name="loginname" placeholder="Name">
            <input type="password" name="loginpassword" placeholder="Password">
            <button>Log In</button>
        </form>
    </div>
    <div style="border: 3px solid black;">
        <h2>All Posts</h2>
        @foreach($allPosts as $post)
        <div style="background-color: gray; padding:10px; margin:10px"> 
            <h3>{{$post['title']}} <sub> by {{$post->user->name}}</sub></h3>
            <p>{{$post['body']}}</p>
        </div>
        @endforeach
    </div>
    @endauth


</body>
    
</html>