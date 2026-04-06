<!DOCTYPE html>
<html>

<head>
    <title>Dishly Recipes</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff8f2;
            margin: 0;
        }

        .container {
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #ff6b6b;
        }

        .search {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            width: 60%;
            border-radius: 20px;
            border: 1px solid #ddd;
        }

        button {
            padding: 10px 20px;
            border-radius: 20px;
            border: none;
            background: #ff6b6b;
            color: white;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
        }

        img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        a {
            text-decoration: none;
            color: #ff6b6b;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Dishly Recipes</h1>
        <form action="/cari" method="GET" class="search">
            <input type="text" name="q" placeholder="Cari makanan...">
            <button>Cari</button>
        </form>
        <div class="grid">
            @if (isset($meals))
                @foreach ($meals as $meal)
                    <a href="/detail/{{ $meal['idMeal'] }}">
                        <div class="card">
                            <img src="{{ $meal['strMealThumb'] }}">
                            <div class="card-body">
                                <h3>{{ $meal['strMeal'] }}</h3>
                                <p>{{ $meal['strCategory'] }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</body>

</html>
