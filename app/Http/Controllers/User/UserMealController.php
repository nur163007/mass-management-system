<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meal;
use Illuminate\Support\Facades\DB;

class UserMealController extends Controller
{
    public function index(Request $request = null){
        $request = $request ?: request();
        $id = session()->get('member_id');
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        // Default to the current month when nothing is selected; allow an explicit "All Months" (empty) choice.
        $month = $request->has('month') ? $request->input('month') : date('F');
        if (!in_array($month, $months, true)) {
            $month = null;
        }

        $mealsQuery = DB::table('meals')
            ->where('members_id', $id);

        if (!empty($month)) {
            $mealsQuery->where(function ($query) use ($month) {
                $query->where('month', $month)
                    ->orWhereRaw("DATE_FORMAT(date, '%M') = ?", [$month]);
            });
        }

        $meals = (clone $mealsQuery)
            ->select(
                'members_id',
                'month',
                DB::raw('SUM(breakfast + lunch + dinner) as total_meal'),
                DB::raw('MAX(date) as latest_date')
            )
            ->groupBy('members_id', 'month')
            ->orderByRaw('MAX(date) DESC')
            ->get();

        $allMeals = $mealsQuery->get();

        return view('userpanel.meal.user_meal', compact('meals', 'allMeals', 'month', 'months'));
    }

    public function addMeal(){
    	return view('userpanel.meal.add_meal');
    }

    public function storeMeal(Request $request){
        $this->validate($request, [
            'date' => 'required|date',
            'breakfast' => 'nullable|numeric|min:0|max:10.5',
            'lunch' => 'nullable|numeric|min:0|max:10.5',
            'dinner' => 'nullable|numeric|min:0|max:10.5',
        ]);

        $hasAnyMeal = ($request->breakfast !== null && $request->breakfast !== '')
            || ($request->lunch !== null && $request->lunch !== '')
            || ($request->dinner !== null && $request->dinner !== '');

        if (!$hasAnyMeal) {
            return response()->json('empty_meal');
        }

        $memberId = session()->get('member_id');
        $month = date('F', strtotime($request->date));
        $convert_date = date('Y-m-d', strtotime($request->date));

        $alreadyExists = Meal::where('members_id', $memberId)
            ->where('date', $convert_date)
            ->exists();

        if ($alreadyExists) {
            return response()->json('error');
        }

        $meals = new Meal();
        $meals->members_id = $memberId;
        $meals->date = $convert_date;
        $meals->month = $month;
        $meals->breakfast = ($request->breakfast !== null && $request->breakfast !== '') ? (float) $request->breakfast : 0;
        $meals->lunch = ($request->lunch !== null && $request->lunch !== '') ? (float) $request->lunch : 0;
        $meals->dinner = ($request->dinner !== null && $request->dinner !== '') ? (float) $request->dinner : 0;
        $meals->total_meal_count = $meals->calculateTotalMealCount();
        $meals->status = "0";

        if ($meals->save()) {
            return response()->json('success');
        }

        return response()->json('error');
    }

    public function pendingMeal(){
        return redirect()->route('user.viewMeal');
    }

    public function editMeal($id){
        $meal = Meal::where('id', $id)
            ->where('members_id', session()->get('member_id'))
            ->where('status', '0')
            ->first();

        if (!$meal) {
            return redirect()->route('user.viewMeal')->with('error', 'Meal not found or already approved.');
        }

        return view('userpanel.meal.edit_meal', compact('meal'));
    }

    public function updateMeal(Request $request){
        $this->validate($request, [
            'id' => 'required',
            'date' => 'required|date',
            'breakfast' => 'nullable|numeric|min:0|max:10.5',
            'lunch' => 'nullable|numeric|min:0|max:10.5',
            'dinner' => 'nullable|numeric|min:0|max:10.5',
        ]);

        $hasAnyMeal = ($request->breakfast !== null && $request->breakfast !== '')
            || ($request->lunch !== null && $request->lunch !== '')
            || ($request->dinner !== null && $request->dinner !== '');

        if (!$hasAnyMeal) {
            return response()->json('empty_meal');
        }

        $memberId = session()->get('member_id');
        $meal = Meal::where('id', $request->id)
            ->where('members_id', $memberId)
            ->where('status', '0')
            ->first();

        if (!$meal) {
            return response()->json('not_allowed');
        }

        $month = date('F', strtotime($request->date));
        $convert_date = date('Y-m-d', strtotime($request->date));

        $duplicate = Meal::where('members_id', $memberId)
            ->where('date', $convert_date)
            ->where('id', '!=', $meal->id)
            ->exists();

        if ($duplicate) {
            return response()->json('error');
        }

        $meal->date = $convert_date;
        $meal->month = $month;
        $meal->breakfast = ($request->breakfast !== null && $request->breakfast !== '') ? (float) $request->breakfast : 0;
        $meal->lunch = ($request->lunch !== null && $request->lunch !== '') ? (float) $request->lunch : 0;
        $meal->dinner = ($request->dinner !== null && $request->dinner !== '') ? (float) $request->dinner : 0;
        $meal->total_meal_count = $meal->calculateTotalMealCount();

        if ($meal->save()) {
            return response()->json('success');
        }

        return response()->json('error');
    }

    public function detailsMeal($id,$month){
        $memberId = session()->get('member_id') ?: $id;
        $meals = DB::table('meals')
            ->join('members', 'meals.members_id', 'members.id')
            ->select('meals.*')
            ->where('members.id', $memberId)
            ->where('meals.month', $month)
            ->orderBy('meals.date', 'desc')
            ->get();

        return view('userpanel.meal.details_meal', compact('meals', 'month'));
    }

}
