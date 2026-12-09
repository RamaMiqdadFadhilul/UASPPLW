<?php

namespace Tests\Unit;

use App\Services\PelaksanaanPekerjaanRules;
use PHPUnit\Framework\TestCase;

class PelaksanaanPekerjaanRulesTest extends TestCase
{
    private PelaksanaanPekerjaanRules $rules;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rules = new PelaksanaanPekerjaanRules();
    }

    public function test_worker_can_respond_to_assignment(): void
    {
        $this->assertTrue(
            $this->rules->canRespond(
                'Menunggu Konfirmasi',
                'Siap Dikerjakan',
                true
            )
        );
    }

    public function test_worker_cannot_respond_twice(): void
    {
        $this->assertFalse(
            $this->rules->canRespond(
                'Diterima',
                'Siap Dikerjakan',
                true
            )
        );
    }

    public function test_worker_can_depart_after_accepting(): void
    {
        $this->assertTrue(
            $this->rules->canDepart(
                'Diterima',
                'Menunggu Pengerjaan',
                'Siap Dikerjakan',
                true
            )
        );
    }

    public function test_worker_cannot_depart_before_accepting(): void
    {
        $this->assertFalse(
            $this->rules->canDepart(
                'Menunggu Konfirmasi',
                'Menunggu Pengerjaan',
                'Siap Dikerjakan',
                true
            )
        );
    }

    public function test_worker_cannot_depart_without_full_payment(): void
    {
        $this->assertFalse(
            $this->rules->canDepart(
                'Diterima',
                'Menunggu Pengerjaan',
                'Siap Dikerjakan',
                false
            )
        );
    }

    public function test_worker_can_start_with_before_photo(): void
    {
        $this->assertTrue(
            $this->rules->canStart(
                'Dalam Pengerjaan',
                'Menuju Lokasi',
                'Dalam Pengerjaan',
                true,
                true
            )
        );
    }

    public function test_worker_cannot_start_without_before_photo(): void
    {
        $this->assertFalse(
            $this->rules->canStart(
                'Dalam Pengerjaan',
                'Menuju Lokasi',
                'Dalam Pengerjaan',
                true,
                false
            )
        );
    }

    public function test_worker_can_finish_with_complete_photos(): void
    {
        $this->assertTrue(
            $this->rules->canFinish(
                'Dalam Pengerjaan',
                'Dalam Pengerjaan',
                'Dalam Pengerjaan',
                true,
                true,
                true
            )
        );
    }

    public function test_worker_cannot_finish_without_after_photo(): void
    {
        $this->assertFalse(
            $this->rules->canFinish(
                'Dalam Pengerjaan',
                'Dalam Pengerjaan',
                'Dalam Pengerjaan',
                true,
                true,
                false
            )
        );
    }

    public function test_cancelled_order_cannot_be_processed(): void
    {
        $this->assertFalse(
            $this->rules->canDepart(
                'Diterima',
                'Menunggu Pengerjaan',
                'Dibatalkan',
                true
            )
        );
    }

    public function test_all_active_assignments_are_completed(): void
    {
        $this->assertTrue(
            $this->rules->allAssignmentsCompleted([
                'Selesai',
                'Selesai',
            ])
        );
    }

    public function test_order_cannot_continue_if_assignment_is_unfinished(): void
    {
        $this->assertFalse(
            $this->rules->allAssignmentsCompleted([
                'Selesai',
                'Dalam Pengerjaan',
            ])
        );
    }

    public function test_rejected_assignments_are_excluded(): void
    {
        $this->assertTrue(
            $this->rules->allAssignmentsCompleted([
                'Ditolak',
                'Selesai',
            ])
        );
    }

    public function test_empty_assignments_cannot_be_completed(): void
    {
        $this->assertFalse(
            $this->rules->allAssignmentsCompleted([])
        );
    }

    public function test_all_rejected_assignments_cannot_be_completed(): void
    {
        $this->assertFalse(
            $this->rules->allAssignmentsCompleted([
                'Ditolak',
                'Ditolak',
            ])
        );
    }
}