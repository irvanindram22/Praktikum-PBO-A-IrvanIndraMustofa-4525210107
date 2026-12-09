<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Domain\Rentals\Rental;
use App\Domain\Rentals\RentalDetail;
use App\Enums\RentalStatus;
use App\Services\Calculators\HourlyRentalCalculator;
use App\Services\Calculators\DailyRentalCalculator;
use App\Exceptions\PlayStationUnavailableException;
use App\Exceptions\InvalidRentalDurationException;
use App\Exceptions\InsufficientPaymentException;

class RentalDomainTest extends TestCase
{
    public function test_hourly_calculator_multiplies_rate_and_hours(): void
    {
        $this->assertSame(60000, (new HourlyRentalCalculator())->calculateTotal(15000, 4));
    }

    public function test_hourly_calculator_rounds_partial_hour_up(): void
    {
        $start = new \DateTimeImmutable('2026-01-01 10:00:00');
        $end = new \DateTimeImmutable('2026-01-01 11:01:00');
        $this->assertSame(2, (new HourlyRentalCalculator())->calculateDuration($start, $end));
    }

    public function test_daily_calculator_rounds_partial_day_up(): void
    {
        $start = new \DateTimeImmutable('2026-01-01 10:00:00');
        $end = new \DateTimeImmutable('2026-01-02 10:01:00');
        $this->assertSame(2, (new DailyRentalCalculator())->calculateDuration($start, $end));
    }

    public function test_rental_composes_details_and_calculates_total(): void
    {
        $rental = new Rental(1, new \DateTimeImmutable('2026-01-01 10:00'), new \DateTimeImmutable('2026-01-01 12:00'));
        $rental->addDetail(new RentalDetail(1, 2, 15000, 30000));
        $this->assertSame(30000, $rental->total());
        $this->assertCount(1, $rental->details());
    }

    public function test_pending_rental_can_be_cancelled(): void
    {
        $this->assertTrue(RentalStatus::PENDING->canBeCancelled());
    }

    public function test_completed_rental_cannot_be_cancelled(): void
    {
        $this->assertFalse(RentalStatus::COMPLETED->canBeCancelled());
    }

    public function test_pending_can_transition_to_confirmed(): void
    {
        $this->assertTrue(RentalStatus::PENDING->canTransitionTo(RentalStatus::CONFIRMED));
    }

    public function test_completed_cannot_transition_to_ongoing(): void
    {
        $this->assertFalse(RentalStatus::COMPLETED->canTransitionTo(RentalStatus::ONGOING));
    }

    public function test_admin_account_domain_has_rental_permission(): void
    {
        $admin = new \App\Domain\Accounts\AdminAccount(1, 'Admin', 'admin@example.test');
        $this->assertTrue($admin->canManageRental());
    }

    public function test_customer_account_cannot_manage_rental(): void
    {
        $customer = new \App\Domain\Accounts\CustomerAccount(2, 'Customer', 'customer@example.test');
        $this->assertFalse($customer->canManageRental());
    }

    public function test_custom_exceptions_keep_contextual_values(): void
    {
        $e = new InsufficientPaymentException(50000, 30000);
        $this->assertSame(50000, $e->bill);
        $this->assertSame(30000, $e->paid);
        $this->assertSame(7, (new PlayStationUnavailableException(7))->playStationId);
        $this->assertSame(0, (new InvalidRentalDurationException(0))->duration);
    }
}
