<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Domain/Commercial/F423ChannelDiagnosticPlan.php';

use Imagine\Performance\Commercial\F423ChannelDiagnosticPlan as Plan;

$checks = 0;
$check = static function (bool $condition, string $message) use (&$checks): void {
    if (!$condition) {
        throw new RuntimeException('F423 channel plan: ' . $message);
    }
    ++$checks;
};
$denied = static function (callable $call, string $message) use ($check): void {
    try {
        $call();
    } catch (InvalidArgumentException $error) {
        $check($error->getMessage() === 'Invalid synthetic channel plan source', $message);
        return;
    }
    $check(false, $message);
};

/** Existing F423 decision binding, not an authorization or real account hash. */
function refreshDecision(array &$snapshot, string $provider): void
{
    $channel = &$snapshot['channels'][$provider];
    $channel['decision_fingerprint'] = hash('sha256', implode("\0", [
        $snapshot['company_id'], $snapshot['order_id'],
        (string) $snapshot['order_revision'], $snapshot['approved_briefing_sha256'],
        $provider, (string) $channel['media_cents'], $channel['account_fingerprint'],
        $channel['decision_state'], $channel['decision_reason'],
    ]));
}

function sourceFixture(): array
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
        'briefing_submission_sha256' => str_repeat('c', 64),
        'briefing_review_state' => 'synthetic_buyer_approved',
        'approved_briefing_revision' => 3,
        'approved_briefing_sha256' => str_repeat('c', 64),
        'briefing_review_actor' => 'demo-buyer-one',
        'decision_persisted_by_performance' => true,
        'performance_s2s_proven' => true,
        'ready_channels_count' => 2,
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
        refreshDecision($snapshot, $provider);
    }
    return $snapshot;
}

$snapshot = sourceFixture();
$unchanged = $snapshot;
$google = Plan::build($snapshot, 'google_ads');
$meta = Plan::build($snapshot, 'meta_ads');
$check($snapshot === $unchanged, 'pure build leaves source and other channel unchanged');
$check($google['schema'] === Plan::SCHEMA && $meta['schema'] === Plan::SCHEMA,
    'both channels use the new versioned contract');
$check($google['sample_impressions'] === 1000 && $google['sample_clicks'] === 40
    && $google['sample_conversions'] === 2 && $google['proposed_action'] === 'review_search_terms_only',
    'Google retains its exact synthetic diagnostic');
$check($meta['sample_impressions'] === 2000 && $meta['sample_clicks'] === 60
    && $meta['sample_conversions'] === 3 && $meta['proposed_action'] === 'review_creative_audience_only',
    'Meta has its own synthetic diagnostic and action');
$check($google['media_cents'] === 100000 && $meta['media_cents'] === 70000,
    'media budgets remain separate and are not pooled');
// Golden digests were independently calculated with Python hashlib from the
// documented byte contract. Do not derive expected hashes from this generator.
$check($google['plan_fingerprint'] === '8ebdbf2044e49dbde8bd398e7ee5945468a6d5a3ebaf77e5e5b3ff6d6e7c5f31',
    'Google fingerprint matches the cross-language golden vector');
$check($meta['plan_fingerprint'] === '8da5b8ebbcb7f7f3729ed031d0714bde3f61a6fc898de02ff0a6edaec37cd568',
    'Meta fingerprint matches the cross-language golden vector');
foreach ([$google, $meta] as $plan) {
    $check($plan['plan_state'] === 'awaiting_separate_approval'
        && $plan['metric_origin'] === 'ci_synthetic_fixture_no_ads'
        && $plan['operational_enabled'] === false
        && $plan['campaign_draft_created'] === false && $plan['billable'] === false,
        'generation grants no approval, campaign, billing or operational authority');
    $check(count($plan) === 20 && !array_key_exists('account_fingerprint', $plan)
        && !array_key_exists('briefing_review_actor', $plan),
        'output is a closed projection without account or buyer details');
}

// JSON object order, replay and unrelated plan readbacks do not change output.
$reordered = array_reverse($snapshot, true);
$reordered['channels'] = array_reverse($snapshot['channels'], true);
$reordered['channel_plans'] = ['meta_ads' => ['state' => 'awaiting_separate_approval']];
$check(Plan::build($reordered, 'google_ads') === $google,
    'object key order and additive readback fields do not affect exact replay');
$check(Plan::build($snapshot, 'meta_ads') === $meta, 'replayed source gives the same Meta plan');

// A selected but denied Meta channel never prevents the eligible Google plan.
$blocked = $snapshot;
$blocked['channels']['meta_ads']['decision_state'] = 'blocked';
$blocked['channels']['meta_ads']['decision_reason'] = 'mandate_or_s2s_denied';
$blocked['ready_channels_count'] = 1;
refreshDecision($blocked, 'meta_ads');
$check(Plan::build($blocked, 'google_ads') === $google, 'channel decisions remain independent');
$denied(fn() => Plan::build($blocked, 'meta_ads'), 'denied Meta receives no diagnostic plan');

$single = $snapshot;
unset($single['channels']['meta_ads']);
$check(Plan::build($single, 'google_ads') === $google, 'single selected channel remains supported');
$denied(fn() => Plan::build($single, 'meta_ads'), 'unselected channel denied');
$denied(fn() => Plan::build($snapshot, 'chatgpt_ads'), 'unavailable provider denied');

foreach ([
    ['schema', 'other_source_v1'],
    ['source', 'official_provider'],
    ['purchase_state', 'pending_or_unverified'],
    ['purchase_evidence', 'admin_read_succeeded'],
    ['briefing_review_state', 'not_approved'],
    ['onboarding_state', 'briefing_submitted_unreviewed'],
    ['briefing_submission_revision', 2],
    ['approved_briefing_revision', 4],
    ['briefing_submission_sha256', str_repeat('f', 64)],
    ['briefing_review_actor', null],
    ['decision_persisted_by_performance', false],
    ['performance_s2s_proven', false],
    ['operational_enabled', true],
    ['ads_write_enabled', true],
    ['billable', true],
] as [$field, $value]) {
    $bad = $snapshot;
    $bad[$field] = $value;
    $denied(fn() => Plan::build($bad, 'meta_ads'), 'source prerequisite denied: ' . $field);
}

// Syntactically valid mutations still have to match the persisted decision.
foreach (['company', 'order', 'revision', 'briefing', 'budget', 'account', 'decision'] as $mutation) {
    $bad = $snapshot;
    if ($mutation === 'company') $bad['company_id'] = 'demo-' . str_repeat('f', 32);
    if ($mutation === 'order') $bad['order_id'] = 'TEST-' . str_repeat('f', 32);
    if ($mutation === 'revision') {
        $bad['order_revision'] = $bad['briefing_submission_revision'] = $bad['approved_briefing_revision'] = 4;
    }
    if ($mutation === 'briefing') {
        $bad['briefing_submission_sha256'] = $bad['approved_briefing_sha256'] = str_repeat('f', 64);
    }
    if ($mutation === 'budget') $bad['channels']['meta_ads']['media_cents'] = 70001;
    if ($mutation === 'account') $bad['channels']['meta_ads']['account_fingerprint'] = str_repeat('f', 64);
    if ($mutation === 'decision') $bad['channels']['meta_ads']['decision_fingerprint'] = $google['decision_fingerprint'];
    $denied(fn() => Plan::build($bad, 'meta_ads'), 'bound decision mutation denied: ' . $mutation);
}

foreach (['google_ads' => 99999, 'meta_ads' => 69999] as $provider => $belowMinimum) {
    $bad = $snapshot;
    $bad['channels'][$provider]['media_cents'] = $belowMinimum;
    refreshDecision($bad, $provider);
    $denied(fn() => Plan::build($bad, $provider), 'provider-specific minimum enforced');
}
foreach ([100000001, '70000', 70000.0, null] as $invalidBudget) {
    $bad = $snapshot;
    $bad['channels']['meta_ads']['media_cents'] = $invalidBudget;
    $denied(fn() => Plan::build($bad, 'meta_ads'), 'budget type or ceiling denied');
}
$higher = $snapshot;
$higher['channels']['meta_ads']['media_cents'] = 123456;
refreshDecision($higher, 'meta_ads');
$higherPlan = Plan::build($higher, 'meta_ads');
$check($higherPlan['media_cents'] === 123456 && $higherPlan['plan_fingerprint'] !== $meta['plan_fingerprint'],
    'authenticated larger offer budget is preserved exactly with a new fingerprint');

foreach (['account_fingerprint', 'decision_fingerprint', 'activation_cents'] as $required) {
    $bad = $snapshot;
    unset($bad['channels']['meta_ads'][$required]);
    $denied(fn() => Plan::build($bad, 'meta_ads'), 'required selected-channel field absent: ' . $required);
}
$bad = $snapshot;
$bad['channels']['meta_ads']['connection_state'] = 'connected';
$denied(fn() => Plan::build($bad, 'meta_ads'), 'connected provider is outside this synthetic contract');
$bad = $snapshot;
$bad['channels']['meta_ads']['campaign_state'] = 'published';
$denied(fn() => Plan::build($bad, 'meta_ads'), 'published campaign cannot be called an uncreated fixture');
$bad = $snapshot;
$bad['channels']['chatgpt_ads'] = $snapshot['channels']['meta_ads'];
$denied(fn() => Plan::build($bad, 'google_ads'), 'unknown source channel denied');

printf("PASS F423 channel diagnostic plan: %d checks; Google/Meta exact-source planning, independent channels, no external effects.\n", $checks);
