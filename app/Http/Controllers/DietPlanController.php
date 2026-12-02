<?php

namespace App\Http\Controllers;

use App\Models\MealLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DietPlanController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $goal = $user->getOrCreateGoal();
        $today = Carbon::today();
        $meals = MealLog::where('user_id', $user->id)
            ->whereDate('consumed_at', $today)
            ->orderBy('consumed_at')
            ->get();

        $consumed = [
            'calories' => (float) $meals->sum('calories'),
            'protein' => (float) $meals->sum('protein'),
            'carbohydrates' => (float) $meals->sum('carbohydrates'),
            'fat' => (float) $meals->sum('fat'),
        ];

        $remaining = [
            'calories' => max(0, $goal->calorie_goal - $consumed['calories']),
            'protein' => max(0, $goal->protein_goal - $consumed['protein']),
            'carbohydrates' => max(0, $goal->carbohydrates_goal - $consumed['carbohydrates']),
            'fat' => max(0, $goal->fat_goal - $consumed['fat']),
        ];

        $mealTargets = [
            'Sarapan' => round($goal->calorie_goal * 0.25),
            'Makan siang' => round($goal->calorie_goal * 0.35),
            'Camilan' => round($goal->calorie_goal * 0.10),
            'Makan malam' => round($goal->calorie_goal * 0.30),
        ];

        return view('diet.index', compact('goal', 'meals', 'consumed', 'remaining', 'mealTargets'));
    }
}
