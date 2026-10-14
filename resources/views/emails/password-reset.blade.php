<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - OptiBuild</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f3f4f6; padding: 40px 16px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                    style="max-width: 560px; background-color: #ffffff; border-radius: 12px; overflow: hidden;">

                    <tr>
                        <td style="background-color: #1e3a5f; padding: 28px 32px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 26px; letter-spacing: 1px;">
                                OptiBuild
                            </h1>
                            <p style="margin: 8px 0 0; color: #dbeafe; font-size: 13px;">
                                Construction Project Management
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 36px 32px;">
                            <h2 style="margin: 0 0 16px; font-size: 23px; color: #111827;">
                                Reset your password
                            </h2>

                            <p style="font-size: 15px; line-height: 1.7; color: #4b5563;">
                                Hello,
                            </p>

                            <p style="font-size: 15px; line-height: 1.7; color: #4b5563;">
                                We received a request to reset the password for your OptiBuild account.
                                Click the button below to choose a new password.
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                                <tr>
                                    <td align="center" style="background-color: #2563eb; border-radius: 8px;">
                                        <a href="{{ $url }}"
                                            style="display: inline-block; padding: 14px 28px; color: #ffffff; text-decoration: none; font-size: 15px; font-weight: bold;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 13px; line-height: 1.7; color: #6b7280;">
                                This password reset link will expire in {{ $count }} minutes.
                                If you did not request a password reset, you can safely ignore this email.
                            </p>

                            <p style="font-size: 13px; line-height: 1.7; color: #6b7280;">
                                If the button doesn't work, copy and paste this URL into your browser:
                            </p>

                            <p style="font-size: 12px; line-height: 1.6; word-break: break-all;">
                                <a href="{{ $url }}" style="color: #2563eb;">{{ $url }}</a>
                            </p>

                            <p style="margin-top: 28px; font-size: 14px; color: #4b5563;">
                                Best regards,<br>
                                <strong>The OptiBuild Team</strong>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 32px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af;">
                                &copy; {{ date('Y') }} OptiBuild. All rights reserved.
                            </p>
                            <p style="margin: 8px 0 0; font-size: 12px; color: #9ca3af;">
                                This is an automated email. Please do not reply.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>