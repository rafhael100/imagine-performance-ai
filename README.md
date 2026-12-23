# Imagine Performance AI

Repositório dedicado ao **planejamento funcional, arquitetura, governança, decisões e futuras especificações técnicas** do Imagine Performance AI.

> **Estado:** planejamento em andamento; aprovações funcionais não equivalem a homologação técnica nem autorizam programação, operação real, anúncios, contratação de fornecedores ou gastos.

## Definição comercial atual — 23/12/2026

[Pacotes aprovados e guia de implementação para o Work](docs/performance-ai/PERF-COM-2026-12-23-PACOTES-APROVADOS-GUIA-WORK.md): Básico, Ampliado e Avançado para Meta e Google; cinco limites por pacote; pisos de R$ 190/R$ 380/R$ 570 ou 20% da mídia, o que for maior; ativação única de R$ 490 por plataforma. Estrutura aprovada para orientar implementação futura, sem migração automática de contratos ou comprovação de homologação.

A estrutura dos pacotes e a revisão de desempenho sem consumo de pedidos foram aceitas para orientar o Work. O [repertório de solicitações e oportunidades](docs/performance-ai/solicitacoes/README.md) reúne 120 cenários, 14 categorias e o fluxo de evolução da base. A [aba Oportunidades](docs/performance-ai/solicitacoes/OPORTUNIDADES.md) permite ao cliente revisar propostas e aprovar itens com seus impactos explícitos. São especificações documentais; não comprovam implantação. Produção, novos canais e demais condições expressamente abertas preservam suas pendências. As seções e documentos anteriores devem ser lidas com suas datas.

## Documentação

- [Visão geral do planejamento](docs/PERFORMANCE-AI-PLANEJAMENTO.md)
- [Módulos PERF-01 a PERF-12, blocos PERF-P0, revisões PERF-R01/R02 e anexos](docs/performance-ai/)
- [Dossiê RES-01 — D01 a D16 aprovadas funcionalmente, P0 e quantidades ainda em análise](docs/performance-ai/PERF-P0-RES01-OFERTA-FRANQUIAS-CUSTOS-DC01-DC03-DC10.md)
- [AD01 — Regras propostas de contagem de campanhas, grupos/conjuntos e adicionais](docs/performance-ai/PERF-P0-AD01-CONTAGEM-CAMPANHAS-GRUPOS-ADICIONAIS-v0.1.md) — minuta para deliberação; preserva campanhas sob gestão ativas ou pausadas e preços ilustrativos sem aprovação.
- [Roadmap de canais — Google/Meta no lançamento; TikTok/LinkedIn na segunda fase](docs/performance-ai/PERF-ROADMAP-CANAIS-LANCAMENTO-EXPANSAO.md)
- [Estudo preliminar de custos e viabilidade — IA, operação e escala 0–700](docs/performance-ai/PERF-P0-ESTUDO-VIABILIDADE-PACOTES-IA-CUSTOS-2026-11-04.md)
- [Estudo preliminar de infraestrutura, rateio e escala 0–700 clientes](docs/performance-ai/PERF-P0-ESTUDO-INFRAESTRUTURA-RATEIO-ESCALA-2026-11-04.md)
- [Validação de servidores, licenciamento n8n e capacidade humana — 04/11/2026](docs/performance-ai/PERF-P0-VALIDACAO-SERVIDORES-N8N-EQUIPE-2026-11-04.md)
- [Central de Recargas de Mídia — boletos programados Google/Meta](docs/performance-ai/PERF-P0-RECARGAS-MIDIA-BOLETOS-PROGRAMADOS-2026-11-04.md)
- [Avisos de recarga programada — D-7, D-3 e no dia, por conta Google/Meta](docs/performance-ai/PERF-P0-AVISOS-RECARGA-PROGRAMADA-GOOGLE-META-2026-11-04.md)
- [Pesquisa aprofundada — emissão de boletos por API Google/Meta e restrições no Brasil](docs/performance-ai/PERF-P0-PESQUISA-API-BOLETOS-GOOGLE-META-2026-11-04.md)
- [Pesquisa aprofundada — geração de recargas Pix por API Google/Meta](docs/performance-ai/PERF-P0-PESQUISA-API-PIX-GOOGLE-META-2026-11-04.md)

## Repositórios do ecossistema

- [Imagine Portal](https://github.com/rafhael100/imagine-portal) — identidade e jornada comercial do cliente, incluindo integração contratada ao Performance AI.
- [Imagine CRM](https://github.com/rafhael100/imagine-crm) — CRM autônomo, com integração opcional.

**Separação de responsabilidades:** este repositório é a referência da documentação própria do Performance AI; não incorpora o código do Portal, CRM ou Sites. Recursos compartilhados, permissões, integrações e benefícios dependem dos contratos e critérios de aprovação específicos.

## Proveniência da migração

Em 03/11/2026, o acervo Performance AI foi identificado no repositório `rafhael100/imagine-portal`: **26 documentos em `docs/performance-ai/` e um documento em `docs/PERFORMANCE-AI-PLANEJAMENTO.md`**.

Os documentos de origem serão reproduzidos **sem alterações de conteúdo e preservando seus caminhos**, para conservar links relativos, IDs, decisões e pendências. O histórico original de commits permanece acessível no `imagine-portal`; esta migração cria um novo histórico independente no repositório dedicado.

**IMPORTANTE:** manter aprovação funcional e documentação técnica separadas. Não declarar P0, P1, P2, decisões ainda pendentes, contratos técnicos candidatos ou homologações como concluídos apenas em razão da migração.


## Plano de resposta comercial e fast-track — 05/11/2026

Diante de dois potenciais clientes interessados, foi documentada a [proposta de fast-track MVP e atendimento comercial inicial](docs/performance-ai/PERF-P0-FAST-TRACK-MVP-2-CLIENTES-2026-11-05.md). **FAST-PERF-01 ainda não está autorizado**: nenhuma branch de código, programação, integração real, mídia, nova despesa ou lançamento foi iniciado por essa proposta. A revisão econômica **BL04-ECO-D04 foi aprovada funcionalmente** como regra de conferência técnica/financeira dos custos; preços, contratos comerciais e pendências técnicas seguem abertos.


## Prioridade comercial — dois primeiros interessados (05/11/2026)

O responsável aprovou o avanço **PERF-COM-D01** para qualificar e preparar propostas individuais de gestão humana assistida antes do lançamento do SaaS. Consultar [Plano comercial para dois interessados](docs/performance-ai/PERF-COM-D01-LANCAMENTO-ASSISTIDO-2-CLIENTES-2026-11-05.md) e [Issue #4](https://github.com/rafhael100/imagine-performance-ai/issues/4). Preços, contratos, início de operação, dados e permissões reais **ainda não foram autorizados**. A branch FAST-PERF-01 e as tarefas Codex seguem independentes.
