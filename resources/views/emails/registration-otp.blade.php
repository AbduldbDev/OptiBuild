<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Your PRAS verification code</title>
</head>
<body style="margin:0;padding:0;background-color:#F7F8FB;font-family:'Poppins',Segoe UI,Helvetica,Arial,sans-serif;color:#121826;">

    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        Your PRAS verification code is {{ $otp }}. It expires in {{ $expiresIn ?? 10 }} minutes.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7F8FB;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:480px;background-color:#FFFFFF;border-radius:14px;border:1px solid #E4E8F0;overflow:hidden;">

                    {{-- Brand --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <span style="font-size:16px;font-weight:800;color:#002e5b;letter-spacing:-0.2px;">OptiBuild</span>
                        </td>
                    </tr>

                    {{-- Heading --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <h1 style="margin:0;font-size:22px;line-height:30px;font-weight:600;color:#121826;">
                                Verify your email
                            </h1>
                            <p style="margin:8px 0 0 0;font-size:14px;line-height:22px;color:#5B6475;">
                                @isset($name) Hi {{ $name }}, @endisset
                                use the code below to complete your sign-in. Do not share it with anyone.
                            </p>
                        </td>
                    </tr>

                    {{-- OTP --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center"
                                        style="background-color:#E8EFF8;border-radius:12px;padding:20px 8px;">
                                        <span style="font-family:'Courier New',Courier,monospace;font-size:34px;line-height:40px;font-weight:700;letter-spacing:10px;color:#002e5b;padding-left:10px;">{{ $otp }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Expiry --}}
                    <tr>
                        <td style="padding:16px 32px 0 32px;">
                            <p style="margin:0;font-size:13px;line-height:20px;color:#5B6475;text-align:center;">
                                This code expires in <strong style="color:#121826;">{{ $expiresIn ?? 10 }} minutes</strong>.
                            </p>
                        </td>
                    </tr>

                    {{-- Divider --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <div style="height:1px;background-color:#E4E8F0;line-height:1px;font-size:1px;">&nbsp;</div>
                        </td>
                    </tr>

                    {{-- Security note --}}
                    <tr>
                        <td style="padding:16px 32px 28px 32px;">
                            <p style="margin:0;font-size:12px;line-height:18px;color:#8A93A5;">
                                If you didn’t request this code, you can safely ignore this email. Someone may have entered your address by mistake.
                            </p>
                        </td>
                    </tr>
                </table>

                {{-- Footer --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:480px;">
                    <tr>
                        <td align="center" style="padding:20px 16px 0 16px;">
                            <p style="margin:0;font-size:11px;line-height:17px;color:#8A93A5;">
                                OptiBuild • National University Laguna<br>
                                Need help? <a href="mailto:optibuildsupport@gmail.com" style="color:#2A5F9E;text-decoration:none;">optibuildsupport@gmail.com</a>
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>