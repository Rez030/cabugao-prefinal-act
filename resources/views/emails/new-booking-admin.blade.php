<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking Pending</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body style="margin:0;padding:0;background-color:#FAFAF8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAFAF8;padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-radius:16px;border:1px solid #EDEBE6;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.04);">

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#1A1814;padding:32px 40px;text-align:center;border-bottom:3px solid #B89A2E;">
                            <h1 style="margin:0;font-family:'Playfair Display',Georgia,serif;font-size:24px;font-weight:700;color:#B89A2E;letter-spacing:.06em;">INNKEEP HOTEL</h1>
                            <div style="width:40px;height:2px;background-color:#B89A2E;margin:12px auto 0;border-radius:2px;"></div>
                        </td>
                    </tr>

                    <!-- Badge -->
                    <tr>
                        <td style="padding:28px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:rgba(184,154,46,.08);border:1px solid rgba(184,154,46,.2);border-radius:100px;padding:8px 22px;">
                                        <span style="font-size:11px;color:#B89A2E;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">&#9202; New Booking Pending</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Title -->
                    <tr>
                        <td style="padding:24px 40px 0;text-align:center;">
                            <h2 style="margin:0;font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A1814;font-weight:600;">New Reservation Request</h2>
                            <p style="margin:10px 0 0;font-size:14px;color:#6B7280;line-height:1.6;">A guest has submitted a new booking that requires your review.</p>
                        </td>
                    </tr>

                    @if($booking->reservation_code)
                    <!-- Reservation Code -->
                    <tr>
                        <td style="padding:20px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#1A1814;border-radius:10px;padding:12px 28px;text-align:center;">
                                        <span style="font-size:10px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.1em;display:block;">Reservation Code</span>
                                        <span style="font-size:18px;color:#B89A2E;font-weight:700;letter-spacing:.06em;font-family:'JetBrains Mono',Consolas,monospace;">{{ $booking->reservation_code }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <!-- Booking Details Card -->
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F9FAFB;border:1px solid #E5E7EB;border-radius:12px;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 16px;font-size:10px;color:#B89A2E;text-transform:uppercase;letter-spacing:.14em;font-weight:700;">Booking Summary</p>

                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Guest</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#1A1814;font-weight:600;text-align:right;">{{ $booking->guest_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Room</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#B89A2E;font-weight:600;text-align:right;">{{ $booking->room_number }} &mdash; {{ $booking->room_type }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Guests</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#1A1814;font-weight:500;text-align:right;">{{ $booking->guest_count }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Check-in</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#1A1814;font-weight:500;text-align:right;">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('F j, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Check-out</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#1A1814;font-weight:500;text-align:right;">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('F j, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0 0;font-size:13px;color:#6B7280;font-weight:600;">Total Price</td>
                                                <td style="padding:14px 0 0;font-size:20px;color:#059669;font-weight:700;text-align:right;">&#8369;{{ number_format($booking->total_price, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Action Required (Walk-in) -->
                    @if($booking->reservation_code && str_starts_with($booking->reservation_code, 'WLK'))
                    <tr>
                        <td style="padding:16px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#FEF2F2;border:1px solid #FECACA;border-radius:100px;padding:8px 22px;">
                                        <span style="font-size:11px;color:#DC2626;font-weight:700;letter-spacing:.06em;text-transform:uppercase;">&#9888; Action Required &mdash; Walk-in Booking</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <!-- CTA Button -->
                    <tr>
                        <td style="padding:28px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#B89A2E;border-radius:10px;">
                                        <a href="{{ url('/admin/bookings') }}" style="display:inline-block;padding:14px 36px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:13px;font-weight:700;color:#1A1814;text-decoration:none;text-transform:uppercase;letter-spacing:.08em;">Review Booking</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:32px 40px 0;">
                            <div style="border-top:1px solid #E5E7EB;"></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 40px 28px;text-align:center;background-color:#FAFAF8;">
                            <p style="margin:0;font-size:12px;color:#6B7280;line-height:1.6;">Please review and approve or decline this reservation in the <strong style="color:#B89A2E;">admin panel</strong>.</p>
                            <div style="margin:14px auto 0;width:30px;height:2px;background-color:#B89A2E;border-radius:2px;"></div>
                            <p style="margin:14px 0 0;font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:.1em;">InnKeep Hotel &middot; &copy; {{ date('Y') }}</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
