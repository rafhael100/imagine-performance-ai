# Implementação pelo Work — repertório e Oportunidades

**Versão documental:** 1.0.0 · **Data:** 23/12/2026  
**Entrega atual:** catálogo e especificação. Não há evidência nesta entrega de classificador implantado, nova aba em produção, integração de contas ou cobrança executada.

## 1. Resultado esperado

O cliente envia uma solicitação pelo sistema autorizado; o Faísca identifica as intenções, explica o enquadramento, consulta regras/contrato e mostra consumo e próximos passos. Os agentes também identificam melhorias e as submetem na aba **Oportunidades**, com informações suficientes para uma decisão específica.

O motor deve compartilhar regras entre solicitações do cliente e oportunidades dos agentes, preservando a origem. Uma aprovação de otimização não pode virar pedido comercial cobrável.

## 2. Componentes funcionais

| Componente | Responsabilidade |
|---|---|
| Catálogo versionado | Regras adotadas, exemplos e validade por contrato. |
| Entrada e contexto | Identidade, empresa, canal de contato, contrato, oferta, conta e itens já existentes. |
| Separador de intenções | Extrair itens independentes e dependências sem dividir artificialmente um briefing. |
| Classificador | Sugerir categoria, regra, evidência e perguntas; pode abster-se. |
| Verificador | Conferir contrato, regra, contexto e possíveis conflitos. |
| Autorizações | Validar ator, versão, escopo, destino, orçamento e estado antes de agir. |
| Capacidade e consumo | Conferir limites e registrar eventos únicos/reversões. |
| Execução | Enviar apenas ações autorizadas e reconciliar confirmação da plataforma. |
| Oportunidades | Gerar, validar, apresentar, aprovar e acompanhar propostas. |
| Evolução | Generalizar novos casos, validar exemplos e versionar decisões. |

Os nomes descrevem responsabilidades, não novas integrações já existentes.

## 3. Registros privados necessários

### Caso e itens

Caso: identificador, empresa, solicitante, canal, referências de mensagens autorizadas e relação com casos anteriores.

Item: intenção, origem (cliente, oportunidade, correção, evento externo), oferta, plataformas, finalidade comercial, contrato/versão, regra/versão, fatos confirmados, informações faltantes, classificação, justificativa, estado e ações permitidas.

Registrar separadamente:

- capacidade ocupada e necessária;
- pedidos comerciais previstos, consumidos e revertidos;
- produção contratada e prevista;
- orçamento atual, proposto e autorizado;
- serviços adicionais;
- dependências entre itens.

Um campo “valor total” não substitui esses componentes.

### Decisão de enquadramento

Saída mínima:

- categoria e regra aplicável;
- exemplo recuperado, se útil;
- razão fundamentada nos fatos do caso;
- estado: confirmado, aguardando contexto ou aguardando política;
- previsão de consumo por item, oferta e plataforma;
- produção/escopo adicionais;
- permissões ainda necessárias;
- próxima ação segura.

Para estado pendente, usar **previsão de consumo desconhecida/nula e consumo realizado zero**. Não transformar a ausência de informação em confirmação de inclusão.

### Autorizações e execução

Aceite: ator autorizado, versão, itens, escopo, limites, período, materiais e contexto exibido. A autorização fica vinculada à proposta aceita, não a um “sim” isolado.

Execução: tentativa, ação, recurso, autorização, resultado retornado e confirmação reconciliada. Enviado, aceito tecnicamente e efetivado são estados diferentes.

### Consumo

Registro de evento com item comercial estável, plataforma, tipo, quantidade, contrato/versão, motivo, início e autorização. Prevenir duplicação entre tentativas e mensagens. Reversão aponta para o evento original; não apagar o histórico.

Reserva técnica de capacidade não pode aparecer como débito definitivo de pedido. Se uma reserva for adotada, documentar sua liberação e evitar consumo quando não houve início.

## 4. Fluxo de solicitação

1. Validar acesso e recuperar somente contexto da empresa correta.
2. Vincular mensagens relacionadas, sem deduplicar pedidos diferentes apenas porque o texto se parece.
3. Separar intenções e identificar tarefas de controle independentes.
4. Recuperar regras, contrato e exemplos; pedir apenas a informação realmente ausente.
5. Verificar a decisão. Confiança declarada pelo modelo não autoriza consumo.
6. Mostrar itens, enquadramento, saldo/capacidade, previsão e eventuais condições.
7. Obter aceites que faltam; continuar itens independentes já autorizados.
8. Registrar início e consumo elegível uma vez; executar e reconciliar.
9. Acompanhar, receber contestação e corrigir débito indevido com trilha.

Sem saldo comercial, manter atendimento, revisão, correção, pausa e redução. O cliente precisa ver o motivo quando um item adicional aguarda decisão.

## 5. Interface do cliente

**Solicitações:** protocolo, itens, categoria explicada, estado, consumo previsto/realizado, materiais, aprovações, histórico e pergunta pendente. Exibir “contestar enquadramento” sem consumir outro pedido.

**Oportunidades:** cartões com observação, hipótese, ação, evidências, limitações, impacto financeiro/comercial e opções de aprovação, recusa, esclarecimento e adiamento. Detalhamento em [OPORTUNIDADES.md](OPORTUNIDADES.md).

**Capacidade e produção:** mostrar separadamente limites atuais por plataforma, pedidos mensais e produção. O histórico de solicitações não deve chamar toda conversa de “pedido consumido”.

**Faísca:** traduz os dados para linguagem do cliente. A interface não deve exigir que o cliente saiba a diferença técnica entre campanha e conjunto para explicar seu objetivo.

## 6. Administração da Imagine

Painel proposto: catálogo e versões; casos sem regra; divergências classificador/verificador; contestações; débitos revertidos; exemplos candidatos; impacto de uma alteração de política; custos de processamento; histórico de versões e reversão.

As decisões de negócio do titular acontecem pelo painel, sem reunião obrigatória. Casos equivalentes a regras existentes podem seguir o fluxo automático validado. Alterações de preço, limites, direitos ou permissões não podem ser aprovadas pelos agentes como simples inclusão de sinônimo.

## 7. Integração das Oportunidades

Usar o mesmo contrato, catálogo e serviços de autorização. A oportunidade possui origem, evidência, proposta versionada e itens classificados.

Não conceder ao gerador de oportunidades autoridade para publicar, debitar ou aumentar mídia diretamente. Aprovação parcial só libera itens independentes aceitos. Dependências e mudanças materiais precisam ser reavaliadas.

O lançamento inicial deve distinguir claramente “documentado”, “em implantação”, “homologado” e “ativo”. Uma recomendação no painel não comprova execução nem resultado.

## 8. Importação e manutenção do catálogo

Importar o JSON canônico; o Markdown é a visualização humana. Preservar IDs de casos, histórico, versão e referências às regras. Não reutilizar ID retirado para outro significado.

Validar formato, categorias, referências, exemplos sem dados reais e inexistência de regras contraditórias. Extensões marcadas como propostas não devem ser habilitadas para execução por acidente.

A evolução segue [EVOLUCAO-DA-BASE.md](EVOLUCAO-DA-BASE.md). Nunca importar mensagens reais para o repositório público como forma de “treinar” a base.

## 9. Verificação antes de ativar

O arquivo [casos-validacao.v1.json](casos-validacao.v1.json) contém cenários esperados para homologação. Sua existência não significa teste de um classificador implementado.

Verificar especialmente:

- mesma frase com contextos diferentes;
- revisão zero e mudança comercial na mesma mensagem;
- saldo zerado com pausa e diagnóstico;
- ida e volta entre Portal e WhatsApp;
- reprocessamento e virada de mês;
- diferença entre produção aprovada e publicação autorizada;
- oportunidade com itens pagos não selecionados;
- aumento de verba que altera a estimativa de gestão;
- versão alterada após o aceite;
- contrato divergente do exemplo;
- dado real isolado por cliente;
- caso novo sem cobrança automática.

Primeiro rodar em simulação, comparar com enquadramentos de referência e inspecionar divergências materiais. Só ativar consumo e execução após os módulos correspondentes estarem implementados e homologados. Não atribuir acurácia ou ganho de inteligência sem medição.

## 10. Ordem sugerida de entrega

1. Catálogo, contratos/versões e classificação explicável em simulação.
2. Itens, histórico, perguntas e enquadramento no painel.
3. Autorizações, capacidade, consumo idempotente e reversões.
4. Aba Oportunidades com aprovação versionada e execução pelo mesmo fluxo.
5. Registro privado de casos novos, verificação de variantes e métricas de melhoria.

Não alterar contratos legados automaticamente. Antes de ativar efeitos financeiros, resolver pendências de produção, migrações, acúmulo, vigência e condições relevantes ao caso.
