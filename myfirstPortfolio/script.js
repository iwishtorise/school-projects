function pedirNome() {
    let nome = prompt("Qual é o seu nome?");
    if (nome) {
        let boasVindas = document.getElementById("boasVindas");
        if (boasVindas) {
            boasVindas.innerHTML = "Bem-vindo, <span>" + nome + "!</span>";
			boasVindas.style.display = "block";
        }
    }
}

function mostrarAlerta() {
    alert("Programar e aprender mais sobre desenvolvimento de software; Criar jogos, principalmente em Pygame; Inventar mecânicas, mapas e ideias para jogos; Explorar C++ e perceber melhor como os programas funcionam!");
}

let musica = new Audio("assets/musica.mp3");
let tocando = false;

function playPause() {
    if (!tocando) {
        musica.play();
        tocando = true;
    } else {
        musica.pause();
        tocando = false;
    }
}

if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.body.classList.add('dark');
    const foto = document.getElementById('fotoPerfil');
    if (foto) {
        foto.src = 'assets/foto-inicial-white.png';
    }
}



function mostrarHora() {
    document.getElementById("hora").textContent =
        new Date().toLocaleTimeString();
}


let contador = 0;

function verDetalhes(projeto) {
    contador++;
    document.getElementById("contadorProjetos").textContent = contador;

    switch(projeto) {
        case "jumpy":
            alert(
                "Jumpy Game\n" +
                "- Jogo de plataforma 2D desenvolvido com Pygame.\n" +
                "- Mecânicas: pulo entre blocos, coleta de itens, combate com inimigos.\n" +
                "- Sistema de pontuação com recorde salvo.\n" +
                "- Personagens diferentes e plataformas móveis."
            );
            break;
        case "miniHub":
            alert(
                "Mini Hub de Jogos em C# (Forms)\n" +
                "- Tela inicial com dois jogos replicados: Dino do Google e jogo de desviar carros.\n" +
                "- Jogo de aviões de guerra para destruir outros aviões.\n" +
                "- Tudo desenvolvido com Forms em C#.\n" +
                "- Possui sistema de score e interface interativa."
            );
            break;
        case "siteCarros":
            alert(
                "Site de Carros (Selection)\n" +
                "- Site interativo de escolha de carros.\n" +
                "- Desenvolvido em JavaScript.\n" +
                "- Possui filtros, seleção e animações simples."
            );
            break;
        case "weather":
            alert(
                "Weather App\n" +
                "- Consulta a API do OpenWeatherMap.\n" +
                "- Mostra clima em tempo real para diferentes cidades.\n" +
                "- Desenvolvido com JavaScript.\n" +
                "- Interface simples e responsiva."
            );
            break;
        case "snake":
            alert(
                "Jogo da Cobrinha\n" +
                "- Clássico jogo da cobrinha desenvolvido em JavaScript.\n" +
                "- Movimentação controlada pelo teclado.\n" +
                "- Pontuação baseada na quantidade de alimentos coletados.\n" +
                "- Interface simples e divertida."
            );
            break;
    }
	
	
}


document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formContacto');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nome = document.querySelector('#formContacto input[type="nome"]')?.value || "Visitante";
            const email = document.querySelector('#formContacto input[type="email"]')?.value || "Não informado";
            
            
            alert(`Obrigado, ${nome}! Sua mensagem foi enviada com sucesso.\nEntrarei em contacto em breve no email: ${email}`);
            
            form.reset();
        });
    }
});

setInterval(mostrarHora, 10000);
