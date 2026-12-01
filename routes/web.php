<?php

use App\Http\Controllers\Api\TntApiController;
use App\Http\Controllers\TntController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TntController::class, 'dashboard'])->name('tnt.dashboard');
Route::get('/dispatch', [TntController::class, 'dispatch'])->name('tnt.dispatch');
Route::post('/dispatch/import', [TntController::class, 'importDispatch'])
    ->middleware('throttle:30,1')
    ->name('tnt.dispatch.import');
Route::post('/dispatch/shift', [TntController::class, 'shiftDispatch'])
    ->middleware('throttle:30,1')
    ->name('tnt.dispatch.shift');
Route::post('/dispatch/{dispatchId}/verify', [TntController::class, 'verifyDispatch'])
    ->where('dispatchId', '[A-Za-z0-9_-]{1,64}')
    ->name('tnt.dispatch.verify');
Route::post('/dispatch/{dispatchId}/update-fy', [TntController::class, 'updateDispatchFy'])
    ->where('dispatchId', '[A-Za-z0-9_-]{1,64}')
    ->name('tnt.dispatch.update-fy');
Route::post('/dispatch/{dispatchId}/cases-action', [TntController::class, 'dispatchCasesAction'])
    ->where('dispatchId', '[A-Za-z0-9_-]{1,64}')
    ->name('tnt.dispatch.cases-action');
Route::post('/dispatch/{dispatchId}/send-web', [TntController::class, 'sendDispatchWeb'])
    ->where('dispatchId', '[A-Za-z0-9_-]{1,64}')
    ->middleware('throttle:30,1')
    ->name('tnt.dispatch.send-web');
Route::get('/dispatch/xml', [TntController::class, 'exportXml'])
    ->middleware('throttle:60,1')
    ->name('tnt.dispatch.xml');

Route::get('/cases', [TntController::class, 'cases'])->name('tnt.cases');
Route::post('/cases/action', [TntController::class, 'casesAction'])->name('tnt.cases.action');

Route::get('/masters', [TntController::class, 'masters'])->name('tnt.masters');
Route::post('/masters/sync', [TntController::class, 'syncMasters'])
    ->middleware('throttle:30,1')
    ->name('tnt.masters.sync');

Route::post('/printer/print', [TntController::class, 'queueBarcodePrint'])->name('tnt.printer.print');

Route::get('/reports/dispatch', [TntController::class, 'dispatchReport'])->name('tnt.reports.dispatch');
Route::get('/reports/wastage', [TntController::class, 'wastageReport'])->name('tnt.reports.wastage');
Route::post('/reports/wastage', [TntController::class, 'storeWastage'])->name('tnt.reports.wastage.store');
Route::get('/settings', [TntController::class, 'settings'])->name('tnt.settings');
Route::post('/settings', [TntController::class, 'saveSettings'])->name('tnt.settings.save');
Route::get('/export/{type}/csv', [TntController::class, 'exportCsv'])
    ->whereIn('type', ['cases', 'dispatch-report', 'wastage-report', 'masters'])
    ->middleware('throttle:60,1')
    ->name('tnt.export.csv');
Route::get('/export/{type}/json', [TntController::class, 'exportJson'])
    ->whereIn('type', ['cases', 'dispatch-report', 'wastage-report', 'masters'])
    ->middleware('throttle:60,1')
    ->name('tnt.export.json');

// REST API endpoints for fetching & exporting data
Route::prefix('api/v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/masters', [TntApiController::class, 'masters'])->name('api.v1.masters');
    Route::post('/masters/sync', [TntApiController::class, 'syncMasters'])->name('api.v1.masters.sync');
    Route::get('/dispatches', [TntApiController::class, 'dispatches'])->name('api.v1.dispatches');
    Route::post('/dispatches/import', [TntApiController::class, 'importDispatch'])->name('api.v1.dispatches.import');
    Route::get('/cases', [TntApiController::class, 'cases'])->name('api.v1.cases');
    Route::get('/export/{type}', [TntApiController::class, 'export'])
        ->whereIn('type', ['masters', 'dispatches', 'dispatch-report', 'cases', 'wastage', 'wastage-report'])
        ->name('api.v1.export');
});
