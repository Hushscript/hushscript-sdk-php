<?php

declare(strict_types=1);

namespace Hushscript\Format;

use Hushscript\Utterance;

/**
 * Re-cuts utterances into readable cues (spec 6.2): lines broken as the script allows, two lines to
 * a cue, the utterance span split by character share and every cue, the last of an utterance
 * included, capped at 7000 ms. Lengths count UTF-16 code units, as the app's do, not code points.
 */
final class Captions
{
    public const MAX_CUE_MS = 7000;

    private function __construct()
    {
    }

    /**
     * @param  list<Utterance>  $utterances
     * @return list<Cue>
     */
    public static function segment(array $utterances): array
    {
        $out = [];
        foreach ($utterances as $utterance) {
            $span = max(0, $utterance->endMs - $utterance->startMs);
            $chunks = self::wrap($utterance->text, $span);
            $total = array_sum(array_map(Time::length(...), $chunks));
            $total = $total === 0 ? 1 : $total;
            $accumulated = 0;
            $last = count($chunks) - 1;
            foreach ($chunks as $index => $text) {
                $start = $utterance->startMs + Time::round($span * $accumulated / $total);
                $accumulated += max(1, Time::length($text));
                $end = $index === $last ? $utterance->endMs : $utterance->startMs + Time::round($span * $accumulated / $total);
                $end = min($end, $start + self::MAX_CUE_MS);
                $out[] = new Cue($start, max($end, $start), $utterance->speakerName, $text);
            }
        }

        return $out;
    }

    /**
     * @param  list<Utterance>  $utterances
     * @return list<Cue>
     */
    public static function utteranceCues(array $utterances): array
    {
        return array_map(static fn (Utterance $u): Cue => new Cue($u->startMs, $u->endMs, $u->speakerName, $u->text), $utterances);
    }

    /** @return non-empty-list<string> the cue texts of an utterance spoken over `$spanMs` */
    public static function wrap(string $text, int $spanMs): array
    {
        return CaptionLines::wrap($text, $spanMs);
    }
}
