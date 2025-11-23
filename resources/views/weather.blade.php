<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Weather App</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap');

/* FIX OVERFLOW */
html, body {
  overflow-x: hidden !important;
  width: 100%;
}

/* GLOBAL */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
  max-width: 100%;
}

body {
  min-height: 100vh;
  background: linear-gradient(135deg, #e8e8fc 60%, #c6b8ff 100%);
  color: #363544;
  transition: background 0.6s ease, color 0.6s ease;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* DARK MODE BACKGROUND */
body.dark {
  background: linear-gradient(115deg, #181d3b 30%, #282e58 100%);
  color: #efeffb;
}

.container {
  width: 100%;
  max-width: 900px;
  padding: 60px 16px 36px 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* TITLE */
h1 {
  font-size: 40px;
  font-weight: 700;
  margin-bottom: 40px;
  color: #a386ff;
  text-shadow: 0 3px 15px #b18bff77;
  letter-spacing: 2px;
  border-radius: 10px;
  background: rgba(173,154,255,0.09);
  padding: 12px 24px;
  white-space: nowrap;
  overflow: hidden;
  transition: color 0.6s ease, background 0.6s ease;
  position: relative;
  z-index: 1;
  text-align: center;
}

/* SEARCH CARD */
.search-card {
  width: 100%;
  background: rgba(220, 220, 255, 0.62);
  border-radius: 25px;
  padding: 18px 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 10px 50px #7f6eff22;
  border: 1.7px solid #eceaff;
  backdrop-filter: blur(15px);
  transition: background 0.6s ease, border-color 0.6s ease, box-shadow 0.6s ease;
}

.search-card input {
  flex: 1;
  padding: 16px 18px;
  border-radius: 16px;
  border: none;
  background: #eceaff;
  font-size: 17px;
  color: #4a3d93;
  transition: background 0.4s ease, color 0.4s ease;
}

.search-card button {
  background: linear-gradient(135deg, #8575f7 15%, #b18bff 90%);
  color: #fff;
  font-weight: 700;
  padding: 14px 22px;
  border: none;
  border-radius: 16px;
  cursor: pointer;
  font-size: 16px;
  transition: box-shadow 0.3s ease;
}

.search-card button:hover {
  box-shadow: 0 0 15px #a386ffcc;
}

.search-card button:last-child {
  background: #f47a60;
  padding: 14px 16px;
  font-size: 20px;
  transition: box-shadow 0.3s ease;
}

.search-card button:last-child:hover {
  box-shadow: 0 0 15px #f47a60cc;
}

/* MODE TOGGLE */
.mode-toggle {
  position: absolute;
  top: 16px;
  right: 16px;
  background: rgba(228, 218, 255, 0.78);
  padding: 10px 22px;
  font-size: 16px;
  border-radius: 24px;
  cursor: pointer;
  font-weight: 600;
  color: #7f6eff;
  border: 1.7px solid #b094ff44;
  backdrop-filter: blur(14px);
  z-index: 999;
  transition: background 0.4s ease, color 0.4s ease, border-color 0.4s ease, box-shadow 0.3s ease;
  user-select: none;
  display: flex;
  align-items: center;
  justify-content: center;
}

.mode-toggle:hover {
  box-shadow: 0 0 20px #a386ffcc;
}

/* SHAKE ANIMATION */
@keyframes shake {
  0% { transform: translateX(0); }
  20% { transform: translateX(-5px); }
  40% { transform: translateX(5px); }
  60% { transform: translateX(-5px); }
  80% { transform: translateX(5px); }
  100% { transform: translateX(0); }
}

.shake {
  animation: shake 0.3s;
}

/* RESULT CARD */
.result {
  width: 100%;
  background: rgba(255, 255, 255, 0.8);
  margin-top: 28px;
  padding: 32px 22px;
  border-radius: 28px;
  box-shadow: 0 14px 40px #9682ff22;
  display: none;
  transition: background 0.6s ease, box-shadow 0.6s ease, color 0.6s ease;
}

.result h2 {
  font-size: 24px;
  margin-bottom: 8px;
}

.result img {
  width: 52px;
}

/* FORECAST */
.forecast {
  margin-top: 26px;
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
}

.forecast-item {
  flex: 1 1 calc(50% - 14px);
  background: rgba(255,255,255,0.82);
  padding: 18px 10px;
  text-align: center;
  border-radius: 20px;
  box-shadow: 0 6px 20px #b38bff14;
  transition: background 0.6s ease, box-shadow 0.3s ease, color 0.6s ease;
  cursor: default;
}

.forecast-item:hover {
  box-shadow: 0 0 18px #a386ffcc;
  background: rgba(220, 215, 255, 0.9);
}

.forecast-item img {
  width: 42px;
}

/* DARK MODE FIX */
body.dark .search-card {
  background: rgba(40, 45, 85, 0.55);
  border: 1.7px solid #3c3f73;
  box-shadow: 0 10px 50px #00000055;
}

body.dark .search-card input {
  background: #2a2f55;
  color: #efeffb;
}

body.dark .search-card button {
  background: linear-gradient(135deg, #5f54c7 15%, #8d6bff 90%);
}

body.dark .search-card button:hover {
  box-shadow: 0 0 15px #7a70f6cc;
}

body.dark .search-card button:last-child {
  background: #d4624b;
}

body.dark .search-card button:last-child:hover {
  box-shadow: 0 0 15px #d4624bcc;
}

body.dark .mode-toggle {
  background: rgba(40, 45, 85, 0.7);
  color: #d1c7ff;
  border-color: #4d4a7a;
}

body.dark .mode-toggle:hover {
  box-shadow: 0 0 20px #7a70f6cc;
}

body.dark .result {
  background: rgba(30, 33, 60, 0.82);
  box-shadow: 0 14px 40px #00000055;
}

body.dark .result p,
body.dark .result h2,
body.dark .result h3 {
  color: #efeffb;
}

body.dark .forecast-item {
  background: rgba(25, 28, 52, 0.82);
  box-shadow: 0 6px 20px #00000055;
  color: #efeffb;
}

body.dark .forecast-item:hover {
  box-shadow: 0 0 18px #7a70f6cc;
  background: rgba(50, 54, 88, 0.9);
}

body.dark .forecast-item p,
body.dark .forecast-item h4 {
  color: #efeffb;
}

/* MOBILE FIX */
@media (max-width: 600px) {
  h1 {
    font-size: 26px;
    line-height: 1.2;
    text-align: center;
  }

  .container {
    padding-top: 60px;
  }

  .mode-toggle {
    top: 12px;
    right: 12px;
    padding: 8px 18px;
    font-size: 14px;
  }

  .search-card {
    padding: 16px 12px;
    gap: 10px;
  }

  .search-card input {
    padding: 12px 14px;
    font-size: 14px;
  }

  .search-card button {
    padding: 12px 14px;
    font-size: 14px;
  }

  .forecast-item {
    flex-basis: 48%;
  }
}
</style>

</head>

<body class="light">

<div class="mode-toggle" id="modeToggle" onclick="toggleMode()">🌙 Mode</div>

<div class="container">
  <h1 id="mainTitle">
    Weather App<br><span style="font-size:28px; font-weight:500;">Sederhana</span>
  </h1>

  <div class="search-card">
    <input type="text" id="cityInput" placeholder="Cari lokasi..." />
    <button onclick="searchCity()">Cari</button>
    <button onclick="useLocation()">📍</button>
  </div>

  <div id="result" class="result"></div>
</div>

<script>
const modeToggleBtn = document.getElementById("modeToggle");

function toggleMode() {
  const body = document.body;
  body.classList.toggle("dark");
  body.classList.toggle("light");

  if (body.classList.contains("dark")) {
    modeToggleBtn.textContent = "☀️ Mode";
  } else {
    modeToggleBtn.textContent = "🌙 Mode";
  }

  // Shake animation
  modeToggleBtn.classList.add("shake");
  setTimeout(() => {
    modeToggleBtn.classList.remove("shake");
  }, 300);
}

async function searchCity() {
  let city = document.getElementById("cityInput").value;
  if (!city) return;
  let res = await fetch("/weather/fetch?city=" + encodeURIComponent(city));
  let data = await res.json();
  showResult(data);
}

async function useLocation() {
  navigator.geolocation.getCurrentPosition(async (pos) => {
    let lat = pos.coords.latitude;
    let lon = pos.coords.longitude;
    let res = await fetch(`/weather/fetch?lat=${lat}&lon=${lon}`);
    let data = await res.json();
    showResult(data);
  });
}

function showResult(data) {
  let box = document.getElementById("result");
  box.style.display = "block";

  box.innerHTML = `
    <h2>${data.city}</h2>
    <p>${data.description}</p>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:22px;">
      <div style="font-size:42px; font-weight:700; color:#8575f7;">${data.temp}°C</div>
      <img src="https://openweathermap.org/img/wn/${data.icon}@2x.png" />
    </div>

    <p>Feels like: <b>${data.feels}°C</b></p>
    <p>Kelembaban: <b>${data.humidity}%</b></p>
    <p>Angin: <b>${data.wind} m/s</b></p>
    <p>Kualitas Udara: <b>${data.aqi.status}</b></p>

    <h3 style="margin-top:20px;">Perkiraan 5 Hari</h3>

    <div class="forecast">
      ${data.forecast.map(f => `
        <div class="forecast-item">
          <h4>${f.day}</h4>
          <img src="https://openweathermap.org/img/wn/${f.icon}.png" />
          <p>${f.temp}°C</p>
        </div>
      `).join("")}
    </div>
  `;
}
</script>

</body>
</html>