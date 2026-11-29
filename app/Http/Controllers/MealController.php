<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Member;
use App\Services\EnhancedMealService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MealController extends Controller
{
    protected $mealService;

    public function __construct(EnhancedMealService $mealService)
    {
        $this->mealService = $mealService;
    }

    public function addMeal(){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserMealController::class)->addMeal();
        }
        $members = Member::whereIn('role_id', [2, 3])->get();
        return view('admin.meal.addMeal',compact('members'));
    }

    public function storeMeal(Request $request){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserMealController::class)->storeMeal($request);
        }
        // dd($request);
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
            'members_id' => 'required',
            'date' => 'required',
            'breakfast' => $mealRule,
            'lunch' => $mealRule,
            'dinner' => $mealRule,
        ]);
        
        $month = date('F',strtotime($request->date));
        $convert_date = date('Y-m-d',strtotime($request->date));
        $meals = new Meal();

        $meals->members_id = $request->members_id;
        $meals->date = $convert_date;
        $meals->month = $month;
        $meals->breakfast = $request->breakfast ?? 0;
        $meals->lunch = $request->lunch ?? 0;
        $meals->dinner = $request->dinner ?? 0;
        $meals->lunch_only_curry = $request->lunch_only_curry ?? 0;
        $meals->dinner_only_curry = $request->dinner_only_curry ?? 0;
        $meals->status = "1";
        
        // Calculate total meal count
        $meals->total_meal_count = $meals->calculateTotalMealCount();

        //  dd($meals);
        if ($meals->save()) {
            return response()->json($meals);
        }
        else{
            return response()->json("error");
        }  
    }

    public function viewMeal(Request $request){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserMealController::class)->index($request);
        }

        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Default to the current month when nothing is selected; allow an explicit "All Months" (empty) choice.
        $month = $request->has('month') ? $request->input('month') : date('F');
        if (!in_array($month, $months, true)) {
            $month = '';
        }

        // Exclude Super Admin (role_id = 1) and show pending and approved separately.
        $sql = "
            SELECT meals.id, meals.members_id,
            COALESCE(SUM(meals.total_meal_count), SUM(meals.breakfast * 0.5 + meals.lunch + meals.dinner + COALESCE(meals.lunch_only_curry, 0) * 0.75 + COALESCE(meals.dinner_only_curry, 0) * 0.75)) as total_meal,
            meals.month, meals.status, m.full_name
            FROM meals
            INNER JOIN members m ON meals.members_id = m.id
            WHERE m.role_id != 1
        ";
        $bindings = [];

        if (!empty($month)) {
            $sql .= " AND (meals.month = ? OR DATE_FORMAT(meals.date, '%M') = ?)";
            $bindings[] = $month;
            $bindings[] = $month;
        }

        $sql .= "
            GROUP BY meals.members_id, meals.month, meals.status
            ORDER BY FIELD(meals.month, 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'), m.full_name, meals.status DESC
        ";

        $meals = DB::select($sql, $bindings);

        return view('admin.meal.viewMeal', compact('meals', 'month', 'months'));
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
