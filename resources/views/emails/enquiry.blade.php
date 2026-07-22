<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>New Home Page Enquiry</title>

</head>

<body style="font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;padding:30px;">

<table width="100%" cellpadding="0" cellspacing="0">

<tr>

<td align="center">

<table width="700" cellpadding="0" cellspacing="0"
style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,.08);">

<tr>

<td style="background:#00A8B5;color:#fff;padding:25px;text-align:center;">

<h2 style="margin:0;">

BVM People Consulting

</h2>

<p style="margin-top:10px;">

New Consultation Request

</p>

</td>

</tr>

<tr>

<td style="padding:35px;">

<h3 style="color:#00A8B5;">

Enquiry Details

</h3>

<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">

<tr>

<td width="35%"><strong>Full Name</strong></td>

<td>{{ $data['name'] }}</td>

</tr>

<tr style="background:#f7f7f7;">

<td><strong>Company</strong></td>

<td>{{ $data['company'] ?? 'N/A' }}</td>

</tr>

<tr>

<td><strong>Email Address</strong></td>

<td>{{ $data['email'] }}</td>

</tr>

<tr style="background:#f7f7f7;">

<td><strong>Phone Number</strong></td>

<td>{{ $data['phone'] }}</td>

</tr>

<tr>

<td><strong>Selected Service</strong></td>

<td>{{ $data['service'] }}</td>

</tr>

<tr style="background:#f7f7f7;">

<td><strong>Requirement</strong></td>

<td>

{{ $data['message'] }}

</td>

</tr>

<tr>

<td><strong>Submitted On</strong></td>

<td>

{{ now()->format('d M Y • h:i A') }}

</td>

</tr>

</table>

</td>

</tr>

<tr>

<td style="background:#00A8B5;color:#fff;text-align:center;padding:18px;">

<strong>BVM People Consulting</strong><br>

www.bvmconsulting.in<br>

careers@bvmconsulting.in

</td>

</tr>

</table>

</td>

</tr>

</table>

</body>

</html>
