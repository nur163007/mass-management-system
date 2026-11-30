<?php

namespace App\Services;

use App\Models\Member;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MonthlyExcelReportService
{
    /**
     * Build a styled XLSX Spreadsheet matching the monthly mess sheet layout.
     */
    public function buildSpreadsheet(string $startDate, string $endDate): Spreadsheet
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();
        $period = CarbonPeriod::create($start, $end);
        $dates = [];
        foreach ($period as $dt) {
            $dates[] = $dt->format('Y-m-d');
        }

        // Load active non-admin members
        $members = Member::where('role_id', '!=', 1)
            ->where('status', 1)
            ->orderBy('id')
            ->get();

        // Meals grouped by member_id + date
        $mealRows = DB::select(
            "SELECT meals.members_id, meals.date, meals.breakfast, meals.lunch, meals.dinner,
                    meals.lunch_only_curry, meals.dinner_only_curry, meals.total_meal_count
             FROM meals
             INNER JOIN members ON meals.members_id = members.id
             WHERE meals.status = '1' AND members.role_id != 1
               AND meals.date BETWEEN ? AND ?",
            [$start->format('Y-m-d'), $end->format('Y-m-d')]
        );

        $mealGrid = [];
        $memberMealTotals = [];
        $grandTotalMeal = 0.0;

        foreach ($mealRows as $m) {
            $count = ($m->total_meal_count !== null)
                ? (float) $m->total_meal_count
                : ($m->breakfast * 0.5 + $m->lunch + $m->dinner + ($m->lunch_only_curry ?? 0) * 0.75 + ($m->dinner_only_curry ?? 0) * 0.75);

            $dKey = Carbon::parse($m->date)->format('Y-m-d');
            $mealGrid[$m->members_id][$dKey] = ($mealGrid[$m->members_id][$dKey] ?? 0.0) + $count;
            $memberMealTotals[$m->members_id] = ($memberMealTotals[$m->members_id] ?? 0.0) + $count;
            $grandTotalMeal += $count;
        }

        // Approved Bazer (expanses)
        $bazars = DB::select(
            "SELECT expanses.total_amount, expanses.date, members.full_name
             FROM expanses
             INNER JOIN members ON expanses.member_id = members.id
             WHERE expanses.status = '1' AND members.role_id != 1
               AND expanses.date BETWEEN ? AND ?
             ORDER BY expanses.date ASC, expanses.id ASC",
            [$start->format('Y-m-d'), $end->format('Y-m-d')]
        );

        $totalBazer = 0.0;
        foreach ($bazars as $b) {
            $totalBazer += (float) $b->total_amount;
        }

        $mealRate = $grandTotalMeal > 0 ? ($totalBazer / $grandTotalMeal) : 0.0;

        // Approved Food Advance Deposits
        $paymentRows = DB::select(
            "SELECT payments.member_id, payments.payment_amount
             FROM payments
             INNER JOIN members ON payments.member_id = members.id
             WHERE payments.status = '1' AND payments.payment_type = 'food_advance'
               AND members.role_id != 1
               AND payments.date BETWEEN ? AND ?
             ORDER BY payments.date ASC, payments.id ASC",
            [$start->format('Y-m-d'), $end->format('Y-m-d')]
        );

        $memberPayments = [];
        $memberDepositTotals = [];
        $grandTotalDeposit = 0.0;
        $maxPaymentCols = 5;

        foreach ($paymentRows as $p) {
            $amt = (float) $p->payment_amount;
            $memberPayments[$p->member_id][] = $amt;
            $memberDepositTotals[$p->member_id] = ($memberDepositTotals[$p->member_id] ?? 0.0) + $amt;
            $grandTotalDeposit += $amt;
            if (count($memberPayments[$p->member_id]) > $maxPaymentCols) {
                $maxPaymentCols = count($memberPayments[$p->member_id]);
            }
        }

        // Build Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($start->format('M Y'));

        $memberCount = max(1, $members->count());

        // Column indices (1-based)
        $mealStartCol = 1; // A = Date
        $mealEndCol = 1 + $members->count();
        $spacerCol = $mealEndCol + 1;
        $bazerAmountCol = $spacerCol + 1;
        $bazerNameCol = $bazerAmountCol + 1;
        $depositNameCol = $bazerNameCol + 1;
        $depositPayStartCol = $depositNameCol + 1;
        $depositPayEndCol = $depositPayStartCol + $maxPaymentCols - 1;
        $depositTotalCol = $depositPayEndCol + 1;

        $colLetter = fn (int $idx): string => Coordinate::stringFromColumnIndex($idx);

        // Shared styles
        $darkGreenFill = [
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '38761D']],
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $midGreenFill = [
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '558B2F']],
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $thinBorder = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ];

        // =========================================================
        // 1. LEFT TABLE: DAILY MEALS (Month - Year)
        // =========================================================
        $monthTitle = $start->format('F - Y');
        $sheet->setCellValue($colLetter($mealStartCol) . '1', $monthTitle);
        if ($mealEndCol > $mealStartCol) {
            $sheet->mergeCells($colLetter($mealStartCol) . '1:' . $colLetter($mealEndCol) . '1');
        }
        $sheet->getStyle($colLetter($mealStartCol) . '1:' . $colLetter($mealEndCol) . '1')->applyFromArray($darkGreenFill);

        $sheet->setCellValue($colLetter($mealStartCol) . '2', 'Date');
        $c = 2;
        foreach ($members as $member) {
            $firstName = explode(' ', trim($member->full_name))[0];
            $sheet->setCellValue($colLetter($c) . '2', $firstName);
            $c++;
        }
        $sheet->getStyle($colLetter($mealStartCol) . '2:' . $colLetter($mealEndCol) . '2')->applyFromArray($midGreenFill);

        $row = 3;
        foreach ($dates as $d) {
            $sheet->setCellValue($colLetter($mealStartCol) . $row, Carbon::parse($d)->format('d/m/Y'));
            $sheet->getStyle($colLetter($mealStartCol) . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $c = 2;
            foreach ($members as $member) {
                $val = $mealGrid[$member->id][$d] ?? 0;
                $sheet->setCellValue($colLetter($c) . $row, $val);
                $sheet->getStyle($colLetter($c) . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $c++;
            }
            $row++;
        }

        // Meal TOTAL row
        $mealTotalRow = $row;
        $sheet->setCellValue($colLetter($mealStartCol) . $mealTotalRow, 'TOTAL');
        $c = 2;
        foreach ($members as $member) {
            $colL = $colLetter($c);
            $lastDataRow = $mealTotalRow - 1;
            $sheet->setCellValue($colL . $mealTotalRow, "=SUM({$colL}3:{$colL}{$lastDataRow})");
            $c++;
        }
        $sheet->getStyle($colLetter($mealStartCol) . $mealTotalRow . ':' . $colLetter($mealEndCol) . $mealTotalRow)
            ->applyFromArray($midGreenFill);

        // Borders for Meal table
        $sheet->getStyle($colLetter($mealStartCol) . '1:' . $colLetter($mealEndCol) . $mealTotalRow)
            ->applyFromArray($thinBorder);

        // =========================================================
        // 2. MIDDLE TABLE: BAZER (Amount | Name)
        // =========================================================
        $sheet->setCellValue($colLetter($bazerAmountCol) . '1', 'BAZER');
        $sheet->mergeCells($colLetter($bazerAmountCol) . '1:' . $colLetter($bazerNameCol) . '1');
        $sheet->getStyle($colLetter($bazerAmountCol) . '1:' . $colLetter($bazerNameCol) . '1')->applyFromArray($darkGreenFill);

        $sheet->setCellValue($colLetter($bazerAmountCol) . '2', 'Amount');
        $sheet->setCellValue($colLetter($bazerNameCol) . '2', 'Name');
        $sheet->getStyle($colLetter($bazerAmountCol) . '2:' . $colLetter($bazerNameCol) . '2')->applyFromArray($midGreenFill);

        $bRow = 3;
        foreach ($bazars as $b) {
            $sheet->setCellValue($colLetter($bazerAmountCol) . $bRow, (float) $b->total_amount);
            $sheet->getStyle($colLetter($bazerAmountCol) . $bRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle($colLetter($bazerAmountCol) . $bRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $sheet->setCellValue($colLetter($bazerNameCol) . $bRow, $b->full_name);
            $sheet->getStyle($colLetter($bazerNameCol) . $bRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $bRow++;
        }

        // Bazer total row at bottom (align with mealTotalRow if fewer bazars)
        $bazerTotalRow = max($bRow, $mealTotalRow);
        if ($bazerTotalRow > 3) {
            $bAmtCol = $colLetter($bazerAmountCol);
            $lastBazerData = $bazerTotalRow - 1;
            $sheet->setCellValue($bAmtCol . $bazerTotalRow, "=SUM({$bAmtCol}3:{$bAmtCol}{$lastBazerData})");
        } else {
            $sheet->setCellValue($colLetter($bazerAmountCol) . $bazerTotalRow, 0);
        }
        $sheet->getStyle($colLetter($bazerAmountCol) . $bazerTotalRow)->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle($colLetter($bazerAmountCol) . $bazerTotalRow)->applyFromArray($midGreenFill);
        $sheet->getStyle($colLetter($bazerAmountCol) . '1:' . $colLetter($bazerNameCol) . $bazerTotalRow)
            ->applyFromArray($thinBorder);

        // =========================================================
        // 3. RIGHT TABLE: DEPOSIT (Name | Payment 1..N | Total)
        // =========================================================
        $sheet->setCellValue($colLetter($depositNameCol) . '1', 'DEPOSIT');
        $sheet->mergeCells($colLetter($depositNameCol) . '1:' . $colLetter($depositTotalCol) . '1');
        $sheet->getStyle($colLetter($depositNameCol) . '1:' . $colLetter($depositTotalCol) . '1')->applyFromArray($darkGreenFill);

        $sheet->setCellValue($colLetter($depositNameCol) . '2', 'Name');
        for ($p = 1; $p <= $maxPaymentCols; $p++) {
            $sheet->setCellValue($colLetter($depositPayStartCol + $p - 1) . '2', 'Payment ' . $p);
        }
        $sheet->setCellValue($colLetter($depositTotalCol) . '2', 'Total');
        $sheet->getStyle($colLetter($depositNameCol) . '2:' . $colLetter($depositTotalCol) . '2')->applyFromArray($midGreenFill);

        $dRow = 3;
        foreach ($members as $member) {
            $sheet->setCellValue($colLetter($depositNameCol) . $dRow, $member->full_name);
            $sheet->getStyle($colLetter($depositNameCol) . $dRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $mPays = $memberPayments[$member->id] ?? [];
            for ($p = 0; $p < $maxPaymentCols; $p++) {
                $pCol = $colLetter($depositPayStartCol + $p);
                if (isset($mPays[$p])) {
                    $sheet->setCellValue($pCol . $dRow, $mPays[$p]);
                    $sheet->getStyle($pCol . $dRow)->getNumberFormat()->setFormatCode('#,##0.00');
                    $sheet->getStyle($pCol . $dRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }
            }

            $totColL = $colLetter($depositTotalCol);
            $pStartL = $colLetter($depositPayStartCol);
            $pEndL = $colLetter($depositPayEndCol);
            $sheet->setCellValue($totColL . $dRow, "=SUM({$pStartL}{$dRow}:{$pEndL}{$dRow})");
            $sheet->getStyle($totColL . $dRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle($totColL . $dRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $dRow++;
        }

        // Deposit TOTAL row
        $depositTotalRow = $dRow;
        $sheet->setCellValue($colLetter($depositNameCol) . $depositTotalRow, 'TOTAL');
        $sheet->mergeCells($colLetter($depositNameCol) . $depositTotalRow . ':' . $colLetter($depositPayEndCol) . $depositTotalRow);
        $totColL = $colLetter($depositTotalCol);
        $lastDepRow = $depositTotalRow - 1;
        $sheet->setCellValue($totColL . $depositTotalRow, "=SUM({$totColL}3:{$totColL}{$lastDepRow})");
        $sheet->getStyle($totColL . $depositTotalRow)->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle($colLetter($depositNameCol) . $depositTotalRow . ':' . $colLetter($depositTotalCol) . $depositTotalRow)
            ->applyFromArray($midGreenFill);

        $sheet->getStyle($colLetter($depositNameCol) . '1:' . $colLetter($depositTotalCol) . $depositTotalRow)
            ->applyFromArray($thinBorder);

        // =========================================================
        // 4. INDIVIDUAL CALCULATION TABLE (Below Deposit)
        // =========================================================
        $calcStartRow = $depositTotalRow + 2;
        $calcNameCol = $depositNameCol;
        $calcDepCol = $depositNameCol + 1;
        $calcCostCol = $depositNameCol + 2;
        $calcDiffCol = $depositNameCol + 3;

        $sheet->setCellValue($colLetter($calcNameCol) . $calcStartRow, 'INDIVIDUAL CALCULATION');
        $sheet->mergeCells($colLetter($calcNameCol) . $calcStartRow . ':' . $colLetter($calcDiffCol) . $calcStartRow);
        $sheet->getStyle($colLetter($calcNameCol) . $calcStartRow . ':' . $colLetter($calcDiffCol) . $calcStartRow)->applyFromArray($darkGreenFill);

        $calcSubRow = $calcStartRow + 1;
        $sheet->setCellValue($colLetter($calcNameCol) . $calcSubRow, 'Name');
        $sheet->setCellValue($colLetter($calcDepCol) . $calcSubRow, 'Deposit');
        $sheet->setCellValue($colLetter($calcCostCol) . $calcSubRow, 'Cost');
        $sheet->setCellValue($colLetter($calcDiffCol) . $calcSubRow, 'Calculation');
        $sheet->getStyle($colLetter($calcNameCol) . $calcSubRow . ':' . $colLetter($calcDiffCol) . $calcSubRow)->applyFromArray($midGreenFill);

        $cRow = $calcSubRow + 1;

        // Pre-compute KPI summary rows (filled in section 5 below).
        $memberCount = $members->count();
        $calcEndRowComputed = $calcSubRow + $memberCount;
        $kpiStartRowComputed = $calcEndRowComputed + 2;

        $calcDepColL = $colLetter($calcDepCol);
        $calcCostColL = $colLetter($calcCostCol);
        $calcDiffColL = $colLetter($calcDiffCol);
        $depositTotalColL = $colLetter($depositTotalCol);

        // Summary cells (Total Meal / Meal Rate) referenced by Cost + KPI formulas.
        $totalMealCell = $calcDepColL . $kpiStartRowComputed;
        $mealRateCell = $calcDepColL . ($kpiStartRowComputed + 1);

        $memberIndex = 0;
        foreach ($members as $member) {
            $dep = $memberDepositTotals[$member->id] ?? 0.0;
            $mTotalMeal = $memberMealTotals[$member->id] ?? 0.0;
            $diff = $dep - ($mTotalMeal * $mealRate);

            $sheet->setCellValue($colLetter($calcNameCol) . $cRow, $member->full_name);
            $sheet->getStyle($colLetter($calcNameCol) . $cRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // member's total-meal cell in daily table; member's deposit-total cell in DEPOSIT table
            $memberTotalMealCell = $colLetter($mealStartCol + $memberIndex + 1) . $mealTotalRow;
            $memberDepositCell = $depositTotalColL . (3 + $memberIndex);

            // Deposit = deposit total value (absolute ref)
            $sheet->setCellValue($calcDepColL . $cRow, '=' . $memberDepositCell);
            $sheet->getStyle($calcDepColL . $cRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle($calcDepColL . $cRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Cost = Meal Rate * member total meal
            $sheet->setCellValue($calcCostColL . $cRow, '=' . $mealRateCell . '*' . $memberTotalMealCell);
            $sheet->getStyle($calcCostColL . $cRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle($calcCostColL . $cRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Calculation = Deposit - Cost
            $sheet->setCellValue($calcDiffColL . $cRow, '=' . $calcDepColL . $cRow . '-' . $calcCostColL . $cRow);
            $sheet->getStyle($calcDiffColL . $cRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle($calcDiffColL . $cRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle($calcDiffColL . $cRow)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $diff >= 0 ? '6AA84F' : 'E06666'],
                ],
                'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
            ]);

            $memberIndex++;
            $cRow++;
        }

        $calcEndRow = $cRow - 1;
        $sheet->getStyle($colLetter($calcNameCol) . $calcStartRow . ':' . $colLetter($calcDiffCol) . $calcEndRow)
            ->applyFromArray($thinBorder);

        // =========================================================
        // 5. SUMMARY KPI BOXES (Total Meal, Meal Rate, Remaining Balance)
        // =========================================================
        $kpiStartRow = $calcEndRow + 2;
        $calcDepColL = $colLetter($calcDepCol);

        // total-meal range on the daily TOTAL row; bazer total cell; deposit total cell
        $mealTotalStartColL = $colLetter($mealStartCol + 1);
        $mealTotalEndColL = $colLetter($mealEndCol);
        $mealTotalRange = $mealTotalStartColL . $mealTotalRow . ':' . $mealTotalEndColL . $mealTotalRow;
        $bazerTotalCell = $colLetter($bazerAmountCol) . $bazerTotalRow;
        $depositTotalCell = $colLetter($depositTotalCol) . $depositTotalRow;

        // Total Meal = sum of member totals on the daily TOTAL row
        $sheet->setCellValue($colLetter($calcNameCol) . $kpiStartRow, 'Total Meal');
        $sheet->setCellValue($calcDepColL . $kpiStartRow, '=SUM(' . $mealTotalRange . ')');
        $sheet->getStyle($calcDepColL . $kpiStartRow)->getNumberFormat()->setFormatCode('#,##0.##');

        // Meal Rate = total bazar / total meal
        $totalMealKpiCell = $calcDepColL . $kpiStartRow;
        $sheet->setCellValue($colLetter($calcNameCol) . ($kpiStartRow + 1), 'Meal Rate');
        $sheet->setCellValue($calcDepColL . ($kpiStartRow + 1), '=' . $bazerTotalCell . '/' . $totalMealKpiCell);
        $sheet->getStyle($calcDepColL . ($kpiStartRow + 1))->getNumberFormat()->setFormatCode('#,##0.00');

        $sheet->getStyle($colLetter($calcNameCol) . $kpiStartRow . ':' . $calcDepColL . ($kpiStartRow + 1))
            ->applyFromArray(array_merge($darkGreenFill, $thinBorder));

        $remRow = $kpiStartRow + 3;
        // Remaining Balance = total deposit - total bazar
        $sheet->setCellValue($colLetter($calcNameCol) . $remRow, 'Remaining Balance');
        $sheet->setCellValue($calcDepColL . $remRow, '=' . $depositTotalCell . '-' . $bazerTotalCell);
        $sheet->getStyle($calcDepColL . $remRow)->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle($colLetter($calcNameCol) . $remRow . ':' . $calcDepColL . $remRow)
            ->applyFromArray(array_merge($midGreenFill, $thinBorder));

        // =========================================================
        // 6. AUTO-SIZE COLUMNS
        // =========================================================
        for ($colIdx = 1; $colIdx <= $depositTotalCol; $colIdx++) {
            $colL = $colLetter($colIdx);
            if ($colIdx === $spacerCol) {
                $sheet->getColumnDimension($colL)->setWidth(4);
            } else {
                $sheet->getColumnDimension($colL)->setAutoSize(true);
            }
        }

        // Freeze header rows
        $sheet->freezePane('B3');

        return $spreadsheet;
    }

    /**
     * Stream the generated XLSX file as a download response.
     */
    public function download(string $startDate, string $endDate)
    {
        $spreadsheet = $this->buildSpreadsheet($startDate, $endDate);
        $fileName = 'mess_report_' . Carbon::parse($startDate)->format('Y_m_d') . '_to_' . Carbon::parse($endDate)->format('Y_m_d') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
