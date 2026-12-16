{{-- Shared email shell: brand blue header, white card. Inline styles only (email clients). --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'en' ? 'en' : 'sr-Latn' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background-color:#F5F7FB;font-family:Inter,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#1A1F2B;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0"
                    style="max-width:560px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #DDE3EE;">
                    <tr>
                        <td style="background:#022F70;padding:24px 32px;">
                            <p style="margin:0;color:#E8857F;font-size:14px;font-weight:700;">{{ $site['site_name'] ?? config('site.name') }}</p>
                            <h1 style="margin:6px 0 0;color:#ffffff;font-family:Montserrat,Arial,sans-serif;font-size:21px;font-weight:700;line-height:1.3;">@yield('title')</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;font-size:15px;line-height:1.65;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="height:4px;background:#E8857F;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
