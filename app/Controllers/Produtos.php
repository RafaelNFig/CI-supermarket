<?php
namespace App\Controllers;

use App\Models\ProdutoModel;

class Produtos extends BaseController
{
    protected $produtoModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
        $this->verificarECriarBanco();
    }

    /**
     * VERIFICA E CRIA O BANCO AUTOMATICAMENTE
     * Executa sempre que o controller é carregado
     */
    private function verificarECriarBanco()
    {
        try {
            $db = \Config\Database::connect();
            
            // Verificar se a tabela produtos existe
            if (!$db->tableExists('produtos')) {
                $this->criarTabelaProdutos($db);
                $this->popularDadosExemplo($db);
                
                // Log para debug
                log_message('info', '✅ Banco de dados criado automaticamente');
            }
        } catch (\Exception $e) {
            // Log de erro sem quebrar a aplicação
            log_message('error', '❌ Erro ao criar banco: ' . $e->getMessage());
        }
    }

    /**
     * CRIA A TABELA PRODUTOS
     */
    private function criarTabelaProdutos($db)
    {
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
    }

    /**
     * POPULA COM DADOS DE EXEMPLO
     */
    private function popularDadosExemplo($db)
    {
        $produtosExemplo = [
            [
                'nome' => 'Arroz Tipo 1',
                'preco' => 8.50,
                'quantidade' => 25,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Feijão Carioca',
                'preco' => 7.80,
                'quantidade' => 30,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Açúcar Cristal',
                'preco' => 4.20,
                'quantidade' => 40,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Café em Pó',
                'preco' => 12.90,
                'quantidade' => 20,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Óleo de Soja',
                'preco' => 6.50,
                'quantidade' => 35,
                'categoria' => 'Alimentos'
            ],
            [
                'nome' => 'Sabão em Pó',
                'preco' => 15.90,
                'quantidade' => 15,
                'categoria' => 'Limpeza'
            ],
            [
                'nome' => 'Detergente',
                'preco' => 2.50,
                'quantidade' => 50,
                'categoria' => 'Limpeza'
            ],
            [
                'nome' => 'Shampoo',
                'preco' => 18.90,
                'quantidade' => 20,
                'categoria' => 'Higiene'
            ]
        ];

        $builder = $db->table('produtos');
        foreach ($produtosExemplo as $produto) {
            $builder->insert($produto);
        }
    }

    // =============================================
    // MÉTODOS DO CRUD - FUNCIONALIDADES PRINCIPAIS
    // =============================================

    /**
     * LISTAR TODOS OS PRODUTOS
     */
    public function index()
    {
        $data = [
            'produtos' => $this->produtoModel->orderBy('id', 'DESC')->findAll(),
            'titulo' => 'Sistema de Gerenciamento - Supermercado'
        ];
        
        return view('produtos/listar', $data);
    }

    /**
     * MOSTRAR FORMULÁRIO DE CADASTRO
     */
    public function criar()
    {
        $data = [
            'titulo' => 'Cadastrar Novo Produto'
        ];
        return view('produtos/criar', $data);
    }

    /**
     * SALVAR NOVO PRODUTO (POST)
     */
    public function salvar()
    {
        // Coletar dados do formulário
        $dados = [
            'nome' => $this->request->getPost('nome'),
            'preco' => $this->request->getPost('preco'),
            'quantidade' => $this->request->getPost('quantidade'),
            'categoria' => $this->request->getPost('categoria')
        ];

        // Tentar salvar
        if ($this->produtoModel->save($dados)) {
            return redirect()->to('/produtos')->with('msg', '✅ Produto cadastrado com sucesso!');
        } else {
            // Se houver erro de validação
            return redirect()->back()
                ->with('errors', $this->produtoModel->errors())
                ->withInput(); // Mantém os dados digitados
        }
    }

    /**
     * MOSTRAR FORMULÁRIO DE EDIÇÃO
     */
    public function editar($id)
    {
        $produto = $this->produtoModel->find($id);
        
        if (!$produto) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produto não encontrado');
        }

        $data = [
            'produto' => $produto,
            'titulo' => 'Editar Produto'
        ];
        
        return view('produtos/editar', $data);
    }

    /**
     * ATUALIZAR PRODUTO (POST)
     */
    public function atualizar($id)
    {
        // Verificar se o produto existe
        if (!$this->produtoModel->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produto não encontrado');
        }

        // Coletar dados do formulário
        $dados = [
            'nome' => $this->request->getPost('nome'),
            'preco' => $this->request->getPost('preco'),
            'quantidade' => $this->request->getPost('quantidade'),
            'categoria' => $this->request->getPost('categoria')
        ];

        // Tentar atualizar
        if ($this->produtoModel->update($id, $dados)) {
            return redirect()->to('/produtos')->with('msg', '✅ Produto atualizado com sucesso!');
        } else {
            // Se houver erro de validação
            return redirect()->back()
                ->with('errors', $this->produtoModel->errors())
                ->withInput();
        }
    }

    /**
     * EXCLUIR PRODUTO
     */
    public function excluir($id)
    {
        // Verificar se o produto existe
        $produto = $this->produtoModel->find($id);
        
        if (!$produto) {
            return redirect()->to('/produtos')->with('error', '❌ Produto não encontrado');
        }

        // Tentar excluir
        if ($this->produtoModel->delete($id)) {
            return redirect()->to('/produtos')->with('msg', '✅ Produto excluído com sucesso!');
        } else {
            return redirect()->to('/produtos')->with('error', '❌ Erro ao excluir produto');
        }
    }

    /**
     * MÉTODO EXTRA: BUSCAR PRODUTOS POR CATEGORIA
     */
    public function porCategoria($categoria)
    {
        $data = [
            'produtos' => $this->produtoModel->where('categoria', $categoria)->findAll(),
            'titulo' => 'Produtos da Categoria: ' . $categoria
        ];
        
        return view('produtos/listar', $data);
    }
}