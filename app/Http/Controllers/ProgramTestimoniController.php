<?php

namespace App\Http\Controllers;

use App\Models\ProgramImplementasi;
use App\Models\ProgramTestimoni;
use Illuminate\Http\Request;

class ProgramTestimoniController extends Controller
{
    public function index(Request $req)
    {
        $programs = ProgramImplementasi::options();
        $programSlug = $req->filled('program') ? ProgramImplementasi::resolveSlug($req->get('program')) : '';
        $groupedTestimonis = ProgramTestimoni::orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->groupBy('program');

        return view('program_testimoni.list', [
            'pageTitle'         => 'Testimoni Penerima Manfaat',
            'active'            => ['ProgActive' => 'active', 'ProgTestimoniActive' => 'active'],
            'programs'          => $programs,
            'programSlug'       => $programSlug,
            'groupedTestimonis' => $groupedTestimonis,
        ]);
    }

    public function form($id = null)
    {
        $programs = ProgramImplementasi::options();
        $subprogramMap = ProgramTestimoni::subprogramOptions();
        $detail = $id ? ProgramTestimoni::findOrFail($id) : null;
        $mode = $detail ? 'Ubah' : 'Tambah';
        $programSlug = $detail ? $detail->program : (request()->filled('program') ? ProgramImplementasi::resolveSlug(request()->get('program')) : 'budaya');

        return view('program_testimoni.form', [
            'pageTitle'     => $mode . ' Testimoni Penerima Manfaat',
            'active'        => ['ProgActive' => 'active', 'ProgTestimoniActive' => 'active'],
            'mode'          => $mode,
            'detail'        => $detail,
            'programs'      => $programs,
            'subprogramMap' => $subprogramMap,
            'programSlug'   => $programSlug,
        ]);
    }

    public function store(Request $req)
    {
        $programSlug = ProgramImplementasi::resolveSlug($req->program);

        $req->validate([
            'program'         => ['required', 'string', 'max:50'],
            'subprogram_slug' => ['nullable', 'string', 'max:80'],
            'program_name'    => ['nullable', 'string', 'max:120'],
            'name'            => ['required', 'string', 'max:150'],
            'role'            => ['nullable', 'string', 'max:180'],
            'quote'           => ['required', 'string'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'urutan'          => ['nullable', 'integer', 'min:0'],
            'status'          => ['required', 'in:A,N'],
        ]);

        $photoUrl = null;
        if ($req->id) {
            $existing = ProgramTestimoni::find($req->id);
            $photoUrl = $existing ? $existing->photo_url : null;
        }

        if ($req->hasFile('photo')) {
            $dir = public_path('images/program-testimoni');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $req->file('photo');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);

            if ($photoUrl && str_starts_with($photoUrl, 'images/program-testimoni/') && file_exists(public_path($photoUrl))) {
                @unlink(public_path($photoUrl));
            }
            $photoUrl = 'images/program-testimoni/' . $filename;
        }

        $subprogramSlug = $req->filled('subprogram_slug') ? trim($req->subprogram_slug) : null;
        $programs = ProgramImplementasi::options();
        $defaultProgramName = 'Program ' . ($programs[$programSlug] ?? ucfirst($programSlug));
        $programName = ($subprogramSlug && $req->filled('program_name'))
            ? trim($req->program_name)
            : $defaultProgramName;

        $dataInput = [
            'program'         => $programSlug,
            'subprogram_slug' => $subprogramSlug,
            'program_name'    => $programName,
            'name'            => trim($req->name),
            'role'            => $req->filled('role') ? trim($req->role) : null,
            'quote'           => trim($req->quote),
            'photo_url'       => $photoUrl,
            'urutan'          => (int) $req->urutan,
            'status'          => $req->status,
        ];

        if ($req->id) {
            ProgramTestimoni::where('id', $req->id)->update($dataInput);
        } else {
            ProgramTestimoni::create($dataInput);
        }

        return redirect('/admin/program/testimoni?program=' . urlencode($programSlug))
            ->with('success', 'Testimoni penerima manfaat berhasil disimpan.');
    }

    public function delete($id)
    {
        $row = ProgramTestimoni::findOrFail($id);
        if ($row->photo_url && str_starts_with($row->photo_url, 'images/program-testimoni/') && file_exists(public_path($row->photo_url))) {
            @unlink(public_path($row->photo_url));
        }
        $row->delete();
    }
}
