<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LojaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'protecao' => 'Proteção',
            'identificacao' => 'Identificação',
            'vestuario' => 'Vestuário',
            'kits' => 'Kits',
        ];

        $ids = [];
        foreach ($categorias as $slug => $nome) {
            $ids[$slug] = Categoria::firstOrCreate(['nome' => $nome])->id;
        }

        $produtos = [
            [
                'nome' => 'Abafador de ruído infantil',
                'preco' => 89.90,
                'categoria' => 'protecao',
                'descricao' => 'Para o barulho que incomoda: festa, mercado, escola, rua.',
                'beneficio' => 'Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.',
                'imagem' => 'img/imagem-22941971.jpg',
                'link_checkout' => 'https://checkout.jota.ai/pay/ef1487e6-f3d9-5cc7-a586-8ba14bcc59d9',
                'destaque' => null,
                'ordem' => 1,
            ],
            [
                'nome' => 'Crachá com QR',
                'preco' => 44.90,
                'categoria' => 'identificacao',
                'descricao' => 'Identificação para levar no peito. O QR é configurado no pedido.',
                'beneficio' => 'Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.',
                'imagem' => 'img/imagem-29893410.jpg',
                'link_checkout' => 'https://checkout.jota.ai/pay/09f9e6fe-6c42-504f-8686-eb7cc537cb15',
                'destaque' => null,
                'ordem' => 2,
            ],
            [
                'nome' => 'Pulseira com QR',
                'preco' => 49.90,
                'categoria' => 'identificacao',
                'descricao' => 'A mesma identificação, no pulso. O QR é configurado no pedido.',
                'beneficio' => 'A ficha da criança à mão de quem está perto, num escaneamento.',
                'imagem' => 'img/imagem-18402733.jpg',
                'link_checkout' => 'https://checkout.jota.ai/pay/be4626d7-69a7-536d-b3d9-01eb7d97cb70',
                'destaque' => null,
                'ordem' => 3,
            ],
            [
                'nome' => 'Camisa TEAcolhe',
                'preco' => 64.90,
                'categoria' => 'vestuario',
                'descricao' => 'Camisa da marca, para quem também quer falar do assunto.',
                'beneficio' => 'O assunto vira conversa antes de virar julgamento.',
                'imagem' => 'img/imagem-22445693.jpg',
                'link_checkout' => 'https://checkout.jota.ai/pay/315e7525-c29b-5f9b-8337-4358a5ac65ff',
                'destaque' => null,
                'ordem' => 4,
            ],
            [
                'nome' => 'Kit Acolhimento',
                'preco' => 139.90,
                'categoria' => 'kits',
                'descricao' => 'O conjunto completo, com desconto sobre os itens separados.',
                'beneficio' => 'Os três itens que mais resolvem o dia a dia, por menos que o separado.',
                'imagem' => 'img/imagem-20861344.jpg',
                'link_checkout' => 'https://checkout.jota.ai/pay/8b769720-2b0a-551f-b6da-627ee5324ea5',
                'destaque' => 'O mais pedido',
                'ordem' => 5,
            ],
        ];

        foreach ($produtos as $p) {
            Produto::updateOrCreate(
                ['nome' => $p['nome']],
                [
                    'preco' => $p['preco'],
                    'categoria_id' => $ids[$p['categoria']],
                    'descricao' => $p['descricao'],
                    'beneficio' => $p['beneficio'],
                    'imagem' => $p['imagem'],
                    'link_checkout' => $p['link_checkout'],
                    'destaque' => $p['destaque'],
                    'ativo' => true,
                    'ordem' => $p['ordem'],
                    'estoque' => 0,
                ]
            );
        }

        $email = env('ADMIN_EMAIL');
        $senha = env('ADMIN_PASSWORD');

        if ($email && $senha) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => 'TEAcolhe', 'password' => Hash::make($senha)]
            );
        }
    }
}
