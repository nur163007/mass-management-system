<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;


class ReportController extends Controller
{
    public function report(){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserReportController::class)->index();
        }

        $meals = DB::table('meals')
            ->select('meals.*')
            ->groupBy('month')
            ->orderByRaw("FIELD(month, 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December')")
            ->get();
        return view('admin.report.index',compact('meals'));
    }

    public function index(){
        return $this->report();
    }

    public function viewReport(Request $request){
        return $this->view($request);
    }

    public function view(Request $request){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserReportController::class)->detailsReport($request);
        }

        // return ($request);

        $start_month = date('Y-m-d',strtotime($request->from_date));
        $finish_month = date('Y-m-d',strtotime($request->to_date));

        $mealStats = $this->calculateMealTotals($start_month, $finish_month);
        $total_meal = $mealStats['total_meal'];
        $memberMeals = $mealStats['member_meals'];

        // Exclude Super Admin (role_id = 1) from expanses
        $expanses = DB::select("SELECT expanses.* from expanses 
            INNER JOIN members ON expanses.member_id = members.id 
            where expanses.status = '1' and members.role_id != 1 and expanses.date BETWEEN '$start_month' and '$finish_month'");
        // return $expanses;


        $total_amount =0;

        foreach($expanses as $ex){
           $total_amount += $ex->total_amount; 
       }
        // dd($total_amount);
       $meal_rate = $total_meal > 0 ? ($total_amount / $total_meal) : 0;
        // return $meal_rate;

       // Only include food_advance payments for food report, exclude Super Admin (role_id = 1)
       $payments = DB::select("SELECT payments.* from payments 
           INNER JOIN members ON payments.member_id = members.id 
           where payments.status = '1' and payments.payment_type = 'food_advance' and members.role_id != 1 and payments.date BETWEEN '$start_month' and '$finish_month'");
        // return $payments;
       $fund =0;
       foreach($payments as $pay){
        $fund += $pay->payment_amount; 
    }
        // return $fund;
    $total_fund = $fund - $total_amount;
        // return $total_fund;

    // Get all members except Super Admin (role_id = 1)
    $allMembers = DB::select("SELECT m.id as member_id, m.full_name as member_name FROM members as m WHERE m.role_id != 1 ORDER BY m.full_name");
    
    // Get payment data for members who have food_advance payments
    $paymentData = DB::select("SELECT SUM(payments.payment_amount) as total_amount, payments.member_id FROM payments
        INNER JOIN members as m ON payments.member_id = m.id
        where payments.status = '1' and payments.payment_type = 'food_advance' and m.role_id != 1 and payments.date BETWEEN '$start_month' and '$finish_month'
        GROUP BY payments.member_id");
    
    // Create a map of member_id => total_amount for quick lookup
    $paymentMap = [];
    foreach($paymentData as $pay){
        $paymentMap[$pay->member_id] = $pay->total_amount;
    }
    
    // Combine all members with their payment data
    $data = [];
    foreach($allMembers as $member){
        $data[] = (object)[
            'member_id' => $member->member_id,
            'member_name' => $member->member_name,
            'total_amount' => $paymentMap[$member->member_id] ?? 0,
            'total_meal' => $memberMeals[$member->member_id] ?? 0,
        ];
    }

        // dd($data);

    return view('admin.report.report_details',compact('data','total_meal','fund','total_amount','meal_rate','total_fund','start_month','finish_month'));
}


public function downloadPdf($start_month,$finish_month){
    if (session('role') == 3) {
        return app(\App\Http\Controllers\User\UserReportController::class)->downloadPdf($start_month, $finish_month);
    }

// dd($start_month);
    // $start_month = date('Y-m-d',strtotime($request->from_date));
    // $finish_month = date('Y-m-d',strtotime($request->to_date));

    $mealStats = $this->calculateMealTotals($start_month, $finish_month);
    $total_meal = $mealStats['total_meal'];
    $memberMeals = $mealStats['member_meals'];

    // Exclude Super Admin (role_id = 1) from expanses
    $expanses = DB::select("SELECT expanses.* from expanses 
        INNER JOIN members ON expanses.member_id = members.id 
        where expanses.status = '1' and members.role_id != 1 and expanses.date BETWEEN '$start_month' and '$finish_month'");
        // return $expanses;


    $total_amount =0;

    foreach($expanses as $ex){
       $total_amount += $ex->total_amount; 
}
        // dd($total_amount);
   $meal_rate = $total_meal > 0 ? ($total_amount / $total_meal) : 0;
        // return $meal_rate;

   // Only include food_advance payments for food report, exclude Super Admin (role_id = 1)
   $payments = DB::select("SELECT payments.* from payments 
       INNER JOIN members ON payments.member_id = members.id 
       where payments.status = '1' and payments.payment_type = 'food_advance' and members.role_id != 1 and payments.date BETWEEN '$start_month' and '$finish_month'");
        // return $payments;
   $fund =0;
   foreach($payments as $pay){
    $fund += $pay->payment_amount; 
}
        // return $fund;
$total_fund = $fund - $total_amount;
        // return $total_fund;

// Get all members except Super Admin (role_id = 1)
$allMembers = DB::select("SELECT m.id as member_id, m.full_name as member_name FROM members as m WHERE m.role_id != 1 ORDER BY m.full_name");

// Get payment data for members who have food_advance payments
$paymentData = DB::select("SELECT SUM(payments.payment_amount) as total_amount, payments.member_id FROM payments
    INNER JOIN members as m ON payments.member_id = m.id
    where payments.status = '1' and payments.payment_type = 'food_advance' and m.role_id != 1 and payments.date BETWEEN '$start_month' and '$finish_month'
    GROUP BY payments.member_id");

// Create a map of member_id => total_amount for quick lookup
$paymentMap = [];
foreach($paymentData as $pay){
    $paymentMap[$pay->member_id] = $pay->total_amount;
}

// Combine all members with their payment data
$data = [];
foreach($allMembers as $member){
    $data[] = (object)[
        'member_id' => $member->member_id,
        'member_name' => $member->member_name,
        'total_amount' => $paymentMap[$member->member_id] ?? 0
    ];
}

$pdf = PDF::loadView('admin.report.reportPdf',compact('data','total_meal','fund','total_amount','meal_rate','total_fund','start_month','finish_month'));

return $pdf->download('report.pdf');
}

    public function downloadExcel($start_month, $finish_month)
    {
        return app(\App\Services\MonthlyExcelReportService::class)->download($start_month, $finish_month);
    }

    /**
     * Calculate total meals and per-member meal counts across the date range using total_meal_count.
     */
    private function calculateMealTotals(string $startMonth, string $finishMonth): array
    {
        $meals = DB::select("SELECT meals.* FROM meals
            INNER JOIN members ON meals.members_id = members.id
            WHERE meals.status = '1' AND members.role_id != 1
            AND meals.date BETWEEN ? AND ?", [$startMonth, $finishMonth]);

        $totalMeal = 0.0;
        $memberMeals = [];

        foreach ($meals as $m) {
            $rowCount = ($m->total_meal_count !== null)
                ? (float) $m->total_meal_count
                : ($m->breakfast * 0.5 + $m->lunch + $m->dinner + ($m->lunch_only_curry ?? 0) * 0.75 + ($m->dinner_only_curry ?? 0) * 0.75);

            $totalMeal += $rowCount;
            $memberMeals[$m->members_id] = ($memberMeals[$m->members_id] ?? 0.0) + $rowCount;
        }

        return [
            'total_meal' => $totalMeal,
            'member_meals' => $memberMeals,
        ];
    }

}
