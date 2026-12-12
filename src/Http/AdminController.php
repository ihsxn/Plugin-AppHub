<?php

namespace Custom\ManajemenAplikasi\Http;

use Custom\ManajemenAplikasi\Catalog;
use Custom\ManajemenAplikasi\Packages;
use Custom\ManajemenAplikasi\ReleaseRules;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

final class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            $permission = $request->route()->getAction('permission');
            abort_unless($user && $user->hasPermission('ma.index') && $permission && $user->hasPermission($permission), 403);
            $response = $next($request);
            $response->headers->set('Cache-Control', 'private, no-store');
            if (!$response->headers->has('X-Frame-Options')) {
                $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            }
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            return $response;
        });
    }

    private function screen(string $screen, object $application, ?object $release = null, array $extra = [])
    {
        $revision = Catalog::revision($application, $release);
        $active = Catalog::active($application);
        return view('plugins/manajemen-aplikasi::admin', compact('screen', 'application', 'release', 'revision', 'active') + $extra);
    }

    public function apps()
    {
        return view('plugins/manajemen-aplikasi::admin', ['screen' => 'apps', 'apps' => Catalog::listing()]);
    }

    public function newApp()
    {
        return view('plugins/manajemen-aplikasi::admin', ['screen' => 'new']);
    }

    private function details(Request $request): array
    {
        $values = $request->validate([
            'name' => 'required|string|max:120',
            'description' => 'required|string|max:1000',
            'instructions' => 'required|string|max:2000',
            'publisher_notice' => 'required|string|max:1000',
            'requirements' => 'required|string|max:255',
            'icon' => 'nullable|file|mimes:png|max:128|dimensions:max_width=512,max_height=512',
        ]);
        unset($values['icon']);
        if ($request->hasFile('icon')) {
            $values['icon'] = base64_encode($request->file('icon')->get());
        }
        return $values;
    }

    public function addApp(Request $request)
    {
        $app = $request->validate([
            'slug' => ['bail', 'required', 'string', 'max:60', 'not_in:new', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', 'unique:ma_applications,slug'],
            'method' => ['bail', 'required', 'string', \Illuminate\Validation\Rule::in(array_keys(Catalog::METHODS))],
        ]);
        DB::table('ma_applications')->insert($app + $this->details($request) + ['created_at' => now(), 'updated_at' => now()]);
        Log::info('ma.created', ['actor' => $request->user()->getAuthIdentifier(), 'slug' => $app['slug']]);
        return redirect()->route('ma.index', $app['slug'])->with('ma_status', 'Aplikasi tersimpan. Tambahkan rilis pertama.');
    }

    public function index(string $slug)
    {
        $app = Catalog::application($slug);
        $history = Catalog::releases($app)->orderByDesc('updated_at')->orderByDesc('id')->simplePaginate(20);
        return $this->screen('index', $app, null, compact('history'));
    }

    public function info(string $slug)
    {
        return $this->screen('info', Catalog::application($slug));
    }

    public function updateInfo(Request $request, string $slug)
    {
        $values = $this->details($request);
        DB::transaction(function () use ($request, $slug, $values) {
            $app = Catalog::application($slug, true);
            $this->checkRevision($request, $app, null);
            if ($app->active_release_id) {
                $request->validate(['confirmed' => 'accepted']);
            }
            DB::table('ma_applications')->where('id', $app->id)->update($values + [
                'revision' => $app->revision + 1, 'updated_at' => now(),
            ]);
        });
        Log::info('ma.info.saved', ['slug' => $slug, 'actor' => $request->user()->getAuthIdentifier()]);
        return redirect()->route('ma.index', $slug)->with('ma_status', 'Informasi aplikasi tersimpan.');
    }

    public function create(string $slug)
    {
        return $this->screen('draft', Catalog::application($slug));
    }

    public function edit(string $slug, int $id)
    {
        $app = Catalog::application($slug);
        $release = Catalog::releases($app)->where('id', $id)->firstOrFail();
        abort_if($release->first_published_at, 409, 'Rilis yang pernah terbit tidak dapat diubah.');
        return $this->screen('draft', $app, $release);
    }

    public function store(Request $request, string $slug)
    {
        return $this->saveDraft($request, $slug, null);
    }

    public function update(Request $request, string $slug, int $id)
    {
        return $this->saveDraft($request, $slug, $id);
    }

    private function checkRevision(Request $request, object $app, ?object $release): void
    {
        abort_unless($request->input('revision') === Catalog::revision($app, $release),
            409, 'Data sudah berubah. Buka riwayat dan periksa ulang sebelum melanjutkan.');
    }

    private function checkVersion(object $app, string $version, ?int $except = null): void
    {
        $exists = Catalog::releases($app)->where('version', $version)
            ->when($except, fn ($q) => $q->where('id', '<>', $except))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['version' => 'Versi ini sudah ada. Periksa riwayat rilis.']);
        }
        foreach (Catalog::releases($app)->whereNotNull('first_published_at')->pluck('version') as $published) {
            if (version_compare($version, $published, '<=')) {
                throw ValidationException::withMessages(['version' => 'Gunakan nomor lebih tinggi dari semua versi yang pernah terbit.']);
            }
        }
    }

    private function saveDraft(Request $request, string $slug, ?int $id)
    {
        $values = $request->validate([
            'version' => ['bail', 'required', 'string', 'max:32', function ($key, $value, $fail) {
                if (!ReleaseRules::validVersion($value)) {
                    $fail('Gunakan tiga angka tanpa awalan atau nol berlebih, misalnya 2.0.1.');
                }
            }],
            'release_date' => 'required|date_format:Y-m-d|after_or_equal:1000-01-01',
            'notes' => 'nullable|string|max:800',
            'package' => ($id ? 'nullable' : 'required').'|file|max:122880',
        ], [
            'package.required' => 'Pilih berkas untuk Windows.',
            'package.max' => 'Ukuran berkas melebihi 120 MiB.',
            'package.uploaded' => 'Unggahan gagal. Periksa batas PHP pada hosting.',
            'version.required' => 'Isi nomor versi.',
            'release_date.*' => 'Isi tanggal rilis yang valid.',
        ]);
        $notes = str_replace(["\r\n", "\r"], "\n", $values['notes'] ?? '');
        if (!mb_check_encoding($notes, 'UTF-8') || ReleaseRules::units($notes) > 400) {
            throw ValidationException::withMessages(['notes' => 'Persingkat catatan hingga penghitung tidak melebihi 400.']);
        }

        $saved = $old = null;
        try {
            if ($file = $request->file('package')) {
                $saved = Packages::save($file, Catalog::application($slug), $values['version']);
            }
            $result = DB::transaction(function () use ($request, $slug, $id, $values, $notes, $saved, &$old) {
                $app = Catalog::application($slug, true);
                if ($id !== null) {
                    $previous = Catalog::releases($app)->where('id', $id)->lockForUpdate()->firstOrFail();
                    abort_if($previous->first_published_at, 409, 'Rilis pernah diterbitkan.');
                    $this->checkRevision($request, $app, $previous);
                    if (!$saved && $app->method === 'electron' && $previous->version !== $values['version']) {
                        throw ValidationException::withMessages(['package' => 'Pilih installer untuk nomor versi yang baru.']);
                    }
                    $old = (array) $previous;
                }
                $this->checkVersion($app, $values['version'], $id);
                $data = [
                    'version' => $values['version'], 'release_date' => $values['release_date'],
                    'notes' => $notes, 'updated_at' => now(),
                ] + ($saved ?? []);
                if ($id !== null) {
                    Catalog::releases($app)->where('id', $id)->update($data);
                    return $id;
                }
                return DB::table('ma_releases')->insertGetId($data + ['application_id' => $app->id, 'created_at' => now()]);
            });
        } catch (\Throwable $error) {
            if ($saved) {
                $this->cleanup($saved);
            }
            throw $error;
        }
        if ($saved && $old) {
            $this->cleanup($old);
        }
        $url = route('ma.review', [$slug, $result]);
        return $request->expectsJson() ? response()->json(['redirect' => $url]) : redirect($url);
    }

    private function cleanup(array $package): void
    {
        try {
            Packages::discard($package);
        } catch (\Throwable) {
            Log::warning('ma.cleanup.failed');
        }
    }

    public function review(string $slug, int $id)
    {
        $app = Catalog::application($slug);
        return $this->screen('review', $app, Catalog::releases($app)->where('id', $id)->firstOrFail());
    }

    public function publish(Request $request, string $slug, int $id)
    {
        $actor = $request->user()->getAuthIdentifier();
        try {
            $event = DB::transaction(function () use ($request, $slug, $id) {
                $app = Catalog::application($slug, true);
                $release = Catalog::releases($app)->where('id', $id)->lockForUpdate()->firstOrFail();
                $this->checkRevision($request, $app, $release);
                abort_if((int) $app->active_release_id === $id, 409);
                $first = !$release->first_published_at;
                if ($first) {
                    $this->checkVersion($app, $release->version, $id);
                    if ($release->release_date > now('Asia/Jakarta')->toDateString()) {
                        throw ValidationException::withMessages(['release' => 'Tanggal rilis belum tiba.']);
                    }
                }
                $path = Packages::available($release, true);
                if (!$path) {
                    throw ValidationException::withMessages(['release' => 'Berkas hilang atau berubah. Publikasi dibatalkan.']);
                }
                Packages::validateFormat($path, $app);
                $from = Catalog::active($app)?->version;
                Catalog::releases($app)->where('id', $id)->update([
                    'first_published_at' => $release->first_published_at ?? now(), 'updated_at' => now(),
                ]);
                DB::table('ma_applications')->where('id', $app->id)->update([
                    'active_release_id' => $id, 'revision' => $app->revision + 1, 'updated_at' => now(),
                ]);
                return ['slug' => $slug, 'action' => $first ? 'publish' : 'restore', 'from' => $from, 'to' => $release->version];
            });
        } catch (\Throwable $error) {
            Log::warning('ma.publish.failed', compact('actor', 'id'));
            throw $error;
        }
        Log::info('ma.publish.ok', $event + compact('actor'));
        return redirect()->route('ma.index', $slug)->with('ma_status', 'Versi '.$event['to'].' kini tersedia untuk umum.');
    }
}
