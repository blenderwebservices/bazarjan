<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nueva Consulta de Contacto</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f7f6f2;
            color: #333333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e5dec9;
        }
        .header {
            background-color: #1e293b;
            color: #ffffff;
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #c5a880;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
            font-weight: 600;
        }
        .content {
            padding: 40px;
        }
        .field-group {
            margin-bottom: 25px;
            border-bottom: 1px solid #f1ece1;
            padding-bottom: 15px;
        }
        .field-group:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a0aec0;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .value {
            font-size: 16px;
            color: #2d3748;
            line-height: 1.6;
        }
        .message-box {
            background-color: #faf9f6;
            border-left: 4px solid #c5a880;
            padding: 15px;
            border-radius: 4px;
            font-style: italic;
            white-space: pre-line;
        }
        .footer {
            background-color: #f7f6f2;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #718096;
            border-top: 1px solid #e5dec9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>BAZAR JAN</h1>
        </div>
        <div class="content">
            <h2 style="margin-top: 0; color: #1e293b; font-size: 20px; border-bottom: 2px solid #c5a880; padding-bottom: 10px; margin-bottom: 30px;">Detalles del Mensaje Recibido</h2>
            
            <div class="field-group">
                <div class="label">Nombre Completo</div>
                <div class="value">{{ $data['name'] }}</div>
            </div>
            
            <div class="field-group">
                <div class="label">Correo Electrónico</div>
                <div class="value"><a href="mailto:{{ $data['email'] }}" style="color: #c5a880; text-decoration: none; font-weight: bold;">{{ $data['email'] }}</a></div>
            </div>
            
            <div class="field-group">
                <div class="label">Teléfono</div>
                <div class="value">{{ $data['phone'] ?? 'No especificado' }}</div>
            </div>
            
            <div class="field-group">
                <div class="label">Mensaje</div>
                <div class="value message-box">{{ $data['message'] }}</div>
            </div>
        </div>
        <div class="footer">
            Este correo fue enviado de forma automática desde el formulario de contacto de Bazar Jan.
        </div>
    </div>
</body>
</html>
