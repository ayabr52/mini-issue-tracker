<?php

namespace App\Http\Controllers\Api;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{

// Show open issues by project
    public function openIssuesByProject($projectId)
{
    return Issue::openByProject($projectId)
        ->with(['labels', 'assignee'])
        ->get();
}


// Show issues with comment count
public function issuesWithCommentCount()
{
    return Issue::withCount('comments')
        ->with(['labels', 'assignee'])
        ->get();
}


// Show completed issues per user
public function completedIssuesPerUser()
{
  User::withCount([
    'reportedIssues as completed_issues_count' => fn($q) => $q->where('status', 'closed')
])->get();


}

}
