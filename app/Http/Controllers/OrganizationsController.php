<?php

namespace App\Http\Controllers;

use App\Service\OrganizationService;
use App\Http\Resources\BuildingResource;
use App\Http\Resources\OrganizationResource;
use App\Http\Requests\SearchOrganizationsInRadiusRequest;
use App\Http\Requests\SearchOrganizationsInRectangleRequest;
use App\Http\Requests\SearchBuildingsInRadiusRequest;
use App\Http\Requests\SearchBuildingsInRectangleRequest;
use App\Http\Requests\SearchOrganizationsByNameRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Throwable;

/**
 * @OA\Info(
 *     version="1.0",
 *     title="Test task API",
 * )*
 * 
 * @OA\SecurityScheme(
 *     type="apiKey",
 *     name="X-API-KEY",
 *     in="header",
 *     securityScheme="Auth"
 * )
 * 
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     title="Error response",
 *     @OA\Property(
 *         property="message",
 *         type="string",
 *         description="Error message"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="Organization",
 *     @OA\Property(
 *         property="id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *     ),
 *     @OA\Property(
 *         property="building_id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="building",
 *         ref="#/components/schemas/Building"
 *     ),
 *     @OA\Property(
 *         property="phones",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Phone")
 *     ),
 *     @OA\Property(
 *         property="activities",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Activity")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="Building",
 *     @OA\Property(
 *         property="id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="address",
 *         type="string",
 *     ),
 *     @OA\Property(
 *         property="latitude",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="longitude",
 *         type="number",
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="Phone",
 *     @OA\Property(
 *         property="id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="organization_id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="phone",
 *         type="string",
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="Activity",
 *     @OA\Property(
 *         property="id",
 *         type="number",
 *     ),
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *     ),
 *     @OA\Property(
 *         property="parent_id",
 *         type="number",
 *     )
 * )
 */
class OrganizationsController
{
    /**
     * @var OrganizationsService
     */
    protected $organizationService;

    /**
     * @param OrganizationService $organizationService
     */
    public function __construct(OrganizationService $organizationService)
    {
        $this->organizationService = $organizationService;
    }

    /**
     * @OA\Get(
     *     path="/api/organizations_in_building/{buildingId}",
     *     summary="Список всех организаций находящихся в конкретном здании",
     *     @OA\Parameter(
     *         name="buildingId",
     *         in="path",
     *         description="ID здания",
     *         required=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     * 
     * @param int $buildingId
     * @return JsonResource
     */
    public function getOrganizationsInBuilding(int $buildingId): JsonResource|JsonResponse
    {
        try {
            $organizations = $this->organizationService->getOrganizationsInBuilding($buildingId);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/organizations_by_activity/{activityId}",
     *     summary="Список всех организаций, которые относятся к указанному виду деятельности",
     *     @OA\Parameter(
     *         name="activityId",
     *         in="path",
     *         description="ID деятельности",
     *         required=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     * 
     * @param int $activityId
     * @return JsonResource
     */
    public function getOrganizationsByActivity(int $activityId): JsonResource|JsonResponse
    {
        try {
            $organizations = $this->organizationService->getOrganizationsByActivity($activityId);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_organizations_in_radius",
     *     summary="Список организаций, которые находятся в заданном радиусе",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             ref="#/components/schemas/SearchOrganizationsInRadiusRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="SearchOrganizationsInRadiusRequest",
     *     required={"radius", "latitude", "longitude"},
     *     @OA\Property(property="radius", description="Радиус", type="number"),
     *     @OA\Property(property="latitude", description="Широта", type="number"),
     *     @OA\Property(property="longitude", description="Долгота", type="number")
     * )
     *
     * @param SearchOrganizationsInRadiusRequest $request
     * @return JsonResource
     */
    public function searchOrganizationsInRadius(SearchOrganizationsInRadiusRequest $request): JsonResource|JsonResponse
    {
        $data = $request->validated();

        try {
            $organizations = $this->organizationService->searchOrganizationsInRadius($data['radius'], $data['latitude'], $data['longitude']);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_organizations_in_rectangle",
     *     summary="Список организаций, которые находятся в прямоугольной области",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             ref="#/components/schemas/SearchOrganizationsInRectangleRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="SearchOrganizationsInRectangleRequest",
     *     required={"min_latitude", "max_latitude", "min_longitude", "max_longitude"},
     *     @OA\Property(property="min_latitude", description="Минимальная широта", type="number"),
     *     @OA\Property(property="max_latitude", description="Максимальная Широта", type="number"),
     *     @OA\Property(property="min_longitude", description="Минимальная долгота", type="number"),
     *     @OA\Property(property="max_longitude", description="Максимальная долгота", type="number")
     * )
     *
     * @param SearchOrganizationsInRectangleRequest $request
     * @return JsonResource
     */
    public function searchOrganizationsInRectangle(SearchOrganizationsInRectangleRequest $request): JsonResource|JsonResponse
    {
        $data = $request->validated();

        try {
            $organizations = $this->organizationService->searchOrganizationsInRectangle($data['min_latitude'], $data['max_latitude'], $data['min_longitude'], $data['max_longitude']);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_buildings_in_radius",
     *     summary="Список зданий, которые находятся в заданном радиусе",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             ref="#/components/schemas/SearchBuildingsInRadiusRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список зданий",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Building"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="SearchBuildingsInRadiusRequest",
     *     required={"radius", "latitude", "longitude"},
     *     @OA\Property(property="radius", description="Радиус", type="number"),
     *     @OA\Property(property="latitude", description="Широта", type="number"),
     *     @OA\Property(property="longitude", description="Долгота", type="number")
     * )
     *
     * @param SearchBuildingsInRadiusRequest $request
     * @return JsonResource
     */
    public function searchBuildingsInRadius(SearchBuildingsInRadiusRequest $request): JsonResource|JsonResponse
    {
        $data = $request->validated();

        try {
            $buildings = $this->organizationService->searchBuildingsInRadius($data['radius'], $data['latitude'], $data['longitude']);

            return BuildingResource::collection($buildings);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_buildings_in_rectangle",
     *     summary="Список зданий, которые находятся в прямоугольной области",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             ref="#/components/schemas/SearchBuildingsInRectangleRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список зданий",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Building"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="SearchBuildingsInRectangleRequest",
     *     required={"min_latitude", "max_latitude", "min_longitude", "max_longitude"},
     *     @OA\Property(property="min_latitude", description="Минимальная широта", type="number"),
     *     @OA\Property(property="max_latitude", description="Максимальная Широта", type="number"),
     *     @OA\Property(property="min_longitude", description="Минимальная долгота", type="number"),
     *     @OA\Property(property="max_longitude", description="Максимальная долгота", type="number")
     * )
     *
     * @param SearchBuildingsInRectangleRequest $request
     * @return JsonResource
     */
    public function searchBuildingsInRectangle(SearchBuildingsInRectangleRequest $request): JsonResource|JsonResponse
    {
        $data = $request->validated();

        try {
            $buildings = $this->organizationService->searchBuildingsInRectangle($data['min_latitude'], $data['max_latitude'], $data['min_longitude'], $data['max_longitude']);

            return BuildingResource::collection($buildings);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/organization/{organizationId}",
     *     summary="Вывод информации об организации по её идентификатору",
     *     @OA\Parameter(
     *         name="organizationId",
     *         in="path",
     *         description="ID организации",
     *         required=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Организация",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object", ref="#/components/schemas/Organization")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     * 
     * @param int $organizationId
     * @return JsonResource|JsonResponse
     */
    public function getOrganizationById(int $organizationId): JsonResource|JsonResponse
    {
        try {
            $organization = $this->organizationService->getOrganizationById($organizationId);

            return new OrganizationResource($organization);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_organizations_by_activity/{activityId}",
     *     summary="Искать организации по виду деятельности",
     *     @OA\Parameter(
     *         name="activityId",
     *         in="path",
     *         description="ID деятельности",
     *         required=true,
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @param int $activityId
     * @return JsonResource
     */
    public function searchOrganizationsByActivity(int $activityId): JsonResource|JsonResponse
    {
        try {
            $organizations = $this->organizationService->searchOrganizationsByActivity($activityId);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/search_organizations_by_name",
     *     summary="Поиск организации по названию",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             ref="#/components/schemas/SearchOrganizationsByNameRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список организаций",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Organization"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Failed operation",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/ErrorResponse"
     *         )
     *     )
     * )
     *
     * @OA\Schema(
     *     schema="SearchOrganizationsByNameRequest",
     *     required={"name"},
     *     @OA\Property(property="name", description="Название оргагизации", type="string")
     * )
     *
     * @param SearchOrganizationsByNameRequest $request
     * @return JsonResource
     */
    public function searchOrganizationsByName(SearchOrganizationsByNameRequest $request): JsonResource|JsonResponse
    {
        $data = $request->validated();

        try {
            $organizations = $this->organizationService->searchOrganizationsByName($data['name']);

            return OrganizationResource::collection($organizations);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error : ' . $e->getMessage()], 500);
        }
    }
}
