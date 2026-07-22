<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;font-family:Arial,sans-serif;">

<tr style="background:#0d6efd;color:#fff;">
    <td colspan="2" style="text-align:center;">
        <h2>Candidate Information Form</h2>
    </td>
</tr>

<tr>
<td width="35%"><strong>Your Name</strong></td>
<td>{{ $data['name'] }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Name of Father / Spouse</strong></td>
<td>{{ $data['father_spouse_name'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Personal Email ID</strong></td>
<td>{{ $data['email'] }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>WhatsApp Contact Number</strong></td>
<td>{{ $data['phone'] }}</td>
</tr>

<tr>
<td><strong>Position Applying For</strong></td>
<td>{{ $data['position'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Date of Birth</strong></td>
<td>{{ $data['dob'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>HomeTown Location</strong></td>
<td>{{ $data['hometown'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Are you currently Employed?</strong></td>
<td>{{ $data['employment_status'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Last / Current Employer</strong></td>
<td>{{ $data['company'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Last / Current Designation</strong></td>
<td>{{ $data['designation'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Last / Current Location</strong></td>
<td>{{ $data['current_location'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Willingness to Relocate to Pune</strong></td>
<td>{{ $data['relocate'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Total Experience</strong></td>
<td>{{ $data['experience'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Last / Current CTC</strong></td>
<td>{{ $data['current_salary'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Realistic Expected CTC</strong></td>
<td>{{ $data['expected_salary'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>How Soon Can You Join</strong></td>
<td>{{ $data['joining_days'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Marital Status</strong></td>
<td>{{ $data['marital_status'] ?? 'N/A' }}</td>
</tr>

<!-- WEBSITE EXTRA FIELDS -->

<tr style="background:#f7f7f7;">
<td><strong>Father's Occupation</strong></td>
<td>{{ $data['father_occupation'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Mother's Occupation</strong></td>
<td>{{ $data['mother_occupation'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Spouse's Occupation</strong></td>
<td>{{ $data['spouse_occupation'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Child 1 Occupation</strong></td>
<td>{{ $data['child1_occupation'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Child 2 Occupation</strong></td>
<td>{{ $data['child2_occupation'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Highest Qualification</strong></td>
<td>{{ $data['qualification'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Employment Type</strong></td>
<td>{{ $data['employment_type'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Preferred Job Location</strong></td>
<td>{{ $data['preferred_location'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Key Skills</strong></td>
<td>{{ $data['skills'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Career Objective</strong></td>
<td>{{ $data['objective'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>LinkedIn Profile</strong></td>
<td>{{ $data['linkedin'] ?? 'N/A' }}</td>
</tr>

<tr>
<td><strong>Portfolio / Website</strong></td>
<td>{{ $data['portfolio'] ?? 'N/A' }}</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Resume</strong></td>
<td>
@if(!empty($data['resume']))
{{ asset('storage/'.$data['resume']) }}
@else
Not Uploaded
@endif
</td>
</tr>

<tr>
<td><strong>Passport Size Photograph</strong></td>
<td>
@if(!empty($data['photo']))
{{ asset('storage/'.$data['photo']) }}
@else
Not Uploaded
@endif
</td>
</tr>

<tr style="background:#f7f7f7;">
<td><strong>Submitted On</strong></td>
<td>{{ now()->format('d M Y h:i A') }}</td>
</tr>

</table>
