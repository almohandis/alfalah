<?php

namespace App\Services;

use App\Models\Part;
use App\Models\ReviewPlan;
use App\Models\SavePlan;
use Illuminate\Support\Collection;

/**
 * Selects and orders the Quran portions (`parts`) a plan covers.
 *
 * `parts.rank` is the global Surah number (1-114) and `parts.id` is Quran order.
 */
class PlanParts
{
    private ?Collection $surahs = null;

    /**
     * Surah number => Arabic name, keys 1..114 in order.
     */
    public function surahs(): Collection
    {
        return $this->surahs ??= Part::query()
            ->orderBy('id')
            ->get(['rank', 'start_name'])
            ->unique('rank')
            ->mapWithKeys(fn (Part $part) => [(int) $part->rank => $part->start_name])
            ->sortKeys();
    }

    /**
     * Parts of a save plan in memorization order.
     * Forward: Quran order. Reverse: Surahs last to first, ayahs ascending within each Surah.
     */
    public function savePlanParts(SavePlan $plan): Collection
    {
        $query = Part::whereIn('juz', $plan->juzs->pluck('id'));

        if ($plan->direction) {
            return $query->orderBy('id')->get();
        }

        return $query->orderByDesc('rank')->orderBy('id')->get();
    }

    public function reviewPlanParts(ReviewPlan $plan): Collection
    {
        if ($plan->type === ReviewPlan::TYPE_SURAH) {
            return Part::whereIn('rank', $plan->surahNumbers())->orderBy('id')->get();
        }

        // Existing Juz-mode query, intentionally unchanged.
        return Part::whereIn('juz', $plan->juzs->pluck('id'))->get();
    }

    /**
     * Surah numbers that have parts inside the given Juz's and also parts outside them.
     *
     * @param  array<int>  $juzs
     * @return array<int>
     */
    public function incompleteSurahsForReverse(array $juzs): array
    {
        return Part::whereIn('rank', Part::whereIn('juz', $juzs)->select('rank'))
            ->whereNotIn('juz', $juzs)
            ->distinct()
            ->orderBy('rank')
            ->pluck('rank')
            ->map(fn ($rank) => (int) $rank)
            ->all();
    }

    /**
     * @param  array<int>  $juzs
     */
    public function firstJuzInPlanOrder(array $juzs, bool $direction): int
    {
        return (int) ($direction ? min($juzs) : max($juzs));
    }
}
