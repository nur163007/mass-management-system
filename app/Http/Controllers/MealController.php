<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Member;
use App\Services\EnhancedMealService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MealController extends Controller
{
    protected $mealService;

    public function __construct(EnhancedMealService $mealService)
    {
        $this->mealService = $mealService;
    }

    public function viewMeal(Request $request){
        $role = (int) session('role');
        $isManager = in_array($role, [1, 2], true);
        $currentMemberId = (int) session('member_id');

        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Default to the current month when nothing is selected.
        $month = $request->has('month') ? $request->input('month') : date('F');
        if (!in_array($month, $months, true)) {
            $month = date('F');
        }

        $currentYear = (int) date('Y');
        $year = (int) $request->input('year', $currentYear);
        if ($year < 2020 || $year > 2035) {
            $year = $currentYear;
        }

        $gridMonth = $month;
        $gridMonthNumber = array_search($gridMonth, $months, true) + 1;
        $startDate = sprintf('%04d-%02d-01', $year, $gridMonthNumber);
        $endDate = date('Y-m-t', strtotime($startDate));

        $dates = [];
        foreach (CarbonPeriod::create($startDate, $endDate) as $dt) {
            $dates[] = $dt->format('Y-m-d');
        }

        $activeMembers = Member::where('role_id', '!=', 1)
            ->where('status', 1)
            ->orderBy('id')
            ->get();

        $gridMealRows = DB::table('meals')
            ->select('members_id', 'date', 'breakfast', 'lunch', 'dinner', 'status')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $mealGrid = [];
        foreach ($gridMealRows as $row) {
            $dKey = Carbon::parse($row->date)->format('Y-m-d');
            if (!isset($mealGrid[$row->members_id][$dKey])) {
                $mealGrid[$row->members_id][$dKey] = [
                    'breakfast' => 0.0,
                    'lunch' => 0.0,
                    'dinner' => 0.0,
                    'status' => (int) $row->status,
                    'has_row' => true,
                ];
            }
            $mealGrid[$row->members_id][$dKey]['breakfast'] += (float) ($row->breakfast ?? 0);
            $mealGrid[$row->members_id][$dKey]['lunch'] += (float) ($row->lunch ?? 0);
            $mealGrid[$row->members_id][$dKey]['dinner'] += (float) ($row->dinner ?? 0);
            if ((int) $row->status === 0) {
                $mealGrid[$row->members_id][$dKey]['status'] = 0;
            }
        }

        $dbYears = DB::table('meals')
            ->selectRaw('DISTINCT YEAR(date) as y')
            ->whereNotNull('date')
            ->pluck('y')
            ->map(fn ($y) => (int) $y)
            ->all();
        $availableYears = array_values(array_unique(array_merge(
            [$currentYear - 1, $currentYear, $currentYear + 1, $year],
            $dbYears
        )));
        sort($availableYears);

        return view('admin.meal.viewMeal', compact(
            'month',
            'months',
            'gridMonth',
            'year',
            'availableYears',
            'dates',
            'activeMembers',
            'mealGrid',
            'isManager',
            'currentMemberId'
        ));
    }

    public function saveGridMeal(Request $request)
    {
        $role = (int) session('role');
        $isManager = in_array($role, [1, 2], true);
        $currentMemberId = (int) session('member_id');

        if (!in_array($role, [1, 2, 3], true) || $currentMemberId <= 0) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        $slotRule = [
            'nullable',
            'numeric',
            'min:0',
            'max:10.5',
            function ($attribute, $value, $fail) {
                if ($value !== null && $value !== '' && fmod((float) $value * 2, 1.0) !== 0.0) {
                    $fail("Meal count must be a whole number or end with .5 (e.g., 0, 0.5, 1, 2.5).");
                }
            },
        ];

        $validated = $request->validate([
            'entries' => 'required|array|min:1',
            'entries.*.member_id' => 'required|integer|exists:members,id',
            'entries.*.date' => 'required|date_format:Y-m-d',
            'entries.*.breakfast' => $slotRule,
            'entries.*.lunch' => $slotRule,
            'entries.*.dinner' => $slotRule,
        ]);

        // Role 3 members can only modify their own entries, and only while not approved.
        if (!$isManager) {
            foreach ($validated['entries'] as $entry) {
                if ((int) $entry['member_id'] !== $currentMemberId) {
                    return response()->json(['error' => 'You can only add or edit your own meals.'], 403);
                }
                $alreadyApproved = Meal::where('members_id', $currentMemberId)
                    ->whereDate('date', $entry['date'])
                    ->where('status', 1)
                    ->exists();
                if ($alreadyApproved) {
                    return response()->json(['error' => 'Approved meals cannot be edited.'], 422);
                }
            }
        }

        $affectedMonths = [];
        $targetStatus = $isManager ? '1' : '0';

        DB::transaction(function () use ($validated, $targetStatus, &$affectedMonths) {
            foreach ($validated['entries'] as $entry) {
                $member = Member::find($entry['member_id']);
                if (!$member || (int) $member->role_id === 1) {
                    continue;
                }

                $date = $entry['date'];
                $monthName = date('F', strtotime($date));
                $monthAbbr = date('M', strtotime($date));
                $affectedMonths[$monthName] = true;
                $affectedMonths[$monthAbbr] = true;

                $breakfast = round((float) ($entry['breakfast'] ?? 0), 1);
                $lunch = round((float) ($entry['lunch'] ?? 0), 1);
                $dinner = round((float) ($entry['dinner'] ?? 0), 1);

                $existingRows = Meal::where('members_id', $member->id)
                    ->whereDate('date', $date)
                    ->orderBy('id')
                    ->get();

                if ($breakfast == 0.0 && $lunch == 0.0 && $dinner == 0.0) {
                    foreach ($existingRows as $row) {
                        if ((float) ($row->lunch_only_curry ?? 0) == 0.0 && (float) ($row->dinner_only_curry ?? 0) == 0.0) {
                            $row->delete();
                        } else {
                            $row->breakfast = 0;
                            $row->lunch = 0;
                            $row->dinner = 0;
                            $row->status = $targetStatus;
                            $row->total_meal_count = $row->calculateTotalMealCount();
                            $row->save();
                        }
                    }
                    continue;
                }

                $meal = $existingRows->first() ?? new Meal();
                if ($existingRows->count() > 1) {
                    foreach ($existingRows->slice(1) as $extra) {
                        $extra->delete();
                    }
                }

                $meal->members_id = $member->id;
                $meal->date = $date;
                $meal->month = $monthName;
                $meal->breakfast = $breakfast;
                $meal->lunch = $lunch;
                $meal->dinner = $dinner;
                $meal->lunch_only_curry = $meal->lunch_only_curry ?? 0;
                $meal->dinner_only_curry = $meal->dinner_only_curry ?? 0;
                $meal->status = $targetStatus;
                $meal->total_meal_count = $meal->calculateTotalMealCount();
                $meal->save();
            }
        });

        foreach (array_keys($affectedMonths) as $mKey) {
            Cache::forget("dashboard_analytics_{$mKey}");
        }

        return response()->json([
            'success' => true,
            'status' => (int) $targetStatus,
            'saved' => count($validated['entries']),
            'message' => $isManager
                ? 'Meals saved and approved.'
                : 'Meal saved as pending. It will be approved once reviewed by manager.',
        ]);
    }

    public function approveGridPending(Request $request)
    {
        if (!in_array((int) session('role'), [1, 2], true)) {
            return response()->json(['error' => 'Only Super Admin or Manager can approve meals.'], 403);
        }

        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        $validated = $request->validate([
            'month' => 'required|string|in:' . implode(',', $months),
            'year' => 'required|integer|min:2020|max:2035',
            'member_id' => 'nullable|integer|exists:members,id',
        ]);

        $monthNumber = array_search($validated['month'], $months, true) + 1;
        $startDate = sprintf('%04d-%02d-01', $validated['year'], $monthNumber);
        $endDate = date('Y-m-t', strtotime($startDate));

        $query = Meal::whereBetween('date', [$startDate, $endDate])
            ->where('status', 0);

        if (!empty($validated['member_id'])) {
            $query->where('members_id', (int) $validated['member_id']);
        }

        $pendingMeals = $query->get();
        $approvedCount = 0;

        DB::transaction(function () use ($pendingMeals, &$approvedCount) {
            foreach ($pendingMeals as $meal) {
                $meal->status = '1';
                $meal->total_meal_count = $meal->calculateTotalMealCount();
                $meal->save();
                $approvedCount++;
            }
        });

        $monthAbbr = date('M', strtotime($startDate));
        Cache::forget("dashboard_analytics_{$validated['month']}");
        Cache::forget("dashboard_analytics_{$monthAbbr}");

        return response()->json([
            'success' => true,
            'approved' => $approvedCount,
            'message' => $approvedCount > 0
                ? "{$approvedCount} pending meal record(s) approved."
                : 'No pending meal records found to approve.',
        ]);
    }

    // public function showMeal(){
    //     $meals = DB::select("SELECT meals.id,meals.members_id,SUM(meals.breakfast + meals.lunch + meals.dinner) as total_meal, meals.month,m.full_name
    //     FROM meals
    //     INNER JOIN members m ON meals.members_id = m.id where meals.status ='1' GROUP BY meals.members_id,meals.month");
    //     // dd($meals);
    //     return response()->json($meals);
    // }


    public function mealDetails($member_id){
        // dd($member_id);
        $meals = DB::table('meals')->join('members','meals.members_id','members.id')->select('meals.*')->where('meals.members_id',$member_id)->get();
        //    dd($meals);

        $members = DB::table('meals')->join('members','meals.members_id','members.id')->select('members.*','meals.month')->where('meals.members_id',$member_id)->first();
        //    dd($members);

        $total = DB::select("SELECT SUM(breakfast+lunch+dinner)as total_meal from meals where members_id = '$member_id' and status = '1'");
        // dd($total);

        
        return view('admin.meal.mealDetails',compact('meals','members','total'));

    }

    public function mealStatus($id, $status){
        // Only Super Admin (1) / Manager (2) may change approval status
        if (!in_array(session('role'), [1, 2])) {
            return response()->json(['message'=> 'Only Super Admin or Manager can update meal status'], 403);
        }

        $active = Meal::findOrFail($id);
        $active->status= $status;

        if($active->save()){
            return response()->json(['message'=> 'Success']);
        }
    }

    public function deleteMeal($id){
        // dd($id);
        $meals = Meal::findOrFail($id);
        if($meals){     
           $meals->delete(); 
           return redirect()->back()->with('success','Meal successfully deleted.');
       }else{
        return redirect()->back()->with('error','Something Error Found !, Please try again.');
    }
}

public function editMeal($id){
    if (!in_array(session('role'), [1, 2])) {
        return redirect()->route('admin.view.meal')->with('error', 'Only Super Admin or Manager can edit meals.');
    }
    $meals = DB::table('meals')->join('members','meals.members_id','members.id')->select('meals.*','members.full_name')->where('meals.id',$id)->first();
    return view('admin.meal.editMeal',compact('meals'));
}

public function updateMeal(Request $request){
    if (!in_array(session('role'), [1, 2])) {
        return response()->json(['error' => 'Only Super Admin or Manager can edit meals.'], 403);
    }
    $mealRule = [
        'required',
        'numeric',
        'min:0',
        'max:10.5',
        function ($attribute, $value, $fail) {
            if (fmod((float) $value * 2, 1.0) !== 0.0) {
                $fail("The {$attribute} must be a whole number or end with .5 (e.g., 2, 2.5, 10.5).");
            }
        },
    ];

    $this->validate($request,[
        'date' => 'required',
        'breakfast' => $mealRule,
        'lunch' => $mealRule,
        'dinner' => $mealRule,
    ]);
    $id = $request->mealID;
            // dd($id);
    $month = date('F',strtotime($request->date));
    $meals = Meal::findOrFail($id);

    
    $meals->date = $request->date;
    $meals->month = $month;
    $meals->breakfast = $request->breakfast ?? 0;
    $meals->lunch = $request->lunch ?? 0;
    $meals->dinner = $request->dinner ?? 0;
    $meals->lunch_only_curry = $request->lunch_only_curry ?? 0;
    $meals->dinner_only_curry = $request->dinner_only_curry ?? 0;
    
    // Recalculate total meal count
    $meals->total_meal_count = $meals->calculateTotalMealCount();
    
            //  dd($meals);
    if ($meals->save()) {
        return response()->json("success");
    }
    else{
        return response()->json("error");
    }  
}


public function downloadPdf(){
 $meals = DB::select("SELECT meals.id,meals.members_id,SUM(meals.breakfast + meals.lunch + meals.dinner) as total_meal, meals.month,meals.status,m.full_name
    FROM meals
    INNER JOIN members m ON meals.members_id = m.id where meals.status ='1' GROUP BY meals.members_id,meals.month");

 $pdf = PDF::loadView('admin.meal.mealPdf',compact('meals'));
 return $pdf->download('meals.pdf');
} 

public function individualPdf($member_id){
// dd($id);
    $meals = DB::table('meals')->join('members','meals.members_id','members.id')->select('meals.*')->where('meals.members_id',$member_id)->get();
        //    dd($meals);

    $members = DB::table('meals')->join('members','meals.members_id','members.id')->select('members.*','meals.month')->where('meals.members_id',$member_id)->first();
        //    dd($members);

    $total = DB::select("SELECT SUM(breakfast+lunch+dinner)as total_meal from meals where members_id = '$member_id' and status = '1'");

    $pdf = PDF::loadView('admin.meal.everyPdf',compact('meals','members','total'));
    return $pdf->download('meals.pdf');
}

}
