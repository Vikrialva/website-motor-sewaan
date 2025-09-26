# Enhanced Payment System with Revenue Sharing

## Overview
The motorcycle rental system now includes an advanced payment system that allows renters to pay different amounts than the booking price, with automatic revenue sharing between owners (70%) and administrators (30%).

## Features Implemented

### 1. Flexible Payment Processing
- **Actual Payment Amount**: Renters can pay more or less than the original booking price
- **Validation**: Minimum payment of 50% of booking price required
- **Payment Methods**: Support for cash, bank transfer, and other methods
- **Payment Proof**: File upload for payment verification

### 2. Automatic Revenue Sharing
- **Owner Share**: 70% of the actual paid amount
- **Admin Share**: 30% of the actual paid amount
- **Real-time Calculation**: Automatically calculated when payment is processed
- **Database Tracking**: All revenue sharing records stored in `revenue_sharing` table

### 3. Dashboard Integration
- **Owner Dashboard**: Shows monthly earnings from revenue sharing
- **Admin Dashboard**: Displays total administrative revenue
- **Real-time Updates**: Revenue displays update automatically after each payment

## Database Schema Changes

### Payments Table
```sql
ALTER TABLE payments ADD COLUMN paid_amount DECIMAL(10,2) NULL AFTER amount;
```

### Revenue Sharing Table
```sql
CREATE TABLE revenue_sharing (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    booking_id BIGINT NOT NULL,
    owner_share DECIMAL(10,2) NOT NULL,
    admin_share DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);
```

## Code Implementation

### RenterController Enhancement
```php
public function storePayment(Request $request)
{
    // Validation including paid_amount
    $request->validate([
        'booking_id' => 'required|exists:bookings,id',
        'paid_amount' => 'required|numeric|min:0',
        'payment_method' => 'required|string|max:50',
        'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Custom validation for minimum payment amount
    $booking = Booking::findOrFail($request->booking_id);
    $minimumAmount = $booking->total_price * 0.5; // 50% minimum
    
    if ($request->paid_amount < $minimumAmount) {
        return back()->withErrors([
            'paid_amount' => 'Jumlah pembayaran minimal 50% dari harga booking (Rp ' . number_format($minimumAmount) . ')'
        ]);
    }

    // Create payment record
    $payment = Payment::create([
        'booking_id' => $request->booking_id,
        'amount' => $booking->total_price,
        'paid_amount' => $request->paid_amount,
        'payment_method' => $request->payment_method,
        'payment_proof' => $proofPath,
        'status' => 'pending'
    ]);

    // Create revenue sharing record
    $this->createRevenueSharing($booking, $request->paid_amount);

    return redirect()->back()->with('success', 'Pembayaran berhasil diupload!');
}

private function createRevenueSharing(Booking $booking, $paidAmount)
{
    $ownerShare = round($paidAmount * 0.70); // 70% to owner
    $adminShare = round($paidAmount * 0.30); // 30% to admin

    RevenueSharing::create([
        'booking_id' => $booking->id,
        'owner_share' => $ownerShare,
        'admin_share' => $adminShare,
        'total_amount' => $paidAmount,
    ]);
}
```

### Owner Dashboard Revenue Display
```php
public function dashboard()
{
    // Calculate monthly revenue for owner
    $totalRevenue = RevenueSharing::whereHas('booking.motor', function($query) {
        $query->where('owner_id', Auth::id());
    })->whereMonth('created_at', now()->month)->sum('owner_share') ?? 0;

    return view('owner.dashboard', compact('totalRevenue'));
}
```

### Admin Dashboard Revenue Display
```php
public function dashboard()
{
    $stats = [
        'total_revenue' => RevenueSharing::sum('admin_share'),
        // ... other stats
    ];

    return view('admin.dashboard', compact('stats'));
}
```

## User Interface Updates

### Payment Form Enhancement
```html
<div class="form-group mb-3">
    <label for="paid_amount" class="form-label">Jumlah Dibayarkan *</label>
    <input type="number" 
           class="form-control @error('paid_amount') is-invalid @enderror" 
           id="paid_amount" 
           name="paid_amount" 
           value="{{ $payment->booking->total_price ?? old('paid_amount') }}"
           min="{{ ($payment->booking->total_price ?? 0) * 0.5 }}"
           max="{{ ($payment->booking->total_price ?? 0) * 2 }}"
           step="1000"
           required>
    <div class="form-text">
        Minimum: Rp {{ number_format(($payment->booking->total_price ?? 0) * 0.5) }}
        | Harga Booking: Rp {{ number_format($payment->booking->total_price ?? 0) }}
    </div>
    @error('paid_amount')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
```

### Owner Dashboard Revenue Card
```html
<div class="col-md-3">
    <div class="card bg-info text-white">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <h4>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    <p class="mb-0">Pendapatan Bulan Ini</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>
```

## Benefits

1. **Flexible Pricing**: Allows for negotiations and promotions
2. **Fair Revenue Sharing**: Automatic 70/30 split ensures fair compensation
3. **Transparency**: Both owners and admins can track their earnings
4. **Accurate Accounting**: Separate tracking of booking price vs actual payment
5. **Business Intelligence**: Revenue data helps in business decision making

## Usage Examples

### Scenario 1: Standard Payment
- Booking Price: Rp 150,000 (3 days)
- Paid Amount: Rp 150,000
- Owner Receives: Rp 105,000 (70%)
- Admin Receives: Rp 45,000 (30%)

### Scenario 2: Promotional Payment
- Booking Price: Rp 150,000 (3 days)
- Paid Amount: Rp 120,000 (20% discount)
- Owner Receives: Rp 84,000 (70%)
- Admin Receives: Rp 36,000 (30%)

### Scenario 3: Premium Service Payment
- Booking Price: Rp 150,000 (3 days)
- Paid Amount: Rp 200,000 (includes extras)
- Owner Receives: Rp 140,000 (70%)
- Admin Receives: Rp 60,000 (30%)

## Testing

The system includes comprehensive tests covering:
- Payment creation with various amounts
- Revenue sharing calculation accuracy
- Dashboard revenue display
- Validation rules for minimum payments
- Integration between payment and revenue sharing systems

## Future Enhancements

1. **Multi-tier Revenue Sharing**: Different percentages based on motor category
2. **Bonus Systems**: Additional incentives for high-performing owners
3. **Monthly Reports**: Detailed revenue reports for owners and admins
4. **Payment Analytics**: Insights into payment patterns and trends
5. **Automated Payouts**: Integration with payment systems for automatic transfers