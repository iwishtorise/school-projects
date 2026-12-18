# School Projects

> Status: Public academic archive. No real keys in the code — see "API keys" below.

Collection of school projects — C++, PHP and HTML/CSS/JavaScript.

| Project | Description | Technologies |
|---|---|---|
| `SCMais` | Console application with login, calculator, net salary, weather and stopwatch | C++ / Visual Studio 2022 |
| `Drone` | Web control panel for the Robomaster Tello TT drone (SDK over UDP) | HTML / CSS / PHP |
| `myfirstPortfolio` | Personal portfolio website | HTML / CSS / JS |
| `mundoFilmes` | Movie website with login, admin area and TMDB integration | PHP / MySQL / HTML / CSS |
| `siteCarsSelection` | Car selection website | HTML / CSS / JS |
| `snake-game-main` | Snake game | HTML / CSS / JS |
| `weather app` | Weather app with the OpenWeather API | HTML / CSS / JS |
| `python/` | Python school exercises: `PythonProject1` (média), `PythonProject2` (cálculos/média), `calendario` (PDF de aulas com fpdf) | Python |

## How to run

### SCMais (C++)
Open `SCMais/SCMais.sln` in Visual Studio 2022 and run with Ctrl+F5.
Login accounts are stored in `registro.txt`, created next to the executable.

### PHP projects (Drone, mundoFilmes)
1. Install [XAMPP](https://www.apachefriends.org/) and start Apache + MySQL.
2. Copy the project folder to `C:\xampp\htdocs\`.
3. Open `http://localhost/<folder>/` in the browser.
4. **mundoFilmes**: create the `mundofilmes` database in phpMyAdmin (see `LEIAME.txt`).

### Static projects (myfirstPortfolio, siteCarsSelection, snake-game-main, weather app)
Open `index.html` directly in the browser (or serve it with XAMPP/Live Server).

### Python projects (`python/`)
```bash
cd python/PythonProject1/exercicios && python executa_media.py
cd python/PythonProject2 && python executa_media.py
cd python/calendario && pip install fpdf && python p.py
```

## API keys

For safety, API keys were removed from this repository and **must never be placed on the client side** (in the browser, anyone can see them).

- **weather app**: do not put your OpenWeather key in `index.html`. For public use, make requests through your own server/proxy that stores the key in an environment variable. `index.html` keeps only a placeholder (`COLOCA_A_TUA_API_KEY_DO_OPENWEATHER`).
- **mundoFilmes**: the TMDB key must come from the PHP server environment variable `TMDB_API_KEY`. Never commit the key or a real `.env` file (see `.gitignore`).
