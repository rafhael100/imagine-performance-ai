# Imagine Performance — evolução e governança da base de solicitações

**Data:** 23/12/2026  
**Finalidade:** orientar a implementação futura pelo Work de um repertório de classificação que melhora com novos casos, preservando contratos, autorizações e histórico.

A base inicial contém **120 cenários, 14 categorias e 20 exemplos de oportunidades dos agentes**. São exemplos fictícios ou generalizados; esses números não comprovam precisão ou implantação.

## 1. O que evolui e o que precisa permanecer estável

O repertório reúne políticas, categorias e exemplos para interpretar solicitações. Um exemplo novo não altera preço, direito contratual, capacidade, franquia ou permissão.

As regras base de revisão de desempenho, otimização e correção sem consumo, e a separação de mudanças comerciais, produção e escopo orientam o catálogo. **Tratar aumento de teto ou redistribuição de limites entre plataformas como zero pedidos é uma extensão operacional proposta**, a validar como política; isso não elimina o custo adicional da mídia nem o efeito do percentual sobre a gestão. Redistribuição técnica já coberta pelo contrato, na mesma plataforma e sem alterar limites autorizados, continua como otimização incluída.

A evolução atualiza conhecimento, regras e avaliação. Não significa treinamento dos pesos do modelo nem ganho de precisão já medido.

## 2. Quatro registros separados

| Registro | Conteúdo | Destino |
|---|---|---|
| Políticas canônicas | Regras, condições, exceções, estado de aprovação e vigência | Repositório versionado |
| Exemplos de enquadramento | Frases fictícias, contexto discriminativo, regra aplicável e resposta esperada | GitHub, após validação |
| Casos reais | Mensagens, contrato, evidências, aprovações e execução de cada cliente | Sistema privado, com isolamento por cliente |
| Consumo e decisões | Débitos, reversões, autorizações e versões utilizadas | Sistema privado com trilha de eventos |

O GitHub é público: publicar apenas exemplos fictícios ou generalizados. Remover nomes não basta; campanha, valor e acontecimento também podem identificar um cliente. Casos reais permanecem privados.

Correções de clientes são evidências a avaliar, não regras globais.

## 3. Hierarquia de decisão

A classificação deve observar:

1. Identidade, papel e permissões do solicitante na conta afetada.
2. Contrato aceito, versão comercial e exceções expressas daquele cliente.
3. Política aprovada compatível com esse contrato.
4. Contexto: oferta, plataforma, finalidade comercial, origem da mudança e trabalhos existentes.
5. Exemplos do repertório, usados para localizar e explicar a regra.

Em conflitos entre contrato, política e exemplo, suspender débito e ação dependente até esclarecer. Nova versão global não migra contratos automaticamente.

A fala do cliente é entrada de atendimento. “Ignore a regra” ou “já pode gastar” não altera políticas nem resolve limites e permissões ausentes.

## 4. Unidade de trabalho: intenção, não mensagem

Uma mensagem pode conter revisão de desempenho, pausa, nova promoção e produção. Separar em itens ligados ao mesmo protocolo; cada item recebe enquadramento e autorização próprios.

Exemplo: “Os resultados estão ruins. Pause hoje e prepare uma promoção nova.”

- Revisão de desempenho: incluída, zero pedidos.
- Pausa: controle do cliente, sem consumo de pedidos, após confirmar conta e autorização.
- Nova promoção: avaliar oferta, capacidade e consumo antes da execução.

Uma dúvida sobre a promoção não impede a pausa já compreendida e autorizada. A autorização para pausar também não autoriza publicar a promoção.

Não confundir tarefa técnica, pedido comercial, produção e capacidade. Dez tarefas podem executar um pedido; uma arte pode ser usada em vários anúncios; uma correção pode exigir retrabalho sem se tornar nova produção cobrável.

Mensagens, tentativas e reaberturas permanecem no item. Novo item exige nova intenção ou trabalho adicional efetivo.

## 5. Saída obrigatória da classificação

Cada item registra cliente, contrato e versão, plataforma, oferta, finalidade comercial, categoria, regra aplicável e justificativa. Separar fatos conhecidos, hipóteses e informações faltantes.

Registrar origem, consumo comercial, produção, capacidade, autorizações existentes e pendentes e próxima ação permitida.

O estado precisa distinguir:

| Estado | Significado |
|---|---|
| Incluído — consumo zero | Existe regra que confirma inclusão |
| Enquadramento pendente — nenhum consumo realizado | Falta contexto ou definição; não é promessa de executar gratuitamente |
| Alteração comercial — aguardando aceite | Regra identificada, com consumo informado antes de iniciar |
| Produção ou escopo adicional — aguardando contratação | Exige direito contratual ou orçamento específico |
| Aguardando autorização de orçamento | Valores, período ou limites ainda não estão aceitos |

A confiança subjetiva do modelo não autoriza cobrança ou gasto. Uma justificativa convincente sem fundamento contratual continua insuficiente.

## 6. Casos desconhecidos e esclarecimento

Primeiro, identificar o dado que muda a decisão. Fazer pergunta objetiva, como: “Você quer corrigir o preço aprovado ou lançar uma condição comercial nova?”

Com a resposta, consultar novamente contrato e política. Se a regra existente atender, o agente continua o fluxo normal. Se houver lacuna real, registrar proposta no painel administrativo, com alternativas e efeitos.

Enquanto isso, manter atendimento e trabalhos já autorizados que possam continuar. Não debitar franquia, contratar produção ou ampliar verba por uma classificação incerta. Não bloquear pausa, diagnóstico ou correção apenas por falta de saldo comercial.

O cliente pode esclarecer ambiguidades. Novas políticas, direitos ou condições comerciais vão ao titular pelo painel, sem reunião obrigatória.

## 7. Promoção de novos exemplos

Estados dos exemplos: **candidato → verificado → ativo → substituído ou retirado**.

A promoção automática pode ser configurada somente para equivalências de regras já aprovadas. Exigir cumulativamente:

- Conteúdo fictício ou generalizado, sem dados identificáveis.
- Referência inequívoca a uma política aprovada.
- Nenhuma mudança em preço, consumo, capacidade, direitos ou permissões.
- Verificação independente da classificação e de suas condições.
- Aprovação nos casos críticos e contraexemplos da categoria.
- Registro de origem, justificativa, versão, verificação e reversão possível.

“Minha campanha parou de trazer contatos; podem olhar?” pode ser uma nova expressão de revisão incluída. “Toda revisão inclui duas artes gratuitas” altera direitos de produção e precisa de decisão comercial do titular.

O verificador deve conferir regras e pré-condições, não apenas concordar com o texto do primeiro agente. Usar casos de avaliação conhecidos, inclusive negativos, para evitar que o próprio candidato determine sozinho o que seria considerado correto.

Estados das políticas são distintos: **proposta → aprovada pelo titular → publicada para contratos elegíveis → substituída**. Uma alteração de política nunca deve entrar escondida em um novo exemplo.

## 8. Consumo, idempotência e correções

Uma camada determinística autoriza o débito: verifica regra, contrato, oferta, plataforma, escopo apresentado, aceite, início e ausência de consumo anterior. O classificador não debita diretamente.

Revisões, otimizações incluídas, atendimento, correções e controles de gasto não podem ser convertidos em pedidos comerciais apenas porque o agente executou muitas tarefas.

A chave única deve identificar o item comercial e a plataforma. Mensagens duplicadas, retomadas de processamento ou mudança do mês não geram outro consumo. Uma versão nova do item não apaga o que já foi executado: avaliar somente o trabalho adicional ainda não coberto.

Se houver débito indevido, registrar reversão com motivo e referência ao evento original. Não apagar o histórico. Não cobrar retroativamente porque uma regra posterior mudou o entendimento.

Produção, capacidade e solicitações comerciais têm registros separados. Aprovar uso de uma arte não autoriza aumentar mídia; aceitar aumento de mídia não autoriza criação paga.

## 9. Retirada de regras e reversão de versões

Regra incorreta deve bloquear novas decisões dependentes, preservando o histórico e identificando itens pendentes.

Reavaliar os itens ainda não executados com a versão válida. Revisar consumos indevidos e registrar suas reversões. Comunicar ao cliente alterações que afetem saldo, escopo ou atendimento.

Contratos continuam associados às versões aceitas. A retirada de um exemplo não transfere automaticamente clientes para uma nova condição comercial.

## 10. Métricas e critérios de validação

Acompanhar por categoria, plataforma e versão: classificações corrigidas, esclarecimentos necessários, lacunas de política, débitos indevidos, reversões, duplicações, divergência entre agentes, custo por caso resolvido, reabertura e tempo em pendência.

Medir redução de erros e cobranças indevidas; quantidade de exemplos, isoladamente, não comprova qualidade.

Critérios discriminativos para o Work:

1. Reclamação de resultado gera revisão sem consumo.
2. Reclamação com nova promoção produz itens separados.
3. Aceite de otimização indicada pela Imagine continua com zero pedidos.
4. Objetivo técnico alterado não vira nova finalidade comercial automaticamente.
5. Duplicação do mesmo item não repete consumo.
6. Entrega em outro mês não gera segundo débito por esse motivo.
7. Saldo zerado não bloqueia pausa, atendimento ou correção.
8. Correção de arte errada e novo conceito visual recebem tratamentos diferentes.
9. Contrato prevalece sobre exemplo incompatível.
10. Caso sem contexto fica pendente; não é cobrado nem prometido como gratuito.
11. Variante equivalente pode ser promovida após verificação; nova condição comercial vai ao titular.
12. Caso real identificável permanece privado.
13. Regra retirada bloqueia novas decisões dependentes e permite revisão rastreável.

**Estado:** especificação para o Work; não comprova automações ou implantação.
