<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Réinitialisation du mot de passe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #f9f9f9;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            background: linear-gradient(135deg, #8b0000, #600000);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 10px;
            color: #8b0000;
            padding: 20px;
            margin: 20px 0;
            background: #fff;
            border: 2px dashed #ddd;
            border-radius: 5px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #8b0000, #600000);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>NOREVIA</h1>
            <p>Réinitialisation de votre mot de passe</p>
        </div>
        
        <p>Bonjour {{ $user->prenom }},</p>
        
        <p>Vous avez demandé la réinitialisation de votre mot de passe. Utilisez le code suivant :</p>
        
        <div class="code">{{ $code }}</div>
        
        <p>Ce code est valable pendant 15 minutes.</p>
        
        <p>Si vous n'avez pas demandé de réinitialisation de mot de passe, vous pouvez ignorer cet email.</p>
        
        <p>Cordialement,<br>
        L'équipe NOREVIA</p>
        
        <div class="footer">
            <p>© {{ date('Y') }} NOREVIA. Tous droits réservés.</p>
            <p>Avenue des écuries, Kinshasa, RDC</p>
            <p>Email: noreviasarl@gmail.com | Tel: +243 890 326 858</p>
        </div>
    </div>
</body>
</html>