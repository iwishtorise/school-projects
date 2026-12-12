# School Projects


> Estado: público, coleção escolar/ilustrativa. Sem chaves reais no código — ver secção «API keys».

Coleção de projetos escolares — C++, PHP e HTML/CSS/JavaScript.

| Projeto | Descrição | Tecnologias |
|---|---|---|
| `SCMais` | Aplicação de consola com login, calculadora, salário líquido, clima e cronómetro | C++ / Visual Studio 2022 |
| `Drone` | Painel web de controlo do drone Robomaster Tello TT (SDK via UDP) | HTML / CSS / PHP |
| `trabalhoPSI` | Site portfólio pessoal | HTML / CSS / JS |
| `mundoFilmes` | Site de filmes com login, área de administração e integração TMDB | PHP / MySQL / HTML / CSS |
| `siteCarsSelection` | Site de seleção de carros | HTML / CSS / JS |
| `snake-game-main` | Jogo da cobra | HTML / CSS / JS |
| `weather app` | App de meteorologia com API OpenWeather | HTML / CSS / JS |

## Como correr

### SCMais (C++)
Abrir `SCMais/SCMais.sln` no Visual Studio 2022 e correr com Ctrl+F5.
As contas de login são guardadas em `registro.txt`, criado junto ao executável.

### Projetos PHP (Drone, mundoFilmes)
1. Instalar o [XAMPP](https://www.apachefriends.org/) e iniciar Apache + MySQL.
2. Copiar a pasta do projeto para `C:\xampp\htdocs\`.
3. Abrir `http://localhost/<pasta>/` no navegador.
4. **mundoFilmes**: criar a base de dados `mundofilmes` no phpMyAdmin (ver `LEIAME.txt`).

### Projetos estáticos (trabalhoPSI, siteCarsSelection, snake-game-main, weather app)
Abrir o `index.html` diretamente no navegador (ou servir via XAMPP/Live Server).

## API keys

Por segurança, as chaves de API foram removidas deste repositório e **nunca devem ficar no lado do cliente** (no browser ficam visíveis para qualquer pessoa).

- **weather app**: não coloques a chave OpenWeather no `index.html`. Para uso público, faz pedidos através de um servidor/proxy próprio que guarda a chave em variável de ambiente. O `index.html` mantém apenas um placeholder (`COLOCA_A_TUA_API_KEY_DO_OPENWEATHER`).
- **mundoFilmes**: a chave TMDB deve vir de variável de ambiente do servidor PHP: `TMDB_API_KEY`. Nunca commites a chave nem um ficheiro `.env` real (ver `.gitignore`).
