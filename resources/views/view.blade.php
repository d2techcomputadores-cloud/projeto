<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Ceate</title>
    
</head>
<body class="bg-blue-900 flex items-center justify-center h-screen ">
    <main class="bg-white p-4 rounded shadow-lg shadow-white/25 text-center">
        <nav class="flex justify-center gap-2 p-3">
            <a style="padding: 10px;border: 1px solid; border-color: gray;border-radius: 5px;" href="{{route(home)}}">Home</a>
            <a style="padding: 10px;border: 1px solid; border-color: gray;border-radius: 5px;" href="{{route(view)}}">View</a>
            <a style="padding: 10px;border: 1px solid; border-color: gray;border-radius: 5px;" href="{{route(create)}}">Create</a>
        </nav>
        <hr>
        <h2 class="text-xl text-center p-4">Delete/Update</h2>

        <img src="{{asset('images/logo-mec2.jpg')}}" alt="Logo da empresa XPTO Sofware" class="container-centralizado text-center w-100">
    <table class="bg-white">
        <thead>
            <th style="text-align: center;border: 1px solid;" class="p-4">Placa</th>
            <th style="text-align: center;border: 1px solid;" class="p-4">Modelo</th>
            <th style="text-align: center;border: 1px solid;" class="p-4">Quilometragem</th>
            <th style="text-align: center;border: 1px solid;" class="p-4">Descrição</th>
            <th style="text-align: center;border: 1px solid;" class="p-4">Orçamento</th>
            <th style="text-align: center;border: 1px solid;" class="p-4">Comando</th>
        </thead>

        <tbody>
            <tr>
                <td style='text-align: center;border: 1px solid;'>aaaa</td>
                <td style='text-align: center;border: 1px solid;'>aaa</td>
                <td style='text-align: center;border: 1px solid;'>aaa</td>
                <td style='text-align: center;border: 1px solid;'>aaaaaa</td>
                <td style='text-align: center;border: 1px solid;'>aaaaaa</td>
                <td style='text-align: center;border: 1px solid;' class="p-4">
                    <a style='color: black; background-color: red; border-radius: 8px; padding: 4px; font-family: Arial, Helvetica, sans-serif;'  
                    href='ctrl-apagar-contratacao.php?id=$id'>Deletar</a>

                    <a style='color: black; background-color: orange; border-radius: 8px; padding: 4px; padding-left: 10px; font-family: Arial, Helvetica, sans-serif;'  
                    href='editar-contratacao.php?id=$id'>Editar</a>
                </td>
            </tr>
        <tbody>
    </table>
    </main>
</body>
</html>

