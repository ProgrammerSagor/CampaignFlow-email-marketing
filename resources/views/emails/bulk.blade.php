<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $customer->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body
    style="margin:0; padding:0; background-color:#f6f8fa; font-family:'Segoe UI', Roboto, Arial, sans-serif; color:#333333;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f6f8fa; padding:30px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">

                    <tr>
                        <td style="background:#5b3cc4; padding:25px; text-align:center;">
                            <h1 style="margin:0; font-size:26px; color:#ffffff; letter-spacing:0.5px;">
                                {{ config('app.name') }}
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:35px 40px;">
                            <h2 style="margin-top:0; font-size:22px; color:#222;">
                                Hello {{ $customer->name }},
                            </h2>

                            @if (!empty($template->thumbnail))
                                <div style="text-align:center; margin:25px 0;">
                                    <img src="{{ $message->embed(storage_path('app/public/' . $template->thumbnail)) }}"
                                        style="max-width:100%; border-radius:8px; display:inline-block;">
                                </div>
                            @endif

                            <div style="font-size:16px; line-height:1.7; color:#444444;">
                                <p style="margin:0;">{!! nl2br(e($body)) !!}</p>
                            </div>

                            <div
                                style="margin-top:30px; text-align:center; border-top:1px solid #e6e6e6; padding-top:20px;">
                                <a href="{{ url('/') }}"
                                    style="display:inline-block; background:#5b3cc4; color:#ffffff; text-decoration:none; font-weight:600; padding:12px 28px; border-radius:6px; font-size:15px;">
                                    Visit Our Website
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td
                            style="background:#f1f3f6; padding:25px; text-align:center; font-size:13px; color:#777777; line-height:1.6;">
                            <p style="margin:0;">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                            <p style="margin:5px 0 0;">
                                If you did not request this email, you can safely ignore it.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
