<!DOCTYPE html>
<html lang="es"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BDV</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
        }

        .header {
            background-color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            font-weight: bold;
            width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .header-logo {
            height: 40px;
        }

        .welcome-container {
            background: white;
            padding: 30px 20px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 360px;
            text-align: center;
            margin-top: 80px; /* espacio para el encabezado */
            margin-bottom: 20px;
        }

        .welcome-title {
            font-size: 26px;
            color: #2E73C7;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .credit-option {
            padding: 16px;
            border: none;
            border-radius: 12px;
            background-color:#2E73C7;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin: 15px 0;
            transition: background-color 0.3s, transform 0.2s;
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .credit-option:hover {
            background-color: #274b9a;
            transform: translateY(-3px);
        }

        .logo {
            width: 400px !important;
            height: auto !important;
            margin-bottom: 20px;
            margin-top: -30px;
            display: block;
            max-width: none !important;
        }

        #guardar-dispositivo {
            display: none;
        }

        @media (max-width: 480px) {
            .logo {
                width: 200px;
            }

            .welcome-container {
                padding: 20px;
            }

            .header {
                padding: 10px;
            }

            .credit-option {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="./docs/logonuevo.png" alt="Logo" class="header-logo">
        <span style="color:black;">Banca en L&iacute;nea</span>
    </div>

    <!-- Contenido de Bienvenida -->
    <div class="welcome-container">
        <h2 class="welcome-title">Banca en L&iacute;nea</h2>
        <p>Seleccione para ingresar:</p>

        <button class="credit-option" onclick="window.location.href=&#39;personas/index.html&#39;">BDVenlínea personas</button>
               
    </div>

</body></html>