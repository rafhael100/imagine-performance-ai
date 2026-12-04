<?php
declare(strict_types=1);

namespace Imagine\Performance\Commercial;

use InvalidArgumentException;

/**
 * Pure internal preview from the Portal's authenticated, buyer-approved source.
 * The caller authenticates the readback; hashes alone do not prove approval.
 * This class neither approves the draft nor creates an advertising API object.
 */
final class F423ChannelCampaignDraft
{
    public const SCHEMA = 'f423_channel_campaign_draft_ci_v1';
    public const ORIGIN = 'ci_approved_synthetic_briefing';

    private const CHANNELS = [
        'google_ads' => [100000, 1000, 40, 2, 'review_search_terms_only'],
        'meta_ads' => [70000, 2000, 60, 3, 'review_creative_audience_only'],
    ];

    public static function build(array $snapshot, string $provider): array
    {
        if (!isset(self::CHANNELS[$provider])
            || ($snapshot['schema'] ?? null) !== 'portal_f423_ci_authenticated_order_source_v1'
            || ($snapshot['source'] ?? null) !== 'ci_only_portal_customer_purchase_pg18'
            || ($snapshot['purchase_state'] ?? null) !== 'synthetic_confirmed'
            || ($snapshot['purchase_evidence'] ?? null) !== 'fake_provider_callback_only'
            || ($snapshot['onboarding_state'] ?? null) !== 'briefing_approved_synthetic'
            || ($snapshot['briefing_review_state'] ?? null) !== 'synthetic_buyer_approved'
            || ($snapshot['decision_persisted_by_performance'] ?? null) !== true
            || ($snapshot['performance_s2s_proven'] ?? null) !== true
            || ($snapshot['operational_enabled'] ?? null) !== false
            || ($snapshot['ads_write_enabled'] ?? null) !== false
            || ($snapshot['billable'] ?? null) !== false) {
            self::deny();
        }

        $company = $snapshot['company_id'] ?? null;
        $order = $snapshot['order_id'] ?? null;
        $revision = $snapshot['order_revision'] ?? null;
        $digest = $snapshot['approved_briefing_sha256'] ?? null;
        $reviewer = $snapshot['briefing_review_actor'] ?? null;
        if (!self::matches($company, '/\Ademo-[a-f0-9]{32}\z/D')
            || !self::matches($order, '/\ATEST-[a-f0-9]{32}\z/D')
            || !is_int($revision) || $revision < 1 || $revision > 100000
            || ($snapshot['briefing_submission_revision'] ?? null) !== $revision
            || ($snapshot['approved_briefing_revision'] ?? null) !== $revision
            || !self::isDigest($digest)
            || ($snapshot['briefing_submission_sha256'] ?? null) !== $digest
            || !self::matches($reviewer, '/\Ademo-[a-z0-9-]{3,40}\z/D')) {
            self::deny();
        }

        $briefing = $snapshot['approved_briefing'] ?? null;
        if (!is_array($briefing)) self::deny();
        $briefingKeys = array_keys($briefing);
        sort($briefingKeys, SORT_STRING);
        if ($briefingKeys !== ['audience', 'business', 'goal', 'materials']) self::deny();
        foreach ($briefing as $value) {
            if (!is_string($value)) self::deny();
            $length = preg_match_all('/./us', $value);
            if ($length === false || $length < 1 || $length > 200) self::deny();
        }
        // Existing Portal digest: preserve original field order and PHP's
        // default JSON escaping. Canonical definition JSON is a different hash.
        if (!hash_equals($digest, hash('sha256', json_encode($briefing, JSON_THROW_ON_ERROR)))) {
            self::deny();
        }

        $channels = $snapshot['channels'] ?? null;
        $plans = $snapshot['channel_plans'] ?? null;
        if (!is_array($channels) || $channels === []
            || array_diff(array_keys($channels), array_keys(self::CHANNELS)) !== []
            || !is_array($channels[$provider] ?? null)
            || !is_array($plans) || !is_array($plans[$provider] ?? null)) {
            self::deny();
        }
        $channel = $channels[$provider];
        $plan = $plans[$provider];
        [$minimum, $impressions, $clicks, $conversions, $action] = self::CHANNELS[$provider];
        $budget = $channel['media_cents'] ?? null;
        $decision = $channel['decision_fingerprint'] ?? null;
        $account = $channel['account_fingerprint'] ?? null;
        if (!is_int($budget) || $budget < $minimum || $budget > 100000000
            || ($channel['activation_cents'] ?? null) !== 49000
            || ($channel['connection_state'] ?? null) !== 'not_connected'
            || !in_array($channel['campaign_state'] ?? null,
                ['not_created', 'internal_draft_unpublished'], true)
            || ($channel['decision_state'] ?? null) !== 'internal_review_only'
            || ($channel['decision_reason'] ?? null) !== 'synthetic_gate_accepted_for_internal_review'
            || !self::isDigest($decision) || !self::isDigest($account)) {
            self::deny();
        }
        $expectedDecision = hash('sha256', implode("\0", [
            $company, $order, (string) $revision, $digest, $provider,
            (string) $budget, $account, $channel['decision_state'], $channel['decision_reason'],
        ]));
        if (!hash_equals($expectedDecision, $decision)) self::deny();

        // Read the persisted plan; do not regenerate or write a diagnostic.
        // Approval is specific to this channel, irrespective of aggregate counts.
        if (($plan['provider'] ?? null) !== $provider
            || ($plan['buyer_plan_approved'] ?? null) !== true
            || ($plan['plan_approval_state'] ?? null) !== 'synthetic_buyer_approved'
            || ($plan['plan_version'] ?? null) !== 1
            || ($plan['diagnostic_version'] ?? null) !== 1
            || ($plan['state'] ?? null) !== 'awaiting_separate_approval'
            || ($plan['decision_fingerprint'] ?? null) !== $decision
            || ($plan['media_cents'] ?? null) !== $budget
            || ($plan['metric_origin'] ?? null) !== 'ci_synthetic_fixture_no_ads'
            || ($plan['sample_impressions'] ?? null) !== $impressions
            || ($plan['sample_clicks'] ?? null) !== $clicks
            || ($plan['sample_conversions'] ?? null) !== $conversions
            || ($plan['proposed_action'] ?? null) !== $action
            || !is_bool($plan['campaign_draft_created'] ?? null)
            || ($plan['operational_enabled'] ?? null) !== false
            || ($plan['ads_write_enabled'] ?? null) !== false
            || ($plan['billable'] ?? null) !== false
            || !self::isDigest($plan['plan_fingerprint'] ?? null)) {
            self::deny();
        }
        $expectedPlan = hash('sha256', implode("\0", [
            'f423-channel-plan-v1', $company, $order, (string) $revision,
            $digest, $provider, $decision, '1', '1', 'ci_synthetic_fixture_no_ads',
            (string) $impressions, (string) $clicks, (string) $conversions,
            (string) $budget, $action, 'awaiting_separate_approval',
        ]));
        if (!hash_equals($expectedPlan, $plan['plan_fingerprint'])) self::deny();

        $google = $provider === 'google_ads';
        $definition = [
            'name' => $briefing['business'] . ($google ? ' | Google Ads' : ' | Meta Ads'),
            'campaign_type' => $google ? 'search' : 'social',
            'objective' => $briefing['goal'],
            'audience' => $briefing['audience'],
            'group_kind' => $google ? 'ad_group' : 'ad_set',
            'group_name' => $google ? 'Grupo inicial' : 'Conjunto inicial',
            'ad_headline' => $briefing['business'],
            'ad_text' => $briefing['goal'],
            'call_to_action' => 'Saiba mais',
            'destination_url' => null,
            'asset_reference' => null,
            'materials_note' => $briefing['materials'],
            'review_requirements' => $google
                ? ['destination', 'search_terms', 'tracking', 'ad_content']
                : ['destination', 'audience_settings', 'creative_asset', 'tracking', 'ad_content'],
        ];
        $definitionHash = hash('sha256', "f423-channel-definition-v1\0" . json_encode(
            self::normalize($definition),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ));
        $draft = [
            'schema' => self::SCHEMA,
            'company_id' => $company,
            'order_id' => $order,
            'order_revision' => $revision,
            'briefing_sha256' => $digest,
            'provider' => $provider,
            'decision_fingerprint' => $decision,
            'plan_version' => 1,
            'plan_fingerprint' => $expectedPlan,
            'plan_approved_by' => $reviewer,
            'draft_version' => 1,
            'draft_state' => 'ci_internal_unpublished',
            'draft_origin' => self::ORIGIN,
            'currency' => 'BRL',
            'media_cents' => $budget,
            'budget_scope' => 'approved_order_channel_total',
            'definition' => $definition,
            'definition_sha256' => $definitionHash,
            'draft_fingerprint' => hash('sha256', implode("\0", [
                'f423-channel-draft-v1', $company, $order, (string) $revision,
                $digest, $provider, $decision, '1', $expectedPlan, $reviewer,
                '1', 'ci_internal_unpublished', self::ORIGIN, 'BRL',
                (string) $budget, 'approved_order_channel_total', $definitionHash,
            ])),
            'published' => false,
            'ads_connected' => false,
            'operational_enabled' => false,
            'ads_write_enabled' => false,
            'billable' => false,
        ];

        // A later authenticated read may already contain this exact draft.
        // Compare the whole contract, including flags/content and strict types;
        // JSONB object-key order alone must not turn an exact replay into a conflict.
        $existing = $snapshot['channel_campaign_drafts'] ?? [];
        if (!is_array($existing)) self::deny();
        if (array_key_exists($provider, $existing)
            && (!is_array($existing[$provider])
                || self::normalize($existing[$provider]) !== self::normalize($draft))) {
            self::deny();
        }

        return $draft;
    }

    private static function normalize(array $value): array
    {
        if (!array_is_list($value)) ksort($value, SORT_STRING);
        foreach ($value as &$item) {
            if (is_array($item)) $item = self::normalize($item);
        }
        unset($item);
        return $value;
    }

    private static function isDigest(mixed $value): bool
    {
        return self::matches($value, '/\A[a-f0-9]{64}\z/D');
    }

    private static function matches(mixed $value, string $pattern): bool
    {
        return is_string($value) && preg_match($pattern, $value) === 1;
    }

    private static function deny(): never
    {
        throw new InvalidArgumentException('Invalid synthetic channel draft source');
    }
}
