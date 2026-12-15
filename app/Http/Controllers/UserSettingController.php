<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

class UserSettingController extends Controller
{
    private function isPetugas($user): bool
    {
        return $user->can('perform-service');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);

        $isPetugas = $this->isPetugas($user);
        $jenisPropertiList = collect();
        $alamatList = collect();

        if (! $isPetugas) {
            if (Schema::hasTable('jenis_properti')) {
                $query = DB::table('jenis_properti')
                    ->select('id_jenis_properti', 'id_jenis_properti as id', 'nama_jenis', 'deskripsi');

                if (Schema::hasColumn('jenis_properti', 'is_active')) {
                    $query->where('is_active', true);
                }

                $jenisPropertiList = $query->orderBy('nama_jenis')->get();
            }

            if (Schema::hasTable('alamat_pelanggan')) {
                $alamatQuery = DB::table('alamat_pelanggan as ap');

                if (Schema::hasTable('jenis_properti') && Schema::hasColumn('alamat_pelanggan', 'jenis_properti_id')) {
                    $alamatQuery
                        ->leftJoin('jenis_properti as jp', 'jp.id_jenis_properti', '=', 'ap.jenis_properti_id')
                        ->select(
                            'ap.*',
                            'ap.id_alamat_pelanggan as id',
                            DB::raw('COALESCE(jp.nama_jenis, ap.label_alamat) as label_tampil')
                        );
                } else {
                    $alamatQuery->select(
                        'ap.*',
                        'ap.id_alamat_pelanggan as id',
                        DB::raw('ap.label_alamat as label_tampil')
                    );
                }

                $alamatList = $alamatQuery
                    ->where('ap.user_id', $user->id)
                    ->orderByDesc('ap.is_default')
                    ->orderByDesc('ap.id_alamat_pelanggan')
                    ->get();
            }
        }

        return view('shared.account.setting', compact(
            'user',
            'jenisPropertiList',
            'alamatList',
            'isPetugas'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);

        $isPetugas = $this->isPetugas($user);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        $messages = [
            'name.required' => 'Nama lengkap wajib diisi.',
        ];

        if (! $isPetugas) {
            $rules['no_hp'] = ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'];
            $messages['no_hp.regex'] = 'Format nomor HP tidak valid.';
        }

        $validated = $request->validate($rules, $messages);

        $payload = [
            'name' => $validated['name'],
        ];

        if (! $isPetugas) {
            $payload['no_hp'] = $validated['no_hp'] ?? null;
        }

        $user->update($payload);

        return back()->with(
            'success',
            $isPetugas
                ? 'Profil berhasil diperbarui.'
                : 'Profil dan nomor HP berhasil diperbarui.'
        );
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diganti.');
    }

    public function storeAlamat(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active && ! $this->isPetugas($user), 403);

        $hasJenisProperti = Schema::hasTable('jenis_properti');

        $rules = [
            'nama_penerima' => ['nullable', 'string', 'max:120'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ];

        if ($hasJenisProperti) {
            $rules['jenis_properti_id'] = ['required', 'integer', 'exists:jenis_properti,id_jenis_properti_jenis_properti'];
            $rules['label_alamat'] = ['nullable', 'string', 'max:50'];
        } else {
            $rules['label_alamat'] = ['required', 'string', 'max:50'];
        }

        $validated = $request->validate($rules, [
            'jenis_properti_id.required' => 'Jenis properti wajib dipilih.',
            'jenis_properti_id.exists' => 'Jenis properti tidak valid.',
            'label_alamat.required' => 'Label alamat wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
        ]);

        $labelAlamat = $validated['label_alamat'] ?? null;
        if ($hasJenisProperti && !empty($validated['jenis_properti_id'])) {
            $namaJenis = DB::table('jenis_properti')
                ->where('id_jenis_properti', $validated['jenis_properti_id'])
                ->value('nama_jenis');

            if ($namaJenis) {
                $labelAlamat = $namaJenis;
            }
        }

        DB::transaction(function () use ($user, $validated, $request, $labelAlamat) {
            $hasExisting = DB::table('alamat_pelanggan')
                ->where('user_id', $user->id)
                ->exists();

            $makeDefault = ! $hasExisting || $request->boolean('is_default');

            if ($makeDefault) {
                DB::table('alamat_pelanggan')
                    ->where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            $data = [
                'user_id' => $user->id,
                'label_alamat' => $labelAlamat,
                'nama_penerima' => $validated['nama_penerima'] ?? $user->name,
                'no_hp' => $validated['no_hp'] ?? $user->no_hp,
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'kecamatan' => $validated['kecamatan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'is_default' => $makeDefault,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('alamat_pelanggan', 'jenis_properti_id')) {
                $data['jenis_properti_id'] = $validated['jenis_properti_id'] ?? null;
            }

            DB::table('alamat_pelanggan')->insert($data);
        });

        return redirect()
            ->route('user.setting', ['tab' => 'alamat'])
            ->with('success', 'Alamat baru berhasil ditambahkan.');
    }

    public function setDefaultAlamat(Request $request, int $alamat)
    {
        $user = $request->user();
        abort_unless($user->is_active && ! $this->isPetugas($user), 403);

        $target = DB::table('alamat_pelanggan')
            ->where('id_alamat_pelanggan', $alamat)
            ->where('user_id', $user->id)
            ->first();

        abort_unless($target !== null, 404);

        DB::transaction(function () use ($user, $alamat) {
            DB::table('alamat_pelanggan')
                ->where('user_id', $user->id)
                ->update(['is_default' => false]);

            DB::table('alamat_pelanggan')
                ->where('id_alamat_pelanggan', $alamat)
                ->where('user_id', $user->id)
                ->update([
                    'is_default' => true,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('user.setting', ['tab' => 'alamat'])
            ->with('success', 'Alamat utama berhasil diperbarui.');
    }

    public function destroyAlamat(Request $request, int $alamat)
    {
        $user = $request->user();
        abort_unless($user->is_active && ! $this->isPetugas($user), 403);

        DB::transaction(function () use ($user, $alamat) {
            $deleted = DB::table('alamat_pelanggan')
                ->where('id_alamat_pelanggan', $alamat)
                ->where('user_id', $user->id)
                ->first();

            abort_unless($deleted !== null, 404);

            DB::table('alamat_pelanggan')
                ->where('id_alamat_pelanggan', $alamat)
                ->where('user_id', $user->id)
                ->delete();

            if ($deleted->is_default) {
                $nextAlamat = DB::table('alamat_pelanggan')
                    ->where('user_id', $user->id)
                    ->orderByDesc('id_alamat_pelanggan')
                    ->first();

                if ($nextAlamat) {
                    DB::table('alamat_pelanggan')
                        ->where('id_alamat_pelanggan', $nextAlamat->id_alamat_pelanggan)
                        ->update(['is_default' => true]);
                }
            }
        });

        return redirect()
            ->route('user.setting', ['tab' => 'alamat'])
            ->with('success', 'Alamat berhasil dihapus.');
    }
}