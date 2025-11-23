<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class CriarBanco extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Criar tabela produtos
        $db->query("
            CREATE TABLE IF NOT EXISTS produtos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                preco REAL NOT NULL,
                quantidade INTEGER NOT NULL,
                categoria TEXT NOT NULL,
                data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        echo "✅ Tabela 'produtos' criada com sucesso!<br>";
        
        // Verificar se a tabela foi criada
        $tabelaExiste = $db->tableExists('produtos');
        echo "Tabela existe: " . ($tabelaExiste ? 'SIM' : 'NÃO') . "<br>";
        
        // Popular dados exemplo
        $builder = $db->table('produtos');
        $total = $builder->countAll();
        echo "Total de produtos: " . $total . "<br>";

        if ($total == 0) {
            $produtosExemplo = [
                ['nome' => 'Arroz', 'preco' => 8.50, 'quantidade' => 25, 'categoria' => 'Alimentos'],
                ['nome' => 'Feijão', 'preco' => 7.80, 'quantidade' => 30, 'categoria' => 'Alimentos'],
                ['nome' => 'Açúcar', 'preco' => 4.20, 'quantidade' => 40, 'categoria' => 'Alimentos'],
                ['nome' => 'Café', 'preco' => 12.90, 'quantidade' => 20, 'categoria' => 'Alimentos'],
                ['nome' => 'Óleo de Soja', 'preco' => 6.50, 'quantidade' => 35, 'categoria' => 'Alimentos']
            ];

            foreach ($produtosExemplo as $produto) {
                $builder->insert($produto);
            }
            
            echo "✅ Dados de exemplo inseridos!<br>";
        } else {
            echo "✅ Tabela já contém dados.<br>";
        }
        
        echo "<br><a href='" . site_url('produtos') . "'>Ir para Lista de Produtos</a>";
    }
}