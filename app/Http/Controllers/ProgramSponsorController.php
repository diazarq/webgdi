<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\ProgramImplementasi;
use App\Models\ProgramSponsor;
use Illuminate\Http\Request;

class ProgramSponsorController extends Controller
{
    private function programOptions()
    {
        return array_merge(['all' => 'Semua Program'], ProgramImplementasi::options());
    }

    public function index(Request $req)
    {
        $programs = $this->programOptions();
        $programSlug = $req->get('program', '');

        return view('program_sponsor.list', [
            'pageTitle'   => 'Sponsor Program',
            'active'      => ['ProgActive' => 'active', 'ProgSponsorActive' => 'active'],
            'programs'    => $programs,
            'programSlug' => $programSlug,
        ]);
    }

    public function table(Request $req)
    {
        $programs = $this->programOptions();
        $query = ProgramSponsor::orderBy('urutan')->orderBy('id');

        if ($req->filled('program')) {
            $query->where('program', $req->program);
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('logo', function (ProgramSponsor $row) {
                if ($row->logo_url && file_exists(public_path($row->logo_url))) {
                    return '<img src="' . asset($row->logo_url) . '" alt="' . e($row->name) . '" style="max-width:86px;max-height:36px;object-fit:contain;">';
                }
                return '<span class="text-muted small">-</span>';
            })
            ->addColumn('program_label', function (ProgramSponsor $row) use ($programs) {
                $label = $programs[$row->program] ?? ucfirst($row->program);
                return '<span class="badge bg-light text-dark border">' . e($label) . '</span>';
            })
            ->addColumn('status_badge', function (ProgramSponsor $row) {
                return $row->status === 'A'
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function (ProgramSponsor $row) {
                return '<a href="/admin/program/sponsor/' . $row->id . '/edit" class="btn btn-sm btn-primary"><i class="bi-pencil-square"></i></a>
                    <button type="button" class="btn btn-sm btn-danger btn-del" data-id="' . $row->id . '"><i class="bi-trash"></i></button>';
            })
            ->rawColumns(['logo', 'program_label', 'status_badge', 'action'])
            ->make();
    }

    public function form($id = null)
    {
        $programs = $this->programOptions();
        $detail = $id ? ProgramSponsor::findOrFail($id) : null;
        $mode = $detail ? 'Ubah' : 'Tambah';
        $programSlug = $detail ? $detail->program : request()->get('program', 'all');

        return view('program_sponsor.form', [
            'pageTitle'   => $mode . ' Sponsor Program',
            'active'      => ['ProgActive' => 'active', 'ProgSponsorActive' => 'active'],
            'mode'        => $mode,
            'detail'      => $detail,
            'programs'    => $programs,
            'programSlug' => $programSlug,
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'program' => ['required', 'string', 'max:50'],
            'name'    => ['required', 'string', 'max:255'],
            'badge'   => ['nullable', 'string', 'max:100'],
            'sub'     => ['nullable', 'string', 'max:255'],
            'logo'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'urutan'  => ['nullable', 'integer', 'min:0'],
            'status'  => ['required', 'in:A,N'],
        ]);

        $logoUrl = null;
        if ($req->id) {
            $existing = ProgramSponsor::find($req->id);
            $logoUrl = $existing ? $existing->logo_url : null;
        }

        if ($req->hasFile('logo')) {
            $dir = public_path('images/program-sponsor');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $req->file('logo');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $logoUrl = 'images/program-sponsor/' . $filename;
        }

        $dataInput = [
            'program'  => trim($req->program) ?: 'all',
            'name'     => trim($req->name),
            'badge'    => $req->badge ? strtoupper(trim($req->badge)) : null,
            'sub'      => $req->sub ? trim($req->sub) : null,
            'logo_url' => $logoUrl,
            'urutan'   => (int) $req->urutan,
            'status'   => $req->status,
        ];

        if ($req->id) {
            ProgramSponsor::where('id', $req->id)->update($dataInput);
        } else {
            ProgramSponsor::create($dataInput);
        }

        return redirect('/admin/program/sponsor')
            ->with('success', 'Sponsor program berhasil disimpan.');
    }

    public function delete($id)
    {
        ProgramSponsor::findOrFail($id)->delete();
    }
}
