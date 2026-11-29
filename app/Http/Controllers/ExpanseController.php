<?php

namespace App\Http\Controllers;
use App\Models\ExpanseDetails;
use App\Models\Expanse;
use App\Models\Member;
use App\Models\Category;
use App\Models\FoodItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
// use Illuminate\Support\Facades\Str;

class ExpanseController extends Controller
{
    public function addExpanse(){
        // Role 3 (User) → delegate to UserExpanseController
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserExpanseController::class)->addExpanse();
        }
        // Exclude Super Admin (role_id = 1), only include Manager (2) and User (3)
        $members = Member::whereIn('role_id', [2, 3])->get();
        $items= FoodItem::all();
        return view('admin.expanse.addExpanse',compact('members','items'));
    }

    public function storeExpanse(Request $request){
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserExpanseController::class)->storeExpanse($request);
        }

        // dd($request);

        // $test = implode(',',$request->item_name_id);
        // dd($test);
        $this->validate($request,[
            'member_id' => 'required',
            'cost_bearer' => 'required|in:food_advance,user',
            'item_name_id' => 'required',
            'weight' => 'required',
            'amount' => 'required',
            'date' => 'required',
        ]);

        $invoice =rand(100000,999999);
        $date_convert = date('Y-m-d',strtotime($request->date));
        $total = 0;

        $item_name_size = sizeof($request->item_name_id);

        try {
            if($item_name_size>0){

                for($i = 0; $i < $item_name_size; $i++){
                    $expanses_details = new ExpanseDetails;

                    $expanses_details->invoice_no = $invoice;
                    $expanses_details->member_id = $request->member_id;
                    // $expanses->category_id = $request->category_id;
                    $expanses_details->item_name_id = $request->item_name_id[$i];
                    
                    $weightVal = $request->weight[$i] ?? '';
                    $unitVal = isset($request->unit[$i]) ? trim($request->unit[$i]) : null;

                    $expanses_details->weight = !empty($unitVal) ? ($weightVal . ' ' . $unitVal) : $weightVal;
                    $expanses_details->unit = $unitVal;
                    $expanses_details->amount = $request->amount[$i];
                    $expanses_details->date = $date_convert; 
                    $total += $request->amount[$i];

                    $expanses_details->save();

                    // If food item has no unit, save the unit provided by user
                    if (!empty($unitVal) && !empty($request->item_name_id[$i])) {
                        $fItem = FoodItem::find($request->item_name_id[$i]);
                        if ($fItem && empty($fItem->unit)) {
                            $fItem->unit = $unitVal;
                            $fItem->save();
                        }
                    }
                }

                $month = date('F',strtotime($request->date));
                $expanses = new Expanse;
                $expanses->invoice_no = $invoice;
                $expanses->member_id = $request->member_id;
                $expanses->category_id = $request->category_id ?? null;
                $expanses->total_amount= $total;
                $expanses->date = $date_convert;
                $expanses->month = $month;
                $expanses->status = "1";
                $expanses->cost_bearer = $request->cost_bearer;

                $expanses->save();

                // If cost_bearer is 'user', create payment entry immediately (admin expanses are directly approved)
                if($request->cost_bearer == 'user'){
                    $payment = new Payment;
                    $payment->member_id = $request->member_id;
                    $payment->payment_amount = $total;
                    $payment->payment_type = 'food_advance';
                    $payment->date = $date_convert;
                    $payment->month = $month;
                    $payment->status = "1";
                    $payment->notes = "Auto-generated from admin expanse invoice: " . $invoice;
                    $payment->save();
                }

                return response()->json('success');

            }
            else{
             return response()->json("error");
         } 
     } catch (\Throwable $th) {
            //throw $th;
            // dd($th);
     }



 }

 public function onChange(Request $request)
 {
    $id = $request->id;
    $items =DB::table('food_items')->select('food_items.*')->where('food_category_id',$id)->get();
    return response()->json($items);
}


public function viewExpanse(Request $request){
        // Role 3 (User) → delegate to UserExpanseController
        if (session('role') == 3) {
            return app(\App\Http\Controllers\User\UserExpanseController::class)->index($request);
        }

        $month = $request->input('month');

        $query = "SELECT ex.id, ex.invoice_no, ex.total_amount as total, ex.date as expanse_date, ex.month, ex.status, ex.created_at, m.full_name
            FROM expanses ex
            INNER JOIN members m ON ex.member_id = m.id";

        if (!empty($month)) {
            $escapedMonth = DB::connection()->getPdo()->quote($month);
            $query .= " WHERE (ex.month = $escapedMonth OR DATE_FORMAT(ex.date, '%M') = $escapedMonth)";
        }

        $query .= " ORDER BY ex.created_at DESC, ex.id DESC";

        $bazars = DB::select($query);

        $totalAmount = 0;
        foreach ($bazars as $item) {
            $totalAmount += $item->total;
        }

        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        return view('admin.expanse.viewExpanse', compact('bazars', 'month', 'months', 'totalAmount'));
}

public function expanseStatus($id, $status){
        // dd($id);
    $active = Expanse::findOrFail($id);
    $prev_status = $active->status;
    $active->status= $status; 

    if($active->save()){
        // If status changed from 0 (pending) to 1 (approved) and cost_bearer is 'user', create payment entry
        if($prev_status == 0 && $status == 1 && $active->cost_bearer == 'user'){
            $payment = new Payment;
            $payment->member_id = $active->member_id;
            $payment->payment_amount = $active->total_amount;
            $payment->payment_type = 'food_advance';
            $payment->date = $active->date;
            $payment->month = $active->month;
            $payment->status = "1";
            $payment->notes = "Auto-generated from expanse invoice: " . $active->invoice_no;
            $payment->save();
        }
        
        return response()->json(['message'=> 'Success']);
    }
}

public function deleteExpanse($invoice_number){

   $expanses = Expanse::where('invoice_no',$invoice_number)->first();
   $expanses_details = ExpanseDetails::where('invoice_no',$invoice_number)->get();
        //$ex =  DB::table('expanses')->where('invoice_no',$invoice_number)->get();

   if($expanses && $expanses_details){
    $expanses->delete();
            //$expanses_details->delete();
    foreach($expanses_details as $ex_details){
        $ex_details->delete();
    }
    return redirect()->back()->with('success','Expanse successfully deleted.');
}else{
    return redirect()->back()->with('error','Something Error Found !, Please try again.');
}
        // dd($expanses);
}

public function editExpanse($id){
        // $id = Expanse::findOrFail($id);
        // dd($id);
    $expanses=DB::table('expanse_details')
    ->join('members','expanse_details.member_id','members.id')

    ->join('food_items','expanse_details.item_name_id','food_items.id')
    ->join('expanses','expanse_details.invoice_no','expanses.invoice_no')
    ->select('expanses.category_id','expanses.total_amount','members.full_name','food_items.item_name','food_items.item_description','food_items.item_photo','expanse_details.*')
    ->where('expanse_details.id',$id)
    ->first();
        // dd($expanses);

    // All line items belonging to this invoice
    $invoiceDetails = DB::table('expanse_details')
        ->where('invoice_no', $expanses->invoice_no)
        ->orderBy('id', 'asc')
        ->get();

    // Exclude Super Admin (role_id = 1), only include Manager (2) and User (3)
    $members = Member::whereIn('role_id', [2, 3])->get();
    $categories= Category::all();
    $items= FoodItem::all();
    return view('admin.expanse.editExpanse',compact('expanses','members','categories','items','invoiceDetails'));
}

public function updateExpanse(Request $request){
        // dd($request);

    $id = $request->exDetailID;
        // dd($id);
    $date_convert = date('y-m-d',strtotime($request->date));
    $month = date('F',strtotime($request->date));
    $expanses = ExpanseDetails::findOrFail($id);

    $invoice = $expanses->invoice_no;
    $prev_amount = $expanses->amount;
        // dd($invoice);

    $ex_all = DB::table('expanses')->where('invoice_no',$invoice)->first();
        // dd($ex_all);
    $ex_id = $ex_all->id;
    $prev_total = $ex_all->total_amount;
    $ex_update = Expanse::findOrFail($ex_id);
// dd($ex_update);
    $update_total = 0;
    try {
        // If additional line items were added ("Add More"), rebuild the invoice lines from the submitted rows.
        if (is_array($request->item_name_id)) {
            $itemIds = $request->item_name_id;
            $weights = is_array($request->weight) ? $request->weight : [];
            $units = is_array($request->unit) ? $request->unit : [];
            $amounts = is_array($request->amount) ? $request->amount : [];

            $submittedRows = collect($itemIds)->filter(fn ($v) => $v !== null && $v !== '')->count();

            if ($submittedRows > 0) {
                $memberId = $expanses->member_id;

                DB::beginTransaction();
                try {
                    ExpanseDetails::where('invoice_no', $invoice)->delete();

                    $newTotal = 0;
                    $count = count($itemIds);
                    for ($i = 0; $i < $count; $i++) {
                        if (empty($itemIds[$i])) {
                            continue;
                        }
                        $rowAmount = (float) ($amounts[$i] ?? 0);
                        $weightVal = $weights[$i] ?? '';
                        $unitVal = isset($units[$i]) ? trim($units[$i]) : null;

                        $detail = new ExpanseDetails;
                        $detail->invoice_no = $invoice;
                        $detail->member_id = $memberId;
                        $detail->item_name_id = $itemIds[$i];
                        $detail->weight = !empty($unitVal) && $weightVal !== '' ? ($weightVal . ' ' . $unitVal) : ($weightVal !== '' ? $weightVal : (!empty($unitVal) ? $unitVal : ''));
                        $detail->unit = $unitVal;
                        $detail->amount = $rowAmount;
                        $detail->date = $date_convert;
                        $detail->save();

                        $newTotal += $rowAmount;
                    }

                    $ex_update->total_amount = $newTotal;
                    $ex_update->date = $date_convert;
                    $ex_update->month = $month;
                    $ex_update->save();

                    DB::commit();
                    return response()->json("success");
                } catch (\Throwable $th) {
                    DB::rollBack();
                    return response()->json("error");
                }
            }
        }

        $scalarAmount = is_array($request->amount) ? ($request->amount[0] ?? 0) : $request->amount;

        if($prev_amount == $scalarAmount){
            $update_total += $prev_total+0;
        }
        elseif($prev_amount > $scalarAmount){
            $update_total += $prev_total - ($prev_amount - $scalarAmount);
        }
        elseif($prev_amount < $scalarAmount){
            $update_total += $prev_total + ($scalarAmount - $prev_amount);
        }

        // $expanses->member_id = $request->member_id;
        // $expanses->category_id = $request->category_id;
        $scalarItemId = is_array($request->item_name_id) ? ($request->item_name_id[0] ?? $expanses->item_name_id) : $request->item_name_id;
        $scalarWeight = is_array($request->weight) ? ($request->weight[0] ?? '') : ($request->weight ?? '');
        $scalarUnit = is_array($request->unit) ? ($request->unit[0] ?? null) : (isset($request->unit) ? $request->unit : null);
        $scalarAmount = is_array($request->amount) ? ($request->amount[0] ?? 0) : $request->amount;

        $expanses->item_name_id = $scalarItemId;
        $weightVal = $scalarWeight;
        $unitVal = isset($scalarUnit) ? trim($scalarUnit) : null;
        $expanses->weight = !empty($unitVal) ? ($weightVal . ' ' . $unitVal) : $weightVal;
        $expanses->unit = $unitVal;
        $expanses->amount = $scalarAmount;
        $expanses->date = $date_convert;

        // dd($expanses);
        


        $ex_update->total_amount = $update_total;
        $ex_update->date = $date_convert;
        $ex_update->month = $month;

        $expanses->save();
        $ex_update->save();
        return response()->json("success");
    } catch (\Throwable $th) {
            //throw $th;
            // dd($th);
    }
}

public function editInvoice($invoice_no)
{
    if (!in_array(session('role'), [1, 2])) {
        return redirect()->route('admin.view.expanse')->with('error', 'Only Super Admin or Manager can edit expanses.');
    }

    $expanse = Expanse::where('invoice_no', $invoice_no)->firstOrFail();
    $details = ExpanseDetails::where('invoice_no', $invoice_no)->get();
    $members = Member::whereIn('role_id', [2, 3])->get();
    $items = FoodItem::all();

    return view('admin.expanse.editInvoiceExpanse', compact('expanse', 'details', 'members', 'items'));
}

public function updateInvoice(Request $request)
{
    if (!in_array(session('role'), [1, 2])) {
        return response()->json(['error' => 'Only Super Admin or Manager can edit expanses.'], 403);
    }

    $this->validate($request, [
        'invoice_no' => 'required|exists:expanses,invoice_no',
        'member_id' => 'required',
        'cost_bearer' => 'required|in:food_advance,user',
        'item_name_id' => 'required|array|min:1',
        'amount' => 'required|array|min:1',
        'date' => 'required|date',
    ]);

    $invoice = $request->invoice_no;
    $date_convert = date('Y-m-d', strtotime($request->date));
    $month = date('F', strtotime($request->date));

    try {
        DB::transaction(function () use ($request, $invoice, $date_convert, $month) {
            $expanse = Expanse::where('invoice_no', $invoice)->firstOrFail();

            ExpanseDetails::where('invoice_no', $invoice)->delete();

            $total = 0;
            $itemIds = $request->item_name_id;
            $count = count($itemIds);

            for ($i = 0; $i < $count; $i++) {
                $detail = new ExpanseDetails;
                $detail->invoice_no = $invoice;
                $detail->member_id = $request->member_id;
                $detail->item_name_id = $itemIds[$i];

                $weightVal = $request->weight[$i] ?? '';
                $unitVal = isset($request->unit[$i]) ? trim($request->unit[$i]) : null;
                $detail->weight = !empty($unitVal) ? ($weightVal . ' ' . $unitVal) : $weightVal;
                $detail->unit = $unitVal;
                $detail->amount = $request->amount[$i];
                $detail->date = $date_convert;
                $total += (float) $request->amount[$i];
                $detail->save();

                if (!empty($unitVal) && !empty($itemIds[$i])) {
                    $fItem = FoodItem::find($itemIds[$i]);
                    if ($fItem && empty($fItem->unit)) {
                        $fItem->unit = $unitVal;
                        $fItem->save();
                    }
                }
            }

            $expanse->member_id = $request->member_id;
            $expanse->cost_bearer = $request->cost_bearer;
            $expanse->total_amount = $total;
            $expanse->date = $date_convert;
            $expanse->month = $month;
            $expanse->save();

            // Sync auto-generated payment if invoice is approved
            if ($expanse->status == 1) {
                $autoPayment = Payment::where('notes', 'like', '%invoice: ' . $invoice)->first();
                if ($request->cost_bearer === 'user') {
                    if (!$autoPayment) {
                        $autoPayment = new Payment;
                        $autoPayment->payment_type = 'food_advance';
                        $autoPayment->status = '1';
                        $autoPayment->notes = 'Auto-generated from admin expanse invoice: ' . $invoice;
                    }
                    $autoPayment->member_id = $request->member_id;
                    $autoPayment->payment_amount = $total;
                    $autoPayment->date = $date_convert;
                    $autoPayment->month = $month;
                    $autoPayment->save();
                } elseif ($autoPayment) {
                    $autoPayment->delete();
                }
            }
        });

        return response()->json('success');
    } catch (\Throwable $th) {
        return response()->json(['error' => $th->getMessage()], 500);
    }
}

public function detailExpanse($invoice_no){
        // dd($invoice_no);
    $all_details=DB::table('expanse_details')
    ->join('food_items','expanse_details.item_name_id','food_items.id')
    ->join('expanses','expanse_details.invoice_no','expanses.invoice_no')
    ->select('food_items.item_name','food_items.item_description','expanses.invoice_no','expanses.total_amount','expanse_details.*')
    ->where('expanse_details.invoice_no',$invoice_no)
    ->get();  
// dd($all_details);
    $members = DB::table('expanse_details')
    ->join('members','expanse_details.member_id','members.id')
    ->join('expanses','expanse_details.invoice_no','expanses.invoice_no')
    ->select('members.full_name','members.phone_no','members.photo','expanses.total_amount','expanse_details.date')
    ->where('expanse_details.invoice_no',$invoice_no)
    ->first();
    //    dd($members);
        // dd($all_details);
    return view('admin.expanse.detailExpanse',compact('all_details','members')); 
}

public function downloadPdf(Request $request){
    $month = $request->input('month');

    $query = "SELECT ex.id,ex.invoice_no,ex.total_amount as total, ex.date as expanse_date,ex.status,ex.month,m.full_name 
              FROM expanses ex 
              INNER JOIN members m ON ex.member_id = m.id";

    if (!empty($month)) {
        $escapedMonth = DB::connection()->getPdo()->quote($month);
        $query .= " WHERE (ex.month = $escapedMonth OR DATE_FORMAT(ex.date, '%M') = $escapedMonth)";
    }

    $query .= " ORDER BY ex.date DESC, ex.id DESC";

    $bazars = DB::select($query);

    $pdf = PDF::loadView('admin.expanse.expansePdf', compact('bazars', 'month'));
    $fileName = !empty($month) ? 'bazars_' . strtolower($month) . '.pdf' : 'bazars.pdf';
    return $pdf->download($fileName);
}
}
