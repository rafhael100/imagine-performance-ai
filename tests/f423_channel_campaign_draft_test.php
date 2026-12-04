<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Domain/Commercial/F423ChannelDiagnosticPlan.php';
require_once __DIR__ . '/../src/Domain/Commercial/F423ChannelCampaignDraft.php';

use Imagine\Performance\Commercial\F423ChannelDiagnosticPlan as Plan;
use Imagine\Performance\Commercial\F423ChannelCampaignDraft as Draft;

$checks = 0;
$check = static function (bool $condition, string $message) use (&$checks): void {
    if (!$condition) throw new RuntimeException('F423 channel draft: ' . $message);
    ++$checks;
};
$denied = static function (callable $call, string $message) use ($check): void {
    try {
        $call();
    } catch (InvalidArgumentException $error) {
        $check($error->getMessage() === 'Invalid synthetic channel draft source', $message);
        return;
    }
    $check(false, $message);
};

/** Build a fresh synthetic Portal readback, never an actual approval source. */
function refreshDraftSource(array &$snapshot): void
{
    $digest = hash('sha256', json_encode($snapshot['approved_briefing'], JSON_THROW_ON_ERROR));
    $snapshot['briefing_submission_sha256'] = $snapshot['approved_briefing_sha256'] = $digest;
    $snapshot['channel_campaign_drafts'] = [];
    foreach ($snapshot['channels'] as $provider => &$channel) {
        $channel['campaign_state'] = 'not_created';
        $channel['decision_fingerprint'] = hash('sha256', implode("\0", [
            $snapshot['company_id'], $snapshot['order_id'], (string) $snapshot['order_revision'],
            $digest, $provider, (string) $channel['media_cents'], $channel['account_fingerprint'],
            $channel['decision_state'], $channel['decision_reason'],
        ]));
    }
    unset($channel);
    $snapshot['channel_plans'] = [];
    foreach (array_keys($snapshot['channels']) as $provider) {
        $plan = Plan::build($snapshot, $provider);
        $plan['state'] = $plan['plan_state'];
        foreach (['schema', 'company_id', 'order_id', 'order_revision', 'briefing_sha256', 'plan_state'] as $key) {
            unset($plan[$key]);
        }
        $plan['buyer_plan_approved'] = false;
        $plan['plan_approval_state'] = 'not_approved';
        $plan['ads_write_enabled'] = false;
        $snapshot['channel_plans'][$provider] = $plan;
    }
}

function approveDraftPlan(array &$snapshot, string $provider): void
{
    $snapshot['channel_plans'][$provider]['buyer_plan_approved'] = true;
    $snapshot['channel_plans'][$provider]['plan_approval_state'] = 'synthetic_buyer_approved';
}

function draftSourceFixture(): array
{
    $snapshot = [
        'schema' => 'portal_f423_ci_authenticated_order_source_v1',
        'source' => 'ci_only_portal_customer_purchase_pg18',
        'company_id' => 'demo-' . str_repeat('a', 32),
        'order_id' => 'TEST-' . str_repeat('b', 32),
        'order_revision' => 3,
        'purchase_state' => 'synthetic_confirmed',
        'purchase_evidence' => 'fake_provider_callback_only',
        'onboarding_state' => 'briefing_approved_synthetic',
        'briefing_submission_revision' => 3,
        'briefing_review_state' => 'synthetic_buyer_approved',
        'approved_briefing_revision' => 3,
        'briefing_review_actor' => 'demo-buyer-one',
        'approved_briefing' => [
            'business' => 'Café Aurora',
            'goal' => 'Receber pedidos de orçamento',
            'audience' => 'Empresas da região',
            'materials' => 'Catálogo fictício <exemplo> & https://exemplo.invalid/material',
        ],
        'decision_persisted_by_performance' => true,
        'performance_s2s_proven' => true,
        'approved_channel_plans_count' => 0,
        'channel_plans_approved' => false,
        'channels' => [],
        'operational_enabled' => false,
        'ads_write_enabled' => false,
        'billable' => false,
    ];
    foreach (['google_ads' => 100000, 'meta_ads' => 70000] as $provider => $budget) {
        $snapshot['channels'][$provider] = [
            'media_cents' => $budget,
            'activation_cents' => 49000,
            'connection_state' => 'not_connected',
            'campaign_state' => 'not_created',
            'decision_state' => 'internal_review_only',
            'decision_reason' => 'synthetic_gate_accepted_for_internal_review',
            'account_fingerprint' => str_repeat($provider === 'google_ads' ? 'd' : 'e', 64),
        ];
    }
    refreshDraftSource($snapshot);
    return $snapshot;
}

$snapshot = draftSourceFixture();
$denied(fn() => Draft::build($snapshot, 'google_ads'), 'unapproved Google cannot produce a draft');
$denied(fn() => Draft::build($snapshot, 'meta_ads'), 'unapproved Meta cannot produce a draft');
approveDraftPlan($snapshot, 'google_ads');
$unchanged = $snapshot;
$google = Draft::build($snapshot, 'google_ads');
$check($snapshot === $unchanged, 'build does not mutate the plan, approval or source');
$check($snapshot['channel_plans_approved'] === false && $google['provider'] === 'google_ads',
    'Google works while aggregate approval is false and Meta is pending');
$denied(fn() => Draft::build($snapshot, 'meta_ads'), 'Google approval does not authorize a Meta draft');
approveDraftPlan($snapshot, 'meta_ads');
$meta = Draft::build($snapshot, 'meta_ads');

// Independently calculated Python hashlib vectors: accents and slashes exercise
// the difference between the original briefing JSON and canonical definition JSON.
$check($snapshot['approved_briefing_sha256'] === '2db6ca9685b2497411041cf8709e452034eae26d47859d63c417a08eecd31438',
    'briefing uses the original Portal JSON byte contract');
$check($google['definition_sha256'] === '641842bea167b5547002117dcc0849f39cd31a3bcfe3337380ad206cddb4121f'
    && $google['draft_fingerprint'] === '81ab3aa3d55f6263eaa4dd6942353b26e9b9a0787176c095f3f7caa0530d8356',
    'Google definition and draft match independent golden vectors');
$check($meta['definition_sha256'] === 'e5b9421183d4e73833bc958820b2dc9c96a6e14b7114b3fb9bc2a56f093b5052'
    && $meta['draft_fingerprint'] === '9c78da3a0e6b9289398361835da8c63cecf9af4a822216f0cfab4ee543d92e1d',
    'Meta definition and draft match independent golden vectors');
$check($google['definition']['campaign_type'] === 'search'
    && $google['definition']['group_kind'] === 'ad_group'
    && $google['definition']['group_name'] === 'Grupo inicial'
    && $google['definition']['review_requirements'] === ['destination', 'search_terms', 'tracking', 'ad_content'],
    'Google has its own internal structure and pending review items');
$check($meta['definition']['campaign_type'] === 'social'
    && $meta['definition']['group_kind'] === 'ad_set'
    && $meta['definition']['group_name'] === 'Conjunto inicial'
    && $meta['definition']['review_requirements'] === ['destination', 'audience_settings', 'creative_asset', 'tracking', 'ad_content'],
    'Meta has its own internal structure and pending review items');
foreach (['google_ads' => $google, 'meta_ads' => $meta] as $provider => $draft) {
    $check(count($draft) === 24 && count($draft['definition']) === 13,
        'closed draft and definition contracts: ' . $provider);
    $check($draft['schema'] === Draft::SCHEMA && $draft['draft_origin'] === Draft::ORIGIN
        && $draft['draft_state'] === 'ci_internal_unpublished'
        && $draft['plan_approved_by'] === $snapshot['briefing_review_actor'],
        'versioned internal draft retains the plan reviewer: ' . $provider);
    $check($draft['definition']['objective'] === $snapshot['approved_briefing']['goal']
        && $draft['definition']['ad_text'] === $snapshot['approved_briefing']['goal']
        && $draft['definition']['ad_headline'] === $snapshot['approved_briefing']['business']
        && $draft['definition']['audience'] === $snapshot['approved_briefing']['audience']
        && $draft['definition']['materials_note'] === $snapshot['approved_briefing']['materials'],
        'buyer text is preserved as data, including markup and Unicode: ' . $provider);
    $check($draft['media_cents'] === $snapshot['channels'][$provider]['media_cents']
        && $draft['currency'] === 'BRL' && $draft['budget_scope'] === 'approved_order_channel_total'
        && $draft['definition']['destination_url'] === null && $draft['definition']['asset_reference'] === null,
        'exact order budget and missing setup are explicit: ' . $provider);
    $check($draft['published'] === false && $draft['ads_connected'] === false
        && $draft['operational_enabled'] === false && $draft['ads_write_enabled'] === false
        && $draft['billable'] === false && !array_key_exists('draft_approved', $draft),
        'generation never approves, connects, publishes or charges: ' . $provider);
}

// Lifecycle projections may change after persistence. The immutable plan and
// exact draft remain unchanged and can be replayed after a process restart.
$relayed = $snapshot;
$relayed['channel_campaign_drafts'] = ['google_ads' => $google, 'meta_ads' => $meta];
foreach (['google_ads', 'meta_ads'] as $provider) {
    $relayed['channels'][$provider]['campaign_state'] = 'internal_draft_unpublished';
    $relayed['channel_plans'][$provider]['campaign_draft_created'] = true;
}
$check(Draft::build($relayed, 'google_ads') === $google, 'Google replay after persisted draft');
$check(Draft::build($relayed, 'meta_ads') === $meta, 'Meta replay after persisted draft');
$reordered = array_reverse($relayed, true);
$reordered['channel_campaign_drafts']['google_ads'] = array_reverse($google, true);
$reordered['channel_campaign_drafts']['google_ads']['definition'] = array_reverse($google['definition'], true);
$check(Draft::build($reordered, 'google_ads') === $google, 'JSONB object-key order does not change replay');

$single = $snapshot;
unset($single['channels']['meta_ads'], $single['channel_plans']['meta_ads']);
$check(Draft::build($single, 'google_ads') === $google, 'single-channel approved source remains supported');
$denied(fn() => Draft::build($single, 'meta_ads'), 'unselected provider denied');
$denied(fn() => Draft::build($snapshot, 'other_ads'), 'unsupported provider denied');

foreach ([
    ['schema', 'other'], ['source', 'provider_api'], ['purchase_state', 'pending'],
    ['purchase_evidence', 'real_payment'], ['onboarding_state', 'awaiting_briefing'],
    ['briefing_review_state', 'not_approved'], ['approved_briefing_revision', 4],
    ['briefing_submission_revision', 2], ['briefing_review_actor', null],
    ['decision_persisted_by_performance', false], ['performance_s2s_proven', false],
    ['operational_enabled', true], ['ads_write_enabled', true], ['billable', true],
] as [$field, $value]) {
    $bad = $snapshot;
    $bad[$field] = $value;
    $denied(fn() => Draft::build($bad, 'google_ads'), 'source prerequisite denied: ' . $field);
}
foreach (['business', 'goal', 'audience', 'materials'] as $field) {
    $bad = $snapshot;
    $bad['approved_briefing'][$field] .= ' altered';
    $denied(fn() => Draft::build($bad, 'google_ads'), 'changed approved text denied: ' . $field);
}
foreach ([null, [], '', str_repeat('é', 201), "\xC3\x28"] as $invalidText) {
    $bad = $snapshot;
    $bad['approved_briefing']['business'] = $invalidText;
    $denied(fn() => Draft::build($bad, 'google_ads'), 'invalid briefing text type, size or UTF-8');
}
foreach (['missing', 'extra', 'null', 'reordered'] as $mutation) {
    $bad = $snapshot;
    if ($mutation === 'missing') unset($bad['approved_briefing']['materials']);
    if ($mutation === 'extra') $bad['approved_briefing']['destination_url'] = 'https://example.invalid';
    if ($mutation === 'null') $bad['approved_briefing'] = null;
    if ($mutation === 'reordered') $bad['approved_briefing'] = array_reverse($bad['approved_briefing'], true);
    $denied(fn() => Draft::build($bad, 'google_ads'), 'exact original briefing required: ' . $mutation);
}
$unicode = $snapshot;
$unicode['approved_briefing']['business'] = str_repeat('🌻', 200);
$unicode['approved_briefing']['goal'] = " Objetivo\n";
refreshDraftSource($unicode);
approveDraftPlan($unicode, 'google_ads');
$unicodeDraft = Draft::build($unicode, 'google_ads');
$check($unicodeDraft['definition']['ad_headline'] === str_repeat('🌻', 200)
    && $unicodeDraft['definition']['objective'] === " Objetivo\n",
    '200 Unicode characters and original whitespace are preserved without trimming');

foreach ([
    ['provider', 'google_ads'], ['buyer_plan_approved', false], ['buyer_plan_approved', 1],
    ['plan_approval_state', 'not_approved'], ['plan_version', 2], ['diagnostic_version', 2],
    ['state', 'approved'], ['media_cents', 70001], ['metric_origin', 'meta_insights'],
    ['sample_clicks', 61], ['sample_conversions', '3'], ['proposed_action', 'publish'],
    ['plan_fingerprint', $google['plan_fingerprint']], ['decision_fingerprint', $google['decision_fingerprint']],
    ['campaign_draft_created', 1], ['operational_enabled', true], ['ads_write_enabled', true], ['billable', true],
] as [$field, $value]) {
    $bad = $snapshot;
    $bad['channel_plans']['meta_ads'][$field] = $value;
    $denied(fn() => Draft::build($bad, 'meta_ads'), 'exact approved channel plan required: ' . $field);
}
$bad = $snapshot;
unset($bad['channel_plans']['meta_ads']['buyer_plan_approved']);
$denied(fn() => Draft::build($bad, 'meta_ads'), 'absent approval cannot be inferred from another channel');
foreach ([
    ['media_cents', 70001], ['media_cents', '70000'], ['activation_cents', 0],
    ['account_fingerprint', str_repeat('f', 64)], ['decision_state', 'blocked'],
    ['connection_state', 'connected'], ['campaign_state', 'published'],
] as [$field, $value]) {
    $bad = $snapshot;
    $bad['channels']['meta_ads'][$field] = $value;
    $denied(fn() => Draft::build($bad, 'meta_ads'), 'exact synthetic decision required: ' . $field);
}
foreach (['company', 'order', 'revision'] as $mutation) {
    $bad = $snapshot;
    if ($mutation === 'company') $bad['company_id'] = 'demo-' . str_repeat('f', 32);
    if ($mutation === 'order') $bad['order_id'] = 'TEST-' . str_repeat('f', 32);
    if ($mutation === 'revision') {
        $bad['order_revision'] = $bad['approved_briefing_revision'] = $bad['briefing_submission_revision'] = 4;
    }
    $denied(fn() => Draft::build($bad, 'meta_ads'), 'stale or crossed binding denied: ' . $mutation);
}
$higher = $snapshot;
$higher['channels']['meta_ads']['media_cents'] = 123456;
refreshDraftSource($higher);
approveDraftPlan($higher, 'meta_ads');
$higherDraft = Draft::build($higher, 'meta_ads');
$check($higherDraft['media_cents'] === 123456 && $higherDraft['draft_fingerprint'] !== $meta['draft_fingerprint'],
    'a different approved budget is copied exactly and changes draft identity');

foreach (['content', 'content_hash', 'review_order', 'extra', 'reviewer', 'budget_type',
    'published', 'ads_connected', 'operational_enabled', 'ads_write_enabled', 'billable'] as $mutation) {
    $bad = $relayed;
    $row = &$bad['channel_campaign_drafts']['google_ads'];
    if ($mutation === 'content') $row['definition']['ad_text'] .= ' Altered';
    elseif ($mutation === 'content_hash') $row['definition_sha256'] = str_repeat('f', 64);
    elseif ($mutation === 'review_order') $row['definition']['review_requirements'] = array_reverse($row['definition']['review_requirements']);
    elseif ($mutation === 'extra') $row['external_campaign_id'] = '123';
    elseif ($mutation === 'reviewer') $row['plan_approved_by'] = 'demo-buyer-two';
    elseif ($mutation === 'budget_type') $row['media_cents'] = (float) $row['media_cents'];
    else $row[$mutation] = true;
    unset($row);
    $denied(fn() => Draft::build($bad, 'google_ads'), 'altered persisted draft denied: ' . $mutation);
}

printf("PASS F423 channel campaign draft: %d checks; approved briefing, independent approvals, exact content/budget and immutable replay; no external effects.\n", $checks);
