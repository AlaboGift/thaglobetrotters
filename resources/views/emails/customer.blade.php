<!DOCTYPE html>
<html><body style="margin:0;padding:24px;background:#faf8fa;font-family:Arial,sans-serif;color:#2b2030">
<table role="presentation" width="100%" style="max-width:600px;margin:auto;background:#fff;border:1px solid #eee8ee;border-radius:12px;border-collapse:separate">
<tr><td style="background:#410d39;color:#fff;padding:20px 24px;border-radius:12px 12px 0 0;font-size:20px;font-weight:bold">{{ $heading }}</td></tr>
<tr><td style="padding:24px">
  <p style="margin:0 0 12px">{{ $greeting }}</p>
  <p style="margin:0 0 16px;line-height:1.5">{{ $body }}</p>
  <table role="presentation" width="100%">
    @foreach ($details as $label => $value)
      <tr><td style="padding:6px 12px 6px 0;color:#7a7080;width:130px;vertical-align:top">{{ $label }}</td><td style="padding:6px 0;font-weight:bold;word-break:break-word">{{ $value }}</td></tr>
    @endforeach
  </table>
  <p style="margin:20px 0 0;border-top:1px solid #eee8ee;padding-top:16px;color:#7a7080">Questions? Reply to this email.<br>Thaglobetrotters</p>
</td></tr></table></body></html>
