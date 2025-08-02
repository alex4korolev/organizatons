<?php

use App\Http\Controllers\OrganizationsController;
use Illuminate\Support\Facades\Route;

Route::get('/organizations_in_building/{buildingId}', [OrganizationsController::class, 'getOrganizationsInBuilding']);

Route::get('/organizations_by_activity/{activityId}', [OrganizationsController::class, 'getOrganizationsByActivity']);

Route::post('/search_organizations_in_radius', [OrganizationsController::class, 'searchOrganizationsInRadius']);

Route::post('/search_organizations_in_rectangle', [OrganizationsController::class, 'searchOrganizationsInRectangle']);

Route::post('/search_buildings_in_radius', [OrganizationsController::class, 'searchBuildingsInRadius']);

Route::post('/search_buildings_in_rectangle', [OrganizationsController::class, 'searchBuildingsInRectangle']);

Route::get('/organization/{organizationId}', [OrganizationsController::class, 'getOrganizationById']);

Route::get('/search_organizations_by_activity/{activityId}', [OrganizationsController::class, 'searchOrganizationsByActivity']);

Route::post('/search_organizations_by_name', [OrganizationsController::class, 'searchOrganizationsByName']);
