# F423 — plano diagnóstico sintético por canal

`F423ChannelDiagnosticPlan::build(array $snapshot, string $provider): array`
gera um plano puro para um canal selecionado do mesmo pedido. O chamador deve
ter autenticado o readback HTTP do Portal antes de chamar a classe; campos e
fingerprints de um array, isoladamente, não autenticam sua origem.

## Entrada e vínculo

A origem é `portal_f423_ci_authenticated_order_source_v1`, com
`source=ci_only_portal_customer_purchase_pg18`, compra confirmada apenas pelo
callback fictício e briefing aprovado pelo comprador de laboratório. Revisão
do pedido, revisão submetida, revisão aprovada e os dois SHA-256 do briefing
devem coincidir. Decisão persistida/S2S são obrigatórios; flags de operação,
Ads e cobrança permanecem `false`.

O canal solicitado precisa estar selecionado, em `internal_review_only`, com
razão `synthetic_gate_accepted_for_internal_review`, sem conexão e sem campanha.
O Portal inclui no canal `decision_fingerprint` e `account_fingerprint` lidos
da decisão persistida. O gerador recalcula o vínculo já existente de F423:

```text
SHA256(NUL.join(company_id, order_id, order_revision, approved_briefing_sha256,
                provider, media_cents, account_fingerprint,
                decision_state, decision_reason))
```

O orçamento é copiado exatamente desse canal e da decisão correspondente.
Pisos do catálogo atual: Google 100000 centavos, Meta 70000; teto conservador
100000000 centavos. Valores de outro canal não são somados para atingir o piso.
Um canal bloqueado não impede gerar o plano de outro canal elegível.

## Saída

Schema: `f423_channel_diagnostic_plan_ci_v1`. Os campos são os mesmos do plano
Google anterior, com `provider` explícito e fingerprint de domínio próprio.
Versões diagnóstica e de plano são `1`; origem das métricas é sempre
`ci_synthetic_fixture_no_ads`.

| Canal | Impressões | Cliques | Conversões | Ação proposta |
|---|---:|---:|---:|---|
| Google Ads | 1000 | 40 | 2 | `review_search_terms_only` |
| Meta Ads | 2000 | 60 | 3 | `review_creative_audience_only` |

Esses números são fixtures fixas, sem consulta aos provedores. O estado é
`awaiting_separate_approval`. `operational_enabled`, `campaign_draft_created`
e `billable` são estritamente `false`; geração não registra aprovação.

O fingerprint é SHA-256 da sequência abaixo, codificada em UTF-8, separada
por um byte NUL entre valores, sem separador final. Inteiros são decimais sem
zeros à esquerda. Schema/flags são constantes obrigatórias do contrato:

1. `f423-channel-plan-v1`
2. `company_id`
3. `order_id`
4. `order_revision`
5. `briefing_sha256`
6. `provider`
7. `decision_fingerprint`
8. `diagnostic_version`
9. `plan_version`
10. `metric_origin`
11. `sample_impressions`
12. `sample_clicks`
13. `sample_conversions`
14. `media_cents`
15. `proposed_action`
16. `plan_state`

O Portal deve revalidar oferta, compra, briefing, decisão e escopo na transação
de persistência. O fingerprint detecta divergência; não substitui autenticação,
mandato de conta ou uma revisão do comprador. Campos adicionais do readback
não são repassados para a saída.

Teste focado: `php tests/f423_channel_diagnostic_plan_test.php`. Inclui vetores
SHA-256 calculados independentemente em Python, diferenças entre canais,
replay, orçamento exato, estados bloqueados e mutações de vínculo. Não prova
persistência nem execução HTTP, que pertencem ao ensaio integrado do Portal.
