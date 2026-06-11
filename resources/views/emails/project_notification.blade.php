<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectText }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:'Segoe UI', Arial, sans-serif; color:#333;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; margin:40px auto; background-color:#ffffff; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.05); overflow:hidden;">
        <tr>
            <td align="center" style="background: linear-gradient(90deg, #244188, #BE1E2D); padding:25px;">
                <h1 style="margin:0; color:#ffffff; font-size:22px;">{{ $subjectText }}</h1>
            </td>
        </tr>

        <tr>
            <td style="padding:30px;">
                <p style="font-size:16px; line-height:1.6; margin-bottom:20px;">
                    {{ $messageText }}
                </p>

                <p style="font-size:15px; color:#555;">
                    Silakan masuk ke sistem untuk melihat detail.
                </p>

                <hr style="border:none; border-top:1px solid #eee; margin:30px 0;">
                <p style="font-size:13px; color:#888; text-align:center;">
                    Email ini dikirim otomatis oleh sistem.<br>
                    Mohon tidak membalas langsung ke email ini.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
