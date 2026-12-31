<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $invoice->invoice_number }}</title>
    @php $color = $company->primary_color ?? '#0f3460'; @endphp
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 13px; color: #1a1a2e; line-height: 1.5; }

        .container { padding: 40px; max-width: 800px; margin: 0 auto; }

        /* Header */
        .header { display: table; width: 100%; margin-bottom: 40px; }
        .header-left { display: table-cell; vertical-align: top; width: 50%; }
        .header-right { display: table-cell; vertical-align: top; width: 50%; text-align: right; }

        .company-name { font-size: 26px; font-weight: 700; color: {{ $color }}; letter-spacing: -0.5px; }
        .company-tagline { font-size: 12px; color: #6b7280; margin-top: 2px; }

        .invoice-badge { background: {{ $color }}; color: white; padding: 6px 16px; border-radius: 4px; font-size: 13px; font-weight: 600; display: inline-block; margin-bottom: 8px; }
        .invoice-number { font-size: 22px; font-weight: 700; color: {{ $color }}; }
        .invoice-status { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-top: 4px; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-sent { background: #dbeafe; color: #1e40af; }
        .status-overdue { background: #fee2e2; color: #991b1b; }
        .status-draft { background: #f3f4f6; color: #374151; }

        /* Divider */
        .divider { border: none; border-top: 2px solid #e5e7eb; margin: 20px 0; }
        .accent-line { border: none; border-top: 3px solid {{ $color }}; width: 50px; margin: 8px 0 20px; }

        /* Info Grid */
        .info-grid { display: table; width: 100%; margin-bottom: 30px; }
        .info-block { display: table-cell; vertical-align: top; width: 33.33%; padding-right: 20px; }
        .info-label { font-size: 10px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
        .info-value { font-size: 13px; color: #111827; font-weight: 500; }
        .info-value-lg { font-size: 15px; color: {{ $color }}; font-weight: 700; }

        /* Bill To / From */
        .parties { display: table; width: 100%; margin-bottom: 30px; }
        .party { display: table-cell; vertical-align: top; width: 50%; }
        .party-title { font-size: 10px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .party-name { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .party-detail { font-size: 12px; color: #6b7280; margin-bottom: 2px; }
        .party-tax { font-size: 12px; color: #6b7280; font-weight: 600; margin-top: 4px; }

        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table thead tr { background: {{ $color }}; color: white; }
        .items-table thead th { padding: 12px 14px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .items-table thead th.right { text-align: right; }
        .items-table tbody tr { border-bottom: 1px solid #f3f4f6; }
        .items-table tbody tr:nth-child(even) { background: #f9fafb; }
        .items-table tbody td { padding: 11px 14px; font-size: 13px; }
        .items-table tbody td.right { text-align: right; }
        .items-table tbody td.desc { color: #374151; font-weight: 500; }
        .items-table tbody td.muted { color: #6b7280; }

        /* Totals */
        .totals { display: table; width: 100%; margin-top: 10px; }
        .totals-spacer { display: table-cell; width: 55%; }
        .totals-block { display: table-cell; width: 45%; }
        .total-row { display: table; width: 100%; margin-bottom: 6px; }
        .total-label { display: table-cell; color: #6b7280; font-size: 13px; }
        .total-value { display: table-cell; text-align: right; color: #111827; font-size: 13px; font-weight: 500; }
        .total-row.final { margin-top: 8px; padding-top: 8px; border-top: 2px solid {{ $color }}; }
        .total-row.final .total-label { font-size: 15px; font-weight: 700; color: {{ $color }}; }
        .total-row.final .total-value { font-size: 18px; font-weight: 700; color: {{ $color }}; }

        /* Footer */
        .notes-section { margin-top: 30px; padding: 16px; background: #f9fafb; border-left: 3px solid {{ $color }}; border-radius: 2px; }
        .notes-title { font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; margin-bottom: 6px; }
        .notes-text { font-size: 12px; color: #6b7280; }

        .footer { margin-top: 40px; padding-top: 16px; border-top: 1px solid #e5e7eb; display: table; width: 100%; }
        .footer-left { display: table-cell; font-size: 11px; color: #9ca3af; }
        .footer-right { display: table-cell; text-align: right; font-size: 11px; color: #9ca3af; }

        .company-logo { max-height: 70px; max-width: 220px; }
        .paid-stamp { position: absolute; top: 100px; right: 60px; border: 4px solid #10b981; color: #10b981; padding: 8px 20px; font-size: 28px; font-weight: 900; transform: rotate(-20deg); opacity: 0.3; border-radius: 6px; letter-spacing: 3px; }
    </style>
</head>
<body>
<div class="container" style="position: relative;">

    @if($invoice->status === 'paid')
        <div class="paid-stamp">{{ __('invoice.paid_stamp') }}</div>
    @endif

    {{-- Header --}}
    <div class="header">
        <div class="header-left">
            @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="company-logo" alt="{{ $company->name }}">
            <div style="margin-top: 8px;"></div>
            @else
            <div class="company-name">{{ $company->name }}</div>
            @endif
            @if($company->tagline)
            <div class="company-tagline">{{ $company->tagline }}</div>
            @endif
            <div style="margin-top: 10px; font-size: 12px; color: #6b7280; line-height: 1.7;">
                @if($company->address){{ $company->address }}<br>@endif
                @if($company->city){{ $company->city }}@if($company->country), {{ $company->country }}@endif<br>@endif
                @if($company->email){{ $company->email }}<br>@endif
                @if($company->phone){{ $company->phone }}<br>@endif
                @if($company->rnc)<strong>RNC:</strong> {{ $company->rnc }}@endif
            </div>
        </div>
        <div class="header-right">
            <div class="invoice-badge">{{ __('invoice.invoice') }}</div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div class="invoice-status status-{{ $invoice->status }}">
                {{ __('invoice.status_' . $invoice->status, [], null) ?? $invoice->status }}
            </div>
        </div>
    </div>

    <hr class="divider">

    {{-- Dates and currency --}}
    <div class="info-grid">
        <div class="info-block">
            <div class="info-label">{{ __('invoice.issue_date') }}</div>
            <div class="info-value">{{ $invoice->issue_date->format('d/m/Y') }}</div>
        </div>
        <div class="info-block">
            <div class="info-label">{{ __('invoice.due_date') }}</div>
            <div class="info-value">{{ $invoice->due_date->format('d/m/Y') }}</div>
        </div>
        <div class="info-block" style="text-align: right;">
            <div class="info-label">{{ __('invoice.currency') }}</div>
            <div class="info-value">{{ $invoice->currency }}</div>
            @if($invoice->project)
            <div class="info-label" style="margin-top: 8px;">{{ __('invoice.project') }}</div>
            <div class="info-value" style="font-weight: 600;">{{ $invoice->project->name }}</div>
            @endif
        </div>
    </div>

    {{-- Bill To --}}
    <div class="parties">
        <div class="party">
            <div class="party-title">{{ __('invoice.billed_to') }}</div>
            <div class="party-name">{{ $invoice->client->name }}</div>
            @if($invoice->client->address)
            <div class="party-detail">{{ $invoice->client->address }}</div>
            @endif
            @if($invoice->client->city)
            <div class="party-detail">{{ $invoice->client->city }}, {{ $invoice->client->country }}</div>
            @endif
            <div class="party-detail">{{ $invoice->client->email }}</div>
            @if($invoice->client->tax_id)
            <div class="party-tax">{{ $invoice->client->tax_type }}: {{ $invoice->client->tax_id }}</div>
            @endif
        </div>
        @if($invoice->paid_at)
        <div class="party" style="text-align: right;">
            <div class="party-title">{{ __('invoice.payment_date') }}</div>
            <div class="party-name" style="color: #10b981;">{{ $invoice->paid_at->format('d/m/Y') }}</div>
        </div>
        @endif
    </div>

    {{-- Items --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">{{ __('invoice.description') }}</th>
                <th class="right" style="width: 15%;">{{ __('invoice.quantity') }}</th>
                <th class="right" style="width: 17%;">{{ __('invoice.unit_price') }}</th>
                <th class="right" style="width: 18%;">{{ __('invoice.subtotal') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td class="desc">{{ $item->description }}</td>
                <td class="right muted">{{ number_format($item->quantity, 2) }}</td>
                <td class="right muted">{{ number_format($item->unit_price, 2) }} {{ $invoice->currency }}</td>
                <td class="right" style="font-weight: 600;">{{ number_format($item->subtotal, 2) }} {{ $invoice->currency }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div class="totals-spacer"></div>
        <div class="totals-block">
            <div class="total-row">
                <div class="total-label">{{ __('invoice.subtotal') }}</div>
                <div class="total-value">{{ number_format($invoice->subtotal, 2) }} {{ $invoice->currency }}</div>
            </div>
            @if($invoice->discount > 0)
            <div class="total-row">
                <div class="total-label">{{ __('invoice.discount') }}</div>
                <div class="total-value" style="color: #10b981;">- {{ number_format($invoice->discount, 2) }} {{ $invoice->currency }}</div>
            </div>
            @endif
            <div class="total-row">
                <div class="total-label">{{ $invoice->client->tax_type ?? 'ITBIS' }} ({{ number_format($invoice->tax_rate, 0) }}%)</div>
                <div class="total-value">{{ number_format($invoice->tax_amount, 2) }} {{ $invoice->currency }}</div>
            </div>
            @if($invoice->apply_retention)
            <div class="total-row">
                <div class="total-label" style="color: #dc2626;">{{ __('invoice.retention') }}</div>
                <div class="total-value" style="color: #dc2626;">- {{ number_format($invoice->retention_amount, 2) }} {{ $invoice->currency }}</div>
            </div>
            @endif
            <div class="total-row final">
                <div class="total-label">{{ __('invoice.total') }}</div>
                <div class="total-value">{{ number_format($invoice->total, 2) }} {{ $invoice->currency }}</div>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    @if($invoice->notes || $invoice->terms)
    <div class="notes-section" style="margin-top: 30px;">
        @if($invoice->notes)
        <div class="notes-title">{{ __('invoice.notes') }}</div>
        <div class="notes-text">{{ $invoice->notes }}</div>
        @endif
        @if($invoice->terms)
        <div class="notes-title" style="margin-top: 10px;">{{ __('invoice.terms') }}</div>
        <div class="notes-text">{{ $invoice->terms }}</div>
        @endif
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-left">
            {{ __('invoice.generated_at') }} {{ now()->format('d/m/Y H:i') }}
        </div>
        <div class="footer-right">
            {{ $invoice->invoice_number }} &mdash; {{ $company->invoice_footer ?: __('invoice.email_footer') }}
        </div>
    </div>

</div>
</body>
</html>
