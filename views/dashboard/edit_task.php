<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa - Content Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: #121214; color: #e1e1e6; max-width: 500px; margin: 60px auto; padding: 20px;">

    <div style="background: #202024; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <h2 style="color: #eba417; margin-top: 0; margin-bottom: 5px;">Editar Task / Ideia</h2>
        <p style="color: #8d8d99; font-size: 14px; margin-bottom: 25px;">Atualize os detalhes da sua produção de conteúdo</p>
        
        <form action="index.php?action=edit_task&id=<?= htmlspecialchars($taskData['id']) ?>" method="POST">
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Título do Conteúdo:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($taskData['title']) ?>" required style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Descrição / Notas de Produção:</label>
                <textarea name="description" rows="4" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box; font-family:inherit; resize:vertical;"><?= htmlspecialchars($taskData['description']) ?></textarea>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Categoria:</label>
                <select name="category" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
                    <option value="Vídeo" <?= $taskData['category'] == 'Vídeo' ? 'selected' : '' ?>>Vídeo</option>
                    <option value="Roteiro" <?= $taskData['category'] == 'Roteiro' ? 'selected' : '' ?>>Roteiro</option>
                    <option value="Edição" <?= $taskData['category'] == 'Edição' ? 'selected' : '' ?>>Edição</option>
                    <option value="Geral" <?= $taskData['category'] == 'Geral' ? 'selected' : '' ?>>Geral</option>
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 8px; font-size: 14px;">Status Atual:</label>
                <select name="status" style="width:100%; padding:12px; background:#121214; border:1px solid #29292e; border-radius:4px; color:#fff; box-sizing:border-box;">
                    <option value="Pendente" <?= $taskData['status'] == 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                    <option value="Em Progresso" <?= $taskData['status'] == 'Em Progresso' ? 'selected' : '' ?>>Em Progresso</option>
                    <option value="Concluído" <?= $taskData['status'] == 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                </select>
            </div>
            
            <div style="display:flex; gap:10px;">
                <button type="submit" style="flex:1; padding:12px; background:#eba417; color:#121214; border:none; border-radius:4px; font-weight:bold; font-size:16px; cursor:pointer;">
                    Atualizar
                </button>
                <a href="index.php?action=dashboard" style="flex:1; padding:12px; background:#29292e; color:#e1e1e6; border:none; border-radius:4px; text-align:center; text-decoration:none; font-weight:bold; font-size:16px; box-sizing:border-box; line-height:22px;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>