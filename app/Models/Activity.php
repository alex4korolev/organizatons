<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Activity extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityFactory> */
    use HasFactory;

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * @var array
     */
    protected $hidden = [
        'pivot',
    ];

    /**
     * @param int $activityId
     * @return array
     */
    public static function getChildrenActivityIds(int $activityId): array
    {
        $childrenActivities = Activity::where('parent_id', $activityId)
            ->get();
        $maxDepth = 3;
        $childrenActivitiesRecursive = self::buildLimitedTree($childrenActivities, $maxDepth);
        $childrenActivitiesIds = self::getChildrenActivityIdsRecursive($childrenActivitiesRecursive, $maxDepth);

        return $childrenActivitiesIds;

    }

    /**
     * @param Collection $activities
     * @param int $maxDepth
     * @param int $currentDepth
     * @param array $activityIds
     * @return array
     */
    protected static function getChildrenActivityIdsRecursive(Collection $activities, int $maxDepth, int $currentDepth = 0, $activityIds = []): array
    {
        if ($currentDepth >= $maxDepth) {
            return $activityIds;
        }

        foreach ($activities as $activity) {
            if ($activity->children_limited->count()) {
                $activityIds = array_merge($activityIds, self::getChildrenActivityIdsRecursive($activity->children_limited, $maxDepth, $currentDepth + 1, $activityIds));
            }

            $activityIds[] = $activity->id;
        }

        return $activityIds;
    }

    /**
     * @param Collection $activities
     * @param int $maxDepth
     * @param int $currentDepth
     * @return Collection
     */
    protected static function buildLimitedTree(Collection $activities, int $maxDepth, int $currentDepth = 0): Collection
    {
        if ($currentDepth >= $maxDepth) {
            return collect();
        }

        $result = collect();

        foreach ($activities as $activity) {
            $activity->children_limited = self::buildLimitedTree($activity->children, $maxDepth, $currentDepth + 1);
            $result->push($activity);
        }

        return $result;
    }

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Activity::class, 'parent_id');
    }
}
