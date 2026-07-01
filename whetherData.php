<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <style>
        /* Style for the weather app */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: bisque;
        }

        .weather-app {
            background-color: cadetblue;
            padding: 20px;
            color: white;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            border-radius: 10px;
            border: 10px double yellow;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .weather-info {
            margin-top: 20px;
            background-color: teal;
            padding: 20px;
            color: white;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            border-radius: 10px;
            border: 10px double pink;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .weather-app input {
            padding: 10px 50px;
            text-align: center;
            border-radius: 10px;
            font-size: 1.3rem;
        }

        .weather-app button {
            display: block;
            margin: 20px auto;
            color: white;
            background-color: brown;
            box-shadow: 10px 10px 10px grey;
            padding: 10px 50px;
            border-radius: 10px;
        }

        .weather-app button:hover {
            cursor: pointer;
            background-color: purple;
        }
    </style>
</head>

<body>
    <div class="weather-app">
        <h1>Weather for Registered Users</h1>
        <input type="text" id="city" placeholder="Enter city name">
        <button onclick="fetchWeather()">Get Weather</button>

        <div class="weather-info">
            <h2 id="location"></h2>
            <p id="temperature"></p>

            <p id="description"></p>
            <p id="humidity"></p>
            <p id="wind"></p>

        </div>
        <a href="logout.php">logout</a>
    </div>
        <script src="app.js"></script>
</body>

</html>