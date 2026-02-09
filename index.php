<?php
$resultado = "";
if (isset($_POST['codigo'])) {
    $codigoInput = $_POST['codigo'];
    file_put_contents("temp.txt", $codigoInput);
    // Ejecutamos tu lexico.exe
    $resultado = shell_exec("lexico.exe < temp.txt");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lexical Analyzer Pro - Roberandi</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --accent-color: #38bdf8; /* Azul cyan vibrante */
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success: #22c55e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            color: var(--accent-color);
            font-weight: 700;
            letter-spacing: -1px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #334155;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        }

        h3 {
            margin-top: 0;
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        textarea {
            width: 100%;
            height: 350px;
            background: #000;
            color: #d1d5db;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 15px;
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            resize: none;
            box-sizing: border-box;
        }

        .output-area {
            height: 350px;
            background: #000;
            color: var(--success);
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 15px;
            font-family: 'Fira Code', monospace;
            overflow-y: auto;
            white-space: pre-wrap;
        }

        .btn-analyze {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            background: var(--accent-color);
            color: #000;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-analyze:hover {
            background: #7dd3fc;
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>A n a l i z a d o r _ L é x i c o</h1>
        <p style="color: var(--text-muted)">Desarrollado con Flex y PHP por Roberandi</p>
    </header>

    <form method="POST">
        <div class="grid">
            <div class="card">
                <h3>Editor de Código</h3>
                <textarea name="codigo" placeholder="Escribe tu código fuente aquí..."><?php echo htmlspecialchars($_POST['codigo'] ?? ''); ?></textarea>
            </div>

            <div class="card">
                <h3>Tokens Generados</h3>
                <div class="output-area"><?php echo htmlspecialchars($resultado); ?></div>
            </div>
        </div>
        <button type="submit" class="btn-analyze">EJECUTAR ANÁLISIS</button>
    </form>
</div>

</body>
</html>