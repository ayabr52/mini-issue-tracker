<?php

namespace App\Http\Controllers\Api;

use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Issue;
use App\ValueObjects\DueWindow;
use Illuminate\Support\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use Illuminate\Support\Facades\Log;

class IssueController extends Controller
{
    public function index()
    {
        return Issue::with(['project', 'reporter', 'assignee', 'labels'])->get();
    }


    public function issueWithCountComment()
{
    return Issue::withCount('comments')->get();
}

// Create Issuespublic function store(Request $request)
public function store(Request $request){
    try {
        // 🧾 استقبال البيانات
        $payload = is_array($request->all()) && array_is_list($request->all())
            ? $request->all()
            : [$request->all()];

        Log::info('📥 Payload received', ['count' => count($payload)]);

        // 🧠 معالجة كل عنصر داخل الـ payload
        $issues = collect($payload)->map(function ($data, $index) {
            try {
                Log::info("🔍 Validating issue #{$index}");

                $validated = validator($data, [
                    'title' => 'required|string|max:255',
                    'code' => 'required|string|max:50|unique:issues,code',
                    'project_id' => 'required|exists:projects,id',
                    'reporter_id' => 'required|exists:users,id',
                    'assignee_id' => 'nullable|exists:users,id',
                    'priority' => 'required|in:low,medium,high',
                    'status' => 'required|in:open,in_progress,closed',
                    'due_window' => 'nullable|array',
                    'due_window.start' => 'nullable|date',
                    'due_window.end' => 'nullable|date',
                    'label_ids' => 'nullable|array',
                    'label_ids.*' => 'exists:labels,id',
                ])->validate();

                // ✅ إنشاء داخل transaction
                return DB::transaction(function () use ($validated, $data, $index) {
                    if (isset($data['due_window'])) {
                        $validated['due_window'] = new DueWindow(
                            Carbon::parse($data['due_window']['start'] ?? null),
                            Carbon::parse($data['due_window']['end'] ?? null)
                        );
                    }

                    Log::debug("🛠️ Creating issue #{$index}", ['data' => $validated]);

                    $issue = Issue::create($validated);

                    Log::info("✅ Issue #{$index} created", ['id' => $issue->id]);

                    $issue->labels()->sync($data['label_ids'] ?? []);


                    Comment::create([
    'issue_id' => $issue->id,
    'user_id' => $validated['reporter_id'],
    'body' => "تم إنشاء المشكلة '{$issue->title}' ذات أولوية {$issue->priority} بواسطة المستخدم رقم {$validated['reporter_id']}",

]);

Log::info('📝 Comment created for issue #' . $issue->id);

                    return $issue->load('labels', 'assignee');
                });

            } catch (\Throwable $e) {
                Log::error("❌ Failed to create issue #{$index}: " . $e->getMessage());
                return null;
            }
        });

        // 🧾 فلترة النتائج الناجحة فقط
        $createdIssues = $issues->filter(fn($issue) => $issue && $issue->id)->values();

        Log::info('📦 Total issues created: ' . $createdIssues->count());

        return response()->json($createdIssues, 201);

    } catch (ValidationException $e) {
        Log::warning('⚠️ Validation failed', ['errors' => $e->errors()]);
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Throwable $e) {
        Log::critical('🔥 Unexpected server error: ' . $e->getMessage());
        return response()->json([
            'message' => 'Server error',
            'error' => $e->getMessage()
        ], 500);
    }
}




}
