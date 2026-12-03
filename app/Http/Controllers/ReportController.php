<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;


class ReportController extends Controller
{
    public function report(Request $request = null){
        $request = $request ?: request();
        $meals = DB::table('meals')
            ->select('meals.*')
            ->groupBy('month')
            ->orderByRaw("FIELD(month, 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December')")
            ->get();

        $months = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'];

        // Default to the current month selected + current-month date range when opened (e.g. from the dashboard meal rate card).
        $currentMonth = date('F');
        $month = $request->has('month') ? $request->input('month') : $currentMonth;
        if (!in_array($month, $months, true)) {
            $month = '';
        }

        $selectedMonth = $month ?: $currentMonth;

        // Ensure the current month is selectable even if it has no records yet.
        if (!$meals->contains('month', $selectedMonth)) {
            $meals = $meals->concat([(object) ['month' => $selectedMonth]])
                ->sortBy(function ($m) use ($months) { return array_search($m->month, $months); })
                ->values();
        }

        $fromDate = $request->input('from_date', date('Y-m-01'));
        $toDate = $request->input('to_date', date('Y-m-t'));

        return view('admin.report.index', compact('meals', 'months', 'month', 'selectedMonth', 'currentMonth', 'fromDate', 'toDate'));
    }

    public function index(){
        return $this->report();
    }

    public function viewReport(Request $request){
        return $this->view($request);
    }

    public function view(Request $request){
        $months = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'];
        $requestedMonth = $request->input('month');
        if (in_array($requestedMonth, $months, true)) {
            $monthNum = array_search($requestedMonth, $months, true) + 1;
            $defaultFrom = sprintf('%04d-%02d-01', (int) date('Y'), $monthNum);
            $defaultTo = date('Y-m-t', strtotime($defaultFrom));
        } else {
            $defaultFrom = date('Y-m-01');
            $defaultTo = date('Y-m-t');
        }

        $start_month = $request->filled('from_date')
            ? date('Y-m-d', strtotime($request->from_date))
            : $defaultFrom;
        $finish_month = $request->filled('to_date')
            ? date('Y-m-d', strtotime($request->to_date))
            : $defaultTo;

        $mealStats = $this->calculateMealTotals($start_month, $finish_month);
        $total_meal = $mealStats['total_meal'];
        $memberMeals = $mealStats['member_meals'];

        // Exclude Super Admin (role_id = 1) from expanses
        $expanses = DB::select("SELECT expanses.* from expanses 
            INNER JOIN members ON expanses.member_id = members.id 
            where expanses.status = '1' and members.role_id != 1 and DATE(expanses.date) BETWEEN ? and ?", [$start_month, $finish_month]);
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
           where payments.status = '1' and payments.payment_type = 'food_advance' and members.role_id != 1 and DATE(payments.date) BETWEEN ? and ?", [$start_month, $finish_month]);
        // return $payments;
       $fund =0;
       foreach($payments as $pay){
        $fund += $pay->payment_amount; 
    }
        // return $fund;
    $total_fund = $fund - $total_amount;
        // return $total_fund;

    // Get active members except Super Admin (role_id = 1)
    $allMembers = DB::select("SELECT m.id as member_id, m.full_name as member_name FROM members as m WHERE m.role_id != 1 AND m.status = 1 ORDER BY m.full_name");
    
    // Get payment data for members who have food_advance payments
    $paymentData = DB::select("SELECT SUM(payments.payment_amount) as total_amount, payments.member_id FROM payments
        INNER JOIN members as m ON payments.member_id = m.id
        where payments.status = '1' and payments.payment_type = 'food_advance' and m.role_id != 1 and DATE(payments.date) BETWEEN ? and ?
        GROUP BY payments.member_id", [$start_month, $finish_month]);
    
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
    $mealStats = $this->calculateMealTotals($start_month, $finish_month);
    $total_meal = $mealStats['total_meal'];
    $memberMeals = $mealStats['member_meals'];

    // Exclude Super Admin (role_id = 1) from expanses
    $expanses = DB::select("SELECT expanses.* from expanses 
        INNER JOIN members ON expanses.member_id = members.id 
        where expanses.status = '1' and members.role_id != 1 and DATE(expanses.date) BETWEEN ? and ?", [$start_month, $finish_month]);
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
       where payments.status = '1' and payments.payment_type = 'food_advance' and members.role_id != 1 and DATE(payments.date) BETWEEN ? and ?", [$start_month, $finish_month]);
        // return $payments;
   $fund =0;
   foreach($payments as $pay){
    $fund += $pay->payment_amount; 
}
        // return $fund;
$total_fund = $fund - $total_amount;
        // return $total_fund;

// Get active members except Super Admin (role_id = 1)
$allMembers = DB::select("SELECT m.id as member_id, m.full_name as member_name FROM members as m WHERE m.role_id != 1 AND m.status = 1 ORDER BY m.full_name");

// Get payment data for members who have food_advance payments
$paymentData = DB::select("SELECT SUM(payments.payment_amount) as total_amount, payments.member_id FROM payments
    INNER JOIN members as m ON payments.member_id = m.id
    where payments.status = '1' and payments.payment_type = 'food_advance' and m.role_id != 1 and DATE(payments.date) BETWEEN ? and ?
    GROUP BY payments.member_id", [$start_month, $finish_month]);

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

$pdf = PDF::loadView('admin.report.reportPdf',compact('data','total_meal','fund','total_amount','meal_rate','total_fund','start_month','finish_month'));

return $pdf->download('report.pdf');
}

    public function downloadExcel($start_month, $finish_month)
    {
        if (!in_array(session('role'), [1, 2])) {
            return redirect()->back()->with('error', 'Only Super Admin or Manager can download Excel reports.');
        }

        return app(\App\Services\MonthlyExcelReportService::class)->download($start_month, $finish_month);
    }

    /**
     * Calculate total meals and per-member meal counts across the date range using total_meal_count.
     */
    private function calculateMealTotals(string $startMonth, string $finishMonth): array
    {
        $meals = DB::select("SELECT meals.* FROM meals
            INNER JOIN members ON meals.members_id = members.id
            WHERE meals.status = '1' AND members.role_id != 1 AND members.status = 1
            AND DATE(meals.date) BETWEEN ? AND ?", [$startMonth, $finishMonth]);

        $totalMeal = 0.0;
        $memberMeals = [];

        foreach ($meals as $m) {
            $rowCount = ($m->total_meal_count !== null)
                ? (float) $m->total_meal_count
                : ($m->breakfast + $m->lunch + $m->dinner + ($m->lunch_only_curry ?? 0) * 0.75 + ($m->dinner_only_curry ?? 0) * 0.75);

            $totalMeal += $rowCount;
            $memberMeals[$m->members_id] = ($memberMeals[$m->members_id] ?? 0.0) + $rowCount;
        }

        return [
            'total_meal' => $totalMeal,
            'member_meals' => $memberMeals,
        ];
    }

}
