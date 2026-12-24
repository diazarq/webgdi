<?php

namespace App\Http\Controllers;

use App\Models\ProgramDokumentasi;
use App\Models\ProgramFaq;
use App\Models\ProgramGaleri;
use App\Models\ProgramImplementasi;
use App\Models\ProgramManfaat;
use App\Models\ProgramStatistik;
use App\Models\ProgramTestimoni;
use App\Models\ProgramTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProgramSubprogramController extends Controller
{
    /**
     * Ambil slug sub-program dari kolom link_detail (fallback ke slug judul).
     */
    private function resolveSubSlug(ProgramDokumentasi $doc): string
    {
        if ($doc->link_detail) {
            $path = trim((string) parse_url($doc->link_detail, PHP_URL_PATH), '/');
            if ($path !== '') {
                return $path;
            }
        }

        return Str::slug((string) $doc->judul_kegiatan);
    }

    /**
     * Daftar seluruh sub-program yang dikelompokkan per pilar program.
     */
    public function index(Request $req)
    {
        $programs = ProgramImplementasi::options();
        $docs = ProgramDokumentasi::orderBy('urutan')->orderBy('id')->get();

        $galeriCounts = ProgramGaleri::whereNotNull('program_dokumentasi_id')
            ->selectRaw('program_dokumentasi_id, COUNT(*) as total')
            ->groupBy('program_dokumentasi_id')
            ->pluck('total', 'program_dokumentasi_id');

        $faqCounts = ProgramFaq::whereNotNull('program_dokumentasi_id')
            ->selectRaw('program_dokumentasi_id, COUNT(*) as total')
            ->groupBy('program_dokumentasi_id')
            ->pluck('total', 'program_dokumentasi_id');

        $statCounts = ProgramStatistik::whereNotNull('program_dokumentasi_id')
            ->selectRaw('program_dokumentasi_id, COUNT(*) as total')
            ->groupBy('program_dokumentasi_id')
            ->pluck('total', 'program_dokumentasi_id');

        $manfaatCounts = ProgramManfaat::whereNotNull('program_dokumentasi_id')
            ->selectRaw('program_dokumentasi_id, COUNT(*) as total')
            ->groupBy('program_dokumentasi_id')
            ->pluck('total', 'program_dokumentasi_id');

        $testiCounts = ProgramTestimoni::whereNotNull('subprogram_slug')
            ->selectRaw('subprogram_slug, COUNT(*) as total')
            ->groupBy('subprogram_slug')
            ->pluck('total', 'subprogram_slug');

        $timelineCounts = ProgramTimeline::whereNotNull('program_dokumentasi_id')
            ->selectRaw('program_dokumentasi_id, COUNT(*) as total')
            ->groupBy('program_dokumentasi_id')
            ->pluck('total', 'program_dokumentasi_id');

        $grouped = $docs->map(function (ProgramDokumentasi $doc) use ($galeriCounts, $faqCounts, $statCounts, $manfaatCounts, $testiCounts, $timelineCounts) {
            $subSlug = $this->resolveSubSlug($doc);
            $doc->sub_slug       = $subSlug;
            $doc->galeri_count   = (int) ($galeriCounts[$doc->id] ?? 0);
            $doc->faq_count      = (int) ($faqCounts[$doc->id] ?? 0);
            $doc->stat_count     = (int) ($statCounts[$doc->id] ?? 0);
            $doc->manfaat_count  = (int) ($manfaatCounts[$doc->id] ?? 0);
            $doc->testi_count    = (int) ($testiCounts[$subSlug] ?? 0);
            $doc->timeline_count = (int) ($timelineCounts[$doc->id] ?? 0);
            return $doc;
        })->groupBy(function (ProgramDokumentasi $doc) {
            return $doc->program ?: 'budaya';
        });

        $filterProgram = $req->filled('program') ? ProgramImplementasi::resolveSlug($req->get('program')) : '';

        return view('program_subprogram.list', [
            'pageTitle'     => 'Workspace Sub-Program',
            'active'        => ['ProgActive' => 'active', 'ProgSubActive' => 'active'],
            'programs'      => $programs,
            'grouped'       => $grouped,
            'filterProgram' => $filterProgram,
        ]);
    }

    /**
     * Workspace terpusat bertab untuk 1 Sub-Program.
     */
    public function workspace(Request $req, $id)
    {
        $doc = ProgramDokumentasi::findOrFail($id);
        $programs = ProgramImplementasi::options();
        $programSlug = $doc->program ?: 'budaya';
        $programLabel = $programs[$programSlug] ?? ucfirst($programSlug);
        $subSlug = $this->resolveSubSlug($doc);

        $activeTab = $req->get('tab', 'info');
        if (!in_array($activeTab, ['info', 'galeri', 'testimoni', 'timeline', 'lainnya'], true)) {
            $activeTab = 'info';
        }

        $galeri = ProgramGaleri::where('program_dokumentasi_id', $doc->id)
            ->orderBy('urutan')->orderBy('id')->get();

        $testimonis = ProgramTestimoni::where('program', $programSlug)
            ->where('subprogram_slug', $subSlug)
            ->orderBy('urutan')->orderBy('id')->get();

        $timelines = ProgramTimeline::where('program_dokumentasi_id', $doc->id)
            ->orderBy('urutan')->orderBy('id')->get();

        $faqs = ProgramFaq::where('program_dokumentasi_id', $doc->id)
            ->orderBy('urutan')->orderBy('id')->get();

        $statistiks = ProgramStatistik::where('program_dokumentasi_id', $doc->id)
            ->orderBy('urutan')->orderBy('id')->get();

        $manfaats = ProgramManfaat::where('program_dokumentasi_id', $doc->id)
            ->orderBy('urutan')->orderBy('id')->get();

        return view('program_subprogram.workspace', [
            'pageTitle'    => 'Workspace: ' . $doc->judul_kegiatan,
            'active'       => ['ProgActive' => 'active', 'ProgSubActive' => 'active'],
            'doc'          => $doc,
            'subSlug'      => $subSlug,
            'programSlug'  => $programSlug,
            'programLabel' => $programLabel,
            'activeTab'    => $activeTab,
            'galeri'       => $galeri,
            'testimonis'   => $testimonis,
            'timelines'    => $timelines,
            'faqs'         => $faqs,
            'statistiks'   => $statistiks,
            'manfaats'     => $manfaats,
        ]);
    }

    /**
     * Simpan perubahan info utama sub-program dari Tab Info.
     */
    public function saveInfo(Request $req, $id)
    {
        $doc = ProgramDokumentasi::findOrFail($id);

        $req->validate([
            'judul_kegiatan'  => ['required', 'string', 'max:255'],
            'kategori_badge'  => ['nullable', 'string', 'max:80'],
            'tujuan'          => ['nullable', 'string'],
            'sasaran'         => ['nullable', 'string'],
            'ashnaf'          => ['nullable', 'string'],
            'pic_name'        => ['nullable', 'string', 'max:120'],
            'pic_phone'       => ['nullable', 'string', 'max:40'],
            'link_detail'     => ['nullable', 'string', 'max:255'],
            'youtube_url'     => ['nullable', 'string', 'max:255'],
            'deskripsi_video' => ['nullable', 'string'],
            'urutan'          => ['nullable', 'integer', 'min:0'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $gambarUrl = $doc->gambar_url;
        if ($req->hasFile('gambar')) {
            $dir = public_path('images/program-dokumentasi');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $req->file('gambar');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $gambarUrl = 'images/program-dokumentasi/' . $filename;
        }

        $doc->update([
            'judul_kegiatan'  => trim($req->judul_kegiatan),
            'kategori_badge'  => $req->filled('kategori_badge') ? trim($req->kategori_badge) : null,
            'gambar_url'      => $gambarUrl,
            'tujuan'          => $req->filled('tujuan') ? trim($req->tujuan) : null,
            'sasaran'         => $req->filled('sasaran') ? trim($req->sasaran) : null,
            'ashnaf'          => $req->filled('ashnaf') ? trim($req->ashnaf) : null,
            'pic_name'        => $req->filled('pic_name') ? trim($req->pic_name) : null,
            'pic_phone'       => $req->filled('pic_phone') ? trim($req->pic_phone) : null,
            'link_detail'     => $req->filled('link_detail') ? trim($req->link_detail) : $doc->link_detail,
            'youtube_url'     => $req->filled('youtube_url') ? trim($req->youtube_url) : null,
            'deskripsi_video' => $req->filled('deskripsi_video') ? trim($req->deskripsi_video) : null,
            'urutan'          => (int) $req->urutan,
        ]);

        return redirect('/admin/program/subprogram/' . $doc->id . '/workspace?tab=info')
            ->with('success', 'Info sub-program berhasil diperbarui.');
    }

    /**
     * Upload satu atau beberapa foto galeri khusus sub-program ini dari Tab Galeri.
     */
    public function uploadGaleri(Request $req, $id)
    {
        $doc = ProgramDokumentasi::findOrFail($id);

        $req->validate([
            'files'      => ['required', 'array', 'min:1'],
            'files.*'    => ['image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'files.required' => 'Pilih minimal 1 gambar untuk diunggah.',
            'files.*.image'  => 'File harus berupa gambar.',
            'files.*.max'    => 'Ukuran maksimal tiap gambar adalah 5MB.',
        ]);

        $dir = public_path('images/program-galeri');
        if (!file_exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $maxUrutan = (int) ProgramGaleri::where('program_dokumentasi_id', $doc->id)->max('urutan');
        $uploaded = 0;

        foreach ($req->file('files') as $file) {
            $maxUrutan++;
            $filename = time() . '_' . $maxUrutan . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);

            ProgramGaleri::create([
                'program'                => $doc->program ?: 'budaya',
                'program_implementasi_id' => $doc->program_implementasi_id,
                'program_dokumentasi_id' => $doc->id,
                'gambar_url'             => 'images/program-galeri/' . $filename,
                'keterangan'             => $req->filled('keterangan') ? trim($req->keterangan) : $doc->judul_kegiatan,
                'alt_text'               => $doc->judul_kegiatan,
                'urutan'                 => $maxUrutan,
            ]);
            $uploaded++;
        }

        return redirect('/admin/program/subprogram/' . $doc->id . '/workspace?tab=galeri')
            ->with('success', $uploaded . ' foto berhasil ditambahkan ke galeri ' . $doc->judul_kegiatan . '.');
    }

    /**
     * Hapus 1 foto galeri milik sub-program ini.
     */
    public function deleteGaleri($id, $galeriId)
    {
        $row = ProgramGaleri::where('program_dokumentasi_id', $id)->findOrFail($galeriId);
        if ($row->gambar_url && str_starts_with($row->gambar_url, 'images/program-galeri/') && file_exists(public_path($row->gambar_url))) {
            @unlink(public_path($row->gambar_url));
        }
        $row->delete();

        return redirect('/admin/program/subprogram/' . $id . '/workspace?tab=galeri')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    /**
     * Simpan (tambah/ubah) item timeline khusus sub-program ini dari Tab Timeline.
     */
    public function storeTimeline(Request $req, $id)
    {
        $doc = ProgramDokumentasi::findOrFail($id);

        $req->validate([
            'date_label' => ['required', 'string', 'max:60'],
            'title'      => ['required', 'string', 'max:255'],
            'desc'       => ['required', 'string'],
            'urutan'     => ['nullable', 'integer', 'min:0'],
            'status'     => ['required', 'in:A,N'],
        ]);

        $dataInput = [
            'program'                => $doc->program ?: 'budaya',
            'program_dokumentasi_id' => $doc->id,
            'date_label'             => strtoupper(trim($req->date_label)),
            'metric'                 => strtoupper(trim($req->date_label)),
            'unit'                   => '',
            'title'                  => trim($req->title),
            'desc'                   => trim($req->desc),
            'urutan'                 => (int) $req->urutan,
            'status'                 => $req->status,
        ];

        if ($req->filled('timeline_id')) {
            ProgramTimeline::where('program_dokumentasi_id', $doc->id)
                ->where('id', $req->timeline_id)
                ->update($dataInput);
            $msg = 'Timeline sub-program berhasil diperbarui.';
        } else {
            ProgramTimeline::create($dataInput);
            $msg = 'Timeline sub-program berhasil ditambahkan.';
        }

        return redirect('/admin/program/subprogram/' . $doc->id . '/workspace?tab=timeline')
            ->with('success', $msg);
    }

    /**
     * Hapus 1 item timeline milik sub-program ini.
     */
    public function deleteTimeline($id, $timelineId)
    {
        ProgramTimeline::where('program_dokumentasi_id', $id)->findOrFail($timelineId)->delete();

        return redirect('/admin/program/subprogram/' . $id . '/workspace?tab=timeline')
            ->with('success', 'Item timeline berhasil dihapus.');
    }
}
