<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Ceate</title>

</head>

<body class="bg-blue-900 flex items-center justify-center h-screen">
    <main class="bg-white p-4 rounded shadow-lg shadow-white/25">
        <nav class="flex justify-center gap-2 p-3">
            <a style="padding: 10px;border: 1px solid; border-color: gray; border-radius: 5px;"href="{{rout('home')}}">Home</a>
            <a style="padding: 10px;border: 1px solid; border-color: gray; border-radius: 5px;"href="{{rout('view')}}">View</a>
            <a style="padding: 10px;border: 1px solid; border-color: gray; border-radius: 5px;"href="{{rout('create')}}">Create</a>
        </nav>
        <hr>
        <h2 class="text-xl text-center p-4">Create/Update</h2>

        <img src="{{asset('images/logo-mec2.jpg')}}" alt="Logo da empresa XPTO Sofware" class="text-center w-80">

        <form action="#" method="post" class="flex flex-col gap-y-3 mt-5">
            <input type="text" id="input_placa" name="input_placa" title="Placa do Veículo" placeholder="Digite a placa" aria-required="true" required minlength="7" maxlength="7" pattern="[A-Z]{4}" pattern="[1-9]{3}" class="border border-blue-800 p-2 rounded-sm">

            <input type="text" id="input_modelo" name="input_modelo" title="Modelo do veículo" placeholder="Digite o modelo" aria-required="true" required minlength="3" class="border border-blue-800 p-2 rounded-sm">

            <input type="number" id="input_quilometragem" name="input_quilometragem" title="Quilometragem do veículo" placeholder="Digite a quilometragem" aria-required="true" required class="border border-blue-800 p-2 rounded-sm">

            <input type="text" id="input_descricao" name="input_descricao" title="Descrição do veículo" placeholder="Digite a descrição do veículo" aria-required="true" required minlength="5" class="border border-blue-800 p-2 rounded-sm">

            <input type="number" id="input_orcamento" name="input_orcamento" title="Orçamento do veículo" placeholder="Digite o orçamento do veículo" aria-required="true" required class="border border-blue-800 p-2 rounded-sm">

            <button type="submit" class="p-4 bg-blue-300 text-white font-medium">Criar/Atualizar</button>
        </form>
    </main>
</body>

</html>