<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Tarefa - Content Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: #121214; color: #e1e1e6; max-width: 500px; margin: 60px auto; padding: 20px;">

    <div style="background: #202024; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2 style="color: #00b37e; margin-top: 0; margin-bottom: 5px;">Adicionar Nova Task / Ideia</h2>
        <p style="color: #8d8d99; font-size: 14px; margin-bottom: 25px;">Planeje o seu próximo conteúdo ou tarefa técnica</p>
        
        <form action="index.php?action=create_task" method="POST">
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Título:</label>
                <input type="text" name="title" required placeholder="Ex: Review do Teclado Mecânico" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Descrição / Detalhes:</label>
                <textarea name="description" rows="4" placeholder="Notas sobre b-roll, links de referência ou tópicos do vídeo..." style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box; font-family:inherit; resize:vertical;"></textarea>
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Categoria:</label>
                <select name="category" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
                    <option value="Vídeo">Vídeo</option>
                    <option value="Roteiro">Roteiro</option>
                    <option value="Edição">Edição</option>
                    <option value="Geral">Geral</option>
                </select>
            </div>
            
            <div style="display:flex; gap:10px;">
                <button type="submit" style="flex:1; padding:12px; background:#00875f; color:white; border:none; border-radius:4px; font-weight:bold; font-size:16px; cursor:pointer;">
                    Salvar
                </button>
                <a href="index.php?action=dashboard" style="flex:1; padding:12px; background:#29292e; color:#e1e1e6; border:none; border-radius:4px; text-align:center; text-decoration:none; font-weight:bold; font-size:16px; box-sizing:border-box; line-height:22px;">
                    Voltar
                </a>
            </div>
        </form>
    </div>

</body>
</html>