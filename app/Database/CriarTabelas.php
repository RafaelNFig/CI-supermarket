<?php

namespace App\Database;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\SQLite3\Connection;

class CriarTabelas
{
    public static function init()
    {
        $db = db_connect();
        
        // Verificar se a tabela produtos existe
        if (!$db->tableExists('produtos')) {
            self::criarTabelaProdutos($db);
        }
    }
    
    private static function criarTabelaProdutos($db)
    {
        // Criar tabela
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

        self::popularDadosExemplo($db);
    }
    
    private static function popularDadosExemplo($db)
    {
        // Verificar se já existem produtos
        $builder = $db->table('produtos');
        $total = $builder->countAll();

        // Se estiver vazia, inserir produtos exemplo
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
        }
    }
}