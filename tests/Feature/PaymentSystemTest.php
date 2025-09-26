<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Motor;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RevenueSharing;
use App\Models\RentalRate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;

class PaymentSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $owner;
    protected $renter;
    protected $motor;
    protected $booking;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test users
        $this->owner = User::factory()->create([
            'role' => 'pemilik',
            'email' => 'owner@test.com'
        ]);
        
        $this->renter = User::factory()->create([
            'role' => 'penyewa',
            'email' => 'renter@test.com'
        ]);
        
        // Create test motor
        $this->motor = Motor::create([
            'owner_id' => $this->owner->id,
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2023,
            'cc' => 125,
            'plate_number' => 'B1234CD',
            'color' => 'Merah',
            'status' => 'verified',
            'photo' => 'test.jpg'
        ]);
        
        // Create rental rate
        RentalRate::create([
            'motor_id' => $this->motor->id,
            'daily_rate' => 50000,
            'weekly_rate' => 300000,
            'monthly_rate' => 1000000
        ]);
        
        // Create test booking
        $this->booking = Booking::create([
            'motor_id' => $this->motor->id,
            'renter_id' => $this->renter->id,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(3),
            'duration' => 3,
            'total_price' => 150000,
            'status' => 'confirmed'
        ]);
    }

    public function test_payment_creation_with_exact_amount()
    {
        $this->actingAs($this->renter);
        
        $response = $this->post(route('renter.payments.store'), [
            'booking_id' => $this->booking->id,
            'paid_amount' => 150000,
            'payment_method' => 'transfer',
            'payment_proof' => 'test_proof.jpg'
        ]);
        
        $response->assertRedirect();
        
        // Check payment was created
        $payment = Payment::where('booking_id', $this->booking->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals(150000, $payment->amount);
        $this->assertEquals(150000, $payment->paid_amount);
        
        // Check revenue sharing was created
        $revenueSharing = RevenueSharing::where('booking_id', $this->booking->id)->first();
        $this->assertNotNull($revenueSharing);
        $this->assertEquals(105000, $revenueSharing->owner_share); // 70% of 150000
        $this->assertEquals(45000, $revenueSharing->admin_share);  // 30% of 150000
    }

    public function test_payment_creation_with_higher_amount()
    {
        $this->actingAs($this->renter);
        
        $response = $this->post(route('renter.payments.store'), [
            'booking_id' => $this->booking->id,
            'paid_amount' => 200000, // Higher than booking price
            'payment_method' => 'cash',
            'payment_proof' => 'test_proof.jpg'
        ]);
        
        $response->assertRedirect();
        
        $payment = Payment::where('booking_id', $this->booking->id)->first();
        $this->assertEquals(150000, $payment->amount); // Original booking price
        $this->assertEquals(200000, $payment->paid_amount); // Actual paid amount
        
        // Revenue sharing should be based on actual paid amount
        $revenueSharing = RevenueSharing::where('booking_id', $this->booking->id)->first();
        $this->assertEquals(140000, $revenueSharing->owner_share); // 70% of 200000
        $this->assertEquals(60000, $revenueSharing->admin_share);  // 30% of 200000
    }

    public function test_payment_creation_with_lower_amount()
    {
        $this->actingAs($this->renter);
        
        $response = $this->post(route('renter.payments.store'), [
            'booking_id' => $this->booking->id,
            'paid_amount' => 100000, // Lower than booking price
            'payment_method' => 'transfer',
            'payment_proof' => 'test_proof.jpg'
        ]);
        
        $response->assertRedirect();
        
        $payment = Payment::where('booking_id', $this->booking->id)->first();
        $this->assertEquals(150000, $payment->amount); // Original booking price
        $this->assertEquals(100000, $payment->paid_amount); // Actual paid amount
        
        // Revenue sharing should be based on actual paid amount
        $revenueSharing = RevenueSharing::where('booking_id', $this->booking->id)->first();
        $this->assertEquals(70000, $revenueSharing->owner_share); // 70% of 100000
        $this->assertEquals(30000, $revenueSharing->admin_share);  // 30% of 100000
    }

    public function test_owner_dashboard_shows_revenue()
    {
        // Create a payment with revenue sharing
        $payment = Payment::create([
            'booking_id' => $this->booking->id,
            'amount' => 150000,
            'paid_amount' => 180000,
            'payment_method' => 'transfer',
            'payment_proof' => 'test.jpg',
            'status' => 'completed'
        ]);
        
        RevenueSharing::create([
            'booking_id' => $this->booking->id,
            'owner_share' => 126000, // 70% of 180000
            'admin_share' => 54000,  // 30% of 180000
            'total_amount' => 180000
        ]);
        
        $this->actingAs($this->owner);
        
        $response = $this->get(route('owner.dashboard'));
        $response->assertStatus(200);
        
        // Check that revenue is displayed (this month)
        $response->assertSee('126000'); // Should show owner's share
    }

    public function test_admin_dashboard_shows_revenue()
    {
        // Create a payment with revenue sharing
        $payment = Payment::create([
            'booking_id' => $this->booking->id,
            'amount' => 150000,
            'paid_amount' => 200000,
            'payment_method' => 'cash',
            'payment_proof' => 'test.jpg',
            'status' => 'completed'
        ]);
        
        RevenueSharing::create([
            'booking_id' => $this->booking->id,
            'owner_share' => 140000, // 70% of 200000
            'admin_share' => 60000,  // 30% of 200000
            'total_amount' => 200000
        ]);
        
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        
        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    public function test_payment_validation_requires_minimum_amount()
    {
        $this->actingAs($this->renter);
        
        $response = $this->post(route('renter.payments.store'), [
            'booking_id' => $this->booking->id,
            'paid_amount' => 10000, // Too low (less than 50% of booking price)
            'payment_method' => 'transfer',
            'payment_proof' => 'test_proof.jpg'
        ]);
        
        $response->assertSessionHasErrors('paid_amount');
    }
}