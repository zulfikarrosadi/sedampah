<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Bukit Embun E-Ticket</title>
</head>

<body style="margin:0;padding:0;background-color:#f5f5f4;font-family:Arial,Helvetica,sans-serif;color:#1c1917;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e7e5e4;">
          <!-- Header -->
          <tr>
            <td style="background:#1b4332;padding:24px 32px;color:#ffffff;">
              <p style="margin:0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#dda15e;font-weight:bold;">Bukit Embun Camping Ground</p>
              <h1 style="margin:6px 0 0;font-size:22px;font-weight:bold;">Booking Confirmed!</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px 32px;">
              <p style="margin:0 0 16px;font-size:14px;">
                Hi <strong>{{ $reservation->user->name }}</strong>,<br>
                Your payment has been confirmed. Here is your reservation summary and entry pass.
              </p>

              <table width="100%" cellpadding="8" cellspacing="0" style="background:#fafaf9;border:1px solid #e7e5e4;border-radius:10px;font-size:13px;margin-bottom:20px;">
                <tr>
                  <td style="color:#78716c;width:40%;">Booking Code</td>
                  <td style="font-weight:bold;font-family:monospace;color:#1b4332;">{{ $reservation->booking_code }}</td>
                </tr>
                <tr>
                  <td style="color:#78716c;">Campsite Plot(s)</td>
                  <td style="font-weight:bold;">{{ $reservation->area_names }}</td>
                </tr>
                <tr>
                  <td style="color:#78716c;">Check-In / Out</td>
                  <td>{{ $reservation->check_in_date->format('d M Y') }} &rarr; {{ $reservation->check_out_date->format('d M Y') }} ({{ $reservation->duration_nights }} night)</td>
                </tr>
                <tr>
                  <td style="color:#78716c;">Guests</td>
                  <td>{{ $reservation->guest_count }} guest(s)</td>
                </tr>
                <tr>
                  <td style="color:#78716c;">Total Paid</td>
                  <td style="font-weight:bold;color:#9c5518;">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                </tr>
              </table>

              @if($reservation->items->isNotEmpty())
              <p style="margin:0 0 8px;font-size:12px;font-weight:bold;text-transform:uppercase;color:#78716c;">Rented Equipment</p>
              <ul style="margin:0 0 20px;padding-left:18px;font-size:13px;color:#44403c;">
                @foreach($reservation->items as $item)
                <li>{{ $item->facility->name }} &times; {{ $item->qty }}</li>
                @endforeach
              </ul>
              @endif

              <!-- CTA Button -->
              <table width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;">
                <tr>
                  <td align="center">
                    <a href="{{ $ticketUrl }}" style="display:inline-block;background:#bc6c25;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:14px 28px;border-radius:10px;">
                      Open Scannable QR E-Ticket &rarr;
                    </a>
                  </td>
                </tr>
              </table>

              <p style="margin:0;font-size:11px;color:#78716c;text-align:center;">
                Gate Verification Code (SHA-256 fallback):<br>
                <span style="font-family:monospace;color:#1c1917;word-break:break-all;">{{ $ticket->qr_code_hash }}</span>
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f5f5f4;padding:16px 32px;font-size:11px;color:#78716c;text-align:center;">
              Please show this e-ticket at the Bukit Embun Main Gate upon arrival.<br>
              Questions? Reply to <a href="mailto:info@bukitembun.my.id" style="color:#1b4332;">info@bukitembun.my.id</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>

</html>