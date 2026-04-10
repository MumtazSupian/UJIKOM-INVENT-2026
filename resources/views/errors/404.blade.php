<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Unauthorized</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #ffffff;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .error-page {
            text-align: center;
            width: 100%;
            max-width: 760px;
        }

        .error-img {
            max-width: 420px;
            width: 100%;
            height: auto;
            margin: 0 auto 1.5rem;
            display: block;
        }

        .error-title {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #000000;
        }

        .btn-back {
            background-color: #1a73e8;
            color: #fff;
            border: none;
            padding: 0.55rem 1.25rem;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back:hover {
            background-color: #1557b0;
        }
    </style>
</head>

<body>
    <main class="error-page" role="main">
        <img src="{{ asset('images/error.jpg') }}" alt="Access denied" class="error-img">
        <div class="error-title">You can't access this page.</div>
        <a href="{{ url()->previous() == url()->current() ? '/' : url()->previous() }}" class="btn-back">Back</a>
    </main>
</body>

</html>
