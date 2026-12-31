<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="{{ $company->locale ?? 'es' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ __('invoice.email_subject') }} {{ $invoice->invoice_number }}</title>
    @php $color = $company->primary_color ?? '#0f3460'; @endphp
    <style type="text/css">
        body { margin: 0; padding: 0; background-color: #f4f4f4; }
        table { border-collapse: collapse; }
        img { border: 0; display: block; }
        @media only screen and (max-width: 620px) {
            .wrapper { width: 100% !important; }
            .container { width: 100% !important; padding: 0 16px !important; }
            .hide-mobile { display: none !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4;">
<center>
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#f4f4f4">
    <tr>
        <td align="center" valign="top" style="padding: 24px 16px;">

            {{-- Main container --}}
            <table class="wrapper" width="600" border="0" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:6px; overflow:hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08);">

                {{-- Header --}}
                <tr>
                    <td align="center" valign="middle" bgcolor="{{ $color }}" style="background-color:{{ $color }}; padding: 32px 40px;">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $company->name }}" height="60" style="max-height:60px; max-width:220px; height:auto;">
                        @else
                            <p style="margin:0; font-family:Arial,sans-serif; font-size:24px; font-weight:bold; color:#ffffff;">{{ $company->name }}</p>
                        @endif
                        @if($company->tagline)
                            <p style="margin:8px 0 0; font-family:Arial,sans-serif; font-size:13px; color:rgba(255,255,255,0.85);">{{ $company->tagline }}</p>
                        @endif
                    </td>
                </tr>

                {{-- Greeting --}}
                <tr>
                    <td style="padding: 32px 40px 0; font-family:Arial,sans-serif; font-size:15px; color:#374151; line-height:1.6;">
                        <p style="margin:0 0 12px;">{{ __('invoice.email_greeting') }} <strong>{{ $invoice->client->name }}</strong>,</p>
                        <p style="margin:0;">{{ __('invoice.email_intro') }}</p>
                    </td>
                </tr>

                {{-- Amount box --}}
                <tr>
                    <td style="padding: 24px 40px;">
                        <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" bgcolor="#f9fafb" style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:24px;">
                                    <p style="margin:0 0 6px; font-family:Arial,sans-serif; font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:1px;">{{ __('invoice.email_total') }}</p>
                                    <p style="margin:0 0 10px; font-family:Arial,sans-serif; font-size:36px; font-weight:bold; color:{{ $color }};">{{ number_format($invoice->total, 2) }} {{ $invoice->currency }}</p>
                                    <table border="0" cellpadding="4" cellspacing="0">
                                        <tr>
                                            <td style="font-family:Arial,sans-serif; font-size:13px; color:#6b7280; text-align:right; padding-right:8px;">{{ __('invoice.email_due') }}:</td>
                                            <td style="font-family:Arial,sans-serif; font-size:13px; color:#111827; font-weight:bold;">{{ $invoice->due_date->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td style="font-family:Arial,sans-serif; font-size:13px; color:#6b7280; text-align:right; padding-right:8px;">{{ __('invoice.email_invoice_label') }}:</td>
                                            <td style="font-family:Arial,sans-serif; font-size:13px; color:#111827; font-weight:bold;">{{ $invoice->invoice_number }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Body text --}}
                <tr>
                    <td style="padding: 0 40px 24px; font-family:Arial,sans-serif; font-size:14px; color:#374151; line-height:1.7;">
                        <p style="margin:0 0 10px;">{{ __('invoice.email_detail') }}</p>
                        <p style="margin:0;">{{ __('invoice.email_contact') }}</p>
                    </td>
                </tr>

                {{-- Contact info --}}
                @if($company->email || $company->phone)
                <tr>
                    <td style="padding: 0 40px 24px;">
                        <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="border-left: 3px solid {{ $color }}; padding: 10px 16px; font-family:Arial,sans-serif; font-size:13px; color:#6b7280; line-height:1.8;">
                                    @if($company->email){{ $company->email }}<br>@endif
                                    @if($company->phone){{ $company->phone }}@endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- Sign-off --}}
                <tr>
                    <td style="padding: 0 40px 32px; font-family:Arial,sans-serif; font-size:14px; color:#374151; line-height:1.7;">
                        <p style="margin:0;">{{ __('invoice.email_regards') }},<br><strong>{{ $company->name }}</strong></p>
                    </td>
                </tr>

                {{-- Divider --}}
                <tr>
                    <td style="padding: 0 40px;">
                        <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr><td height="1" bgcolor="#e5e7eb" style="background-color:#e5e7eb; font-size:1px; line-height:1px;">&nbsp;</td></tr>
                        </table>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td align="center" style="padding: 20px 40px; font-family:Arial,sans-serif; font-size:12px; color:#9ca3af; line-height:1.6;">
                        <p style="margin:0 0 4px;">{{ $company->invoice_footer ?: __('invoice.email_footer') }}</p>
                        <p style="margin:0;">{{ __('invoice.email_automated') }}</p>
                    </td>
                </tr>

            </table>
            {{-- End main container --}}

        </td>
    </tr>
</table>
</center>
</body>
</html>
