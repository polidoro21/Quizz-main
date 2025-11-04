<!doctype html>
<html lang="pt-BR">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz do Corinthians</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      /* Fundo com imagem do estádio */
        body {
        background: url('https://upload.wikimedia.org/wikipedia/commons/2/2e/Arena_Corinthians_-_Neo_Qu%C3%ADmica_Arena_2020.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Arial Black', sans-serif;
        color: #fff;
        height: 100vh;
        margin: 0;
        overflow: hidden;
        }

      /* Camada escura sobre o fundo */
        .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.75);
        z-index: 0;
        }

      /* Container principal */
        .quiz-container {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 60px;
        border-radius: 15px;
        background-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 25px rgba(255, 255, 255, 0.3);
        margin-top: 10vh;
        }

        .escudo {
        width: 130px;
        margin-bottom: 20px;
        filter: drop-shadow(0 0 10px #fff);
        animation: zoomIn 1.5s ease-in-out;
        }

        @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.7); }
        to { opacity: 1; transform: scale(1); }
        }

        h1 {
        font-size: 3rem;
        text-transform: uppercase;
        margin-bottom: 15px;
        color: #fff;
        text-shadow: 0 0 10px rgba(255,255,255,0.4);
        }

        .lead {
        font-size: 1.2rem;
        color: #ccc;
        margin-bottom: 30px;
        }

        .btn-primary {
        background-color: #e60000;
        border-color: #e60000;
        text-transform: uppercase;
        font-weight: bold;
        font-size: 1.2rem;
        padding: 12px 30px;
        border-radius: 40px;
        transition: all 0.3s ease;
        }

        .btn-primary:hover {
        background-color: #b30000;
        transform: scale(1.05);
        }

        footer {
        margin-top: 25px;
        color: #ccc;
        font-size: 0.9rem;
        }

        footer span {
        color: #fff;
        }
    </style>
    </head>

    <body>
    <div class="overlay"></div>

    <div class="container">
        <div class="quiz-container mx-auto col-md-6">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Corinthians_logo.svg"
                alt="Escudo do Corinthians" class="escudo">

        <h1>Quiz do Corinthians</h1>
        <p class="lead">Teste seus conhecimentos sobre o <strong>Timão</strong> com {{ $total_perguntas }} perguntas desafiadoras!</p>

        <a href="{{ route('responder') }}" class="btn btn-primary btn-lg">Iniciar Quiz</a>

        <footer>
            <p><span>Vai, Corinthians!</span> 🖤🤍⚽</p>
        </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
