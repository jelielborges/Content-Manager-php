<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Content Manager</title>
</head>
<body style="font-family: Arial, sans-serif; background: #121214; color: #e1e1e6; max-width: 900px; margin: 40px auto; padding: 0 20px;">

    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #29292e; padding-bottom: 20px; margin-bottom: 30px;">
        <div>
            <h2 style="margin: 0; color: #fff;">Olá, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>
            <small style="color: #8d8d99; font-size: 14px;">Workspace de Produção de Conteúdo</small>
        </div>
        <a href="index.php?action=logout" style="color: #f75a68; text-decoration: none; font-weight: bold; border: 1px solid #f75a68; padding: 8px 16px; border-radius: 4px; font-size: 14px; transition: background 0.2s;">
            Sair
        </a>
    </div>

    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; color: #00b37e; font-size: 20px;">Suas Demandas & Ideias</h3>
        <a href="index.php?action=create_task" style="background: #00875f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px;">
            ➕ Nova Tarefa
        </a>
    </div>

    <table style="width: 100%; border-collapse: collapse; text-align: left; background: #202024; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        <thead>
            <tr style="background-color: #29292e; color: #e1e1e6;">
                <th style="padding: 15px; font-size: 14px; uppercase; letter-spacing: 0.5px;">Título / Detalhes</th>
                <th style="padding: 15px; font-size: 14px; uppercase; letter-spacing: 0.5px;">Categoria</th>
                <th style="padding: 15px; font-size: 14px; uppercase; letter-spacing: 0.5px;">Status</th>
                <th style="padding: 15px; font-size: 14px; uppercase; letter-spacing: 0.5px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="4" style="padding: 40px; text-align: center; color: #8d8d99; font-size: 15px;">
                        Nenhuma tarefa cadastrada ainda. Hora de criar novos roteiros! 🚀
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach($tasks as $t): ?>
                <tr style="border-bottom: 1px solid #29292e; transition: background 0.2s;">
                    <td style="padding: 15px;">
                        <strong style="color: #fff; font-size: 16px;"><?= htmlspecialchars($t['title']) ?></strong><br>
                        <span style="color: #8d8d99; font-size: 13px; display: inline-block; margin-top: 5px;">
                            <?= htmlspecialchars($t['description']) ?>
                        </span>
                    </td>
                    
                    <td style="padding: 15px;">
                        <span style="background: #121214; color: #00b37e; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; border: 1px solid #29292e;">
                            <?= htmlspecialchars($t['category']) ?>
                        </span>
                    </td>
                    
                    <td style="padding: 15px;">
                        <?php 
                            // Define a cor de destaque baseada no status atual
                            $statusColor = '#8d8d99'; // Cinza para Pendente
                            if ($t['status'] == 'Em Progresso') $statusColor = '#eba417'; // Laranja
                            if ($t['status'] == 'Concluído') $statusColor = '#00b37e';   // Verde
                        ?>
                        <strong style="color: <?= $statusColor ?>; font-size: 14px;">
                            <?= htmlspecialchars($t['status']) ?>
                        </strong>
                    </td>
                    
                    <td style="padding: 15px; text-align: center; white-space: nowrap;">
                        <a href="index.php?action=edit_task&id=<?= $t['id'] ?>" style="color: #eba417; text-decoration: none; margin-right: 15px; font-weight: bold; font-size: 14px;">
                            Editar
                        </a>
                        <a href="index.php?action=delete_task&id=<?= $t['id'] ?>" onclick="return confirm('Tem certeza que deseja remover esta task?')" style="color: #f75a68; text-decoration: none; font-weight: bold; font-size: 14px;">
                            Excluir
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>