<?php

namespace App\Services;

class PelaksanaanPekerjaanRules
{
    // Status penugasan
    public const MENUNGGU_KONFIRMASI = 'Menunggu Konfirmasi';

    public const DITERIMA = 'Diterima';

    public const DITOLAK = 'Ditolak';

    public const DIBATALKAN = 'Dibatalkan';

    // Status pekerjaan
    public const MENUNGGU_PENGERJAAN = 'Menunggu Pengerjaan';

    public const MENUJU_LOKASI = 'Menuju Lokasi';

    public const DALAM_PENGERJAAN = 'Dalam Pengerjaan';

    public const SELESAI = 'Selesai';

    // Status pemesanan
    public const SIAP_DIKERJAKAN = 'Siap Dikerjakan';

    public const MENUNGGU_PELUNASAN = 'Menunggu Pelunasan';

    // Status pembayaran
    public const LUNAS = 'Lunas';

    public function isPesananOperasional(
        string $statusPemesanan
    ): bool {
        return in_array($statusPemesanan, [
            self::SIAP_DIKERJAKAN,
            self::DALAM_PENGERJAAN,
        ], true);
    }

    public function canRespond(
        string $statusPenugasan,
        string $statusPemesanan,
        bool $dpLunas
    ): bool {
        return $statusPenugasan === self::MENUNGGU_KONFIRMASI
            && $this->isPesananOperasional($statusPemesanan)
            && $dpLunas;
    }

    public function canDepart(
        string $statusPenugasan,
        string $statusPekerjaan,
        string $statusPemesanan,
        bool $dpLunas
    ): bool {
        return $statusPenugasan === self::DITERIMA
            && $statusPekerjaan === self::MENUNGGU_PENGERJAAN
            && $this->isPesananOperasional($statusPemesanan)
            && $dpLunas;
    }

    public function canStart(
        string $statusPenugasan,
        string $statusPekerjaan,
        string $statusPemesanan,
        bool $dpLunas,
        bool $hasFotoSebelum
    ): bool {
        return $statusPenugasan === self::DALAM_PENGERJAAN
            && $statusPekerjaan === self::MENUJU_LOKASI
            && $statusPemesanan === self::DALAM_PENGERJAAN
            && $dpLunas
            && $hasFotoSebelum;
    }

    public function canFinish(
        string $statusPenugasan,
        string $statusPekerjaan,
        string $statusPemesanan,
        bool $dpLunas,
        bool $hasFotoSebelum,
        bool $hasFotoSesudah
    ): bool {
        return $statusPenugasan === self::DALAM_PENGERJAAN
            && $statusPekerjaan === self::DALAM_PENGERJAAN
            && $statusPemesanan === self::DALAM_PENGERJAAN
            && $dpLunas
            && $hasFotoSebelum
            && $hasFotoSesudah;
    }

    public function allAssignmentsCompleted(
        array $statuses
    ): bool {
        $activeAssignments = array_filter(
            $statuses,
            fn ($status) => !in_array($status, [
                self::DITOLAK,
                self::DIBATALKAN,
            ], true)
        );

        if (count($activeAssignments) === 0) {
            return false;
        }

        foreach ($activeAssignments as $status) {
            if ($status !== self::SELESAI) {
                return false;
            }
        }

        return true;
    }
}