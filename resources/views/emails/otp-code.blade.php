<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Code</title>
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
                                        <span style="font-size:11px;color:#B89A2E;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">&#128274; Verification Code</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding:24px 40px 0;text-align:center;">
                            <h2 style="margin:0;font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A1814;font-weight:600;">Hello, {{ $notifiable->name }}!</h2>
                            <p style="margin:10px 0 0;font-size:14px;color:#6B7280;line-height:1.6;">Use the code below to verify your identity and complete your login.</p>
                        </td>
                    </tr>

                    <!-- OTP Code Box -->
                    <tr>
                        <td style="padding:28px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAFAF8;border:2px solid #B89A2E;border-radius:14px;">
                                <tr>
                                    <td style="padding:32px 24px;text-align:center;">
                                        <p style="margin:0 0 16px;font-size:10px;color:#9CA3AF;text-transform:uppercase;letter-spacing:.16em;font-weight:700;">Your One-Time Password</p>
                                        <p style="margin:0;font-family:'JetBrains Mono',Consolas,monospace;font-size:44px;font-weight:700;color:#B89A2E;letter-spacing:.16em;">{{ $code }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Expiry Warning -->
                    <tr>
                        <td style="padding:20px 40px 0;text-align:center;">
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                                <tr>
                                    <td style="background-color:#FEF2F2;border:1px solid #FECACA;border-radius:8px;padding:8px 20px;">
                                        <span style="font-size:12px;color:#991B1B;">&#9200; This code expires in <strong>10 minutes</strong></span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Notice -->
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#F9FAFB;border:1px solid #E5E7EB;border-radius:10px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0;font-size:13px;color:#6B7280;line-height:1.6;">If you did not attempt to log in, you can safely ignore this email. Your account remains secure.</p>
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
                            <p style="margin:0;font-size:12px;color:#6B7280;line-height:1.6;">This code was requested for <strong style="color:#1A1814;">{{ $notifiable->email }}</strong></p>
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
