<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectLine ?? 'Notification' }}</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0;">
    <div style="display:none;max-height:0;overflow:hidden;">
        A message from Orbistransitways regarding {{ $subjectLine ?? 'your shipment' }}.
    </div>
    <div style="width: 100%; padding: 30px 0;">
        <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">

            <!-- Header with Logo Only -->
<div style="background: #003366; padding: 20px; text-align: center;">
   <img 
  src="{{ asset('wp-content/uploads/2022/04/Screenshot_20231009_092214-150x150.png') }}"
  alt="Orbistransitways Official Logo"
  width="160"
  height="auto"
  style="display:block;margin:auto;"
>

</div>


            <!-- Body -->
            <div style="padding: 25px;">
                <h2 style="color: #003366; font-size: 20px; margin: 0 0 15px;">
                    {{ $subjectLine }}
                </h2>
                <p style="font-size: 15px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                    {!! nl2br(e($bodyMessage)) !!}
                </p>
                <p style="font-size: 14px; line-height: 1.5; color: #555555;">
                    Sincerely,<br>
                    <strong>The Orbistransitways Team</strong>
                </p>
            </div>

            <!-- Footer -->
            <div style="background: #f8f8f8; padding: 15px; text-align: center; font-size: 12px; color: #777777;">
                &copy; {{ date('Y') }} Orbistransitways. All rights reserved.
            </div>

        </div>
    </div>
</body>
</html>
