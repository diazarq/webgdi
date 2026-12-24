<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\ProgramImplementasi;
use App\Models\ProgramTimeline;
use Illuminate\Http\Request;

class ProgramTimelineController extends Controller
{
    public function index(Request $req)
    {
        $programs = ProgramImplementasi::options();
        $programSlug = $req->filled('program') ? ProgramImplementasi::resolveSlug($req->get('program')) : '';
        $groupedTimelines = ProgramTimeline::whereNull('program_dokumentasi_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->groupBy('program');

        return view('program_timeline.list', [
            'pageTitle'        => 'Timeline Dampak Program',
            'active'           => ['ProgActive' => 'active', 'ProgTimelineActive' => 'active'],
            'programs'         => $programs,
            'programSlug'      => $programSlug,
            'groupedTimelines' => $groupedTimelines,
        ]);
    }

    public function table(Request $req)
    {
        $programs = ProgramImplementasi::options();
        $query = ProgramTimeline::whereNull('program_dokumentasi_id')
            ->orderBy('program')->orderBy('urutan')->orderBy('id');

        if ($req->filled('program')) {
            $query->where('program', ProgramImplementasi::resolveSlug($req->program));
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('program_label', function (ProgramTimeline $row) use ($programs) {
                $label = $programs[$row->program] ?? ucfirst($row->program);
                return '<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">' . e($label) . '</span>';
            })
            ->addColumn('angka', function (ProgramTimeline $row) {
                return '<strong>' . e($row->metric) . '</strong><br><small class="text-muted">' . e($row->unit) . '</small>';
            })
            ->addColumn('foto', function (ProgramTimeline $row) {
                if ($row->photo_url && file_exists(public_path($row->photo_url))) {
                    return '<img src="' . asset($row->photo_url) . '" alt="" style="width:52px;height:38px;object-fit:cover;border-radius:6px;">';
                }
                return '<span class="text-muted small">Otomatis dari galeri</span>';
            })
            ->addColumn('status_badge', function (ProgramTimeline $row) {
                return $row->status === 'A'
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function (ProgramTimeline $row) {
                return '<a href="/admin/program/timeline/' . $row->id . '/edit" class="btn btn-sm btn-primary"><i class="bi-pencil-square"></i></a>
                    <button type="button" class="btn btn-sm btn-danger btn-del" data-id="' . $row->id . '"><i class="bi-trash"></i></button>';
            })
            ->rawColumns(['program_label', 'angka', 'foto', 'status_badge', 'action'])
            ->make();
    }

    public function form($id = null)
    {
        $programs = ProgramImplementasi::options();
        $detail = $id ? ProgramTimeline::findOrFail($id) : null;
        $mode = $detail ? 'Ubah' : 'Tambah';
        $programSlug = $detail ? $detail->program : (request()->filled('program') ? ProgramImplementasi::resolveSlug(request()->get('program')) : 'budaya');

        return view('program_timeline.form', [
            'pageTitle'   => $mode . ' Timeline Dampak Program',
            'active'      => ['ProgActive' => 'active', 'ProgTimelineActive' => 'active'],
            'mode'        => $mode,
            'detail'      => $detail,
            'programs'    => $programs,
            'programSlug' => $programSlug,
        ]);
    }

    public function store(Request $req)
    {
        $programSlug = ProgramImplementasi::resolveSlug($req->program);

        $req->validate([
            'program' => ['required', 'string', 'max:50'],
            'metric'  => ['required', 'string', 'max:60'],
            'unit'    => ['required', 'string', 'max:80'],
            'title'   => ['required', 'string', 'max:255'],
            'desc'    => ['required', 'string'],
            'photo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'urutan'  => ['nullable', 'integer', 'min:0'],
            'status'  => ['required', 'in:A,N'],
        ]);

        $photoUrl = null;
        if ($req->id) {
            $existing = ProgramTimeline::find($req->id);
            $photoUrl = $existing ? $existing->photo_url : null;
        }

        if ($req->hasFile('photo')) {
            $dir = public_path('images/program-timeline');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $req->file('photo');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $photoUrl = 'images/program-timeline/' . $filename;
        }

        $dataInput = [
            'program'   => $programSlug,
            'metric'    => trim($req->metric),
            'unit'      => strtoupper(trim($req->unit)),
            'title'     => trim($req->title),
            'desc'      => trim($req->desc),
            'photo_url' => $photoUrl,
            'urutan'    => (int) $req->urutan,
            'status'    => $req->status,
        ];

        if ($req->id) {
            ProgramTimeline::where('id', $req->id)->update($dataInput);
        } else {
            ProgramTimeline::create($dataInput);
        }

        return redirect('/admin/program/timeline?program=' . urlencode($programSlug))
            ->with('success', 'Timeline dampak berhasil disimpan.');
    }

    public function delete($id)
    {
        ProgramTimeline::findOrFail($id)->delete();
    }
}
