<?php
namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table = 'produtos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nome', 'preco', 'quantidade', 'categoria', 'data_cadastro'];
    protected $returnType = 'array';
    
    // Validações automáticas
    protected $validationRules = [
        'nome' => 'required|min_length[3]|max_length[100]',
        'preco' => 'required|decimal',
        'quantidade' => 'required|integer',
        'categoria' => 'required|min_length[2]|max_length[50]'
    ];
    
    protected $validationMessages = [
        'nome' => [
            'required' => 'O nome do produto é obrigatório',
            'min_length' => 'O nome deve ter pelo menos 3 caracteres'
        ],
        'preco' => [
            'required' => 'O preço é obrigatório',
            'decimal' => 'O preço deve ser um valor decimal'
        ],
        'quantidade' => [
            'required' => 'A quantidade é obrigatória',
            'integer' => 'A quantidade deve ser um número inteiro'
        ]
    ];
    
    protected $skipValidation = false;
}