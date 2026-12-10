<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@loja.test'],
            ['name' => 'Administrador', 'password' => 'admin12345'],
        );
        $admin->forceFill(['is_admin' => true])->save();

        $catalogo = [
            'Casa & Decoração' => [
                ['Luminária de Mesa LED Touch', 129.90, 179.90, 'Luz ajustável em 3 tons, recarregável via USB-C.'],
                ['Kit 4 Potes Herméticos de Vidro', 89.90, null, 'Vidro borossilicato com tampa de bambu.'],
                ['Umidificador Ultrassônico Aroma', 149.90, 199.90, 'Silencioso, com luz ambiente em 7 cores.'],
                ['Organizador Giratório 360°', 59.90, 79.90, 'Ideal para cozinha, banheiro e maquiagem.'],
            ],
            'Eletrônicos' => [
                ['Fone Bluetooth com Cancelamento de Ruído', 249.90, 349.90, 'Até 30h de bateria e estojo de carga rápida.'],
                ['Carregador Turbo 65W USB-C', 119.90, null, 'Carrega notebook, tablet e celular.'],
                ['Smartwatch Fitness Pro', 299.90, 399.90, 'Monitor cardíaco, sono e +100 modos esportivos.'],
                ['Caixa de Som Portátil à Prova d’Água', 179.90, 229.90, 'Som 360° e resistência IPX7.'],
            ],
            'Moda & Acessórios' => [
                ['Mochila Executiva Antifurto', 199.90, 259.90, 'Compartimento para notebook de até 15,6".'],
                ['Óculos de Sol Polarizado', 99.90, 149.90, 'Proteção UV400 e armação leve.'],
                ['Carteira Slim de Couro', 79.90, null, 'Bloqueio RFID e espaço para 8 cartões.'],
            ],
            'Beleza & Bem-estar' => [
                ['Massageador Facial Gua Sha', 69.90, 99.90, 'Pedra de quartzo rosa natural.'],
                ['Escova Secadora 3 em 1', 189.90, 259.90, 'Seca, alisa e modela com íons negativos.'],
                ['Kit Skincare Vitamina C', 139.90, null, 'Sérum, hidratante e tônico.'],
            ],
        ];

        $pos = 0;
        foreach ($catalogo as $catName => $produtos) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName, 'position' => $pos++, 'is_active' => true, 'image' => 'https://picsum.photos/seed/'.Str::slug($catName).'/600/750'],
            );

            foreach ($produtos as $i => [$name, $price, $compare, $resumo]) {
                $slug = Str::slug($name);
                Product::updateOrCreate(['slug' => $slug], [
                    'category_id' => $category->id,
                    'name' => $name,
                    'sku' => strtoupper(Str::substr(Str::slug($catName, ''), 0, 3)).'-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                    'short_description' => $resumo,
                    'description' => $resumo."\n\nProduto selecionado pela nossa curadoria, com garantia de 90 dias contra defeitos de fabricação.\n\n• Envio para todo o Brasil\n• 7 dias para troca ou devolução\n• Nota fiscal em todos os pedidos",
                    'price' => $price,
                    'compare_at_price' => $compare,
                    'stock' => [25, 12, 4, 40, 0, 18][($pos + $i) % 6],
                    'image' => "https://picsum.photos/seed/{$slug}/800/800",
                    'gallery' => ["https://picsum.photos/seed/{$slug}-2/800/800", "https://picsum.photos/seed/{$slug}-3/800/800"],
                    'is_active' => true,
                    'is_featured' => $i < 2,
                ]);
            }
        }

        if (Testimonial::count() === 0) {
            foreach ([
                ['Mariana S.', 'São Paulo/SP', 'Chegou antes do prazo e muito bem embalado. Qualidade excelente, já fiz a segunda compra!'],
                ['Rafael M.', 'Belo Horizonte/MG', 'Atendimento pelo WhatsApp super rápido. Tirei todas as dúvidas antes de comprar.'],
                ['Juliana P.', 'Curitiba/PR', 'O desconto no PIX fez diferença. Produto igualzinho às fotos.'],
                ['Carlos A.', 'Recife/PE', 'Comprei de presente e foi um sucesso. Recomendo demais a loja.'],
                ['Fernanda L.', 'Porto Alegre/RS', 'Site fácil de usar e acompanhei o pedido até a entrega. Nota 10.'],
                ['Bruno T.', 'Salvador/BA', 'Segunda vez que compro aqui. Preço justo e entrega certinha.'],
            ] as [$name, $city, $text]) {
                Testimonial::create(['name' => $name, 'city' => $city, 'text' => $text, 'rating' => 5]);
            }
        }
    }
}
