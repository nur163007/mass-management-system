<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
class UserReportController extends Controller
{
    public function index(){
      $meals = DB::table('meals')
          ->select('meals.*')
          ->groupBy('month')
          ->orderByRaw("FIELD(month, 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December')")
          ->get();
      return view('userpanel.report.user_report',compact('meals'));
  }

  public function detailsReport(Request $request){
    	// dd("ok");
    	// return ($request);
     $id = session()->get('member_id');
     $start_month = $request->filled('from_date') ? date('Y-m-d', strtotime($request->from_date)) : date('Y-m-01');
     $finish_month = $request->filled('to_date') ? date('Y-m-d', strtotime($request->to_date)) : date('Y-m-t');

     // Include all approved meals across the selected date range (1st to last day / custom range)
     $meals = DB::select(
        "SELECT meals.* FROM meals WHERE status = '1' AND members_id = ? AND date BETWEEN ? AND ?",
        [$id, $start_month, $finish_month]
     );

     $total_meal = 0.0;
     foreach ($meals as $m) {
        $total_meal += ($m->total_meal_count !== null)
            ? (float) $m->total_meal_count
            : ($m->breakfast + $m->lunch + $m->dinner + ($m->lunch_only_curry ?? 0) * 0.75 + ($m->dinner_only_curry ?? 0) * 0.75);
     }

    $expanses =DB::select("SELECT * from expanses where status = '1' and date BETWEEN '$start_month' and '$finish_month';");
        // dd($expanses);

    $total_amount =0;

    foreach($expanses as $ex){
      $total_amount += $ex->total_amount; 
  }
	        // dd($total_amount);
  $meal_rate = $total_meal > 0 ? ($total_amount / $total_meal) : 0;
	        // dd($meal_rate);

  // Only include food_advance payments for logged-in user
  $data = DB::select("SELECT SUM(payments.payment_amount) as total_amount,m.id as mem_id FROM payments
    INNER JOIN members as m ON payments.member_id = m.id
    where payments.status = '1' and payments.payment_type = 'food_advance' and m.id = '$id' and payments.date BETWEEN '$start_month' and '$finish_month'");

        // dd($data);

  return view('userpanel.report.user_details',compact('data','total_amount','meal_rate','start_month','finish_month'));
}

public function downloadPdf($start_month,$finish_month){
// dd($finish_month);
     $id = session()->get('member_id');
    
    $meals = DB::select(
        "SELECT meals.* FROM meals
         INNER JOIN members ON meals.members_id = members.id
         WHERE meals.status = '1' AND members.role_id != 1 AND meals.date BETWEEN ? AND ?",
        [$start_month, $finish_month]
    );
    $total_meal = 0.0;
    foreach ($meals as $m) {
        $total_meal += ($m->total_meal_count !== null)
            ? (float) $m->total_meal_count
            : ($m->breakfast + $m->lunch + $m->dinner + ($m->lunch_only_curry ?? 0) * 0.75 + ($m->dinner_only_curry ?? 0) * 0.75);
    }
// dd($total_meal);
    $expanses =DB::select("SELECT * from expanses where status = '1' and date BETWEEN '$start_month' and '$finish_month';");
        // dd($expanses);

    $total_amount =0;

    foreach($expanses as $ex){
      $total_amount += $ex->total_amount; 
  }
            // dd($total_amount);
  $meal_rate = $total_meal > 0 ? ($total_amount / $total_meal) : 0;
            // dd($meal_rate);

  // Only include food_advance payments for logged-in user
  $data = DB::select("SELECT SUM(payments.payment_amount) as total_amount,m.id as mem_id FROM payments
    INNER JOIN members as m ON payments.member_id = m.id
    where payments.status = '1' and payments.payment_type = 'food_advance' and m.id = '$id' and payments.date BETWEEN '$start_month' and '$finish_month'");

        // dd($data);

  $pdf = PDF::loadView('userpanel.report.userReportPdf',compact('data','total_amount','meal_rate','start_month','finish_month'));

  return $pdf->download('user_report.pdf');
}
}
