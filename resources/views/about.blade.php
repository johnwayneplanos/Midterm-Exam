<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        color: #333;
        margin: 40px;
        line-height: 1.6;
    }

    h1, h2, h3 {
        color: #2c3e50;
    }

    a {
        text-decoration: none;
        color: #007bff;
        margin: 0 10px;
    }

    a:hover {
        text-decoration: underline;
    }

    nav {
        margin-top: 30px;
        padding-top: 10px;
        border-top: 1px solid #ccc;
    }

    ol, ul {
        margin-left: 30px;
    }

    div.gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    div.gallery img {
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }

    div.gallery img:hover {
        transform: scale(1.05);
    }

    hr {
        margin-top: 30px;
    }
</style>

</head>
<body>
    <h1>About Me</h1>

    <h2>Curriculum Vitae</h2>
    <p><strong>Name:</strong> John Wayne Planos</p>
    <p><strong>Email:</strong> jaweplanos22@gmail.com</p>
    <p><strong>Phone:</strong> 09392157330</p>

    <h3>Education</h3>
    <ul>
        <li>Bachelor of Science in Information Technology - UCLM</li>
    </ul>

    <hr>
    <nav>
        <a href="/">Home</a> |
        <a href="/about">About Me</a> |
        <a href="/gallery">Gallery</a>
    </nav>
</body>
</html>
