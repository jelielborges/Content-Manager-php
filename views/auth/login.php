<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Content Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: #121214; color: #e1e1e6; max-width: 400px; margin: 100px auto; padding: 20px;">

    <div style="background: #202024; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2 style="margin-top: 0; color: #00b37e; text-align: center;">Login</h2>
        <p style="text-align: center; color: #8d8d99; font-size: 14px; margin-bottom: 25px;">Gerenciador de Conteúdo Tech & Gaming</p>
        
        <?php if(isset($error)): ?>
            <p style="color:#f75a68; background: rgba(247,90,104,0.1); padding: 10px; border-radius: 4px; text-align:center; font-size: 14px; margin-bottom: 20px;">
                <?= $error ?>
            </p>
        <?php endif; ?>
        
        <form method="POST">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">E-mail:</label>
                <input type="email" name="email" required placeholder="seu@email.com" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Senha:</label>
                <input type="password" name="password" required placeholder="Sua senha" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" style="flex: 1; padding: 12px; background: #00875f; color: white; border: none; border-radius: 4px; font-weight: bold; font-size: 16px; cursor: pointer;">
                    Entrar
                </button>
                <a href="index.php?action=register" style="flex: 1; padding: 12px; background: #29292e; color: #e1e1e6; border: none; border-radius: 4px; text-align: center; text-decoration: none; font-weight: bold; font-size: 16px; box-sizing: border-box; line-height: 22px;">
                    Cadastrar
                </a>
            </div>
        </form>
    </div>

</body>
</html>