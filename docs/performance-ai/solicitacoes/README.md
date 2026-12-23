# Repertório de solicitações e oportunidades — Imagine Performance

**Versão:** 1.0.0 · **Data:** 23/12/2026 · **Idioma:** português  
**Estado:** base documental e catálogo estruturado para implementação pelo Work.

O repertório reúne **120 cenários fictícios**, em **14 categorias**, com exemplos de fala, contexto necessário, enquadramento, consumo previsto, próxima ação e pergunta de esclarecimento. **20 cenários tratam de oportunidades identificadas pelos agentes.** A base é inicial e evolutiva; não pretende antecipar todas as situações possíveis.

## Decisões de origem

- Os pacotes Básico, Ampliado e Avançado e seus limites foram aprovados no [guia comercial](../PERF-COM-2026-12-23-PACOTES-APROVADOS-GUIA-WORK.md).
- Após a recomendação de revisão de desempenho sem consumo de pedidos, o titular respondeu “ok” e solicitou este repertório. A revisão e a otimização da operação já contratada são registradas como incluídas, com consumo zero.
- O titular acrescentou a necessidade de uma aba **Oportunidades** para analisar e aprovar melhorias identificadas pelo sistema.
- Casos derivados, detalhes técnicos e extensões identificadas como propostas orientam a implementação; não criam preços, contratos ou autorizações adicionais.
- O histórico de novembro contém planejamento de experimentos e aprovações. Esta entrega consolida o enquadramento comercial e a aba solicitada; não comprova que o classificador ou a aba estejam implantados.

## Arquivos e uso

| Arquivo | Uso |
|---|---|
| [CATALOGO-SOLICITACOES.md](CATALOGO-SOLICITACOES.md) | Consulta humana dos 120 cenários, organizada por categoria. |
| [catalogo-solicitacoes.v1.json](catalogo-solicitacoes.v1.json) | Fonte canônica estruturada: 18 regras, taxonomia e casos. |
| [POLITICA-ENQUADRAMENTO.md](POLITICA-ENQUADRAMENTO.md) | Ordem de decisão, critérios de consumo e casos mistos. |
| [EVOLUCAO-DA-BASE.md](EVOLUCAO-DA-BASE.md) | Tratamento de casos novos, validação, versões e aprendizado operacional. |
| [OPORTUNIDADES.md](OPORTUNIDADES.md) | Aba do cliente: sugestões, impactos, aprovação e acompanhamento. |
| [IMPLEMENTACAO-WORK.md](IMPLEMENTACAO-WORK.md) | Modelo de dados, fluxo, permissões, fases e critérios de entrega. |
| [casos-validacao.v1.json](casos-validacao.v1.json) | Cenários discriminativos para futura homologação. |
| [MODELO-NOVO-CASO.md](MODELO-NOVO-CASO.md) | Modelo para acrescentar um caso genérico sem expor cliente. |
| [CHANGELOG.md](CHANGELOG.md) | Registro das mudanças na base. |

## Visão geral do enquadramento

| Categoria | Casos iniciais | Tratamento |
|---|---:|---|
| ATD — Atendimento, aprovações e continuidade | 10 | Sem novo pedido pela mensagem, aprovação ou continuidade. |
| REV — Revisão de desempenho | 13 | Zero pedidos comerciais dentro da gestão contratada. |
| OTI — Otimização da estratégia atual | 15 | Zero pedidos comerciais; respeitar escopo, capacidade e orçamento. |
| COR — Correção de erro da Imagine | 5 | Zero pedidos comerciais e zero nova produção para corrigir o erro. |
| COM — Alteração comercial | 7 | Um pedido por oferta e plataforma afetada, após escopo, aceite e início; verificar contrato e capacidade. |
| PRO — Produção e revisão de materiais | 8 | Contrato de produção próprio; sem transformar peças em pedidos comerciais automaticamente. |
| ESC — Ampliação ou serviço adicional | 12 | Análise sem débito; execução depende de escopo, preço quando aplicável e aceite. |
| CTL — Controle de veiculação e autorizações | 7 | Zero para pausa, redução ou revogação; retomada simples depende da política aplicável e autorização. |
| MID — Aumento e redistribuição de mídia | 3 | Atendimento sem débito. Zero pedidos por ajuste puramente orçamentário é extensão proposta; exige política adotada e autorização de gasto. |
| TEC — Suporte e diagnóstico técnico | 5 | Zero no diagnóstico/atendimento; execução fora do contrato recebe escopo próprio. |
| ADM — Financeiro e contrato | 8 | Zero no atendimento. Efeitos financeiros, cancelamento e estorno seguem regras próprias. |
| DAD — Dados, acesso e privacidade | 2 | Atendimento sem pedido comercial; execução por permissões e contrato, sem compartilhar dados entre clientes. |
| MIX — Solicitação com vários itens | 10 | Separar intenções e calcular por item; não debitar pela mensagem inteira. |
| PEN — Enquadramento pendente | 15 | Nenhum consumo realizado enquanto faltar contexto/regra; isso não promete execução gratuita. |

## Como usar corretamente

O contrato e a política aplicável definem a decisão. O exemplo ajuda o agente a entender a intenção; não concede autorização nem determina sozinho uma cobrança.

**Incluído — zero consumo** significa que a regra confirma o atendimento dentro do serviço contratado. **Pendente — nenhum consumo realizado** significa que ainda falta contexto ou regra; não é promessa de executar gratuitamente. **Escopo adicional** exige dimensionamento e aceite antes da execução.

Capacidade simultânea, pedidos comerciais mensais, produção e mídia são medidas separadas. Uma mensagem pode conter vários itens, e várias mensagens podem tratar do mesmo item.

No GitHub ficam regras e exemplos fictícios/generalizados. Conversas, aprovações, contratos, métricas identificáveis e registros de consumo reais pertencem ao sistema privado de cada cliente. Este diretório não é um depósito de chamados reais.

A inteligência cresce por meio de melhores regras recuperáveis, exemplos verificados, menos perguntas desnecessárias e menos erros de classificação. A entrega não representa treinamento de pesos de modelo ou precisão já medida.
