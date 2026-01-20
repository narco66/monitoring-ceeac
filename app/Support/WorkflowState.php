<?php

namespace App\Support;

class WorkflowState
{
    public const DRAFT = 'S0';
    public const SUBMITTED = 'S1';
    public const IN_REVIEW = 'S2';
    public const VALIDATED = 'S3';
    public const LOCKED = 'S4';
    public const RECTIFICATION_REQUESTED = 'S5';
    public const RECTIFIED = 'S6';

    private const LEGACY_MAP = [
        'BROUILLON' => self::DRAFT,
        'SOUMIS' => self::SUBMITTED,
        'EN_REVUE' => self::IN_REVIEW,
        'VALIDE' => self::VALIDATED,
        'VERROUILLE' => self::LOCKED,
        'RECTIFIE' => self::RECTIFIED,
    ];

    private const LABELS = [
        self::DRAFT => 'Brouillon',
        self::SUBMITTED => 'Soumis',
        self::IN_REVIEW => 'En revue',
        self::VALIDATED => 'Valide',
        self::LOCKED => 'Verrouille (Audit)',
        self::RECTIFICATION_REQUESTED => 'Rectification demandee',
        self::RECTIFIED => 'Rectifie (Avenant)',
    ];

    private const TRANSITIONS = [
        self::DRAFT => [self::SUBMITTED],
        self::SUBMITTED => [self::IN_REVIEW, self::RECTIFICATION_REQUESTED],
        self::IN_REVIEW => [self::VALIDATED, self::RECTIFICATION_REQUESTED],
        self::VALIDATED => [self::LOCKED, self::RECTIFICATION_REQUESTED],
        self::LOCKED => [self::RECTIFICATION_REQUESTED],
        self::RECTIFICATION_REQUESTED => [self::RECTIFIED],
        self::RECTIFIED => [self::LOCKED],
    ];

    public static function normalize(?string $state): string
    {
        if (!$state) {
            return self::DRAFT;
        }

        if (isset(self::LEGACY_MAP[$state])) {
            return self::LEGACY_MAP[$state];
        }

        if (isset(self::LABELS[$state])) {
            return $state;
        }

        return self::DRAFT;
    }

    public static function label(string $state): string
    {
        $state = self::normalize($state);

        return self::LABELS[$state] ?? $state;
    }

    public static function canTransition(string $from, string $to): bool
    {
        $from = self::normalize($from);
        $to = self::normalize($to);

        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    public static function all(): array
    {
        return array_keys(self::LABELS);
    }
}
