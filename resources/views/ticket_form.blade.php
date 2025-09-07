<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Ticket</title>
</head>
<body>
    <h1>Sugerir Categoría de Ticket</h1>
    <form id="ticketForm">
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required><br><br>
        <label for="descripcion">Descripción:</label>
        <input type="text" id="descripcion" name="descripcion" required><br><br>
        <label for="categoria">Categoría:</label>
        <select id="categoria" name="categoria">
            <option value=""></option>
            <option value="1">Base de datos</option>
            <option value="2">Backend</option>
            <option value="3">Frontend</option>
            <option value="4">Infra</option>
        </select><br><br>
        <button type="submit">Enviar</button>
    </form>
    <script>
        document.getElementById('ticketForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const titulo = document.getElementById('titulo').value;
            const descripcion = document.getElementById('descripcion').value;
            try {
                const response = await fetch('/api/tickets/sugerir-categoria', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ titulo, descripcion })
                });
                const data = await response.json();
                if (data.categoria_id) {
                    document.getElementById('categoria').value = data.categoria_id;
                }
            } catch (error) {
                console.log('Error:', error);
            }
        });
    </script>
</body>
</html>
