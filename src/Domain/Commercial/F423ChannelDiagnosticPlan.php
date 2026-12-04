<?php
declare(strict_types=1);

namespace Imagine\Performance\Commercial;

use InvalidArgumentException;

/**
 * Pure CI planning from the Portal's authenticated synthetic order readback.
 *
 * The caller must authenticate that readback before invoking this class. A
 * fingerprint checks binding and integrity; it is not a signature, account
 * mandate, buyer plan approval or authority to call an advertising provider.
 */
final class F423ChannelDiagnosticPlan
{
    public const SCHEMA = 'f423_channel_diagnostic_plan_ci_v1';
    public const METRIC_ORIGIN = 'ci_synthetic_fixture_no_ads';
    public const MINIMUM_MEDIA_CENTS = ['google_ads' => 100000, 'meta_ads' => 70000];
    public const MAXIMUM_MEDIA_CENTS = 100000000;

    private const FIXTURES = [
        'google_ads' => [
            'impressions' => 1000,
            'clicks' => 40,
            'conversions' => 2,
            'action' => 'review_search_terms_only',
        ],
        'meta_ads' => [
            'impressions' => 2000,
            'clicks' => 60,
            'conversions' => 3,
            'action' => 'review_creative_audience_only',
        ],
    ];

    public static function build(array $snapshot, string $provider): array
    {
        if (!isset(self::FIXTURES[$provider])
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

        $channels = $snapshot['channels'] ?? null;
        if (!is_array($channels) || $channels === []
            || array_diff(array_keys($channels), array_keys(self::FIXTURES)) !== []
            || !array_key_exists($provider, $channels)
            || !is_array($channels[$provider])) {
            self::deny();
        }
        $channel = $channels[$provider];
        $budget = $channel['media_cents'] ?? null;
        $decision = $channel['decision_fingerprint'] ?? null;
        $account = $channel['account_fingerprint'] ?? null;
        if (!is_int($budget)
            || $budget < self::MINIMUM_MEDIA_CENTS[$provider]
            || $budget > self::MAXIMUM_MEDIA_CENTS
            || ($channel['activation_cents'] ?? null) !== 49000
            || ($channel['decision_state'] ?? null) !== 'internal_review_only'
            || ($channel['decision_reason'] ?? null) !== 'synthetic_gate_accepted_for_internal_review'
            || ($channel['connection_state'] ?? null) !== 'not_connected'
            || ($channel['campaign_state'] ?? null) !== 'not_created'
            || !self::isDigest($decision) || !self::isDigest($account)) {
            self::deny();
        }

        // This is the existing persisted F423 decision contract. The source
        // budget must remain bound to its exact company/order/briefing/channel.
        $expectedDecision = hash('sha256', implode("\0", [
            $company, $order, (string) $revision, $digest, $provider,
            (string) $budget, $account, $channel['decision_state'],
            $channel['decision_reason'],
        ]));
        if (!hash_equals($expectedDecision, $decision)) {
            self::deny();
        }

        $fixture = self::FIXTURES[$provider];
        $plan = [
            'schema' => self::SCHEMA,
            'company_id' => $company,
            'order_id' => $order,
            'order_revision' => $revision,
            'briefing_sha256' => $digest,
            'provider' => $provider,
            'diagnostic_version' => 1,
            'plan_version' => 1,
            'decision_fingerprint' => $decision,
            'metric_origin' => self::METRIC_ORIGIN,
            'sample_impressions' => $fixture['impressions'],
            'sample_clicks' => $fixture['clicks'],
            'sample_conversions' => $fixture['conversions'],
            'media_cents' => $budget,
            'proposed_action' => $fixture['action'],
            'plan_state' => 'awaiting_separate_approval',
            'operational_enabled' => false,
            'campaign_draft_created' => false,
            'billable' => false,
        ];
        $plan['plan_fingerprint'] = hash('sha256', implode("\0", [
            'f423-channel-plan-v1', $company, $order, (string) $revision,
            $digest, $provider, $decision, '1', '1', self::METRIC_ORIGIN,
            (string) $fixture['impressions'], (string) $fixture['clicks'],
            (string) $fixture['conversions'], (string) $budget,
            $fixture['action'], $plan['plan_state'],
        ]));

        return $plan;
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
        throw new InvalidArgumentException('Invalid synthetic channel plan source');
    }
}
