<!doctype html>
<!-- Meu site é moderno, ela usa HTML5 -->
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tela de login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="bg-blue-900 flex items-center justify-center h-screen">
    <main class="bg-white p-4 rounded shadow-lg shadow-white/25">
    <img src="{{asset('images/logo-mec2.jpg')}}" alt="Logo da empresa XPTO Sofware" class="container-centralizado text-center w-100">

        <form action="#" method="post" class="flex flex-col gap-y-3 mt-5">
          <input type="email" id="input_email" name="input_email" title="Email do usuário" placeholder="Digite seu email" aria-required="true" required class="border border-blue-800 p-2 rounded-sm">

          <input type="password" id="input_senha" name="input_senha" title="Senha" placeholder="Digite sua senha" aria-required="true" required minlength="8" class="border border-blue-800 p-2 rounded-sm">

          <button href="{{rout('home')}}"class="p-4 bg-blue-300 text-white font-medium">Autenticar</button>
        </form>
    </main>
  </body>
</html>
