<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Alert</title>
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
                                    <td style="background-color:#EFF6FF;border:1px solid #BFDBFE;border-radius:100px;padding:8px 22px;">
                                        <span style="font-size:11px;color:#2563EB;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">&#128274; New Login Detected</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding:24px 40px 0;text-align:center;">
                            <h2 style="margin:0;font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A1814;font-weight:600;">Hello, {{ $notifiable->name }}!</h2>
                            <p style="margin:10px 0 0;font-size:14px;color:#6B7280;line-height:1.6;">A successful login was just detected on your account.</p>
                        </td>
                    </tr>

                    <!-- Login Details Card -->
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F9FAFB;border:1px solid #E5E7EB;border-radius:12px;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 16px;font-size:10px;color:#B89A2E;text-transform:uppercase;letter-spacing:.14em;font-weight:700;">Login Details</p>

                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">Email</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#B89A2E;font-weight:600;text-align:right;">{{ $notifiable->email }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#6B7280;">IP Address</td>
                                                <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;font-size:13px;color:#1A1814;font-weight:600;font-family:'JetBrains Mono',Consolas,monospace;text-align:right;">{{ $ipAddress }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px 0;font-size:13px;color:#6B7280;">Time</td>
                                                <td style="padding:10px 0;font-size:13px;color:#1A1814;font-weight:500;text-align:right;">{{ $loginTime }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- CTA Button -->
                    <tr>
                        <td style="padding:28px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#B89A2E;border-radius:10px;">
                                        <a href="{{ url('/') }}" style="display:inline-block;padding:14px 36px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:13px;font-weight:700;color:#1A1814;text-decoration:none;text-transform:uppercase;letter-spacing:.08em;">Go to Dashboard</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Security Warning -->
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#FEF2F2;border:1px solid #FECACA;border-radius:10px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0;font-size:13px;color:#991B1B;line-height:1.6;">If this was <strong>not you</strong>, please change your password immediately and contact support.</p>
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
                            <div style="margin:0 auto;width:30px;height:2px;background-color:#B89A2E;border-radius:2px;"></div>
                            <p style="margin:14px 0 0;font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:.1em;">InnKeep Hotel &middot; &copy; {{ date('Y') }}</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
