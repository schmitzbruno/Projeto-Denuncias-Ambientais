<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Denúncia Ambiental</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #2d692d 0%, #255325 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
            margin-bottom: 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        .header p {
            margin: 10px 0 0;
            font-size: 16px;
            font-weight: bold;
        }
        .content {
            background-color: white;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .info-box {
            background-color: #f5f5f5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 4px solid #2d692d;
        }
        .info-box.location {
            background-color: #fff;
            border: 1px solid #ddd;
        }
        .info-box.gps {
            background-color: #e8f5e8;
            border-left: 4px solid #28a745;
        }
        .info-box.crime {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
        }
        .info-box.datetime {
            background-color: #e8f5e8;
            text-align: center;
            border-left: 4px solid #28a745;
        }
        .info-box h3 {
            margin-top: 0;
            color: #2d692d;
        }
        .info-box.crime h3 {
            color: #856404;
        }
        .info-box p {
            margin: 5px 0;
        }
        .crime-type {
            color: #d63031;
            font-weight: bold;
        }
        .description-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px;
            border-left: 3px solid #2d692d;
            white-space: pre-line;
        }
        .map-link {
            background: #007bff;
            color: white !important;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
        }
        .map-link:hover {
            background: #0056b3;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            padding: 20px;
        }
        .footer strong {
            color: #2d692d;
        }
        .datetime-highlight {
            font-size: 16px;
            font-weight: bold;
            color: #2d692d;
            margin: 0;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .content {
                padding: 20px;
            }
            .header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚨 NOVA DENÚNCIA AMBIENTAL</h1>
        <p>3° Pelotão Ambiental - Torres</p>
    </div>

    <div class="content">
        <div class="info-box">
            <h3>👤 Dados do Denunciante</h3>
            <p><strong>Nome:</strong> {{ $nome }}</p>
            <p><strong>Telefone:</strong> {{ $telefone }}</p>
        </div>

        <div class="info-box location">
            <h3>🗺️ Localização da Ocorrência</h3>
            <p><strong>Cidade:</strong> {{ $cidade }}</p>
            <p><strong>Endereço:</strong> {{ $endereco }}</p>
            <br>
            <h3> 📍 Coordenadas Geográficas</h3>
            <p><strong>Latitude:</strong> {{ $latitude }}</p>
            <p><strong>Longitude:</strong> {{ $longitude }}</p>
            <a href="https://www.google.com/maps?q={{ $latitude }},{{ $longitude }}"
               target="_blank" class="map-link">
               📍 Ver Localização no Google Maps
        </div>

        <div class="info-box crime">
            <h3>⚖️ Informações do Crime</h3>
            <p><strong>Tipo de Crime:</strong> <span class="crime-type">{{ $tipo_crime }}</span></p>
            <p><strong>Descrição Detalhada:</strong></p>
            <div class="description-box">{{ $descricao }}</div>
        </div>

        <div class="info-box datetime">
            <h3>📅 Data e Hora do Registro</h3>
            <p class="datetime-highlight">{{ $data_hora }}</p>
        </div>
    </div>

    <div class="footer">
        <p>🌱 <strong>3° Pelotão Ambiental - Torres</strong></p>
        <p>Este e-mail foi gerado automaticamente pelo sistema de denúncias ambientais.</p>
        <p>Protegendo o meio ambiente de Torres e região.</p>
    </div>
</body>
</html>
