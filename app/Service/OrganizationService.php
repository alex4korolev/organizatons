<?php

namespace App\Service;

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Building;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrganizationService
{
    /**
     * @param int $buildingId
     * @return Collection
     */
    public function getOrganizationsInBuilding(int $buildingId): Collection
    {
        $organizations = Organization::where('building_id', $buildingId)
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $organizations;
    }

    /**
     * @param int $activityId
     * @return Collection
     */
    public function getOrganizationsByActivity(int $activityId): Collection
    {
        $organizations = Organization::whereHas('activities', function($query) use ($activityId) {
                $query->where('activity_id', $activityId);
            })
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $organizations;
    }

    /**
     * @param float $radius
     * @param float $latitude
     * @param float $longitude
     * @return Collection
     */
    public function searchOrganizationsInRadius(float $radius, float $latitude, float $longitude): Collection
    {
        $searchResult = Organization::select(
                'organizations.id',
                DB::raw('
                    (6371 * ACOS(
                        COS(RADIANS(' .  $latitude . ')) * COS(RADIANS(latitude)) * COS(RADIANS(longitude) - RADIANS(' .  $longitude . ')) +
                        SIN(RADIANS(' .  $latitude . ')) * SIN(RADIANS(latitude))
                    )) AS distance
                ')
            )
            ->join('buildings', 'buildings.id', '=', 'organizations.building_id')
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        $organizationIds = [];
        
        foreach ($searchResult as $organization) {
            $organizationIds[] = $organization->id;
        }

        $oranizations = Organization::whereIn('id', $organizationIds)
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $oranizations;
    }

    /**
     * @param float $minLatitude
     * @param float $maxLatitude
     * @param float $minLongitude
     * @param float $maxLongitude
     * @return Collection
     */
    public function searchOrganizationsInRectangle(float $minLatitude, float $maxLatitude, float $minLongitude, float $maxLongitude): Collection
    {
        $searchResult = Organization::select(
                'organizations.id',
            )
            ->join('buildings', 'buildings.id', '=', 'organizations.building_id')
            ->whereBetween('latitude', [$minLatitude, $maxLatitude])
            ->whereBetween('longitude', [$minLongitude, $maxLongitude])
            ->get();

        $organizationIds = [];

        foreach ($searchResult as $organization) {
            $organizationIds[] = $organization->id;
        }

        $oranizations = Organization::whereIn('id', $organizationIds)
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $oranizations;
    }

    /**
     * @param float $radius
     * @param float $latitude
     * @param float $longitude
     * @return Collection
     */
    public function searchBuildingsInRadius(float $radius, float $latitude, float $longitude): Collection
    {
        $searchResult = Building::select(
                'id',
                DB::raw('
                    (6371 * ACOS(
                        COS(RADIANS(' .  $latitude . ')) * COS(RADIANS(latitude)) * COS(RADIANS(longitude) - RADIANS(' .  $longitude . ')) +
                        SIN(RADIANS(' .  $latitude . ')) * SIN(RADIANS(latitude))
                    )) AS distance
                ')
            )
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        $buildingIds = [];

        foreach ($searchResult as $building) {
            $buildingIds[] = $building->id;
        }

        $buildings = Building::whereIn('id', $buildingIds)
            ->get();

        return $buildings;
    }

    /**
     * @param float $minLatitude
     * @param float $maxLatitude
     * @param float $minLongitude
     * @param float $maxLongitude
     * @return Collection
     */
    public function searchBuildingsInRectangle(float $minLatitude, float $maxLatitude, float $minLongitude, float $maxLongitude): Collection
    {
        $searchResult = Building::select(
                'id',
            )
            ->whereBetween('latitude', [$minLatitude, $maxLatitude])
            ->whereBetween('longitude', [$minLongitude, $maxLongitude])
            ->get();

        $buildingIds = [];

        foreach ($searchResult as $building) {
            $buildingIds[] = $building->id;
        }

        $buildings = Building::whereIn('id', $buildingIds)
            ->get();

        return $buildings;
    }
    /**
     * @param int $organizationId
     * @return Organization
     */
    public function getOrganizationById(int $organizationId): Organization
    {
        $organizations = Organization::find($organizationId)
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $organizations[0];
    }

    /**
     * @param int $activityId
     * @return Collection
     */
    public function searchOrganizationsByActivity(int $activityId): Collection
    {
        $activityIds = Activity::getChildrenActivityIds($activityId);
        $activityIds[] = $activityId;

        $organizations = Organization::whereHas('activities', function($query) use ($activityIds) {
                $query->whereIn('activity_id', $activityIds);
            })
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $organizations;
    }

    /**
     * @param string $name
     * @return Collection
     */
    public function searchOrganizationsByName(string $name): Collection
    {
        $organizations = Organization::where('name', 'like', '%' . $name . '%')
            ->with('building')
            ->with('phones')
            ->with('activities')
            ->get();

        return $organizations;
    }
}
