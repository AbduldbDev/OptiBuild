<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Your OptiBuild account is ready</title>
</head>

<body
    style="margin:0;padding:0;background-color:#F7F8FB;font-family:'Poppins',Segoe UI,Helvetica,Arial,sans-serif;color:#121826;">

    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        Your OptiBuild account has been created. Your password is inside. An OTP is required to access your account.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color:#F7F8FB;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:480px;background-color:#FFFFFF;border-radius:14px;border:1px solid #E4E8F0;overflow:hidden;">

                    {{-- Brand --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <span
                                style="font-size:16px;font-weight:800;color:#002e5b;letter-spacing:-0.2px;">OptiBuild</span>
                        </td>
                    </tr>

                    {{-- Heading --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <h1 style="margin:0;font-size:22px;line-height:30px;font-weight:600;color:#121826;">
                                Your account is ready
                            </h1>
                            <p style="margin:8px 0 0 0;font-size:14px;line-height:22px;color:#5B6475;">
                                @isset($user->name)
                                    Hi {{ $user->name }},
                                @endisset
                                an OptiBuild account has been created for you. Here are your sign-in details.
                            </p>
                        </td>
                    </tr>

                    {{-- Credentials --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#E8EFF8;border-radius:12px;">
                                <tr>
                                    <td style="padding:16px 20px 0 20px;">
                                        <p
                                            style="margin:0;font-size:11px;line-height:16px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:#5B6475;">
                                            Email</p>
                                        <p
                                            style="margin:2px 0 0 0;font-size:14px;line-height:22px;font-weight:600;color:#121826;word-break:break-all;">
                                            {{ $user->email }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 20px 18px 20px;">
                                        <p
                                            style="margin:0;font-size:11px;line-height:16px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:#5B6475;">
                                            Password</p>
                                        <p
                                            style="margin:2px 0 0 0;font-family:'Courier New',Courier,monospace;font-size:22px;line-height:30px;font-weight:700;letter-spacing:2px;color:#002e5b;word-break:break-all;">
                                            {{ $password }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- OTP required notice --}}
                    <tr>
                        <td style="padding:16px 32px 0 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#FFF8E6;border:1px solid #F5E1A4;border-radius:10px;">
                                <tr>
                                    <td style="padding:14px 16px;">
                                        <p
                                            style="margin:0;font-size:13px;line-height:20px;font-weight:600;color:#7A5A00;">
                                            OTP is required to access your account
                                        </p>
                                        <p style="margin:4px 0 0 0;font-size:13px;line-height:20px;color:#7A5A00;">
                                            Your password alone won’t let you in. Each time you sign in, we’ll send a
                                            one-time code (OTP) to this email address, and you must enter it to
                                            continue.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Button --}}
                    @isset($loginUrl)
                        <tr>
                            <td align="center" style="padding:24px 32px 0 32px;">
                                <a href="{{ $loginUrl }}"
                                    style="display:inline-block;background-color:#002e5b;color:#FFFFFF;font-size:14px;line-height:20px;font-weight:600;text-decoration:none;padding:12px 28px;border-radius:10px;">
                                    Sign in to OptiBuild
                                </a>
                            </td>
                        </tr>
                    @endisset

                    {{-- Steps --}}
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <p style="margin:0 0 8px 0;font-size:13px;line-height:20px;font-weight:600;color:#121826;">
                                How to sign in</p>
                            <ol style="margin:0;padding-left:18px;font-size:13px;line-height:22px;color:#5B6475;">
                                <li>Enter your email and the password above.</li>
                                <li>Check your email for the OTP we send you.</li>
                                <li>Enter the OTP to access your account.</li>
                            </ol>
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
                                Keep this email private and never share your password or OTP with anyone. If you weren’t
                                expecting this email, please contact support and do not sign in.
                            </p>
                        </td>
                    </tr>
                </table>

                {{-- Footer --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:480px;">
                    <tr>
                        <td align="center" style="padding:20px 16px 0 16px;">
                            <p style="margin:0;font-size:11px;line-height:17px;color:#8A93A5;">
                                OptiBuild • National University Laguna<br>
                                Need help? <a href="mailto:optibuildsupport@gmail.com"
                                    style="color:#2A5F9E;text-decoration:none;">optibuildsupport@gmail.com</a>
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>

</html>
