<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Supermercado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= $titulo ?></h1>

        <?php if (session()->getFlashdata('msg')): ?>
            <div style="
                background-color: #d4edda;
                color: #155724;
                padding: 12px;
                border-radius: 5px;
                margin: 15px 0;
                border: 1px solid #c3e6cb;
            ">
                ✅ <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <div style="margin: 20px 0;">
            <a href="<?= site_url('produtos/criar') ?>" style="
                background-color: #28a745;
                color: white;
                padding: 10px 20px;
                text-decoration: none;
                border-radius: 5px;
                display: inline-block;
            ">Novo Produto</a>
        </div>

        <div style="
            width: 100%;
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 20px 0;
        ">
            <table style="
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                background: white;
            ">
                <thead>
                    <tr style="background-color: #343a40; color: white;">
                        <th style="padding: 12px; border: 1px solid #ddd;">ID</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Nome</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Preço</th>   
                        <th style="padding: 12px; border: 1px solid #ddd;">Quantidade</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Categoria</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($produtos) > 0): ?>
                        <?php foreach ($produtos as $produto): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 12px;"><?= $produto['id'] ?></td>
                            <td style="padding: 12px;"><?= htmlspecialchars($produto['nome']) ?></td>
                            <td style="padding: 12px;">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                            <td style="padding: 12px;"><?= $produto['quantidade'] ?></td>
                            <td style="padding: 12px;"><?= htmlspecialchars($produto['categoria']) ?></td>
                            <td style="padding: 12px;">
                                <a href="<?= site_url('produtos/editar/' . $produto['id']) ?>"
                                    style="background-color: #ffc107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 3px; margin-right: 5px;">
                                    Editar
                                </a>

                                <a href="<?= site_url('produtos/excluir/' . $produto['id']) ?>"
                                    style="background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;"
                                    onclick="return confirm('Tem certeza que deseja excluir esse produto?')">
                                    Excluir
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px;">
                                Nenhum produto cadastrado ainda
                                <a href="<?= site_url('produtos/criar') ?>">Clique aqui para adicionar o primeiro produto</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>