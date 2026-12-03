<?php

namespace App\Http\Controllers;

use App\Models\MealLog;
use App\Services\AIServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssistantController extends Controller
{
    protected AIServiceInterface $aiService;

    public function __construct(AIServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index(): View
    {
        $user = Auth::user();
        $goal = $user->getOrCreateGoal();
        $isAiConfigured = $this->aiService->isConfigured();
        $isDemoMode = (bool) config('services.nutriscan_ai.demo_mode', true);

        return view('assistant.index', compact('user', 'goal', 'isAiConfigured', 'isDemoMode'));
    }

    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:20'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ], [
            'messages.required' => 'Pesan percakapan tidak boleh kosong.',
            'messages.*.content.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $user = Auth::user();
        $goal = $user->getOrCreateGoal();
        $today = Carbon::today();
        $historyStart = $today->copy()->subDays(6)->startOfDay();
        $logs = MealLog::with('food:id,name')
            ->where('user_id', $user->id)
            ->whereBetween('consumed_at', [$historyStart, $today->copy()->endOfDay()])
            ->orderBy('consumed_at')
            ->get();
        $todayLogs = $logs->filter(
            fn (MealLog $log): bool => $log->consumed_at->isSameDay($today)
        );
        $dailyHistory = $logs->groupBy(
            fn (MealLog $log): string => $log->consumed_at->toDateString()
        )->map(fn ($dayLogs, string $date): array => [
            'date' => $date,
            'calories_kcal' => round($dayLogs->sum('calories'), 1),
            'protein_g' => round($dayLogs->sum('protein'), 1),
            'carbohydrates_g' => round($dayLogs->sum('carbohydrates'), 1),
            'fat_g' => round($dayLogs->sum('fat'), 1),
        ])->values()->all();

        $userContext = [
            'user' => ['name' => $user->name],
            'goals' => [
                'calories_kcal' => $goal->calorie_goal,
                'protein_g' => $goal->protein_goal,
                'carbohydrates_g' => $goal->carbohydrates_goal,
                'fat_g' => $goal->fat_goal,
                'dietary_preferences' => $goal->dietary_preferences,
            ],
            'today' => [
                'date' => $today->toDateString(),
                'totals' => [
                    'calories_kcal' => round($todayLogs->sum('calories'), 1),
                    'protein_g' => round($todayLogs->sum('protein'), 1),
                    'carbohydrates_g' => round($todayLogs->sum('carbohydrates'), 1),
                    'fat_g' => round($todayLogs->sum('fat'), 1),
                    'fiber_g' => round($todayLogs->sum('fiber'), 1),
                ],
                'meal_logs' => $todayLogs->map(fn (MealLog $log): array => [
                    'meal_type' => $log->meal_type,
                    'food_name' => $log->display_name,
                    'portion_grams' => $log->portion_grams,
                    'calories_kcal' => $log->calories,
                    'protein_g' => $log->protein,
                    'carbohydrates_g' => $log->carbohydrates,
                    'fat_g' => $log->fat,
                ])->values()->all(),
            ],
            'history_7_days' => $dailyHistory,
            'scans' => [
                'total_count' => $user->foodScans()->count(),
                'recent' => $user->foodScans()
                    ->withExists('mealLogs')
                    ->latest()
                    ->take(3)
                    ->get(['id', 'identified_food_name', 'estimated_portion_grams', 'confidence', 'status', 'created_at'])
                    ->map(fn ($scan): array => [
                        'food_name' => $scan->identified_food_name,
                        'estimated_portion_grams' => $scan->estimated_portion_grams,
                        'confidence' => $scan->confidence,
                        'status' => $scan->status,
                        'saved_to_diary' => $scan->meal_logs_exists,
                        'scanned_at' => $scan->created_at->toDateTimeString(),
                    ])->all(),
            ],
            'features' => [
                'dashboard' => route('dashboard'),
                'food_database' => route('foods.index'),
                'food_scanner' => route('scanner.index'),
                'food_diary' => route('diary.index'),
                'nutrition_history' => route('history.index'),
                'diet_plan' => route('diet.index'),
                'profile_and_goals' => route('profile.index'),
            ],
        ];

        $response = $this->aiService->askNutritionAssistant($request->input('messages'), $userContext);

        return response()->json($response);
    }
}
