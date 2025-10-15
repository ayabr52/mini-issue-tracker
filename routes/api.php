<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\Api\ProjectController as ProjectController;
use App\Http\Controllers\Api\CommentController as ControllersCommentController;
use App\Http\Controllers\Api\LabelController as ControllersLabelController;
use App\Http\Controllers\Api\UserController as ControllersUserController;
use App\Http\Controllers\Api\ReportController;

Route::apiResource('issues', IssueController::class);
Route::apiResource('projects', ProjectController::class);
Route::apiResource('users', ControllersUserController::class);
Route::apiResource('comments', ControllersCommentController::class);
Route::apiResource('labels', ControllersLabelController::class);



// --------------   Report Routes --------------
Route::get('reports/open-issues/{project}', [ReportController::class, 'openIssuesByProject']);
Route::get('reports/issues-with-comments', [ReportController::class, 'issuesWithCommentCount']);
Route::get('reports/completed-issues-per-user', [ReportController::class, 'completedIssuesPerUser']);


Route::get('/hello', function () {
    return response()->json(['message' => 'API is alive']);
});
