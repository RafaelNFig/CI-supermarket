<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CriarProdutos extends Migration
{
    public function up()
    {
        // Criar tabela produtos
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nome' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'preco' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'quantidade' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'categoria' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'data_cadastro' => [
                'type' => 'DATETIME',
                'default' => 'CURRENT_TIMESTAMP',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('produtos');

        // Popular dados exemplo
        $this->db->table('produtos')->insertBatch([
            [
                'nome' => 'Arroz',
                'preco' => 8.50,
                'quantidade' => 25,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Feijão',
                'preco' => 7.80,
                'quantidade' => 30,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Açúcar',
                'preco' => 4.20,
                'quantidade' => 40,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Café',
                'preco' => 12.90,
                'quantidade' => 20,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Óleo de Soja',
                'preco' => 6.50,
                'quantidade' => 35,
                'categoria' => 'Alimentos'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('produtos');
    }
}