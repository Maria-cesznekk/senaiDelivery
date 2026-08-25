<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Mockery\Exception\NoMatchingExpectationException;

class ProdutoSeeder extends Seeder
{

    public function run(): void
    {
        $produtos = [
            'Lanches' => [
                [
                    'nome' => 'X-Burguer',
                    'descricao' => 'pao, hamburguer, queijo e molho especial',
                    'preco' => 18.90,
                    'destaque' => true
                ],

                [
                    'nome' => 'X-Bacon',
                    'descricao' => 'pao, hamburguer, queijo, beicon e  salada',
                    'preco' => 18.90,
                    'destaque' => true
                ],
            ],


            'Porçoes' => [
                [
                    'nome' => 'Batata frita',
                    'descricao' => 'prçao de batata frita',
                    'preco' => 22.90,
                    'destaque' => false
                ],
                [
                    'nome' => 'Calabresa a cebolada',
                    'descricao' => 'calabresa fatiada com cebola',
                    'preco' => 29.90,
                    'destaque' => true
                ],
            ],


            'bebidas' => [
                [
                    'nome' => 'refrigerante',
                    'descricao' => 'refrigerante lata',
                    'preco' => 6.00,
                    'destaque' => true
                ],
                [
                    'nome' => 'suco de laranja',
                    'descricao' => 'suco de laranja',
                    'preco' => 10.00,
                    'destaque' => true
                ],
            ],


            'sobremesas' => [
                [
                    'nome' => 'pudim',
                    'descricao' => 'fatia de pudim',
                    'preco' => 9.90,
                    'destaque' => true
                ],
                [
                    'nome' => 'sorvete',
                    'descricao' => 'sorvete com cobertura',
                    'preco' => 10.00,
                    'destaque' => true
                ],
            ],

        ];
        foreach ($produtos as $nomeCtegoria => $itens) {
            $categoria = Categoria::where('nome', $nomeCtegoria)->firsotOrFall();

            foreach ($itens as $produto) {
                Produto::ceate(
                    [
                        'categoria_id' => $categoria->id,
                        'nome' => $produto['nome'],
                        'descricao' => $produto['descricao'],
                        'preco' => $produto['preco'],
                        'caminho_imagem' => null,
                        'ativo' => true,
                        'destaque' => $produto['destaque'],
                    ]
                );
            }
        }
    }
}
