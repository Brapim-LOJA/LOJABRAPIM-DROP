# Brapim · Casa prática — Guia de layout no celular, SEO e categorias

> **Sobre os dados:** as palavras-chave, a região de foco e a lista de produtos chegaram sem preencher. Usei:
> - como palavra-chave, **"utilidades para casa"** e **"Casa prática"**, que estão na descrição da loja que você mesmo deu;
> - como lista de produtos, os **20 produtos cadastrados hoje na sua loja Wix** (lidos em 10/12/2026).
>
> Região de foco: **[PREENCHER]**. Se tiver outras palavras-chave, troque nos textos do item 4.
>
> Os nomes de menus do Wix mudam de vez em quando. Se um botão não estiver exatamente com o nome indicado, procure pela palavra principal.

---

## Antes de tudo: como o cabeçalho e o rodapé da sua loja funcionam

Seu site veio de um template ("Ecom Club") que **preenche cabeçalho e rodapé por código** (arquivo `src/pages/masterPage.js`), com os dados da coleção **EcomHome** do CMS. Hoje ela tem:

| Campo no CMS | Valor atual | Onde aparece |
|---|---|---|
| topbar1 / topbar2 | "Frete grátis para todo o Brasil" / "Parcele em até 12x sem juros" | Barra do topo (`#topbarHtml`, HTML incorporado) |
| promo1 / promo2 | "Use o cupom PRIMEIRACOMPRA e ganhe 10% OFF" / "Trocas e devoluções em até 7 dias" | Letreiro (`#promoHtml` / `#promoLetreiro`, HTML incorporado) |
| instagramUrl | **vazio** | Botão Instagram (`#btnInstagram`) |
| whatsappUrl | **vazio** | Botão WhatsApp (`#btnWhatsapp`) |
| corBarra / corSecundaria | #111111 / #1E3A8A | Cores da barra, do rodapé e do letreiro |

**Consequências:**
1. Com `instagramUrl` e `whatsappUrl` vazios, o código **escondia** esses botões. Por isso, **trocar o link no editor não adianta**: o código sobrescreve. O jeito certo é preencher os dois campos no CMS (Painel → **CMS → EcomHome** → editar o item → colar `https://www.instagram.com/[PREENCHER]/` e `https://wa.me/55[PREENCHER]` → **Salvar** → publicar). *Isto corrige o item 6.2 do guia de conversão.*
2. O texto do copyright (`#copyText`) é **reescrito pelo código** como "© ano Brapim. Todos os direitos reservados.". Se você colocar CNPJ e endereço nessa mesma caixa, eles somem. Coloque os dados legais (Decreto 7.962) em **outra caixa de texto**.
3. **Confira se as promessas da barra são verdadeiras**: frete grátis para todo o Brasil ([PREENCHER: sim/não]), 12x sem juros ([PREENCHER: configurado no Wix Payments?]) e cupom PRIMEIRACOMPRA ([PREENCHER: existe em Marketing → Cupons?]). Prometer e não cumprir vira reclamação. Para mudar as frases, edite os campos no CMS.

---

## 1. Celular: barra de frete grátis e letreiro sumindo, ícone do cabeçalho cortado

### Por que acontece
A barra do topo e o letreiro são **HTML incorporado** (iframes). Eles ficam em branco até receber as frases do código. No celular, o iframe pode carregar depois da mensagem ou nem carregar. A caixa continua ocupando a altura dela, mas vazia: é o espaço em branco que você vê.

### Correção recomendada: trocar por elementos normais do Wix
1. Abra o **Editor** e mude para a **versão para celular** (ícone de celular no topo).
2. Clique na **barra do topo** (HTML incorporado) → ícone de **olho riscado** → **Ocultar no celular**. Faça o mesmo com o **letreiro**.
3. Ainda no celular, clique no **cabeçalho** e arraste a alça de baixo para **diminuir a altura** até sumir o espaço vazio. No editor de celular, elemento oculto pode continuar ocupando espaço até você reorganizar.
4. Volte para o **computador**, adicione uma **faixa** fina no topo do cabeçalho: **Adicionar (+) → Faixa**, cor de fundo **#111111**. Coloque dentro uma **caixa de texto** branca com: *"Frete grátis para todo o Brasil · Parcele em até 12x sem juros"* (só se for verdade; ver acima).
5. Para o cupom, uma segunda faixa fina na cor **#1E3A8A** com texto branco: *"Use o cupom PRIMEIRACOMPRA e ganhe 10% OFF"*. Se o seu editor tiver o elemento de **texto em movimento (letreiro)** em **Adicionar → Texto**, pode usar. Se não, texto parado funciona tão bem quanto.
6. No celular, ajuste as faixas novas: fonte **12–13 px**, texto **centralizado**, no máximo **2 linhas**.
7. Quando tudo estiver certo, **apague** os HTML incorporados antigos nas duas versões. O código ignora elementos que não existem, então nada quebra.

**Solução rápida (sem refazer):** só ocultar os dois HTML no celular (passos 2 e 3). Você perde a mensagem no celular, mas o espaço em branco some.

### Ícone da direita cortado no cabeçalho
1. No editor de **celular**, clique no ícone cortado (carrinho, conta ou menu).
2. Arraste-o para dentro: deixe pelo menos **10 px** de distância da borda direita. A tela do editor de celular tem 320 px de largura, e tudo precisa caber dentro dela.
3. Se não houver espaço, **diminua o logo** ou **oculte no celular** os ícones menos usados (ex.: Instagram e WhatsApp no topo; o WhatsApp já vai ficar no botão flutuante).
4. Clique no cabeçalho → **Configurações do cabeçalho** e confira se está **"Fixo"** ou **"Rola com o site"**. Teste os dois se o ícone continuar cortado ao rolar.
5. Clique em **Pré-visualizar** no modo celular e teste também num celular de verdade, depois de publicar.

---

## 2. Espaço vazio grande antes do rodapé na página inicial

1. Abra a **página Início** no Editor (computador).
2. Role até o fim e procure **faixas vazias** ou faixas com elementos ocultos. Clique na área vazia. Se aparecer o nome de uma faixa ou seção, selecione e **apague**, ou diminua a altura.
3. Se não houver faixa, clique na **linha de cima do rodapé** e arraste a alça da página **para cima** até encostar no último conteúdo.
4. **Elementos "ocultos ao carregar"** continuam ocupando espaço. No painel **Camadas** (menu **Ferramentas → Camadas**, ou ícone de camadas), procure itens com olho riscado e veja se algum está lá embaixo.
5. A página Início tem versões de computador e celular do banner e dos benefícios (`#bannerDesktop`, `#bannerMobile`, `#beneficiosDesktop`, `#beneficiosMobile`). O código **recolhe** a que não serve. Se alguma delas estiver solta, fora de uma faixa, pode sobrar espaço. Coloque cada uma dentro da sua faixa.
6. A **seção de depoimentos** (`#areaDepoimentos`) agora se recolhe sozinha quando a coleção de depoimentos está vazia. Se ela estiver no fim da página e o espaço continuar, confira se a seção está dentro de uma faixa própria. Se não estiver, coloque.
7. Repita a verificação na **versão para celular**.
8. **Publicar** e conferir no site no ar. O editor às vezes mostra espaços que o site não tem, e vice-versa.

---

## 3. Endereço "/p-gina-de-produto/..." → "/produto/..." com 301

O Wix tem um campo próprio para o prefixo das páginas de produto, e ele **cria os redirecionamentos automáticos** dos endereços antigos (conforme a Central de Ajuda do Wix, artigo "Customizing your Page's URL Structure in SEO Settings").

### 3.1 Trocar o prefixo
1. Painel → **Marketing e SEO → SEO** (ou "SEO e GEO").
2. Role até **Ferramentas e configurações** → **Configurações de SEO**.
3. Escolha o tipo de página **Páginas de produto**.
4. Clique para editar a **estrutura de URL** e troque o prefixo `p-gina-de-produto` por **`produto`**.
5. **Deixe ativado** o redirecionamento automático. Esse é o 301 dos endereços antigos.
6. **Salvar** e **publicar** o site.

### 3.2 Se o redirecionamento automático estiver desligado
1. Painel → SEO → Ferramentas e configurações → **Gerenciador de redirecionamento de URL**.
2. **+ Novo redirecionamento → Redirecionamento em grupo**.
3. URL antiga: `/p-gina-de-produto/*` → URL nova: `/produto/*`.
4. **Salvar.**

### 3.3 Conferir
- Abra no navegador um endereço antigo, ex.: `https://www.lojabrapim.com/p-gina-de-produto/[PREENCHER: slug de um produto]`. Ele deve abrir `/produto/...` sozinho.
- Troque os links fixos que apontam para o endereço antigo: botões, banners, posts no Instagram, link na bio, anúncios.
- No **Google Search Console**, envie de novo o `sitemap.xml`.
- **Não troque o prefixo de novo depois.** Cada troca faz o Google reaprender os endereços.

---

## 4. SEO da página inicial e texto alternativo das imagens

### 4.1 Textos

| Campo | Texto | Tamanho |
|---|---|---|
| **H1 (título principal na página)** | Utilidades para casa que deixam sua rotina mais prática | 55 caracteres |
| **Título de SEO** (até 60) | Utilidades para Casa \| Brapim Casa Prática | 42 caracteres |
| **Meta descrição** (até 155) | Utilidades para casa que facilitam a rotina: iluminação, decoração, organização e cozinha. Compre na Brapim com troca grátis em 7 dias. | 135 caracteres |

Se quiser incluir a região de foco ([PREENCHER]), acrescente no fim da meta descrição, sem passar de 155 caracteres.

### 4.2 Como inserir

**Título de SEO e meta descrição:**
1. Editor → **Páginas e menu** → passe o mouse em **Início** → **⋯ → Configurações** (ou "SEO básico").
2. Aba **SEO básico** → cole o **Título** e a **Meta descrição**.
3. Deixe a página **indexável** (opção "Permitir que mecanismos de busca indexem esta página" ligada).
4. **Publicar.**

**H1:**
1. Na página Início, clique no título principal do banner (ou adicione uma caixa de texto no topo).
2. Escreva o H1 acima.
3. Na barra do texto, clique em **Configurações de texto / Tag HTML** (ou **"Tag de SEO"**) e escolha **Título 1 (H1)**.
4. Confira que **só esse texto** é H1 na página. Os outros títulos ficam como H2 ou H3.
5. Se o banner tiver versão de computador e de celular, o título de **cada versão** precisa ser H1. Só uma aparece por vez, então continua havendo um H1 por tela.

### 4.3 Texto alternativo por produto

| Produto | Texto alternativo |
|---|---|
| Suporte de Chave em Cervo Vintage – Decoração Exclusiva | Suporte de chaves de parede em formato de cervo vintage |
| Suporte para Chaves em Forma de Cervo | Suporte de parede para chaves com modelos de animais |
| Kit 2 Apoios de Braço com Porta-Copos | Apoios de braço para sofá com porta-copos |
| Luminária Smart Speaker RGB | Luminária RGB com caixa de som integrada |
| Luminária Cristal Touch RGB 16 Cores | Luminária de cristal touch com luz colorida |
| Difusor Umidificador Vulcão Flame | Difusor umidificador com efeito de chama |
| Quadro de Recados Luminoso "Love You" | Quadro de recados iluminado escrito Love You |
| Globo Terrestre Decorativo em Madeira | Globo terrestre decorativo com base de madeira |
| Luminária de Parede com Sensor de Movimento | Luminária de parede com sensor de movimento |
| Arranjo Floral com Vaso Vintage Dourado | Arranjo de flores artificiais em vaso dourado |
| Ampulheta Moderna Dupla | Ampulheta decorativa dupla com base metálica |
| Conjunto Decorativo em Cerâmica Preto & Dourado | Conjunto de peças de cerâmica preto e dourado |
| Arandela Minimalista Preta | Arandela de parede minimalista preta acesa |
| Vaso Bola Dourada em Cerâmica | Vaso de cerâmica em formato de bola dourada |
| Luminária Cristal Planeta LED | Luminária esfera de cristal com planeta em 3D |
| Terrário Hidropônico em Garrafa de Vidro | Terrário hidropônico com planta em garrafa de vidro |
| Suporte de Papel Higiênico com Tampa | Suporte de papel higiênico de parede com tampa |
| Barra Magnética Porta-Facas | Barra magnética de parede segurando facas |
| Luminária Solar 20 LEDs com Sensor | Luminária solar externa de 20 LEDs com sensor |
| Dock de Parede 2 em 1 – Celular & Carregador | Suporte de tomada para celular e carregador |

Os textos acima descrevem o produto pelo nome. Se uma foto mostra algo específico (ex.: o produto em uso na sala), ajuste o texto **daquela foto**.

### 4.4 Como adicionar
**Pelo painel (um produto por vez):**
1. Painel → **Loja → Produtos** → abra o produto.
2. Na seção de **imagens**, passe o mouse na foto → **Editar / ⋯ → Texto alternativo**.
3. Cole o texto. O Wix oferece **aplicar o mesmo texto a todas as imagens desse produto** com um clique.
4. **Salvar.** Repita nos 20 produtos (leva cerca de 15 minutos).

**Em massa:** o painel do Wix **não tem** edição de texto alternativo de vários produtos de uma vez. Pela conexão com o seu Wix, eu consigo aplicar os 20 textos da tabela de uma vez. É só pedir.

---

## 5. Trocar o rodapé em HTML incorporado por caixas de texto do Wix

Hoje o rodapé usa um **HTML incorporado esticado** (`#rodapeHtml`) só para pintar o fundo de ponta a ponta. Os textos (`#rodapeNome`, `#rodapeMissao`, `#copyText`) e os botões (`#btnInstagram`, `#btnWhatsapp`) já são elementos do Wix, preenchidos pelo código. Se outras partes do rodapé também estiverem dentro de HTML incorporado, aplique o mesmo processo nelas.

1. **Anote o visual atual:** abra o site publicado, tire um print do rodapé no computador e no celular e anote fontes, tamanhos e cores. Fundo **#111111**; o código usa texto **branco** sobre esse fundo.
2. No **Editor**, clique no **rodapé → Alterar design do rodapé → Personalizar** e defina a **cor de fundo #111111**, com largura de ponta a ponta. Isso substitui o HTML de fundo.
3. Se o rodapé tiver colunas ou links dentro do HTML, recrie cada um com **Adicionar → Texto** (títulos e parágrafos) e ligue os links com o ícone de **corrente**. Use **Adicionar → Botão** ou **Barra social** para os ícones.
4. Para manter o visual: use os **estilos de texto do tema** (ex.: "Título 6" para os títulos das colunas, "Parágrafo 3" para os links) e mude a cor para branco. Selecione os elementos e use **Alinhar** e **Distribuir** para deixá-los alinhados.
5. **Mantenha os IDs** dos elementos que o código preenche, se continuarem existindo: `#rodapeNome`, `#rodapeMissao`, `#copyText`, `#btnInstagram`, `#btnWhatsapp`. Para conferir: clique no elemento com o **Modo Dev** ligado; o ID aparece no painel de propriedades.
6. Crie uma **caixa de texto separada** para a linha legal do Decreto 7.962 (razão social, CNPJ/CPF, endereço, e-mail: [PREENCHER]), porque o código reescreve a `#copyText`.
7. Depois que tudo estiver no lugar, **apague o HTML incorporado** (`#rodapeHtml`). O código pula elementos que não existem, então nada quebra.
8. Ajuste a **versão para celular**: colunas uma embaixo da outra, texto de 13–14 px e links com espaço suficiente para o dedo.
9. **Publicar** e comparar com o print do passo 1.

---

## 6. Categorias Iluminação, Decoração, Organização e Cozinha + menu

### 6.1 Distribuição sugerida
Um produto pode estar em mais de uma categoria.

| Categoria | Produtos |
|---|---|
| **Iluminação** (7) | Luminária Smart Speaker RGB · Luminária Cristal Touch RGB 16 Cores · Luminária de Parede com Sensor de Movimento · Arandela Minimalista Preta · Luminária Cristal Planeta LED · Luminária Solar 20 LEDs com Sensor · Quadro de Recados Luminoso "Love You" |
| **Decoração** (11) | Globo Terrestre Decorativo em Madeira · Arranjo Floral com Vaso Vintage Dourado · Ampulheta Moderna Dupla · Conjunto Decorativo em Cerâmica Preto & Dourado · Vaso Bola Dourada em Cerâmica · Terrário Hidropônico em Garrafa de Vidro · Difusor Umidificador Vulcão Flame · Quadro de Recados Luminoso "Love You" · Suporte de Chave em Cervo Vintage · Suporte para Chaves em Forma de Cervo · Luminária Cristal Planeta LED |
| **Organização** (6) | Suporte de Chave em Cervo Vintage · Suporte para Chaves em Forma de Cervo · Suporte de Papel Higiênico com Tampa · Dock de Parede 2 em 1 · Kit 2 Apoios de Braço com Porta-Copos · Barra Magnética Porta-Facas |
| **Cozinha** (1) | Barra Magnética Porta-Facas |

**Atenção:** a categoria **Cozinha** fica com **um produto só**. Categoria quase vazia passa impressão de loja pequena. Sugestão: crie a categoria, mas só coloque no menu quando tiver pelo menos 4 produtos de cozinha ([PREENCHER: produtos de cozinha que pretende adicionar]).

### 6.2 Criar as categorias
1. Painel → **Loja → Categorias** → **+ Nova categoria**.
2. Nome: **Iluminação**. Adicione uma imagem de capa e uma descrição curta (ex.: "Luminárias e luzes que deixam a casa mais aconchegante e prática.").
3. Clique em **Adicionar produtos** e marque os produtos da tabela.
4. Deixe a categoria **Ativa no site**.
5. Em **SEO** da categoria, confira o endereço (ex.: `/iluminacao`).
6. **Salvar.** Repita para Decoração, Organização e Cozinha.

Se o painel mostrar "Coleções" em vez de "Categorias", sua loja está na versão antiga das categorias. O processo é o mesmo, mas o Wix sugere migrar para a nova página de categoria (Editor → Páginas e menu → Páginas da loja → ⚙ → **Migrar para a página de categoria**). Leia antes o artigo "Migrating to the New Category Page Experience" da Central de Ajuda: a migração não tem volta.

Posso criar as quatro categorias e distribuir os produtos pela conexão com o seu Wix. É só pedir.

### 6.3 Menu no cabeçalho
1. Editor → clique no **menu do cabeçalho** → **Gerenciar menu**.
2. **+ Adicionar item → Link** (ou "Página da loja / Categoria").
3. Escolha **Categoria** → **Iluminação**. Repita para Decoração e Organização, e Cozinha quando tiver produtos.
4. Ordem sugerida: **Início · Iluminação · Decoração · Organização · Cozinha · Fale conosco**.
5. Para submenus, arraste um item **para a direita, embaixo de outro**, e ele vira subitem (ex.: tudo dentro de "Categorias"). Com 4 categorias, menu direto converte melhor.
6. Na **versão para celular**, abra o menu hambúrguer e confira se as categorias aparecem.
7. **Publicar.**

---

## Checklist
- [ ] Preencher `instagramUrl` e `whatsappUrl` no CMS EcomHome
- [ ] Confirmar frete grátis, 12x sem juros e cupom PRIMEIRACOMPRA (ou mudar as frases no CMS)
- [ ] Barra do topo e letreiro trocados por faixas normais (ou ocultos no celular)
- [ ] Ícone do cabeçalho dentro da tela no celular
- [ ] Espaço antes do rodapé removido (computador e celular)
- [ ] Prefixo `/produto/` com redirecionamento automático ativo; sitemap reenviado
- [ ] H1, título de SEO e meta descrição da Início
- [ ] Texto alternativo nos 20 produtos
- [ ] Rodapé sem HTML incorporado; linha legal em caixa própria
- [ ] Categorias criadas e no menu
