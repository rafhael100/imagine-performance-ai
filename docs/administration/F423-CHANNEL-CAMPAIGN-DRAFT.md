# F423 — rascunho interno por canal

`F423ChannelCampaignDraft::build(array $snapshot, string $provider): array`
gera uma prévia interna de Google ou Meta a partir do briefing e do plano
daquele canal aprovados no Portal. A classe é pura e não depende do gerador
de planos em runtime. O chamador deve autenticar o readback HTTP; fingerprints
não provam origem, aprovação, acesso à conta ou autorização de publicação.

## Fonte e aprovação

A fonte mantém `portal_f423_ci_authenticated_order_source_v1` e
`ci_only_portal_customer_purchase_pg18`, compra e briefing sintéticos aprovados,
decisão persistida `internal_review_only` e flags operacionais estritamente
`false`. Empresa, pedido, revisão, briefing, decisão e orçamento devem coincidir.
Os pisos continuam Google 100000 / Meta 70000 centavos e o teto 100000000.

`approved_briefing` contém exatamente `business`, `goal`, `audience` e
`materials`: strings UTF-8 não vazias de até 200 caracteres Unicode. Os valores
são preservados, incluindo espaços e quebras de linha. O SHA-256 do briefing
usa `json_encode($briefing, JSON_THROW_ON_ERROR)` na **ordem original das chaves**,
como o Portal já faz. Não usar a canonicalização abaixo nesse hash existente.

É obrigatória a aprovação em `channel_plans[provider]`, com
`buyer_plan_approved=true` e `plan_approval_state=synthetic_buyer_approved`.
A classe verifica a versão, as métricas sintéticas e os fingerprints existentes
de decisão/plano. A aprovação do outro canal e o agregado
`channel_plans_approved` não liberam nem bloqueiam este canal.

`plan_approved_by` preserva o revisor atual do briefing. O Portal deve conferir
esse ator contra a aprovação exata persistida na mesma transação do rascunho;
esse campo não significa aprovação do conteúdo novo.

## Contrato de saída

Schema `f423_channel_campaign_draft_ci_v1`, exatamente 24 campos:

- Vínculo: `company_id`, `order_id`, `order_revision`, `briefing_sha256`,
  `provider`, `decision_fingerprint`, `plan_version=1`, `plan_fingerprint`,
  `plan_approved_by`.
- Rascunho: `draft_version=1`, `draft_state=ci_internal_unpublished`,
  `draft_origin=ci_approved_synthetic_briefing`.
- Orçamento: `currency=BRL`, `media_cents` exato do canal,
  `budget_scope=approved_order_channel_total`; não é conversão para orçamento diário.
- Conteúdo: `definition`, `definition_sha256`, `draft_fingerprint`.
- Flags: `published`, `ads_connected`, `operational_enabled`, `ads_write_enabled`
  e `billable`, todas estritamente `false`.

`definition` tem exatamente 13 campos. `name` é o negócio seguido de
` | Google Ads` ou ` | Meta Ads`; `objective` e `ad_text` são o objetivo aprovado;
`audience`, `ad_headline` e `materials_note` preservam público, negócio e materiais.
`call_to_action` é `Saiba mais`. `destination_url` e `asset_reference` são `null`.

| Campo | Google | Meta |
|---|---|---|
| `campaign_type` | `search` | `social` |
| `group_kind` | `ad_group` | `ad_set` |
| `group_name` | `Grupo inicial` | `Conjunto inicial` |
| `review_requirements` | `destination`, `search_terms`, `tracking`, `ad_content` | `destination`, `audience_settings`, `creative_asset`, `tracking`, `ad_content` |

Este modelo é uma apresentação interna, não um payload de API. Os textos do
comprador continuam dados; a interface deve aplicar escape HTML ao renderizá-los.
O gerador não inventa URL, ativo, segmentação, lance ou evento de conversão.

## Hashes e replay

JSON canônico ordena recursivamente chaves de objetos com `SORT_STRING`, mantém
a ordem de listas e usa
`JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES`.

```text
definition_sha256 = SHA256("f423-channel-definition-v1" + NUL + canonicalJSON(definition))

draft_fingerprint = SHA256(NUL.join(
  "f423-channel-draft-v1", company_id, order_id, decimal(order_revision),
  briefing_sha256, provider, decision_fingerprint, "1", plan_fingerprint,
  plan_approved_by, "1", "ci_internal_unpublished",
  "ci_approved_synthetic_briefing", "BRL", decimal(media_cents),
  "approved_order_channel_total", definition_sha256
))
```

Não há NUL final. O ciclo aceita `not_created` ou `internal_draft_unpublished`;
o readback pode projetar `campaign_draft_created=true` sem alterar o plano
imutável no banco. Se `channel_campaign_drafts[provider]` já existe, seu contrato
completo deve ser idêntico, normalizando apenas a ordem das chaves de objetos.
Tipos, ordem das listas, conteúdo e flags continuam significativos. A geração
não reaproveita a identidade de rascunhos de outra revisão ou outro canal.

## Validação focal

`php tests/f423_channel_campaign_draft_test.php` cobre aprovação parcial,
briefing/decisão/plano exatos, UTF-8 e limite de 200 caracteres, vetores SHA-256
independentes calculados em Python, orçamento preservado e replay após readback.
Não substitui a persistência e a autenticação S2S verificadas no ensaio do Portal.
