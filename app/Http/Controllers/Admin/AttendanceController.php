<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestSchedule;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    public function pdf(TestSchedule $schedule)
    {
        // Pastikan hanya admin yang bisa akses
        if (!auth()->user()?->hasRole(['admin', 'super_admin', 'staff'])) {
            abort(403);
        }

        $schedule->load('service');

        // Ambil SEMUA peserta yang approved/completed pada jadwal ini
        $participants = Registration::where('test_schedule_id', $schedule->id)
            ->whereIn('status', [
                'approved',
                'completed',
                'payment_verified',
            ])
            ->orderBy('full_name')
            ->get();

        $pdf = Pdf::loadView('admin.attendance-pdf', compact(
            'schedule',
            'participants'
        ))
        ->setPaper('a4', 'portrait')
        ->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => false,
            'defaultFont'          => 'sans-serif',
            'dpi'                  => 150,
        ]);

        $filename = 'daftar-hadir-' .
            strtolower(str_replace(' ', '-', $schedule->service->name)) .
            '-' . \Carbon\Carbon::parse($schedule->test_date)->format('Y-m-d') .
            '.pdf';

        return $pdf->stream($filename);
    }
}