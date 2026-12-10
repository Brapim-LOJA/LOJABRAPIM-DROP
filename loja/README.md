# Loja Brapim — Laravel

Loja virtual completa em **Laravel 13 + Tailwind CSS 4**, que substitui o site Wix da pasta acima.

## Funcionalidades

**Loja**
- Página inicial com banner, barra superior com frases que se alternam, letreiro promocional, categorias, mais vendidos, novidades e carrossel de depoimentos (troca sozinho e pausa com o mouse em cima)
- Catálogo com busca, filtro de preço e ordenação; páginas de categoria
- Página de produto com galeria, preço "de/por", parcelamento, preço no PIX, aviso de estoque baixo, "Comprar agora", produtos relacionados e dados estruturados para o Google
- Carrinho com barra de progresso para o frete grátis
- Checkout com máscaras (CPF, celular, CEP), endereço preenchido pelo CEP (ViaCEP) e PIX, cartão ou boleto
- Página de obrigado com chave PIX copiável e botão para enviar o pedido pelo WhatsApp
- E-mail de confirmação do pedido
- Botão flutuante do WhatsApp, página 404 própria, SEO e Open Graph

**Cliente**
- Cadastro, login (com limite de tentativas), recuperação de senha
- Meus pedidos com linha do tempo do status e código de rastreio
- Lista de desejos e edição dos dados e da senha

**Painel admin** (`/admin`)
- Visão geral: faturamento do mês, pedidos, clientes, estoque baixo
- Produtos (upload de imagens ou URL do fornecedor, galeria, destaque, estoque)
- Categorias, depoimentos e pedidos (mudar status, rastreio; cancelar devolve o estoque)
- Configurações: nome, logo, cores da marca, textos da home, frete, desconto no PIX, chave PIX, WhatsApp, Instagram

## Rodando localmente

Precisa de PHP 8.3+, Composer e Node 20+.

```bash
cd loja
composer install
npm install
cp .env.example .env        # só na primeira vez
php artisan key:generate    # só na primeira vez
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Acesse http://localhost:8000.

**Admin de demonstração:** `admin@loja.test` / `admin12345`. Troque a senha antes de publicar.

Para desenvolver com recarregamento automático: `npm run dev` em outro terminal.

## Testes

```bash
php artisan test
```

## Antes de publicar (produção)

1. No `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://seudominio.com.br`
2. Banco: MySQL/PostgreSQL (`DB_CONNECTION`, `DB_HOST`…). SQLite serve para começar
3. E-mail: configure `MAIL_MAILER=smtp` (hoje os e-mails vão para `storage/logs/laravel.log`)
4. `php artisan migrate --force && php artisan optimize && npm run build`
5. Crie o admin real e remova o de demonstração
6. No painel, preencha WhatsApp, chave PIX, logo e cores

## Próximos passos sugeridos

- **Gateway de pagamento** (Mercado Pago, Pagar.me ou Asaas) para aprovar o PIX e o cartão automaticamente. Hoje o pedido entra como "Aguardando pagamento" e o admin confirma à mão
- **Frete real** pelos Correios ou Melhor Envio (hoje: valor fixo + frete grátis acima de um valor)
- Cupons de desconto
