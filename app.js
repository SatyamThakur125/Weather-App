// API Key for OpenWeatherMap
const API_KEY = "38c335b5db267266ed948b5a8e4513ce";

function fetchWeather() {
    const city = document.getElementById("city").value;
    
    if (city === "") {
        alert("Please enter a city name.");
        return;
    }

    // URL for OpenWeatherMap API with city name
    const url = `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&appid=${API_KEY}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => displayWeatherData(data))
        .catch(error => {
            alert("Failed to retrieve weather data");
            console.error(error);
        });
}

function displayWeatherData(data) {
    const location = data.name;
    const temp = data.main.temp.toFixed(1);
    const description = data.weather[0].description;
    const humidity = data.main.humidity;
    const windSpeed = data.wind.speed;

    document.getElementById("location").innerText = `Weather in ${location}`;
    document.getElementById("temperature").innerHTML = `${temp}°C &#9788;`;
    document.getElementById("description").innerText = `Conditions: ${description}`;
    document.getElementById("humidity").innerText = `Humidity: ${humidity}%`;
    document.getElementById("wind").innerText = `Wind Speed: ${windSpeed} m/s`;

    // Select appropriate image based on temperature
    
}
