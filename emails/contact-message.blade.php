<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color:#1f2937;">
    <h2 style="margin-bottom:4px;">New message from the Contact Us page</h2>
    <p style="color:#6b7280;margin-top:0;">{{ config('app.name') }}</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;">
        <tr>
            <td style="padding:6px 0;width:120px;color:#6b7280;">Name</td>
            <td style="padding:6px 0;"><strong>{{ $contactMessage->name }}</strong></td>
        </tr>
        <tr>
            <td style="padding:6px 0;color:#6b7280;">Email</td>
            <td style="padding:6px 0;">{{ $contactMessage->email }}</td>
        </tr>
        @if($contactMessage->phone)
        <tr>
            <td style="padding:6px 0;color:#6b7280;">Phone</td>
            <td style="padding:6px 0;">{{ $contactMessage->phone }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding:6px 0;color:#6b7280;">Subject</td>
            <td style="padding:6px 0;">{{ $contactMessage->subject }}</td>
        </tr>
    </table>

    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:16px;white-space:pre-wrap;">{{ $contactMessage->message }}</div>

    <p style="margin-top:24px;color:#6b7280;font-size:12px;">Received {{ $contactMessage->created_at->format('d M Y, h:i A') }}. View it in the Admin Panel under Contact &raquo; Messages.</p>
</body>
</html>
