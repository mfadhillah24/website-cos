<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Division;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('view_registration');

        $query = Registration::with('division')->orderBy('created_at', 'desc');

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('batch_year')) {
            $query->where('batch_year', $request->batch_year);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%');
            });
        }

        $registrations = $query->paginate(20)->withQueryString();
        $divisions = Division::all();

        return view('admin.registrations.index', compact('registrations', 'divisions'));
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view_registration');
        $registration->load('division');
        return view('admin.registrations.show', compact('registration'));
    }

    public function destroy(Registration $registration)
    {
        $this->authorize('manage_registration');

        if ($registration->photo) {
            \Illuminate\Support\Facades\File::delete(public_path('images/' . $registration->photo));
        }
        $registration->delete();

        return redirect()->route('admin.registrations.index')->with('success', 'Data pendaftar berhasil dihapus.');
    }

    /**
     * Export daftar peserta registrasi online ke PDF.
     * Mendukung filter search, division_id, dan batch_year yang sama dengan halaman index.
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('view_registration');

        $query = Registration::with('division')->orderBy('created_at', 'asc');

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('batch_year')) {
            $query->where('batch_year', $request->batch_year);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('nim', 'like', '%' . $search . '%');
            });
        }

        $registrations = $query->get();
        $filterLabel   = $this->buildFilterLabel($request);
        $filename      = 'registrasi-online-cos-' . now()->format('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('pdf.registration_list', compact('registrations', 'filterLabel'))
            ->setPaper('a4', 'landscape');

        \App\Services\ActivityLogger::logExport(
            'Pendaftaran',
            'PDF',
            auth()->user()->name . " mengekspor daftar pendaftar PDF ({$filterLabel}).",
            $request->only(['division_id', 'batch_year', 'search'])
        );

        return $pdf->download($filename);
    }

    /**
     * Export individual registration to PDF.
     */
    public function exportSinglePdf(Registration $registration)
    {
        $this->authorize('view_registration');
        $registration->load('division');

        // Generate base64 logo — wajib agar lolos open_basedir restriction di hosting
        $logoBase64 = null;
        $orgLogo = \App\Models\Setting::get('org_logo');
        $candidates = array_filter(array_unique([
            $orgLogo ? 'images/' . $orgLogo : null,
            'images/logo.png',
            'images/logo-cos.png',
            'images/logo_pdf.png',
        ]));

        foreach ($candidates as $candidate) {
            $path = public_path($candidate);
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = @file_get_contents($path);
                if ($data !== false && strlen($data) > 0) {
                    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    break;
                }
            }
        }

        $pdf = Pdf::loadView('pdf.registration', [
            'registration' => $registration,
            'logoBase64'   => $logoBase64,
        ])->setOptions([
            'defaultFont'          => 'DejaVu Sans',
            'isRemoteEnabled'      => true,
            'isHtml5ParserEnabled' => true,
        ]);
            
        return $pdf->download('Bukti_Pendaftaran_' . $registration->nim . '.pdf');
    }

    /**
     * Bangun label keterangan filter yang aktif untuk ditampilkan di header PDF.
     */
    private function buildFilterLabel(Request $request): string
    {
        $parts = [];

        if ($request->filled('search')) {
            $parts[] = 'Pencarian: "' . $request->search . '"';
        }
        if ($request->filled('division_id')) {
            $division = Division::find($request->division_id);
            $parts[] = 'Divisi: ' . ($division?->name ?? '-');
        }
        if ($request->filled('batch_year')) {
            $parts[] = 'Angkatan: ' . $request->batch_year;
        }

        return empty($parts) ? 'Semua Peserta' : implode(' | ', $parts);
    }
}
