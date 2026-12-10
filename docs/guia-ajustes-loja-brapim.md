# Brapim · Casa prática — Guia de ajustes da loja no Wix

> **Importante:** os dados da loja (razão social, CNPJ/CPF, endereço, contatos, prazo, fornecedor e marketplaces) ainda não foram informados. Todo lugar marcado com **[PREENCHER]** precisa ser completado antes de publicar.
>
> Os nomes de menus do Wix mudam de vez em quando. Se algum botão não estiver exatamente com o nome indicado, procure pela palavra principal (ex.: "SEO", "Produtos", "Rodapé").
>
> Os textos legais abaixo são modelos com base no CDC (Lei 8.078/1990), no Decreto 7.962/2013 e na LGPD (Lei 13.709/2018). Vale pedir para um advogado ou contador revisar antes de publicar.

---

## 1. SEO: tirar o "noindex", corrigir o sitemap e conectar o Google Search Console

### 1.1 Verificar se o site inteiro pode ser indexado
1. Entre no **Painel** do site no Wix.
2. Vá em **Marketing e SEO → Ferramentas de SEO → Configurações de SEO**.
3. Confira se a opção **"Permitir que os mecanismos de busca indexem seu site"** está **ativada**.
4. Na mesma área, abra **Robots.txt** e veja se não tem a linha `Disallow: /` sozinha. Se tiver, clique em **Redefinir para o padrão**.

### 1.2 Tirar o "noindex" da página inicial
1. Abra o **Editor**.
2. No menu da esquerda, clique em **Páginas e menu**.
3. Passe o mouse em **Início**, clique nos **três pontinhos (⋯) → Configurações** (ou "SEO básico").
4. Na aba **SEO básico**, ative **"Permitir que os mecanismos de busca indexem esta página"**.
5. Vá na aba **SEO avançado → Tags adicionais** e apague qualquer tag com `robots` e `noindex` (ex.: `<meta name="robots" content="noindex">`).
6. Faça o mesmo nas páginas que **devem** aparecer no Google: Loja, páginas de produto, Sobre nós, Trocas e devoluções, Frete e prazos, Fale conosco.
7. Páginas como Carrinho, Checkout, Obrigado e Minha conta **podem continuar com noindex**.
8. Clique em **Publicar**.

### 1.3 Corrigir o sitemap.xml
O Wix cria o sitemap sozinho em `https://[PREENCHER: seu domínio]/sitemap.xml`. Não dá para editar o arquivo à mão. Para ele sair certo:
1. **Use um domínio próprio** conectado a um **plano Premium**. O sitemap de um endereço gratuito (`usuario.wixsite.com/...`) costuma dar erro no Google.
2. **Publique o site** depois de cada mudança.
3. Página com noindex **fica fora** do sitemap. Por isso o passo 1.2 é obrigatório.
4. Esconda ou apague produtos de teste (item 5), senão eles aparecem no sitemap.
5. Abra `seudominio.com.br/sitemap.xml` no navegador. Deve aparecer uma lista com links como `store-products-sitemap.xml` e `pages-sitemap.xml`. Se aparecer erro, publique de novo e espere algumas horas.

### 1.4 Conectar o Google Search Console
**Jeito mais fácil (pelo Wix):**
1. Painel → **Marketing e SEO → Ferramentas de SEO → Configurar SEO** (checklist de SEO / "SEO Setup Checklist").
2. Siga o checklist até a etapa **"Conectar ao Google"**. Entre com sua conta Google.
3. O Wix verifica o domínio e **envia o sitemap automaticamente**.

**Jeito manual (se o automático falhar):**
1. Entre em https://search.google.com/search-console e clique em **Adicionar propriedade → Prefixo do URL**. Digite `https://www.[PREENCHER: domínio]`.
2. Escolha **Tag HTML** e copie a tag `<meta name="google-site-verification" ...>`.
3. No Wix: Painel → **Marketing e SEO → Ferramentas de SEO → Verificação do site → Google** → cole a tag → **Salvar** → **Publicar**.
4. Volte ao Search Console e clique em **Verificar**.
5. No menu do Search Console, vá em **Sitemaps**, digite `sitemap.xml` e clique em **Enviar**.
6. Use **Inspeção de URL** na página inicial e clique em **Solicitar indexação**.

---

## 2. Textos das páginas

### 2.1 Sobre nós

**Sobre a Brapim · Casa prática**

A Brapim nasceu com uma ideia simples: deixar o dia a dia em casa mais fácil. Selecionamos utilidades domésticas que resolvem pequenos problemas da rotina: organizar, limpar, cozinhar e decorar com menos esforço.

**Como funciona**
Nossos produtos são enviados diretamente pelo nosso parceiro fornecedor ([PREENCHER: nome do fornecedor]). Assim conseguimos oferecer uma variedade maior com preços mais acessíveis. O prazo de entrega é de **[PREENCHER: prazo]** e você acompanha tudo pelo código de rastreio.

**Nossos compromissos**
- Informação clara sobre cada produto, preço e prazo.
- Atendimento de verdade, feito por pessoas: [PREENCHER: dias e horário de atendimento].
- Respeito total ao Código de Defesa do Consumidor, incluindo o direito de desistir da compra em até 7 dias.
- Compra segura, com seus dados protegidos de acordo com a LGPD.

**Quem somos**
[PREENCHER: razão social] — CNPJ/CPF [PREENCHER]
[PREENCHER: endereço completo]
E-mail: [PREENCHER] · WhatsApp: [PREENCHER] · Instagram: [PREENCHER]

---

### 2.2 Política de privacidade (LGPD)

**Política de Privacidade — Brapim · Casa prática**
Última atualização: [PREENCHER: data]

Esta política explica como a **[PREENCHER: razão social]**, CNPJ/CPF **[PREENCHER]**, com endereço em **[PREENCHER]** ("Brapim", "nós"), coleta, usa e protege seus dados pessoais, conforme a Lei Geral de Proteção de Dados (Lei 13.709/2018 — LGPD).

**1. Quais dados coletamos**
- **Dados que você informa:** nome, CPF, e-mail, telefone/WhatsApp, endereço de entrega e de cobrança.
- **Dados da compra:** produtos comprados, valores, forma de pagamento e histórico de pedidos. Não guardamos o número completo do seu cartão: o pagamento é processado pela plataforma de pagamento.
- **Dados de navegação:** endereço IP, tipo de navegador e dispositivo, páginas visitadas e cookies.

**2. Para que usamos seus dados**
| Finalidade | Base legal (LGPD, art. 7º) |
|---|---|
| Processar o pedido, entregar o produto e emitir nota fiscal | Execução de contrato e cumprimento de obrigação legal |
| Atendimento, trocas e devoluções | Execução de contrato |
| Prevenção a fraudes e segurança | Legítimo interesse |
| Envio de ofertas e novidades por e-mail/WhatsApp | Consentimento (você pode cancelar quando quiser) |
| Estatísticas de uso do site e melhorias | Legítimo interesse ou consentimento (cookies) |

**3. Com quem compartilhamos**
Só compartilhamos o necessário para concluir sua compra:
- **Fornecedor parceiro** ([PREENCHER: nome]), que separa e envia o produto: nome, endereço e telefone para entrega.
- **Transportadoras e Correios:** dados para entrega.
- **Plataforma de pagamento** ([PREENCHER: ex.: Wix Payments, Mercado Pago, PagSeguro]): dados para cobrança e antifraude.
- **Wix.com**, plataforma onde a loja está hospedada.
- **Autoridades públicas**, quando a lei exigir.

Alguns desses parceiros podem guardar dados em servidores fora do Brasil. Nesses casos, a transferência segue o que a LGPD exige (arts. 33 a 36).

**4. Cookies**
Usamos cookies para manter seu carrinho, lembrar suas preferências e medir o uso do site. Você pode aceitar ou recusar os cookies não essenciais no aviso de cookies e também apagá-los nas configurações do seu navegador.

**5. Por quanto tempo guardamos**
Guardamos os dados enquanto forem necessários para as finalidades acima e pelo prazo exigido em lei (ex.: dados fiscais por 5 anos). Depois disso, eles são apagados ou anonimizados.

**6. Seus direitos (LGPD, art. 18)**
Você pode, a qualquer momento: confirmar se tratamos seus dados; acessá-los; corrigir dados errados; pedir anonimização, bloqueio ou exclusão de dados desnecessários; pedir a portabilidade; saber com quem compartilhamos; revogar o consentimento; e reclamar à Autoridade Nacional de Proteção de Dados (ANPD).

Para exercer seus direitos, fale com o nosso **Encarregado de Dados** ([PREENCHER: nome]) pelo e-mail **[PREENCHER]**. Respondemos em até 15 dias.

**7. Segurança**
Usamos conexão segura (HTTPS) e medidas técnicas e administrativas para proteger seus dados contra acesso não autorizado, perda ou vazamento.

**8. Menores de idade**
Nossa loja não é destinada a menores de 18 anos. Não coletamos dados de crianças de forma intencional.

**9. Mudanças nesta política**
Podemos atualizar esta política. A data da última atualização fica sempre no topo da página.

---

### 2.3 Termos de uso

**Termos de Uso — Brapim · Casa prática**
Última atualização: [PREENCHER: data]

Este site é operado por **[PREENCHER: razão social]**, CNPJ/CPF **[PREENCHER]**, com endereço em **[PREENCHER]**, e-mail **[PREENCHER]**. Ao usar o site ou fazer uma compra, você concorda com estes termos.

**1. Cadastro**
Para comprar, você precisa informar dados verdadeiros e atualizados. Você é responsável pela senha da sua conta.

**2. Produtos e preços**
- Fazemos o possível para que fotos e descrições sejam fiéis ao produto. Cores podem variar um pouco conforme a tela.
- Preços e promoções valem enquanto estiverem no site ou até acabar o estoque.
- Se houver erro evidente de preço (ex.: valor muito abaixo do normal por falha no sistema), vamos avisar você e oferecer a opção de pagar o preço correto ou cancelar com reembolso total.

**3. Pedido e pagamento**
O pedido é confirmado depois da aprovação do pagamento. Você recebe a confirmação por e-mail. Formas de pagamento aceitas: [PREENCHER].

**4. Entrega**
Os produtos são enviados pelo nosso fornecedor parceiro. O prazo é de **[PREENCHER: prazo]**, contado a partir da confirmação do pagamento. Detalhes na página **Frete e prazos**.

**5. Arrependimento, trocas e garantia**
Você pode desistir da compra em até 7 dias após receber o produto (CDC, art. 49). Regras completas na página **Trocas e devoluções**.

**6. Uso do site**
É proibido usar o site para fraudes, copiar conteúdo (textos, fotos, marca) sem autorização ou tentar prejudicar o funcionamento da loja.

**7. Privacidade**
O tratamento dos seus dados segue a nossa **Política de Privacidade**.

**8. Atendimento**
Fale com a gente pelo e-mail [PREENCHER] ou WhatsApp [PREENCHER]. Respondemos em até 5 dias úteis (Decreto 7.962/2013, art. 4º, parágrafo único).

**9. Lei aplicável**
Estes termos seguem as leis brasileiras, em especial o Código de Defesa do Consumidor. Fica garantido ao consumidor o direito de propor ação no foro do seu domicílio.

---

### 2.4 Trocas e devoluções

**Trocas e Devoluções — Brapim · Casa prática**

**1. Direito de arrependimento (7 dias)**
Pelo artigo 49 do Código de Defesa do Consumidor, você pode **desistir da compra em até 7 dias corridos após receber o produto**, sem precisar dar motivo.
- **Como pedir:** envie e-mail para **[PREENCHER]** ou WhatsApp **[PREENCHER]** com o número do pedido e a frase "quero desistir da compra".
- Vamos confirmar o recebimento do seu pedido de desistência na hora (Decreto 7.962/2013, art. 5º).
- **Reembolso integral**, incluindo o frete que você pagou, na mesma forma de pagamento. No cartão de crédito, pedimos o estorno à operadora, que lança o crédito na fatura conforme as regras dela.
- **Devolução do produto:** [PREENCHER: como o cliente devolve — ex.: código de postagem reversa enviado por nós, sem custo para você; endereço de devolução].
- O custo da devolução por arrependimento **é nosso**, não seu.

**2. Produto com defeito (garantia legal)**
- Você tem **90 dias** a partir do recebimento para reclamar de defeito em produtos duráveis e **30 dias** para produtos não duráveis (CDC, art. 26).
- Entre em contato com fotos ou vídeo do defeito e o número do pedido.
- Se não resolvermos em até 30 dias, você escolhe: troca por outro produto igual, devolução do dinheiro ou abatimento no preço (CDC, art. 18).
- Todos os custos de envio por defeito são nossos.

**3. Produto errado ou danificado na entrega**
Avise em até **[PREENCHER: ex.: 7 dias]** após o recebimento, com fotos da embalagem e do produto. Enviamos o produto certo ou devolvemos o valor, sem custo para você.

**4. Troca por gosto, tamanho ou cor (depois dos 7 dias)**
[PREENCHER: a loja aceita trocas fora do prazo legal? Se sim, prazo e condições. Se não, escreva: "Após o prazo de 7 dias, só aceitamos devolução em caso de defeito."]

**5. Como enviar o produto de volta**
- De preferência na embalagem original, com todos os acessórios e manuais.
- Endereço de devolução: **[PREENCHER]**.

---

### 2.5 Frete e prazos

**Frete e Prazos — Brapim · Casa prática**

**Prazo de entrega:** **[PREENCHER: ex.: 7 a 20 dias úteis]**, contado a partir da aprovação do pagamento.

**De onde vem o seu produto**
Trabalhamos com envio direto do fornecedor parceiro ([PREENCHER: nome]). Por isso o prazo pode ser maior que o de uma loja com estoque próprio. Mostramos o prazo antes da compra para você decidir com tranquilidade.

[PREENCHER — se o fornecedor for internacional, incluir: "Alguns produtos são enviados do exterior. Os impostos de importação [PREENCHER: já estão inclusos no preço / são cobrados na entrega]."]

**Valor do frete**
- O frete é calculado no carrinho, informando o seu CEP.
- [PREENCHER: frete grátis a partir de R$ ___? Para quais regiões?]

**Prazo de envio**
O pedido é despachado em até **[PREENCHER]** dias úteis após a aprovação do pagamento. Quando for enviado, você recebe o **código de rastreio por e-mail**.

**Regiões atendidas:** [PREENCHER: todo o Brasil?]

**Atrasos**
Se o pedido passar do prazo informado, fale com a gente. Você pode escolher esperar ou cancelar com reembolso integral.

**Endereço incorreto ou ausência**
Confira bem o endereço antes de finalizar. Se a transportadora não conseguir entregar, entraremos em contato para combinar um novo envio.

---

### 2.6 Fale conosco

**Fale conosco**

Estamos aqui para ajudar com dúvidas, pedidos, trocas e sugestões.

- **WhatsApp:** [PREENCHER]
- **E-mail:** [PREENCHER]
- **Instagram:** [PREENCHER]
- **Horário de atendimento:** [PREENCHER: ex.: segunda a sexta, das 9h às 18h]

Respondemos em até **5 dias úteis**, mas normalmente bem antes disso.

Para agilizar, tenha em mãos o **número do pedido**.

[Formulário de contato: nome, e-mail, número do pedido (opcional), mensagem]

**Dados da empresa**
[PREENCHER: razão social] — CNPJ/CPF [PREENCHER]
[PREENCHER: endereço completo]

---

### 2.7 Acompanhar pedido

**Acompanhar pedido**

**1. Pelo e-mail**
Quando o pedido for enviado, você recebe um e-mail com o **código de rastreio**. Confira também a caixa de spam e promoções.

**2. Pela sua conta**
Se você fez cadastro, clique em **Entrar → Meus pedidos** para ver o status de cada compra.

**3. Rastreie aqui**
Copie o código de rastreio e cole no site da transportadora: [PREENCHER: link de rastreio — ex.: site dos Correios ou da transportadora usada pelo fornecedor].

**O que significa cada status**
- **Pagamento aprovado:** recebemos seu pedido e ele está sendo preparado.
- **Enviado:** o produto saiu do fornecedor. O código de rastreio pode levar até [PREENCHER] dias úteis para começar a mostrar movimentações.
- **Em trânsito:** o produto está a caminho.
- **Entregue:** o produto chegou.

**Não recebeu o código ou o rastreio parou?**
Fale com a gente pelo WhatsApp [PREENCHER] ou e-mail [PREENCHER], informando o número do pedido.

---

## 3. Criar as páginas no Wix e ligar os links do rodapé

### 3.1 Criar cada página
1. No **Editor**, clique em **Páginas e menu** (menu da esquerda).
2. Clique em **+ Adicionar página → Página em branco** (ou um modelo simples de texto).
3. Dê o nome da página (ex.: "Trocas e devoluções").
4. Adicione um **título** e uma **caixa de texto** e cole o texto do item 2. Use os estilos de título do site para os subtítulos.
5. Para **Fale conosco**, adicione também um **formulário de contato** (Adicionar → Contato e formulários).
6. Se não quiser essas páginas no menu do topo: ⋯ ao lado da página → **Ocultar do menu**. Elas continuam no ar e podem ser ligadas pelo rodapé.
7. Em ⋯ → **Configurações → SEO básico**, ajuste o endereço (URL) para algo curto:

| Página | URL sugerida |
|---|---|
| Sobre nós | `/sobre-nos` |
| Política de privacidade | `/politica-de-privacidade` |
| Termos de uso | `/termos-de-uso` |
| Trocas e devoluções | `/trocas-e-devolucoes` |
| Frete e prazos | `/frete-e-prazos` |
| Fale conosco | `/fale-conosco` |
| Acompanhar pedido | `/acompanhar-pedido` |

**Dica:** o Wix tem as **Políticas da loja** (Painel → Configurações → Políticas). Cole lá também os textos de Trocas, Privacidade e Termos, porque eles aparecem no checkout.

### 3.2 Ligar os links do rodapé
1. No Editor, role até o **rodapé**.
2. Clique no texto do link (ex.: "Trocas e devoluções").
3. Clique no ícone de **corrente (Link)** na barra que aparece.
4. Escolha **Página** e selecione a página certa. Para o WhatsApp, escolha **Link da Web** e use `https://wa.me/55[PREENCHER: DDD+número]`. Para e-mail, escolha **E-mail**.
5. Repita para cada link.
6. Clique em **Pré-visualizar**, teste todos os links, e depois em **Publicar**.
7. Confira também o rodapé na **versão mobile** (ícone de celular no topo do Editor).

---

## 4. Texto do rodapé (Decreto 7.962/2013, art. 2º)

O decreto exige, em local visível: nome empresarial, CNPJ ou CPF, endereço físico e eletrônico e informações de contato.

**Coluna "Institucional"**
Sobre nós · Política de privacidade · Termos de uso

**Coluna "Ajuda"**
Trocas e devoluções · Frete e prazos · Acompanhar pedido · Fale conosco

**Coluna "Atendimento"**
WhatsApp: [PREENCHER]
E-mail: [PREENCHER]
Instagram: [PREENCHER]
Atendimento: [PREENCHER: dias e horários]

**Linha final (texto pequeno, em todas as páginas):**
> © [PREENCHER: ano] Brapim · Casa prática. [PREENCHER: razão social] — CNPJ/CPF: [PREENCHER] — [PREENCHER: endereço completo, com CEP] — E-mail: [PREENCHER]. Preços e condições válidos somente para compras neste site.

---

## 5. Produto de teste "Vaso Bola Dourada" (R$ 1,00)

**Se é só um teste (recomendado: esconder ou apagar):**
1. Painel → **Loja → Produtos**.
2. Encontre **Vaso Bola Dourada**.
3. Para **esconder**: abra o produto e desative **"Mostrar na loja"** (ou "Visível no site"). Clique em **Salvar**.
4. Para **apagar**: marque a caixa ao lado do produto → **Excluir**.
5. Confira se ele não está em nenhuma **coleção em destaque** (Loja → Coleções) ou galeria fixa na página inicial.
6. **Publique** o site.

**Se for um produto real que você vai vender:**
1. Abra o produto e corrija **Preço** (e "Preço com desconto", se tiver).
2. Preencha o **Custo do item**, se você usa esse campo, para acompanhar o lucro.
3. Revise fotos, descrição, peso e estoque.
4. Em **SEO do produto**, ajuste título e descrição.
5. **Salvar** → **Publicar**.

**Por que importa:** um produto de R$ 1,00 pode ser comprado de verdade, e você teria que vender pelo preço anunciado ou cancelar com reembolso. Ele também aparece no Google e no sitemap.

---

## 6. Coluna "Onde comprar"

Como você ainda não informou em quais marketplaces vende ([PREENCHER]):

**Opção A — remover (se não vende em marketplaces):**
1. No Editor, clique na coluna **"Onde comprar"** no rodapé.
2. Selecione o título e os links da coluna e aperte **Delete** (ou clique com o botão direito → **Excluir**).
3. Se a coluna estiver numa faixa/caixa com colunas, clique na coluna → ⋯ → **Excluir coluna**. As outras colunas se ajustam.
4. Confira no **mobile** e **publique**.

**Opção B — trocar pelos links reais:**
1. Clique em cada item (ex.: "Mercado Livre", "Shopee").
2. Ícone de **corrente → Link da Web** → cole o link da **sua loja** naquele marketplace: [PREENCHER].
3. Marque **"Abrir em nova aba"**.
4. Apague os itens de marketplaces onde você não vende.
5. **Publique.**

**Nunca deixe** links apontando para lojas que não são suas ou para páginas genéricas do marketplace.

---

## 7. Tirar os depoimentos de modelo e instalar o Wix Reviews

Depoimentos inventados podem ser considerados **publicidade enganosa** (CDC, art. 37). Troque por avaliações reais.

### 7.1 Retirar os depoimentos de modelo
Na página inicial, os depoimentos vêm de uma **coleção do CMS** (ligada ao dataset `depoimentosDataset` e ao repetidor `repeaterDepoimentos`).

1. Painel → **CMS** (ou Gerenciador de conteúdo) → abra a coleção de **Depoimentos**.
2. Selecione todos os itens de modelo → **Excluir**.
3. Com a coleção vazia, a seção `areaDepoimentos` **some sozinha** da página inicial. O código em `src/pages/Início.c1dmp.js` foi ajustado para isso.
4. Quando tiver depoimentos reais, **com autorização do cliente**, adicione na coleção e a seção volta a aparecer.

**Alternativa:** apagar a seção inteira no Editor (clique na seção → ⋯ → **Excluir**). Nesse caso, apague também o código de depoimentos da página Início para não gerar erro no console.

### 7.2 Instalar o Wix Reviews (avaliações reais nos produtos)
1. Painel → **Apps → Adicionar apps** (ou "App Market").
2. Pesquise **Wix Reviews** (Avaliações) → **Adicionar ao site**.
3. O app adiciona as estrelas e a área de avaliações na **página de produto** da loja. Confira no Editor se apareceram e ajuste o design.
4. Nas configurações do app, no Painel (**Avaliações → Configurações**):
   - Ative **pedir avaliação por e-mail** depois da compra. Programe o envio para alguns dias **depois do prazo de entrega** ([PREENCHER: prazo]), para o cliente avaliar com o produto em mãos.
   - Ative **avaliações com fotos**.
   - Escolha se as avaliações são publicadas na hora ou **depois da sua aprovação** (moderação). Mesmo moderando, **não apague avaliações negativas verdadeiras**: responda com educação e resolva o problema.
5. **Publique** o site.

### 7.3 Boas práticas
- Nunca crie avaliações falsas nem peça para amigos avaliarem produtos que não compraram.
- Responda todas as avaliações, principalmente as negativas.
- Peça autorização por escrito (pode ser por WhatsApp) antes de usar nome e foto de cliente em depoimentos na página inicial.

---

## Checklist final
- [ ] Preencher todos os **[PREENCHER]**
- [ ] Página inicial sem noindex e site publicado
- [ ] Domínio próprio + plano Premium
- [ ] Google Search Console conectado e sitemap enviado
- [ ] 7 páginas criadas e ligadas no rodapé
- [ ] Políticas também cadastradas em Configurações → Políticas da loja
- [ ] Rodapé com razão social, CNPJ/CPF, endereço e contatos
- [ ] Vaso Bola Dourada escondido, apagado ou corrigido
- [ ] Coluna "Onde comprar" removida ou com links reais
- [ ] Depoimentos de modelo apagados e Wix Reviews ativo
- [ ] Teste completo no celular
