<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Daftar Author</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffe6f0; /* pink soft */
            color: #4a0033;
            margin: 40px;
        }
        h1 {
            color: #b30059;
            text-align: center;
        }
        nav {
            text-align: center;
            margin-bottom: 30px;
        }
        nav a {
            color: #b30059;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
            font-size: 18px;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #ff4da6;
        }
        ul {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff0f6;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(179, 0, 89, 0.3);
            list-style-type: none;
        }
        ul li {
            padding: 10px 0;
            border-bottom: 1px solid #ffb3cc;
            font-size: 20px;
        }
        ul li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <h1>Daftar Author</h1>

    <nav>
        <a href="index.php?page=genre">Genre</a> |
        <a href="index.php?page=author">Author</a>
    </nav>

    <ul>
        <?php foreach ($authors as $author): ?>
            <li><?= htmlspecialchars($author['name']); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>

