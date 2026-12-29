# properfy

Site de listagem de imóveis em Moçambique. Agentes imobiliários e proprietários publicam imóveis; o público pesquisa e pede visitas.

**Estado:** em planeamento.

## Stack

PHP 8.3+, Laravel 13, MySQL, Blade, Livewire 4 e FluxUI (apenas a versão gratuita).

## Utilizadores

- **Visitante:** procura imóveis e pede visitas, sem conta.
- **Anunciante:** agente ou proprietário que publica imóveis.
- **Administrador:** controla o que fica publicado.

## Requisitos funcionais

| Código | Quem | Requisito |
|---|---|---|
| RF01 | Visitante | Ver a lista de imóveis publicados |
| RF02 | Visitante | Filtrar por venda ou arrendamento, tipo, província, distrito e preço |
| RF03 | Visitante | Ver os detalhes e as fotografias de um imóvel |
| RF04 | Visitante | Enviar um pedido de visita |
| RF05 | Anunciante | Criar conta, iniciar e terminar sessão |
| RF06 | Anunciante | Criar, editar, arquivar e eliminar os seus imóveis |
| RF07 | Anunciante | Carregar fotografias |
| RF08 | Anunciante | Ver e gerir os pedidos de visita aos seus imóveis |
| RF09 | Administrador | Aprovar ou rejeitar anúncios |
| RF10 | Administrador | Ver e suspender contas de anunciantes |

## Requisitos não funcionais

| Código | Área | Requisito |
|---|---|---|
| RNF01 | Responsividade | Adaptar-se a telemóvel, tablet e computador |
| RNF02 | SEO | Título e descrição por página, URLs legíveis e sitemap |
| RNF03 | Desempenho | Listagem paginada e imagens leves |
| RNF04 | Segurança | Palavras-passe com hash; cada um altera só o que é seu |
| RNF05 | Localização | Interface em português de Portugal e preços em MZN |
| RNF06 | Manutenção | Código em inglês, segundo as convenções do Laravel |

## Regras de negócio

| Código | Regra |
|---|---|
| RN01 | Tipos de imóvel: apartamento, moradia e espaço comercial |
| RN02 | Cada imóvel é para venda ou arrendamento |
| RN03 | Preço em meticais e maior que zero; no arrendamento é mensal |
| RN04 | Para submeter: 1 a 10 fotografias (JPG, PNG ou WebP, até 4 MB cada) |
| RN05 | Só anúncios publicados são visíveis ao público |
| RN06 | O anunciante só gere os seus imóveis e pedidos |
| RN07 | O pedido exige nome, telemóvel e data preferida; email e mensagem são opcionais |
| RN08 | Ao rejeitar um anúncio, o administrador indica o motivo |

Os terrenos ficam fora do MVP: a terra é propriedade do Estado e o direito de uso (DUAT) exige regras próprias. Confirmar juridicamente antes de um uso comercial.

## Ciclo de vida de um anúncio

```mermaid
stateDiagram-v2
    [*] --> Rascunho
    Rascunho --> Pendente: submeter
    Pendente --> Publicado: aprovar
    Pendente --> Rejeitado: rejeitar
    Rejeitado --> Pendente: corrigir e submeter
    Publicado --> Pendente: alterar conteúdo
    Publicado --> Arquivado: arquivar
```

## Casos extremos

| Situação | Decisão |
|---|---|
| Anúncio publicado muda título, descrição, fotos, tipo ou localização | Volta a Pendente |
| Muda apenas o preço | Continua publicado |
| Imóvel já vendido ou arrendado | O anunciante arquiva-o |
| Link de um anúncio não publicado | Página não encontrada (404) |
| Imóvel com pedidos é eliminado | Soft delete: escondido, mas mantido |
| Anunciante suspenso | Perde o acesso e os anúncios deixam de aparecer |
| Data de visita hoje ou no passado | Recusada (fuso de Maputo) |
| Pedido repetido (mesmo telemóvel e imóvel) | Bloqueado enquanto o anterior estiver em aberto |
| Telemóvel inválido | Exigir 9 dígitos, a começar por 82 a 87 |
| Pesquisa sem resultados | Mensagem e botão para limpar filtros |

## Modelo de domínio

```mermaid
erDiagram
    USER ||--o{ PROPERTY : publica
    PROVINCE ||--|{ DISTRICT : contem
    DISTRICT ||--o{ PROPERTY : localiza
    PROPERTY ||--o{ PROPERTY_IMAGE : tem
    PROPERTY ||--o{ VISIT_REQUEST : recebe
```

| Entidade | Atributos principais |
|---|---|
| User | name, email, password, phone, role, suspended_at |
| Province | name, slug |
| District | province_id, name, slug |
| Property | user_id, district_id, title, slug, description, type, purpose, price, neighbourhood, bedrooms, bathrooms, area_m2, status, rejection_reason, published_at, deleted_at |
| PropertyImage | property_id, path, position |
| VisitRequest | property_id, name, phone, email, preferred_date, message, status |

Valores fixos (enums):

- **role:** admin, advertiser
- **type:** apartment, house, commercial
- **purpose:** sale, rent
- **status do imóvel:** draft, pending, published, rejected, archived
- **status do pedido:** new, contacted, closed (em aberto: new e contacted)

## Fora do MVP

Pagamentos, chat, mapas, favoritos e notificações por email.
