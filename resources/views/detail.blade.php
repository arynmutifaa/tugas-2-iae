<!DOCTYPE html>
<html>

<head>
    <title>{{ $meal['strMeal'] }}</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #fff8f2;
            ;
        }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 30px;
        }

        .back {
            text-decoration: none;
            color: #ff6b6b;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .image {
            width: 100%;
            height: auto;
            border-radius: 20px 20px 0 0;
        }

        .content {
            padding: 25px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .category {
            color: #ff6b6b;
            margin-bottom: 10px;
        }

        .section {
            margin-top: 20px;
        }

        .section h3 {
            margin-bottom: 10px;
        }

        .instructions {
            line-height: 1.7;
            color: #444;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 30px;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #e0e0e0;
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="/" class="back-btn">
            ← Back
        </a>

        <div class="card">
            <img src="{{ $meal['strMealThumb'] }}" class="image">

            <div class="content">
                <p class="category">{{ $meal['strCategory'] }}</p>
                <h1>{{ $meal['strMeal'] }}</h1>

                <div class="section">
                    <h3> Instructions</h3>
                    <p class="instructions">
                        {{ $meal['strInstructions'] }}
                    </p>
                </div>
            </div>
        </div>

    </div>

</body>

</html>
