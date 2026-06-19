<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Content Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: #121214; color: #e1e1e6; max-width: 400px; margin: 100px auto; padding: 20px;">

    <div style="background: #202024; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2 style="margin-top: 0; color: #00b37e; text-align: center;">Criar Conta</h2>
        <p style="text-align: center; color: #8d8d99; font-size: 14px; margin-bottom: 25px;">Cadastre-se para gerenciar seus roteiros e vídeos</p>
        
        <form action="index.php?action=register" method="POST">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Nome Completo:</label>
                <input type="text" name="name" required placeholder="Seu nome ou canal" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">E-mail:</label>
                <input type="email" name="email" required placeholder="seu@email.com" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Senha:</label>
                <input type="password" name="password" required placeholder="Sua senha segura" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <button type="submit" style="width:100%; padding:12px; background: #00875f; color: white; border: none; border-radius:4px; font-weight:bold; font-size: 16px; cursor:pointer; transition: background 0.2s;">
                Registrar
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 25px; font-size: 14px; color: #8d8d99;">
            Já possui uma conta? <a href="index.php?action=login" style="color:#00b37e; text-decoration:none; font-weight: bold;">Faça Login</a>
        </p>
    </div>

</body>
</html>